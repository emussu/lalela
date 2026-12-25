<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SurveyEngineService;
use App\Models\Recipient;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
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
         * VERIFY WEBHOOK
         * =====================================================
         */
        if ($request->isMethod('get')) {

            $verifyToken = env('WHATSAPP_VERIFY_TOKEN', 'my_survey_token_1235');

            if (
                $request->hub_mode === 'subscribe' &&
                $request->hub_verify_token === $verifyToken
            ) {
                return response($request->hub_challenge, 200);
            }

            return response('TOKEN FAILED', 403);
        }

        /**
         * =====================================================
         * PARSE PAYLOAD SAFELY
         * =====================================================
         */
        $value = data_get($request->all(), 'entry.0.changes.0.value', []);

        Log::info("WHATSAPP RAW VALUE", $value);

        /**
         * ❌ IGNORE NON-MESSAGES (statuses, deliveries, reads)
         */
        if (!isset($value['messages'][0])) {
            Log::info("Ignored non-message event");
            return response()->json(['status' => 'ignored']);
        }

        $message = $value['messages'][0];

        $rawPhone = data_get($message, 'from');

        /**
         * =====================================================
         * EXTRACT TEXT PROPERLY
         * =====================================================
         */
        $text = match ($message['type'] ?? null) {

            'text' => data_get($message, 'text.body'),

            'interactive' => data_get($message, 'interactive.list_reply.id')
                ?? data_get($message, 'interactive.button_reply.id'),

            default => null,
        };

        if (!$rawPhone || !$text) {
            Log::warning("Invalid message payload", $message);
            return response()->json(['status' => 'invalid']);
        }

        /**
         * =====================================================
         * NORMALIZE PHONE (SAFE)
         * =====================================================
         */
        $phone = preg_replace('/\D/', '', $rawPhone);

        if (str_starts_with($phone, '0')) {
            $phone = '260' . substr($phone, 1);
        }

        Log::info("Normalized input", [
            'phone' => $phone,
            'text' => $text
        ]);

        /**
         * =====================================================
         * FIX: ALWAYS MATCH BY PHONE + ACTIVE CAMPAIGN
         * =====================================================
         */
        $recipient = Recipient::whereRaw(
                "REPLACE(REPLACE(REPLACE(phone_number, '+', ''), ' ', ''), '-', '') = ?",
                [$phone]
            )
            ->where('status', 'in_progress') // 🔥 IMPORTANT FIX
            ->latest('id') // still fine but now safe
            ->first();

      if (!$recipient) {
    Log::warning("Recipient NOT FOUND", ['phone' => $phone]);
    return response()->json(['status' => 'not found']);
        }

        if (!$recipient->campaign_id) {
            Log::warning("Missing campaign_id", $recipient->toArray());
            return response()->json(['status' => 'missing campaign']);
        }

        Log::info("Recipient matched", [
            'recipient_id' => $recipient->id,
            'campaign_id' => $recipient->campaign_id
        ]);

        /**
         * =====================================================
         * 🔥 UPDATE LAST INTERACTION TIME
         * =====================================================
         */
        Recipient::where('id', $recipient->id)->update([
            'last_interaction' => now()
        ]);

        /**
         * =====================================================
         * PROCESS ENGINE
         * =====================================================
         */
        try {
            $this->engine->processResponse(
                $recipient->id,
                $recipient->campaign_id,
                $text,
                'whatsapp'
            );

        } catch (\Throwable $e) {
            Log::error("ENGINE ERROR", [
                'message' => $e->getMessage()
            ]);
        }

        return response()->json(['status' => 'ok']);
    }
}