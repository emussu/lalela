<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipient;
use Illuminate\Support\Facades\Log;
use App\Services\SurveyEngineService;

class SurveyResponseController extends Controller
{
    private $engine;

    public function __construct(SurveyEngineService $engine)
    {
        $this->engine = $engine;
    }

    public function handle(Request $request)
    {
        $rid = $request->query('rid');
        $qid = $request->query('qid');
        $value = $request->query('value');

        Log::info("📩 Survey Email Response", [
            'rid' => $rid,
            'qid' => $qid,
            'value' => $value
        ]);

        if (!$rid || !$qid || !$value) {
            return response("Invalid response link", 400);
        }

        $recipient = Recipient::find($rid);

        if (!$recipient) {
            return response("Recipient not found", 404);
        }

        /**
         * =====================================================
         * SAVE RESPONSE (ENGINE HANDLES STORAGE)
         * =====================================================
         */
        try {
            $this->engine->processResponse(
                $rid,
                $recipient->campaign_id,
                $value,
                'email'
            );

        } catch (\Throwable $e) {

            Log::error("Survey response error", [
                'message' => $e->getMessage()
            ]);

            return response("Error processing response", 500);
        }

        return view('survey.thank-you');
    }
}