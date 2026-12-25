<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Recipient;
use App\Models\SurveyCampaign;
use Carbon\Carbon;

class CampaignExecutionService
{
    /**
     * =====================================================
     * RUN CAMPAIGN (MANUAL OR AUTO)
     * =====================================================
     */
    public function run($id, $isAuto = false)
    {
        $user = $isAuto ? null : auth()->user();
        $now = now();


        $campaign = SurveyCampaign::where('id', $id)
            ->when(!$isAuto && $user && $user->group_id != 1, function ($q) use ($user) {
                $q->where('enterprise_id', $user->enterprise_id);
            })
            ->firstOrFail();

        /**
         * =====================================================
         * ⛔ START DATE CHECK
         * =====================================================
         */
        if ($isAuto && $campaign->start_date && $now->lt($campaign->start_date)) {
            return false;
        }

        /**
         * =====================================================
         * ⛔ END DATE CHECK
         * =====================================================
         */
        if ($campaign->end_date && $now->gt($campaign->end_date)) {

            $campaign->update([
                'status' => 'completed',
                'next_run_at' => null
            ]);


            return false;
        }

        /**
         * =====================================================
         * ⛔ NEXT RUN CHECK
         * =====================================================
         */
        if ($isAuto && $campaign->next_run_at && $now->lt($campaign->next_run_at)) {
            return false;
        }

        /**
         * =====================================================
         * 🔥 ACTIVATE CAMPAIGN
         * =====================================================
         */
        if ($campaign->status !== 'active') {
            $campaign->update(['status' => 'active']);
        }

        /**
         * =====================================================
         * CHANNELS
         * =====================================================
         */
        $channels = json_decode($campaign->channel_sequence, true);
        if (!is_array($channels)) {
            $channels = ['whatsapp'];
        }

        $hasEmail = in_array('email', $channels);
        $hasPhone = collect($channels)->intersect(['sms', 'whatsapp'])->isNotEmpty();

        /**
         * =====================================================
         * LOAD TRIGGER
         * =====================================================
         */
        $trigger = DB::table('data_triggers')
            ->where('id', $campaign->data_trigger_id)
            ->first();

        if (!$trigger) {
            Log::error("❌ Trigger missing", ['campaign_id' => $campaign->id]);
            return false;
        }

        /**
         * =====================================================
         * FETCH RECIPIENTS
         * =====================================================
         */
        $recipients = $this->fetchRecipientsFromTrigger($trigger);

        $engine = app(SurveyEngineService::class);
        $totalInserted = 0;

        /**
         * 🔥 FIX: normalize source type (form should behave as mixed)
         */
        $sourceType = $trigger->source_type ?? 'mixed';

        if ($sourceType === 'form') {
            $sourceType = 'mixed';
        }

        foreach ($recipients as $index => $r) {

            $r = (array) $r;

            $phone = $r['phone'] ?? null;
            $email = $r['email'] ?? null;

            if ($phone) {
                $phone = preg_replace('/\D/', '', $phone);
                if (str_starts_with($phone, '0')) {
                    $phone = '260' . substr($phone, 1);
                }
            }

            $existing = Recipient::where('campaign_id', $campaign->id)
                ->where(function ($q) use ($phone, $email) {
                    if ($phone) $q->orWhere('phone_number', $phone);
                    if ($email) $q->orWhere('email', $email);
                })
                ->latest()
                ->first();

            if ($existing && $existing->created_at->gt(now()->subDays(30))) {
                continue;
            }

            /**
             * =====================================================
             * 📧 EMAIL FLOW (FIXED)
             * =====================================================
             */
            if ($hasEmail && $email && in_array($sourceType, ['mixed', 'email'])) {

                $recipient = Recipient::create([
                    'campaign_id' => $campaign->id,
                    'email' => $email,
                    'phone_number' => null,
                    'enterprise_id' => $campaign->enterprise_id,
                    'status' => 'pending',
                    'channel_sequence' => json_encode(['email']),
                    'current_question' => 0,
                    'current_channel' => 0
                ]);


                $engine->queueFirstQuestion($campaign->id, $recipient->id, $channels[0] ?? 'email');
                $totalInserted++;
                continue;
            }

            /**
             * 📱 PHONE FLOW
             */
            if ($hasPhone && $phone) {

                $recipient = Recipient::create([
                    'campaign_id' => $campaign->id,
                    'phone_number' => $phone,
                    'email' => null,
                    'enterprise_id' => $campaign->enterprise_id,
                    'status' => 'pending',
                    'channel_sequence' => json_encode($channels),
                    'current_question' => 0,
                    'current_channel' => 0
                ]);

    

                $engine->queueFirstQuestion($campaign->id, $recipient->id, $channels[0] ?? 'email');
                $totalInserted++;
            }
        }

        /**
         * =====================================================
         * NEXT RUN
         * =====================================================
         */
        $baseTime = Carbon::parse($campaign->next_run_at ?? $campaign->start_date ?? $now);

        $nextRun = match ($campaign->schedule_type) {
            'once' => null,
            'daily' => $baseTime->copy()->addDay(),
            'weekly' => $baseTime->copy()->addWeek(),
            'monthly' => $baseTime->copy()->addMonth(),
            default => null
        };

        $campaign->update([
            'last_run_at' => now(),
            'next_run_at' => $nextRun,
            'total_recipients' => $campaign->total_recipients + $totalInserted
        ]);


        return true;
    }


    /**
     * =====================================================
     * STOP CAMPAIGN
     * =====================================================
     */
    public function stopCampaign($campaignId)
{
    $campaign = SurveyCampaign::findOrFail($campaignId);

    $campaign->update([
        'status' => 'paused', // ✅ FIXED HERE
        'next_run_at' => null
    ]);

    DB::table('message_queue')
        ->where('campaign_id', $campaignId)
        ->where('status', 'pending')
        ->update([
            'status' => 'stopped',
            'updated_at' => now()
        ]);

    DB::table('recipients')
        ->where('campaign_id', $campaignId)
        ->whereIn('status', ['pending', 'in_progress'])
        ->update([
            'status' => 'stopped',
            'updated_at' => now()
        ]);

    return true;
}
    /**
     * =====================================================
     * FETCH RECIPIENTS FROM TRIGGER
     * =====================================================
     */
    private function fetchRecipientsFromTrigger($trigger)
    {
        $config = is_string($trigger->source_config)
            ? json_decode($trigger->source_config, true)
            : $trigger->source_config;

        if (!is_array($config)) {
            $config = [];
        }

        /**
         * FORM
         */
        if ($trigger->source_type === 'form') {
            return $this->parseManualRecipients($config['manual_recipients'] ?? '');
        }

        /**
         * LOCAL MYSQL
         */
        if ($trigger->source_type === 'mysql_local') {

            try {
                $results = DB::select($config['query']);

                $recipients = [];

                foreach ($results as $row) {
                    $row = (array) $row;

                    $recipients[] = [
                        'phone' => $row[$config['phone_column'] ?? 'phone'] ?? null,
                        'email' => $row[$config['email_column'] ?? 'email'] ?? null,
                        'name'  => $row[$config['name_column'] ?? 'name'] ?? null,
                    ];
                }

                return $recipients;

            } catch (\Exception $e) {
                Log::error("Local DB error: " . $e->getMessage());
                return [];
            }
        }

        /**
         * EXTERNAL MYSQL
         */
        if ($trigger->source_type === 'mysql_external') {

            try {
                $pdo = new \PDO(
                    "mysql:host={$config['host']};dbname={$config['database']};charset=utf8mb4",
                    $config['username'],
                    $config['password']
                );

                $stmt = $pdo->query($config['query']);
                $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);

                $recipients = [];

                foreach ($results as $row) {
                    $recipients[] = [
                        'phone' => $row[$config['phone_column'] ?? 'phone'] ?? null,
                        'email' => $row[$config['email_column'] ?? 'email'] ?? null,
                        'name'  => $row[$config['name_column'] ?? 'name'] ?? null,
                    ];
                }

                return $recipients;

            } catch (\Exception $e) {
                Log::error("External DB error: " . $e->getMessage());
                return [];
            }
        }

        /**
         * FILE (CSV / EXCEL)
         */
        if ($trigger->source_type === 'file') {

            $path = storage_path('app/public/' . $config['file_path']);

            if (!file_exists($path)) return [];

            $ext = pathinfo($path, PATHINFO_EXTENSION);

            $recipients = [];

            if ($ext === 'csv') {

                if (($handle = fopen($path, 'r')) !== false) {

                    while (($row = fgetcsv($handle)) !== false) {
                        $recipients[] = [
                            'phone' => $row[0] ?? null,
                            'email' => $row[1] ?? null,
                            'name'  => $row[2] ?? null,
                        ];
                    }

                    fclose($handle);
                }
            }

            return $recipients;
        }

        return [];
    }

    /**
     * =====================================================
     * PARSE MANUAL RECIPIENTS
     * =====================================================
     */
    private function parseManualRecipients($raw)
    {
        if (empty($raw)) return [];

        $items = preg_split('/[,\n]+/', $raw);

        $recipients = [];

        foreach ($items as $item) {

            $item = trim($item);

            if (filter_var($item, FILTER_VALIDATE_EMAIL)) {
                $recipients[] = ['phone' => null, 'email' => $item];
                continue;
            }

            if (preg_match('/^\+?\d{8,15}$/', $item)) {
                $recipients[] = ['phone' => $item, 'email' => null];
                continue;
            }

            $recipients[] = ['phone' => null, 'email' => null];
        }

        return $recipients;
    }
}