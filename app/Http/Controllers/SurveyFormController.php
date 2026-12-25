<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class SurveyFormController extends Controller
{
   public function show($enterpriseName, $recipientId)
{
    /**
     * =====================================================
     * ?? ENTERPRISE LOOKUP (ROBUST MATCH)
     * =====================================================
     */
  $enterprise = DB::table('enterprises')
    ->where('slug', strtolower(trim($enterpriseName)))
    ->first();

if (!$enterprise) {
    logger()->error("? Invalid enterprise link", [
        'enterprise_slug' => $enterpriseName
    ]);

    abort(404, 'Invalid enterprise link');
}

    /**
     * =====================================================
     * ?? GET RECIPIENT
     * =====================================================
     */
    $recipient = DB::table('recipients')
        ->where('id', $recipientId)
        ->first();

    if (!$recipient) {
        logger()->error("? Recipient not found", [
            'recipient_id' => $recipientId
        ]);

        abort(404, 'Recipient not found');
    }

    /**
     * =====================================================
     * ?? VALIDATE CAMPAIGN
     * =====================================================
     */
    $campaign = DB::table('survey_campaigns')
        ->where('id', $recipient->campaign_id)
        ->where('enterprise_id', $enterprise->id)
        ->first();

    if (!$campaign) {
        logger()->error("? Campaign not found or mismatch", [
            'campaign_id' => $recipient->campaign_id,
            'enterprise_id' => $enterprise->id
        ]);

        abort(404, 'Invalid campaign');
    }

    /**
     * =====================================================
     * ?? QUESTIONS
     * =====================================================
     */
    $questions = DB::table('questions')
        ->join('survey_campaigns', 'questions.survey_template_id', '=', 'survey_campaigns.survey_template_id')
        ->where('survey_campaigns.id', $campaign->id)
        ->orderBy('questions.question_order')
        ->select('questions.*')
        ->get();

    if ($questions->isEmpty()) {
        logger()->error("? No questions found", [
            'campaign_id' => $campaign->id
        ]);

        abort(404, 'No questions found');
    }

    /**
     * =====================================================
     * ?? SUCCESS DEBUG LOG
     * =====================================================
     */
    logger()->info("? Survey loaded successfully", [
        'enterprise' => $enterprise->name,
        'recipient_id' => $recipientId,
        'campaign_id' => $campaign->id
    ]);

    return view('survey.form', compact(
        'enterprise',
        'recipient',
        'campaign',
        'questions',
        'enterpriseName'
    ));
}
    public function submit(Request $request, $recipientId)
{
    /**
     * =====================================================
     * ?? GET RECIPIENT (SOURCE OF TRUTH)
     * =====================================================
     */
    $recipient = DB::table('recipients')
        ->where('id', $recipientId)
        ->first();

    if (!$recipient) {
        abort(404, 'Recipient not found');
    }

    $campaignId = $recipient->campaign_id;

    /**
     * =====================================================
     * ?? EXTRACT ANSWERS (q_ID FORMAT)
     * =====================================================
     */
    $inputs = $request->all();
    $answers = [];

    foreach ($inputs as $key => $value) {
        if (str_starts_with($key, 'q_')) {
            $questionId = str_replace('q_', '', $key);
            $answers[$questionId] = $value;
        }
    }

    /**
     * =====================================================
     * ?? SAVE RESPONSES
     * =====================================================
     */
    foreach ($answers as $questionId => $value) {

        DB::table('survey_responses')->insert([
            'recipient_id'  => $recipientId,
            'campaign_id'   => $campaignId,   // ? FIXED
            'question_id'   => $questionId,
            'response_value'=> $value,
            'channel_used'  => 'email',
            'created_at'    => now(),
            'updated_at'    => now()
        ]);
    }

    /**
     * =====================================================
     * ?? MARK RECIPIENT COMPLETED
     * =====================================================
     */
    DB::table('recipients')
        ->where('id', $recipientId)
        ->update([
            'status' => 'completed',
            'updated_at' => now()
        ]);

    /**
     * =====================================================
     * ?? UPDATE CAMPAIGN STATS (SAFE)
     * =====================================================
     */
    if ($campaignId) {

        DB::table('survey_campaigns')
            ->where('id', $campaignId)
            ->increment('completed_count');
    }

    return redirect('/survey/thank-you');
}
}