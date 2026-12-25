<?php

namespace App\Services;

use App\Models\SurveyCampaign;
use App\Models\CampaignAiAnalysis;
use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Log;

class AIAnalysisEngine
{
    public function analyzeCampaign($campaignId)
    {
        try {

            $campaign = SurveyCampaign::with([
                'questions.responses'
            ])->find($campaignId);

            if (!$campaign) {
                return $this->emptyAnalysis();
            }

            /**
             * ======================================
             * BUILD CONTEXT
             * ======================================
             */
            $questionsContext = [];
            $responses = [];

            foreach ($campaign->questions as $q) {

                $questionsContext[] = [
                    'id' => $q->id,
                    'question' => $q->question_text,
                    'type' => $q->question_type,
                ];

                foreach ($q->responses as $r) {
                    $responses[] = [
                        'question_id' => $q->id,
                        'question' => $q->question_text,
                        'type' => $q->question_type,
                        'value' => trim($r->response_value ?? ''),
                    ];
                }
            }

            if (empty($responses)) {
                return $this->emptyAnalysis();
            }

            /**
             * ======================================
             * RESPONSE HASH (CACHE STABILITY)
             * ======================================
             */
            $responseHash = md5(json_encode($responses));

            $cached = CampaignAiAnalysis::where('campaign_id', $campaignId)
                ->where('response_hash', $responseHash)
                ->first();

            if ($cached) {
                return json_decode($cached->analysis_json, true);
            }

            /**
             * ======================================
             * TELECOM / INDUSTRY CONTEXT BOOST
             * ======================================
             */
            $campaignText = strtolower($campaign->name . json_encode($campaign->questions));

            $industryHint = [];

            if (
                str_contains($campaignText, 'telecom') ||
                str_contains($campaignText, 'network') ||
                str_contains($campaignText, 'mobile') ||
                str_contains($campaignText, 'sms')
            ) {
                $industryHint = [
                    'MTN Zambia',
                    'Airtel Zambia',
                    'Zamtel'
                ];
            }

            /**
             * ======================================
             * GROUPING (TOKEN OPTIMIZATION)
             * ======================================
             */
            $groupedResponses = collect($responses)
                ->groupBy(fn($r) => $r['question'] . '|' . $r['value'])
                ->map(function ($items) {
                    $first = $items->first();

                    return [
                        'question' => $first['question'],
                        'type' => $first['type'],
                        'value' => $first['value'],
                        'count' => $items->count(),
                    ];
                })
                ->values()
                ->toArray();

            /**
             * ======================================
             * GPT CALL
             * ======================================
             */
            $result = OpenAI::chat()->create([
                'model' => 'gpt-4o-mini',
                'temperature' => 0.2,

                'messages' => [

                    [
                        'role' => 'system',
                        'content' => "

You are a senior business intelligence AI.

RULES:
- NEVER list raw responses
- ALWAYS summarize insights
- Be consistent (no randomness)
- Detect competitors even if not mentioned
- Infer industry competitors when missing

COMPETITOR RULE (CRITICAL):
- Use campaign competitors if provided
- Detect competitors from responses
- If none exist, infer from industry context
- For telecom: ALWAYS consider MTN, Airtel, Zamtel
- NEVER return empty competitors array

OUTPUT MUST BE VALID JSON ONLY

FORMAT:
{
  \"swot\": {
    \"strengths\": [{\"point\":\"\",\"explanation\":\"\"}],
    \"weaknesses\": [{\"point\":\"\",\"explanation\":\"\"}],
    \"opportunities\": [{\"point\":\"\",\"explanation\":\"\"}],
    \"threats\": [{\"point\":\"\",\"explanation\":\"\"}]
  },
  \"sentiment\": {
    \"positive_percent\": 0,
    \"negative_percent\": 0,
    \"neutral_percent\": 0,
    \"trend\": \"positive|negative|neutral\",
    \"insight\": \"\"
  },
  \"competitors\": [
    {
      \"name\": \"\",
      \"insight\": \"\"
    }
  ],
  \"recommendations\": [
    {
      \"priority\": \"HIGH|MEDIUM|LOW\",
      \"title\": \"\",
      \"action\": \"\",
      \"reason\": \"\"
    }
  ],
  \"summary\": \"\"
}
"
                    ],

                    [
                        'role' => 'user',
                        'content' => json_encode([
                            'campaign' => [
                                'id' => $campaign->id,
                                'name' => $campaign->name,
                                'status' => $campaign->status,
                                'total_recipients' => $campaign->total_recipients,
                                'completed' => $campaign->completed_count,

                                // IMPORTANT
                                'competitors' => $campaign->competitors ?? [],
                                'industry_hint' => $industryHint
                            ],
                            'questions' => $questionsContext,
                            'responses' => $groupedResponses
                        ])
                    ]
                ]
            ]);

            /**
             * ======================================
             * PARSE RESPONSE SAFELY
             * ======================================
             */
            $content = $result->choices[0]->message->content ?? '{}';
            $content = preg_replace('/```json|```/', '', trim($content));
            $json = json_decode($content, true);

            if (!$json) {
                Log::error("Invalid GPT JSON", ['raw' => $content]);
                return $this->emptyAnalysis();
            }

            /**
             * ======================================
             * NORMALIZE OUTPUT
             * ======================================
             */
            $analysis = [
                'swot' => $json['swot'] ?? [],
                'sentiment' => $json['sentiment'] ?? [],
                'competitors' => $json['competitors'] ?? [],
                'recommendations' => $json['recommendations'] ?? [],
                'summary' => $json['summary'] ?? ''
            ];

            /**
             * ======================================
             * FORCE COMPETITOR SAFETY NET
             * ======================================
             */
            if (empty($analysis['competitors'])) {
                $analysis['competitors'] = [
                    [
                        'name' => 'No direct competitor detected',
                        'insight' => 'Analysis based on general customer perception without explicit competitor references.'
                    ]
                ];
            }

            /**
             * ======================================
             * CACHE
             * ======================================
             */
            CampaignAiAnalysis::create([
                'campaign_id' => $campaignId,
                'response_hash' => $responseHash,
                'analysis_json' => json_encode($analysis),
                'tokens_used' => $result->usage->totalTokens ?? 0,
            ]);

            return $analysis;

        } catch (\Throwable $e) {

            Log::error("AI Analysis Failed", [
                'error' => $e->getMessage()
            ]);

            $fallback = CampaignAiAnalysis::where('campaign_id', $campaignId)
                ->latest()
                ->first();

            if ($fallback) {
                return json_decode($fallback->analysis_json, true);
            }

            return $this->emptyAnalysis();
        }
    }

    private function emptyAnalysis()
    {
        return [
            'swot' => [
                'strengths' => [],
                'weaknesses' => [],
                'opportunities' => [],
                'threats' => [],
            ],
            'sentiment' => [
                'positive_percent' => 0,
                'negative_percent' => 0,
                'neutral_percent' => 0,
                'trend' => 'neutral',
                'insight' => '',
            ],
            'competitors' => [],
            'recommendations' => [],
            'summary' => 'No responses available yet.',
        ];
    }
}