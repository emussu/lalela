<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Models\EnterpriseCommunicationSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class MessageDispatcherService
{
    /**
     * ======================================================
     * MAIN ENTRY POINT
     * ======================================================
     */
   public function sendMessage($message)
{
    logger()->info("?? DISPATCH START", [
        'channel' => $message['channel'] ?? null,
        'has_phone' => isset($message['phone_number']),
        'has_email' => isset($message['email']),
    ]);

    $result = match ($message['channel']) {

        'sms' => $this->sendSMS(
            $message['phone_number'],
            $message['message_content']
        ),

        'whatsapp' => $this->sendWhatsApp(
            $message['phone_number'],
            $message['message_content']
        ),

        'email' => $this->sendEmail(
            $message['email'],
            $message['message_content']
        ),

        default => false,
    };

    logger()->info("?? DISPATCH END", [
        'channel' => $message['channel'] ?? null,
        'result' => $result
    ]);

    return $result;
}
private function getCommSettings()
{
    $user = Auth::user();

    if (!$user || !$user->enterprise_id) {
        return null;
    }

    return EnterpriseCommunicationSetting::where('enterprise_id', $user->enterprise_id)
        ->first();
}
    /**
     * ======================================================
     * SMS SENDER
     * ======================================================
     */
private function sendSMS($phone, $message)
{
    $settings = $this->getCommSettings();

    $url = "https://entesms.zedmobile.co.zm:8086/api/SubmitSMS";

    $uid    = env('SMS_UID');
    $apiKey = env('SMS_API_KEY');
    $senderId = $settings->sms_sender ?? '100198';

    /**
     * =====================================================
     * PHONE CLEANUP
     * =====================================================
     */
    $phone = preg_replace('/\D/', '', $phone);

    if (Str::startsWith($phone, '0')) {
        $phone = '260' . substr($phone, 1);
    }

    /**
     * =====================================================
     * NORMALIZE MESSAGE INPUT
     * =====================================================
     */
    if (is_array($message)) {

        if (isset($message['template'])) {
            $message = data_get(
                $message,
                'template.components.0.parameters.0.text',
                'Please reply START to continue the survey.'
            );
        }

        elseif (isset($message['interactive'])) {

            $body = data_get($message, 'interactive.body.text', '');

            $sections = data_get($message, 'interactive.action.sections', []);

            $optionsText = '';

            foreach ($sections as $section) {
                foreach (($section['rows'] ?? []) as $i => $row) {

                    $title = trim($row['title'] ?? '');
                    if ($title === '') continue;

                    $optionsText .= ($i + 1) . ". " . $title . "\n";
                }
            }

            $message = trim($body . "\n\n" . $optionsText);
        }

        elseif (isset($message['text']['body'])) {
            $message = $message['text']['body'];
        } else {
            $message = json_encode($message, JSON_UNESCAPED_UNICODE);
        }
    }

    /**
     * =====================================================
     * FIX UTF-8 ENCODING ISSUE (We’d FIX)
     * =====================================================
     */
    $message = mb_convert_encoding($message, 'UTF-8', 'UTF-8');

    /**
     * =====================================================
     * PRESERVE STRUCTURE (IMPORTANT FIX)
     * =====================================================
     */

    // normalize line breaks ONLY
    $message = preg_replace("/\r\n|\r/", "\n", $message);

    // DO NOT flatten spaces globally (THIS WAS BREAKING YOUR SMS)
    // only clean spaces per line
    $lines = explode("\n", $message);

    $lines = array_map(function ($line) {
        return trim(preg_replace('/[ \t]+/', ' ', $line));
    }, $lines);

    $message = implode("\n", $lines);

    /**
     * remove excessive blank lines but KEEP structure
     */
    $message = preg_replace("/\n{3,}/", "\n\n", $message);

    $message = trim($message);

    /**
     * safety limit
     */
    $message = mb_substr($message, 0, 1000);

    /**
     * =====================================================
     * PAYLOAD
     * =====================================================
     */
    $payload = [
        "UId"       => $uid,
        "ApiKey"    => $apiKey,
        "Recipient" => $phone,
        "Message"   => $message,
        "SenderId"  => $senderId,
    ];

    /**
     * =====================================================
     * LOG: FINAL MESSAGE (USER VIEW)
     * =====================================================
     */
    Log::info("?? SMS FINAL MESSAGE (USER VIEW)", [
        'phone'   => $phone,
        'message' => $message
    ]);

    /**
     * =====================================================
     * LOG: RAW PAYLOAD
     * =====================================================
     */
    Log::info("?? SMS REQUEST PAYLOAD", [
        'url'     => $url,
        'payload' => $payload
    ]);

    /**
     * =====================================================
     * SEND
     * =====================================================
     */
    $response = Http::asForm()
        ->timeout(15)
        ->post($url, $payload);

    /**
     * =====================================================
     * LOG RESPONSE
     * =====================================================
     */
    Log::info("?? SMS RESPONSE", [
        'status' => $response->status(),
        'body'   => $response->body()
    ]);

    return $response->successful();
}
    /**
     * ======================================================
     * WHATSAPP SENDER (CLOUD API)
     * ======================================================
     */
private function sendWhatsApp($phone, $message)
{
    $settings = $this->getCommSettings();

    $version = $settings->whatsapp_api_version ?? env('WHATSAPP_API_VERSION');
    $phoneId = $settings->whatsapp_phone_number_id ?? env('WHATSAPP_PHONE_NUMBER_ID');
    $token   = $settings->whatsapp_token ?? env('WHATSAPP_ACCESS_TOKEN');

    $url = "https://graph.facebook.com/{$version}/{$phoneId}/messages";

    $phone = preg_replace('/\D/', '', $phone);

    $payload = [
        'messaging_product' => 'whatsapp',
        'to' => $phone,
    ];

    /**
     * =====================================================
     * TEMPLATE MESSAGE
     * =====================================================
     */
    if (
        is_array($message) &&
        isset($message['type']) &&
        $message['type'] === 'template'
    ) {

        if (!isset($message['template'])) {
            logger()->error("? TEMPLATE PAYLOAD MISSING", [
                'message' => $message
            ]);

            return false;
        }

        $payload['type'] = 'template';

        $payload['template'] = $message['template'];

        logger()->info("?? TEMPLATE MESSAGE DETECTED", [
            'template_name' => $message['template']['name'] ?? null
        ]);
    }

    /**
     * =====================================================
     * INTERACTIVE MESSAGE
     * =====================================================
     */
    elseif (
        is_array($message) &&
        isset($message['interactive'])
    ) {

        $interactive = $message['interactive'];

        /**
         * =====================================================
         * VALIDATE STRUCTURE SAFETY
         * =====================================================
         */
        if (
            !isset($interactive['type']) ||
            !isset($interactive['action'])
        ) {
            logger()->error("? INVALID INTERACTIVE PAYLOAD", [
                'interactive' => $interactive
            ]);

            return false;
        }

        /**
         * =====================================================
         * ENSURE BODY EXISTS
         * =====================================================
         */
        $interactive['body'] = $interactive['body'] ?? [
            'text' => ''
        ];

        if (!isset($interactive['body']['text'])) {
            $interactive['body']['text'] = '';
        }

        /**
         * =====================================================
         * CLEAN BODY TEXT
         * =====================================================
         */
        $interactive['body']['text'] = trim(
            preg_replace('/\s+/', ' ', $interactive['body']['text'])
        );

        /**
         * =====================================================
         * CLEAN ROWS
         * =====================================================
         */
        if (!empty($interactive['action']['sections'])) {

            foreach ($interactive['action']['sections'] as $sIndex => $section) {

                if (!empty($section['rows'])) {

                    $rows = array_slice($section['rows'], 0, 10);

                    foreach ($rows as $rIndex => $row) {

                        $rows[$rIndex] = [
                            'id' => substr(
                                trim((string) ($row['id'] ?? '')),
                                0,
                                200
                            ),

                            'title' => mb_substr(
                                trim((string) ($row['title'] ?? '')),
                                0,
                                24
                            )
                        ];
                    }

                    $interactive['action']['sections'][$sIndex]['rows'] = $rows;
                }
            }
        }

        $payload['type'] = 'interactive';

        $payload['interactive'] = $interactive;

        logger()->info("?? INTERACTIVE MESSAGE DETECTED");
    }

    /**
     * =====================================================
     * NORMAL TEXT MESSAGE
     * =====================================================
     */
    else {

        $body = is_array($message)
            ? json_encode($message, JSON_UNESCAPED_UNICODE)
            : (string) $message;

        /**
         * =====================================================
         * CLEAN BODY
         * =====================================================
         */
        $body = trim(
            preg_replace('/\s+/', ' ', $body)
        );

        $payload['type'] = 'text';

        $payload['text'] = [
            'preview_url' => false,
            'body' => $body
        ];

        logger()->info("?? TEXT MESSAGE DETECTED");
    }

    /**
     * =====================================================
     * FINAL DEBUG
     * =====================================================
     */
    logger()->info("?? WHATSAPP FINAL PAYLOAD", [
        'phone' => $phone,
        'payload' => $payload
    ]);

    /**
     * =====================================================
     * SEND REQUEST
     * =====================================================
     */
    $response = Http::withToken($token)
        ->timeout(15)
        ->post($url, $payload);

    /**
     * =====================================================
     * RESPONSE LOG
     * =====================================================
     */
    logger()->info("?? WHATSAPP RESPONSE", [
        'status' => $response->status(),
        'body' => $response->body()
    ]);

    /**
     * =====================================================
     * FAILURE LOGGING
     * =====================================================
     */
    if (!$response->successful()) {

        logger()->error("? WHATSAPP SEND FAILED", [
            'phone' => $phone,
            'payload' => $payload,
            'response' => $response->body()
        ]);
    }

    return $response->successful();
}

private function sendEmail($email, $message, $subject = 'Survey Invitation')
{
    try {

        if (empty($email)) {
            logger()->error("? EMAIL EMPTY - SKIPPING");
            return false;
        }

        $settings = $this->getCommSettings();

        Config::set('mail.mailers.smtp.host', $settings->smtp_host ?? env('MAIL_HOST'));
        Config::set('mail.mailers.smtp.port', $settings->smtp_port ?? env('MAIL_PORT'));
        Config::set('mail.mailers.smtp.username', $settings->smtp_user ?? env('MAIL_USERNAME'));
        Config::set('mail.mailers.smtp.password', $settings->smtp_pass ?? env('MAIL_PASSWORD'));
        Config::set('mail.from.address', $settings->smtp_from ?? env('MAIL_FROM_ADDRESS'));
        Config::set('mail.from.name', $settings->mail_from_name ?? env('MAIL_FROM_NAME'));

        $body = (string) $message;

        logger()->info("?? EMAIL FINAL BODY", [
            'email' => $email,
            'subject' => $subject,
            'preview' => substr($body, 0, 500)
        ]);

        Mail::html($body, function ($mail) use ($email, $subject) {
            $mail->to($email)
                 ->subject($subject);
        });

        return true;

    } catch (\Exception $e) {

        logger()->error("? EMAIL SEND FAILED", [
            'email' => $email,
            'message' => $e->getMessage()
        ]);

        return false;
    }
}
    /**
     * ======================================================
     * PROCESS QUEUE (CRON WORKER)
     * ======================================================
     */
public function processQueue()
{
    $messages = DB::table('message_queue')
        ->join('recipients', 'message_queue.recipient_id', '=', 'recipients.id')
        ->join('survey_campaigns', 'message_queue.campaign_id', '=', 'survey_campaigns.id')
        ->where('message_queue.status', 'pending')
        ->orderBy('message_queue.created_at')
        ->limit(20)
        ->select(
            'message_queue.*',
            'recipients.id as recipient_id',
            'recipients.phone_number',
            'recipients.email',
            'recipients.current_question',
            'recipients.last_interaction',
            'recipients.intro_sent',
            'survey_campaigns.schedule_type',
            'survey_campaigns.end_date',
            'survey_campaigns.total_recipients',
            'survey_campaigns.completed_count'
        )
        ->get();

    logger()->info("QUEUE FETCHED", [
        'count' => $messages->count()
    ]);

    foreach ($messages as $row) {

        logger()->info("PROCESSING MESSAGE", [
            'queue_id' => $row->id,
            'recipient_id' => $row->recipient_id,
            'channel' => $row->channel
        ]);

        /**
         * SKIP EXPIRED CAMPAIGN
         */
        if ($row->end_date && now()->gt($row->end_date)) {
            logger()->warning("SKIPPED EXPIRED CAMPAIGN", [
                'campaign_id' => $row->campaign_id
            ]);
            continue;
        }

        /**
         * MESSAGE PARSING
         */
        $message = $row->message_content;

        // WhatsApp expects array JSON
        if ($row->channel === 'whatsapp') {
            $message = json_decode($row->message_content, true);
        }

        $success = false;

        /**
         * =====================================================
         * WHATSAPP
         * =====================================================
         */
        if ($row->channel === 'whatsapp') {

            logger()->info("SENDING WHATSAPP MESSAGE");

            $success = $this->sendMessage([
                'channel' => 'whatsapp',
                'phone_number' => $row->phone_number,
                'message_content' => $message
            ]);
        }

        /**
         * =====================================================
         * EMAIL
         * =====================================================
         */
        elseif ($row->channel === 'email') {

            logger()->info("SENDING EMAIL", [
                'recipient' => $row->email
            ]);

            $campaign = DB::table('survey_campaigns')
                ->where('id', $row->campaign_id)
                ->first();

            $subject = $campaign->email_subject ?? 'Survey Invitation';

            $success = $this->sendEmail(
                $row->email,
                $message,
                $subject
            );
        }

        /**
         * =====================================================
         * SMS (NEW)
         * =====================================================
         */
       /**
 * =====================================================
 * SMS (FIXED FORMATTING)
 * =====================================================
 */
elseif ($row->channel === 'sms') {

    logger()->info("SENDING SMS", [
        'phone' => $row->phone_number
    ]);

    /**
     * KEEP ORIGINAL STRUCTURE (IMPORTANT)
     */
    $smsMessage = is_array($message)
        ? json_encode($message, JSON_UNESCAPED_UNICODE)
        : (string) $message;

    /**
     * =====================================================
     * FIX UTF-8 ISSUES (We’d etc)
     * =====================================================
     */
    $smsMessage = mb_convert_encoding($smsMessage, 'UTF-8', 'UTF-8');

    /**
     * =====================================================
     * PRESERVE LINE BREAK STRUCTURE
     * =====================================================
     */

    // normalize line endings only
    $smsMessage = preg_replace("/\r\n|\r/", "\n", $smsMessage);

    // DO NOT flatten all spaces globally
    $lines = explode("\n", $smsMessage);

    $lines = array_map(function ($line) {
        return trim(preg_replace('/[ \t]+/', ' ', $line));
    }, $lines);

    $smsMessage = implode("\n", $lines);

    // reduce excessive blank lines
    $smsMessage = preg_replace("/\n{3,}/", "\n\n", $smsMessage);

    $smsMessage = trim($smsMessage);

    /**
     * DEBUG LOG (IMPORTANT)
     */
    logger()->info("SMS FINAL FORMATTED MESSAGE", [
        'phone' => $row->phone_number,
        'message' => $smsMessage
    ]);

    /**
     * SEND SMS
     */
    $success = $this->sendSMS(
        $row->phone_number,
        $smsMessage
    );
}

        /**
         * =====================================================
         * UPDATE QUEUE STATUS
         * =====================================================
         */
        DB::table('message_queue')
            ->where('id', $row->id)
            ->update([
                'status' => $success ? 'sent' : 'failed',
                'updated_at' => now()
            ]);

        logger()->info("QUEUE UPDATED", [
            'queue_id' => $row->id,
            'status' => $success ? 'sent' : 'failed'
        ]);

        if (!$success) continue;

        /**
         * LOAD RECIPIENT
         */
        $recipient = DB::table('recipients')
            ->where('id', $row->recipient_id)
            ->first();

        if (!$recipient) continue;

        /**
         * LOAD QUESTIONS
         */
        $questions = DB::table('questions')
            ->join('survey_campaigns', 'questions.survey_template_id', '=', 'survey_campaigns.survey_template_id')
            ->where('survey_campaigns.id', $row->campaign_id)
            ->orderBy('questions.question_order')
            ->select('questions.*')
            ->get();

        if ($questions->isEmpty()) continue;

        $currentOrder = (int) $recipient->current_question;

        $current = $questions->firstWhere('question_order', $currentOrder)
            ?? $questions->first();

        $next = $questions
            ->where('question_order', '>', $current->question_order)
            ->sortBy('question_order')
            ->first();

        /**
         * COMPLETION
         */
        if (!$next) {

            DB::table('recipients')
                ->where('id', $row->recipient_id)
                ->update([
                    'status' => 'completed',
                    'updated_at' => now()
                ]);

            DB::table('survey_campaigns')
                ->where('id', $row->campaign_id)
                ->increment('completed_count');

            logger()->info("SURVEY COMPLETED", [
                'recipient_id' => $row->recipient_id
            ]);

            continue;
        }

        /**
         * MOVE NEXT QUESTION
         */
        DB::table('recipients')
            ->where('id', $row->recipient_id)
            ->update([
                'status' => 'in_progress',
                'current_question' => $next->question_order,
                'updated_at' => now()
            ]);

        logger()->info("NEXT QUESTION SET", [
            'recipient_id' => $row->recipient_id,
            'next_question' => $next->question_order
        ]);
    }

    return $messages->count();
}
}