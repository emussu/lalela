<?php

namespace App\Services;

use App\Models\SurveyCampaign;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CampaignSchedulerService
{
    public function runScheduledCampaigns()
    {
        $now = now();
        $count = 0;


        $campaigns = SurveyCampaign::whereNotNull('schedule_type')->get();



        foreach ($campaigns as $campaign) {

            $start = $campaign->start_date ? Carbon::parse($campaign->start_date) : null;
            $nextRun = $campaign->next_run_at ? Carbon::parse($campaign->next_run_at) : null;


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

                continue;
            }

            /**
             * =====================================================
             * 🔥 FIRST RUN LOGIC (DRAFT SUPPORT)
             * =====================================================
             */
            if ($campaign->status === 'draft') {

                if ($start && $now->lt($start)) {

                

                    continue;
                }

       
            }

            /**
             * =====================================================
             * 🔥 NEXT RUN CHECK (ACTIVE ONLY)
             * =====================================================
             */
            if ($campaign->status === 'active' && $nextRun) {

                // safe window (prevents missing seconds issue)
                if ($now->lt($nextRun->copy()->subMinutes(2))) {

        

                    continue;
                }
            }

            /**
             * =====================================================
             * 🚀 RUN CAMPAIGN
             * =====================================================
             */
            try {

                $result = app(\App\Services\CampaignExecutionService::class)
                    ->run($campaign->id, true);

                if ($result) {

                    $count++;

                  

                } else {

                    Log::warning("⚠️ CAMPAIGN RETURNED FALSE", [
                        'campaign_id' => $campaign->id
                    ]);
                }

            } catch (\Throwable $e) {

    Log::error("❌ CAMPAIGN FAILED", [
                    'campaign_id' => $campaign->id,
                    'error' => $e->getMessage()
                ]);

            }
        }

     

        return $count;
    }
}