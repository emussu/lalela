<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SurveyEngineService;
use App\Models\Recipient;
use Illuminate\Support\Facades\Log;

class SmsWebhookController extends Controller
{
    private $engine;

    public function __construct(SurveyEngineService $engine)
    {
        $this->engine = $engine;
    }

    public function handle(Request $request)
    {
        /**
         * =====================================================
         * LOG RAW REQUEST (GET OR POST)
         * =====================================================
         */
        Log::info("SMS WEBHOOK HIT", [
            'method' => $request->method(),
            'query' => $request->query(),
            'body'  => $request->all()
        ]);

        /**
         * =====================================================
         * SUPPORT BOTH GET + POST PAYLOADS
         * =====================================================
         */
        $payload = $request->method() === 'GET'
            ? $request->query()
            : $request->all();

        /**
         * =====================================================
         * EXTRACT DATA (FLEXIBLE FOR SMS PROVIDERS)
         * =====================================================
         */
        $rawPhone = data_get($payload, 'from')
            ?? data_get($payload, 'sender')
            ?? data_get($payload, 'msisdn')
            ?? data_get($payload, 'phone');

        $text = data_get($payload, 'text')
            ?? data_get($payload, 'message')
            ?? data_get($payload, 'content')
            ?? data_get($payload, 'body');

        if (!$rawPhone || !$text) {
            Log::warning("SMS INVALID PAYLOAD", $payload);
            return response()->json(['status' => 'invalid']);
        }

        /**
         * =====================================================
         * NORMALIZE PHONE
         * =====================================================
         */
        $phone = preg_replace('/\D/', '', $rawPhone);

        if (str_starts_with($phone, '0')) {
            $phone = '260' . substr($phone, 1);
        }

        Log::info("SMS NORMALIZED", [
            'phone' => $phone,
            'text' => $text
        ]);

        /**
         * =====================================================
         * FIND RECIPIENT
         * =====================================================
         */
        $recipient = Recipient::whereRaw(
                "REPLACE(REPLACE(REPLACE(phone_number, '+', ''), ' ', ''), '-', '') = ?",
                [$phone]
            )
            ->where('status', 'in_progress')
            ->latest('id')
            ->first();

        if (!$recipient) {
            Log::warning("SMS RECIPIENT NOT FOUND", [
                'phone' => $phone
            ]);

            return response()->json(['status' => 'not found']);
        }

        Log::info("SMS RECIPIENT MATCHED", [
            'recipient_id' => $recipient->id,
            'campaign_id' => $recipient->campaign_id
        ]);

        /**
         * =====================================================
         * UPDATE LAST INTERACTION
         * =====================================================
         */
        Recipient::where('id', $recipient->id)->update([
            'last_interaction' => now()
        ]);

        /**
         * =====================================================
         * PROCESS SURVEY ENGINE
         * =====================================================
         */
        try {
            $this->engine->processResponse(
                $recipient->id,
                $recipient->campaign_id,
                $text,
                'sms'
            );

            Log::info("SMS ENGINE SUCCESS", [
                'recipient_id' => $recipient->id
            ]);

        } catch (\Throwable $e) {
            Log::error("SMS ENGINE ERROR", [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return response()->json(['status' => 'ok']);
    }
}