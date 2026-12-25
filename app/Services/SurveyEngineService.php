<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Recipient;
use App\Services\MessageDispatcherService;
use Illuminate\Support\Str;

class SurveyEngineService
{
    protected $dispatcher;

    public function __construct(MessageDispatcherService $dispatcher)
{
    $this->dispatcher = $dispatcher;
}

    /**
     * ======================================================
     * START SURVEY (FIRST QUESTION)
     * ======================================================
     */

public function queueFirstQuestion($campaignId, $recipientId, $channel = null)
{
    $campaign = DB::table('survey_campaigns')
        ->where('id', $campaignId)
        ->first();

    if (!$campaign) {
        logger()->error("Campaign not found", compact('campaignId'));
        return false;
    }

    $recipient = DB::table('recipients')
        ->where('id', $recipientId)
        ->first();

    if (!$recipient) {
        logger()->error("Recipient not found", compact('recipientId'));
        return false;
    }

    $alreadyQueued = DB::table('message_queue')
        ->where('campaign_id', $campaignId)
        ->where('recipient_id', $recipientId)
        ->exists();

    if ($alreadyQueued) {
        logger()->warning("Already queued", compact('recipientId'));
        return false;
    }

    $template = DB::table('survey_templates')
        ->where('id', $campaign->survey_template_id)
        ->first();

    $introMessage = $template->intro_message ?? '';

    // CLEAN INTRO
    $introMessage = str_replace(["\r", "\n", "\t"], " ", $introMessage);
    $introMessage = preg_replace('/\s+/', ' ', trim($introMessage));

    $questions = DB::table('questions')
        ->join(
            'survey_campaigns',
            'questions.survey_template_id',
            '=',
            'survey_campaigns.survey_template_id'
        )
        ->where('survey_campaigns.id', $campaignId)
        ->orderBy('questions.question_order')
        ->select('questions.*')
        ->get();

    if ($questions->isEmpty()) {
        logger()->error("No questions found", compact('campaignId'));
        return false;
    }

    $firstQuestion = $questions->first();

    $channel = in_array($channel, ['email', 'sms', 'whatsapp'])
        ? $channel
        : 'whatsapp';

    /**
     * =====================================================
     * EMAIL FLOW (UNCHANGED)
     * =====================================================
     */
    if ($channel === 'email') {
        $enterprise = DB::table('enterprises')
            ->where('id', $campaign->enterprise_id)
            ->first();

        if (!$enterprise) {
            return false;
        }

        $slug = strtolower(trim($enterprise->slug ?? Str::slug($enterprise->name)));
        $url = url("/survey/{$slug}/{$recipientId}");

        $html = "
            <div style='font-family:Arial;max-width:600px;margin:auto;'>
                <h2>{$campaign->email_title}</h2>
                <p>{$introMessage}</p>
                <p>{$campaign->email_description}</p>
                <a href='{$url}' style='padding:10px;background:#2563eb;color:#fff;text-decoration:none;border-radius:5px;'>
                    Start Survey
                </a>
            </div>
        ";

        DB::table('message_queue')->insert([
            'campaign_id' => $campaignId,
            'recipient_id' => $recipientId,
            'enterprise_id' => $campaign->enterprise_id,
            'channel' => 'email',
            'message_content' => $html,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('recipients')
            ->where('id', $recipientId)
            ->update([
                'status' => 'in_progress',
                'current_question' => $firstQuestion->question_order,
                'intro_sent' => 1,
                'last_sent_at' => now()
            ]);

        return true;
    }

    /**
     * =====================================================
     * SMS FLOW (SIMPLIFIED + SAFE)
     * =====================================================
     */
    if ($channel === 'sms') {

        $questionText = trim($firstQuestion->question_text);

        $options = $this->normalizeOptions($firstQuestion->predefined_options);

        $formattedOptions = [];

        foreach ($options as $i => $opt) {
            $formattedOptions[] = ($i + 1) . ". " . trim($opt);
        }

        $smsMessage = $introMessage . " " . $questionText;

        if (!empty($formattedOptions)) {
            $smsMessage .= " - " . implode(" - ", $formattedOptions);
        }

        $smsMessage = str_replace(["\r", "\n", "\t"], " ", $smsMessage);
        $smsMessage = preg_replace('/\s+/', ' ', trim($smsMessage));

        DB::table('message_queue')->insert([
            'campaign_id' => $campaignId,
            'recipient_id' => $recipientId,
            'enterprise_id' => $campaign->enterprise_id,
            'channel' => 'sms',
            'message_content' => $smsMessage,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('recipients')
            ->where('id', $recipientId)
            ->update([
                'status' => 'in_progress',
                'current_question' => $firstQuestion->question_order,
                'intro_sent' => 1,
                'last_sent_at' => now()
            ]);

        return true;
    }

    /**
     * =====================================================
     * WHATSAPP TEMPLATE FLOW (FIXED)
     * =====================================================
     */

    $options = $this->normalizeOptions($firstQuestion->predefined_options);

    $formattedOptions = [];

    foreach ($options as $i => $opt) {
        $formattedOptions[] = ($i + 1) . ". " . trim($opt);
    }

    $questionBlock = trim($firstQuestion->question_text);

    if (!empty($formattedOptions)) {
        $questionBlock .= " - " . implode(" - ", $formattedOptions);
    }

    // CRITICAL CLEANUP (NO NEW LINES ALLOWED)
    $questionBlock = str_replace(["\r", "\n", "\t"], " ", $questionBlock);
    $questionBlock = preg_replace('/\s+/', ' ', trim($questionBlock));

    $introClean = str_replace(["\r", "\n", "\t"], " ", $introMessage);
    $introClean = preg_replace('/\s+/', ' ', trim($introClean));

    $payload = [
        "type" => "template",
        "template" => [
            "name" => "survey_question",
            "language" => [
                "code" => "en"
            ],
            "components" => [
                [
                    "type" => "body",
                    "parameters" => [
                        [
                            "type" => "text",
                            "text" => $introClean
                        ],
                        [
                            "type" => "text",
                            "text" => $questionBlock
                        ]
                    ]
                ]
            ]
        ]
    ];

    DB::table('message_queue')->insert([
        'campaign_id' => $campaignId,
        'recipient_id' => $recipientId,
        'enterprise_id' => $campaign->enterprise_id,
        'channel' => 'whatsapp',
        'message_content' => json_encode($payload),
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    DB::table('recipients')
        ->where('id', $recipientId)
        ->update([
            'status' => 'in_progress',
            'current_question' => $firstQuestion->question_order,
            'intro_sent' => 1,
            'last_sent_at' => now()
        ]);

    logger()->info("WHATSAPP QUEUED", compact('recipientId'));

    return true;
}
    /**
     * ======================================================
     * PROCESS RESPONSE
     * ======================================================
     */
public function processResponse($recipientId, $campaignId, $response, $channel)
{
    $recipient = $this->getRecipient($recipientId);

    if (!$recipient) {
        logger()->error("Recipient not found", compact('recipientId'));
        return false;
    }

    $cleanResponse = strtolower(trim($response));

    /**
     * =====================================================
     * START TRIGGERS
     * =====================================================
     */
    $startTriggers = ['hi', 'hello', 'hey', 'start', 'survey', 'ok'];

    $isStart = in_array($cleanResponse, $startTriggers);

    /**
     * =====================================================
     * START SURVEY
     * =====================================================
     */
    if ($isStart && empty($recipient->current_question)) {

        logger()->info("START DETECTED ? BEGIN SURVEY", [
            'recipient_id' => $recipientId
        ]);

        return $this->sendFirstQuestionWithIntroFlow($campaignId, $recipientId);
    }

    /**
     * =====================================================
     * RESEND IF ALREADY ACTIVE
     * =====================================================
     */
    if ($isStart && !empty($recipient->current_question)) {

        $questions = collect($this->getQuestions($campaignId))
            ->sortBy('question_order')
            ->values();

        $currentIndex = $questions->search(fn($q) =>
            $q->id == $recipient->current_question
        );

        $currentQuestion = $questions[$currentIndex] ?? $questions[0];

        return $this->resend($recipient, $currentQuestion, $campaignId);
    }

    /**
     * =====================================================
     * LOAD QUESTIONS
     * =====================================================
     */
    $questions = collect($this->getQuestions($campaignId))
        ->sortBy('question_order')
        ->values();

    if ($questions->isEmpty()) {
        return false;
    }

    $currentIndex = $questions->search(function ($q) use ($recipient) {
        return $q->id == $recipient->current_question;
    });

    if ($currentIndex === false) {
        $currentIndex = 0;
    }

    $currentQuestion = $questions[$currentIndex];

    logger()->info("Processing response", [
        'question_id' => $currentQuestion->id,
        'raw_response' => $response
    ]);

    /**
     * =====================================================
     * VALIDATION (STRICT OPTION CHECK)
     * =====================================================
     */
    $validated = $this->validateResponse($response, $currentQuestion);

    if ($validated === false) {

        return $this->resend($recipient, $currentQuestion, $campaignId);
    }

    /**
     * =====================================================
     * FIX: MAP NUMBER ? ACTUAL OPTION TEXT
     * =====================================================
     */
    $options = $this->normalizeOptions($currentQuestion->predefined_options);

    $raw = trim($response);

    if (is_numeric($raw) && !empty($options)) {

        $index = ((int) $raw) - 1;

        if (isset($options[$index])) {
            $validated = $options[$index]; // ?? IMPORTANT FIX
        }
    }

    /**
     * =====================================================
     * SAVE RESPONSE
     * =====================================================
     */
    $this->saveResponse(
        $recipientId,
        $campaignId,
        $currentQuestion->id,
        $validated,
        $channel
    );

    /**
     * =====================================================
     * NEXT QUESTION
     * =====================================================
     */
    $nextQuestion = $questions->get($currentIndex + 1);

    if ($nextQuestion) {

        $this->updateRecipientState(
            $recipientId,
            $nextQuestion->id,
            $channel
        );

        return $this->sendNext(
            $recipient,
            $campaignId,
            $nextQuestion
        );
    }

    return $this->completeSurvey($recipientId, $campaignId);
}
private function sendFirstQuestionWithIntroFlow($campaignId, $recipientId)
{
    $recipient = $this->getRecipient($recipientId);

    if (!$recipient) {
        logger()->error("Recipient not found", compact('recipientId'));
        return false;
    }

    $campaign = DB::table('survey_campaigns')
        ->where('id', $campaignId)
        ->first();

    if (!$campaign) {
        logger()->error("Campaign not found", compact('campaignId'));
        return false;
    }

    /**
     * GET FIRST QUESTION
     */
    $firstQuestion = DB::table('questions')
        ->join('survey_campaigns', 'questions.survey_template_id', '=', 'survey_campaigns.survey_template_id')
        ->where('survey_campaigns.id', $campaignId)
        ->orderBy('questions.question_order')
        ->select('questions.*')
        ->first();

    if (!$firstQuestion) {
        return false;
    }

    /**
     * UPDATE STATE
     */
    DB::table('recipients')
        ->where('id', $recipientId)
        ->update([
            'status' => 'in_progress',
            'current_question' => $firstQuestion->id,
            'intro_sent' => 1,
            'last_sent_at' => now(),
            'updated_at' => now()
        ]);

    /**
     * CLEAN INTRO (SAFE)
     */
    $template = DB::table('survey_templates')
        ->where('id', $campaign->survey_template_id)
        ->first();

    $intro = $template->intro_message ?? '';
    $intro = preg_replace('/\s+/', ' ', trim($intro));

    /**
     * BUILD QUESTION PART (NO NEWLINES IN TEMPLATE PARAM!)
     */
    $questionText = preg_replace('/\s+/', ' ', trim($firstQuestion->question_text));

    $options = $this->normalizeOptions($firstQuestion->predefined_options);

    $optionsText = '';

    if (!empty($options)) {
        $formatted = [];

        foreach ($options as $i => $opt) {
            $formatted[] = ($i + 1) . ". " . preg_replace('/\s+/', ' ', trim($opt));
        }

        $optionsText = implode(" - ", $formatted); // ?? NO NEWLINES
    }

    /**
     * FINAL PARAM 2 = QUESTION + OPTIONS
     */
    $questionPayload = $questionText;

    if (!empty($optionsText)) {
        $questionPayload .= " - " . $optionsText;
    }

    /**
     * WHATSAPP TEMPLATE PAYLOAD
     */
    $payload = [
        "type" => "template",
        "template" => [
            "name" => "survey_question",
            "language" => [
                "code" => "en"
            ],
            "components" => [
                [
                    "type" => "body",
                    "parameters" => [
                        [
                            "type" => "text",
                            "text" => $intro
                        ],
                        [
                            "type" => "text",
                            "text" => $questionPayload
                        ]
                    ]
                ]
            ]
        ]
    ];

    return $this->dispatcher->sendMessage([
        'campaign_id' => $campaignId,
        'recipient_id' => $recipientId,
        'enterprise_id' => $recipient->enterprise_id,
        'channel' => 'whatsapp',
        'message_content' => $payload,
        'phone_number' => $recipient->phone_number,
        'email' => $recipient->email
    ]);
}
private function sendNext($recipient, $campaignId, $question)
{
    $channel = $this->getValidChannel($recipient->channel_sequence);

    logger()->info("📤 Sending NEXT question", [
        'recipient_id' => $recipient->id,
        'channel' => $channel,
        'question_id' => $question->id
    ]);

    $msg = $this->buildQuestionMessage(
        $question,
        $recipient->id,
        $channel // 🔥 VERY IMPORTANT
    );

    return $this->dispatcher->sendMessage([
        'campaign_id' => $campaignId,
        'recipient_id' => $recipient->id,
        'enterprise_id' => $recipient->enterprise_id,
        'channel' => $channel,
        'message_content' => $msg,
        'phone_number' => $recipient->phone_number,
        'email' => $recipient->email
    ]);
}
private function updateRecipientState($recipientId, $questionId, $channel)
{
    DB::table('recipients')
        ->where('id', $recipientId)
        ->update([
            'current_question' => $questionId,
            'current_channel' => (string) $channel,
            'updated_at' => now()
        ]);
}
private function resend($recipient, $question, $campaignId)
{
    $channel = $this->getValidChannel($recipient->channel_sequence);

    logger()->warning("🔁 Resending question", [
        'recipient_id' => $recipient->id,
        'channel' => $channel
    ]);

    $msg = $this->buildQuestionMessage(
        $question,
        $recipient->id,
        $channel
    );

    $this->dispatcher->sendMessage([
        'campaign_id' => $campaignId,
        'recipient_id' => $recipient->id,
        'enterprise_id' => $recipient->enterprise_id,
        'channel' => $channel,
        'message_content' => $msg,
        'phone_number' => $recipient->phone_number,
        'email' => $recipient->email
    ]);

    return true;
}

    /**
     * ======================================================
     * GET RECIPIENT
     * ======================================================
     */
    private function getRecipient($recipientId)
    {
        return DB::table('recipients')->where('id', $recipientId)->first();
    }

    /**
     * ======================================================
     * GET QUESTIONS
     * ======================================================
     */
private function getQuestions($campaignId)
{
    return collect(
        DB::table('questions')
            ->join('survey_campaigns', 'questions.survey_template_id', '=', 'survey_campaigns.survey_template_id')
            ->where('survey_campaigns.id', $campaignId)
            ->orderBy('questions.question_order')
            ->select('questions.*')
            ->get()
    );
}
    /**
     * ======================================================
     * SAVE RESPONSE
     * ======================================================
     */
private function saveResponse($recipientId, $campaignId, $questionId, $response, $channel)
{
    try {
        logger()->info("💾 Saving survey response", [
            'recipient_id' => $recipientId,
            'campaign_id' => $campaignId,
            'question_id' => $questionId,
            'response_value' => $response,
            'channel' => $channel
        ]);

        $id = DB::table('survey_responses')->insertGetId([
            'recipient_id' => $recipientId,
            'campaign_id' => $campaignId,
            'question_id' => $questionId,
            'response_value' => $response,
            'channel_used' => $channel,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        logger()->info("✅ Response saved successfully", [
            'insert_id' => $id,
            'recipient_id' => $recipientId,
            'question_id' => $questionId
        ]);

        return $id;

    } catch (\Exception $e) {

        logger()->error("❌ Failed to save survey response", [
            'recipient_id' => $recipientId,
            'campaign_id' => $campaignId,
            'question_id' => $questionId,
            'response_value' => $response,
            'error' => $e->getMessage()
        ]);

        return false;
    }
}
    /**
     * ======================================================
     * BUILD QUESTION MESSAGE
     * ======================================================
     */
private function buildQuestionMessage(
    $question,
    $recipientId = null,
    $channel = 'whatsapp',
    $introMessage = null
)
{
    /**
     * =====================================================
     * CLEAN QUESTION
     * =====================================================
     */
    $text = preg_replace('/\s+/', ' ', trim($question->question_text));

    /**
     * =====================================================
     * CLEAN INTRO
     * =====================================================
     */
    if (!empty($introMessage)) {
        $introMessage = preg_replace('/\s+/', ' ', trim($introMessage));
    }

    /**
     * =====================================================
     * OPTIONS
     * =====================================================
     */
    $options = $this->normalizeOptions($question->predefined_options);

    $isSelectable = in_array($question->question_type, [
        'rating',
        'percentage',
        'sentiment',
        'boolean'
    ]);

    logger()->info("BUILD MESSAGE", [
        'channel' => $channel,
        'question_id' => $question->id,
        'intro_present' => !empty($introMessage)
    ]);

    /**
     * =====================================================
     * EMAIL FORMAT
     * =====================================================
     */
    if ($channel === 'email') {

        $url = url("/survey/form/{$recipientId}");

        return "
            <div style='font-family:Arial;max-width:600px;margin:auto;'>

                <h2>Survey Invitation</h2>

                <p>Please complete the survey by clicking below:</p>

                <a href='{$url}'
                   style='padding:12px 18px;
                          background:#4e008a;
                          color:#fff;
                          text-decoration:none;
                          border-radius:5px;
                          display:inline-block;'>
                    Start Survey
                </a>

            </div>
        ";
    }

    /**
     * =====================================================
     * SMS FORMAT (SAFE + CLEAN)
     * =====================================================
     */
    if ($channel === 'sms') {

        $sms = '';

        if (!empty($introMessage)) {
            $sms .= $introMessage . "\n\n";
        }

        $sms .= $text;

        if (!empty($options)) {

            $sms .= "\n\n";

            foreach ($options as $i => $opt) {

                $opt = preg_replace('/\s+/', ' ', trim($opt));

                $sms .= ($i + 1) . ". " . $opt . "\n";
            }
        }

        $sms = preg_replace('/\n{3,}/', "\n\n", $sms);
        $sms = trim($sms);

        return $sms;
    }

    /**
     * =====================================================
     * WHATSAPP INTERACTIVE LIST
     * =====================================================
     */
    if ($isSelectable && !empty($options)) {

        $rows = [];

        foreach ($options as $i => $value) {

            $value = trim($value);

            if ($value === '') continue;

            $rows[] = [
                'id' => (string) ($i + 1), // ?? IMPORTANT: numeric mapping
                'title' => mb_substr($value, 0, 24)
            ];
        }

        if (empty($rows)) {
            return $this->fallbackText($text, $options);
        }

        $bodyText = $text;

        if (!empty($introMessage)) {
            $bodyText = $introMessage . " " . $text; // ?? NO NEWLINES (template safe)
        }

        return [
            'type' => 'interactive',
            'interactive' => [
                'type' => 'list',
                'body' => [
                    'text' => trim($bodyText)
                ],
                'action' => [
                    'button' => 'Select',
                    'sections' => [
                        [
                            'title' => 'Options',
                            'rows' => $rows
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * =====================================================
     * FALLBACK TEXT
     * =====================================================
     */
    $finalText = $text;

    if (!empty($introMessage)) {
        $finalText = $introMessage . " " . $text;
    }

    return $this->fallbackText(trim($finalText), $options);
}
private function fallbackText($text, $options)
{
    /**
     * =====================================================
     * CLEAN QUESTION TEXT
     * =====================================================
     */
    $text = str_replace(
        ["\r\n", "\r"],
        "\n",
        (string) $text
    );

    $text = preg_replace('/[ \t]+/', ' ', $text);
    $text = preg_replace('/\n{3,}/', "\n\n", $text);

    $msg = trim($text);

    /**
     * =====================================================
     * OPTIONS
     * =====================================================
     */
    if (is_array($options) && count($options)) {

        $clean = array_values(array_unique(array_filter(array_map(
            function ($v) {

                $v = str_replace(
                    ["\r\n", "\r", "\n"],
                    " ",
                    (string) $v
                );

                $v = preg_replace('/\s+/', ' ', $v);

                return trim($v);

            },
            $options
        ))));

        if (!empty($clean)) {

            $msg .= "\n\n";

            $formatted = [];

            foreach ($clean as $index => $option) {

                $formatted[] =
                    ($index + 1) . ". " . $option;
            }

            $msg .= implode("\n", $formatted);

            $msg .= "\n\nReply with your answer.";
        }

    } else {

        $msg .= "\n\nType your response.";
    }

    /**
     * =====================================================
     * FINAL CLEANUP
     * =====================================================
     */
    $msg = preg_replace('/\n{3,}/', "\n\n", $msg);

    return trim($msg);
}
    /**
     * ======================================================
     * VALIDATE RESPONSE
     * ======================================================
     */
private function validateResponse($response, $question)
{
    /**
     * =====================================================
     * NORMALIZE INPUT
     * =====================================================
     */
    if (is_array($response)) {
        $response = json_encode($response);
    }

    $originalResponse = (string) $response;

    $response = strtolower(trim($originalResponse));

    /**
     * Remove emojis / symbols noise
     * Keep letters, numbers and spaces only
     */
    $response = preg_replace('/[^\p{L}\p{N}\s]/u', '', $response);

    /**
     * Collapse spaces
     */
    $response = preg_replace('/\s+/', ' ', $response);

    $response = trim($response);

    logger()->info("?? VALIDATION START", [
        'original_response' => $originalResponse,
        'normalized'        => $response,
        'question_type'     => $question->question_type
    ]);

    /**
     * =====================================================
     * IGNORE TRUE SYSTEM NOISE
     * =====================================================
     */
    $noise = [
        'hi',
        'hello',
        'hey',
        'start',
        'ok',
        'survey'
    ];

    if (in_array($response, $noise)) {

        logger()->warning("?? Noise response ignored", [
            'response' => $response
        ]);

        return false;
    }

    /**
     * =====================================================
     * FREE TEXT
     * =====================================================
     */
    if ($question->question_type === 'free_text') {

        return $response !== ''
            ? trim($originalResponse)
            : false;
    }

    /**
     * =====================================================
     * LOAD OPTIONS
     * =====================================================
     */
    $options = $this->normalizeOptions(
        $question->predefined_options
    );

    /**
     * If no options exist,
     * fallback to accepting any text
     */
    if (!is_array($options) || empty($options)) {

        logger()->warning("?? No predefined options found");

        return $response !== ''
            ? trim($originalResponse)
            : false;
    }

    /**
     * =====================================================
     * NORMALIZE OPTIONS
     * =====================================================
     */
    $normalizedOptions = [];

    foreach ($options as $option) {

        $clean = strtolower(trim((string) $option));

        $clean = preg_replace(
            '/[^\p{L}\p{N}\s]/u',
            '',
            $clean
        );

        $clean = preg_replace('/\s+/', ' ', $clean);

        $clean = trim($clean);

        if ($clean !== '') {

            $normalizedOptions[] = [
                'original'   => trim((string) $option),
                'normalized' => $clean
            ];
        }
    }

    logger()->info("?? OPTIONS LOADED", [
        'options' => $normalizedOptions
    ]);

    /**
     * =====================================================
     * NUMERIC MATCH
     * =====================================================
     * Allows:
     * 1 ? Excellent
     * 2 ? Good
     * 3 ? Average
     */
    if (is_numeric($response)) {

        $index = ((int) $response) - 1;

        if (isset($normalizedOptions[$index])) {

            logger()->info("? Numeric option matched", [
                'response' => $response,
                'matched'  => $normalizedOptions[$index]['original']
            ]);

            return $normalizedOptions[$index]['original'];
        }
    }

    /**
     * =====================================================
     * STRICT MATCH
     * =====================================================
     */
    foreach ($normalizedOptions as $option) {

        if ($response === $option['normalized']) {

            logger()->info("? Strict match success", [
                'response' => $response,
                'matched'  => $option['original']
            ]);

            return $option['original'];
        }
    }

    /**
     * =====================================================
     * FLEX MATCH
     * =====================================================
     */
    foreach ($normalizedOptions as $option) {

        if (
            $this->normalizeText($response)
            ===
            $this->normalizeText($option['normalized'])
        ) {

            logger()->info("? Flex match success", [
                'response' => $response,
                'matched'  => $option['original']
            ]);

            return $option['original'];
        }
    }

    /**
     * =====================================================
     * PARTIAL MATCH
     * =====================================================
     * Example:
     * "very good service"
     * matches "good"
     */
    foreach ($normalizedOptions as $option) {

        if (
            str_contains($response, $option['normalized'])
            ||
            str_contains($option['normalized'], $response)
        ) {

            logger()->info("? Partial match success", [
                'response' => $response,
                'matched'  => $option['original']
            ]);

            return $option['original'];
        }
    }

    /**
     * =====================================================
     * FAILED VALIDATION
     * =====================================================
     */
    logger()->warning("? Validation failed", [
        'response' => $response,
        'expected' => collect($normalizedOptions)
            ->pluck('original')
            ->values()
            ->toArray()
    ]);

    return false;
}
private function normalizeText($text)
{
    return preg_replace('/\s+/', '', strtolower(trim($text)));
}
private function normalizeOptions($options)
{
    if (is_string($options)) {
        $options = json_decode($options, true);
    }

    if (is_string($options)) {
        $options = json_decode($options, true);
    }

    if (!is_array($options)) {
        return [];
    }

    return array_values($options);
}
private function getValidChannel($channelSequence)
{
    if (empty($channelSequence)) {
        return 'whatsapp';
    }

    // First decode
    $channels = json_decode($channelSequence, true);

    // If still a string, decode again (handles: "[\"whatsapp\",\"email\"]")
    if (is_string($channels)) {
        $channels = json_decode($channels, true);
    }

    // If still invalid → fallback
    if (!is_array($channels)) {
        return 'whatsapp';
    }

    // Clean array
    $channels = array_values(array_filter($channels));

    // Final safety
    return $channels[0] ?? 'whatsapp';
}

    /**
     * ======================================================
     * COMPLETE SURVEY
     * ======================================================
     */
   private function completeSurvey($recipientId, $campaignId)
{
    DB::table('recipients')
        ->where('id', $recipientId)
        ->update([
            'status' => 'completed',
            'updated_at' => now()
        ]);

    DB::table('survey_campaigns')
        ->where('id', $campaignId)
        ->increment('completed_count');

    $recipient = $this->getRecipient($recipientId);

   $channel = $this->getValidChannel($recipient->channel_sequence);

    logger()->info("Sending completion message", compact('recipientId'));

    $this->dispatcher->sendMessage([
        'campaign_id' => $campaignId,
        'recipient_id' => $recipientId,
        'enterprise_id' => $recipient->enterprise_id,
        'channel' => $channel,
        'message_content' => "Thank you for completing the survey!",
        'phone_number' => $recipient->phone_number,
        'email' => $recipient->email
    ]);

    return true;
}
}