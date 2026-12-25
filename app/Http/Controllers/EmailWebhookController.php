<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Recipient;
use App\Services\SurveyEngineService;

class EmailWebhookController extends Controller
{
    private $engine;

    public function __construct(SurveyEngineService $engine)
    {
        $this->engine = $engine;
    }

    /**
     * =====================================================
     * EMAIL WEBHOOK HANDLER
     * =====================================================
     */
    public function handle(Request $request)
    {
        Log::info("📩 EMAIL WEBHOOK HIT", $request->all());

        /**
         * =====================================================
         * EXTRACT EMAIL DATA (ADJUST FOR YOUR PROVIDER)
         * =====================================================
         */
        $email = $request->input('from')
            ?? $request->input('email');

        $text = $request->input('body')
            ?? $request->input('message')
            ?? $request->input('text');

        if (!$email || !$text) {
            Log::warning("❌ Invalid email webhook payload", $request->all());
            return response()->json(['status' => 'invalid']);
        }

        /**
         * =====================================================
         * FIND RECIPIENT
         * =====================================================
         */
        $recipient = Recipient::where('email', $email)
            ->where('status', 'in_progress')
            ->latest('id')
            ->first();

        if (!$recipient) {
            Log::warning("❌ Email recipient not found", [
                'email' => $email
            ]);

            return response()->json(['status' => 'not found']);
        }

        if (!$recipient->campaign_id) {
            Log::warning("❌ Missing campaign_id", $recipient->toArray());
            return response()->json(['status' => 'missing campaign']);
        }

        Log::info("📩 Email recipient matched", [
            'recipient_id' => $recipient->id,
            'campaign_id' => $recipient->campaign_id
        ]);

        /**
         * =====================================================
         * SAVE LAST INTERACTION
         * =====================================================
         */
        $recipient->update([
            'last_interaction' => now()
        ]);

        /**
         * =====================================================
         * PROCESS SURVEY RESPONSE
         * =====================================================
         */
        try {
            $this->engine->processResponse(
                $recipient->id,
                $recipient->campaign_id,
                $text,
                'email'
            );

        } catch (\Throwable $e) {

            Log::error("EMAIL ENGINE ERROR", [
                'message' => $e->getMessage()
            ]);
        }

        return response()->json(['status' => 'ok']);
    }
}