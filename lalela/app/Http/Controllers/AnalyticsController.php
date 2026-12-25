<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SurveyCampaign;
use App\Services\AIAnalysisEngine;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use OpenAI\Laravel\Facades\OpenAI;


class AnalyticsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        Log::info("?? Analytics Index Loaded", [
            'user_id' => $user->id,
            'group_id' => $user->group_id,
            'enterprise_id' => $user->enterprise_id,
        ]);

        $campaigns = DB::table('survey_campaigns')
            ->when($user->group_id != 1, function ($q) use ($user) {
                $q->where('enterprise_id', $user->enterprise_id);
            })
            ->select('id', 'name', 'created_at', 'total_recipients', 'completed_count')
            ->orderByDesc('created_at')
            ->get();

        Log::info("?? Campaigns Loaded", [
            'count' => $campaigns->count(),
        ]);

        return view('analytics.index', compact('campaigns'));
    }

    public function show($campaignId)
{
    $user = auth()->user();

    Log::info("?? Analytics Show Called", [
        'campaign_id' => $campaignId,
        'user_id' => $user->id,
        'group_id' => $user->group_id,
        'enterprise_id' => $user->enterprise_id,
    ]);

    /**
     * ======================================================
     * LOAD CAMPAIGN
     * ======================================================
     */
    $campaign = SurveyCampaign::with([
        'questions' => function ($q) {
            $q->orderBy('question_order');
        }
    ])
    ->where('id', $campaignId)
    ->when($user->group_id != 1, function ($q) use ($user) {
        $q->where('enterprise_id', $user->enterprise_id);
    })
    ->firstOrFail();

    Log::info("?? Campaign Loaded", [
        'campaign_id' => $campaign->id,
        'name' => $campaign->name,
    ]);

    /**
     * ======================================================
     * STATS
     * ======================================================
     */
    $totalRecipients = (int) $campaign->total_recipients;
    $completed = (int) $campaign->completed_count;

    $responseRate = $totalRecipients > 0
        ? round(($completed / $totalRecipients) * 100)
        : 0;

    Log::info("?? Stats Calculated", [
        'total_recipients' => $totalRecipients,
        'completed' => $completed,
        'response_rate' => $responseRate,
    ]);

    $stats = [
        'total_recipients' => $totalRecipients,
        'completed' => $completed,
        'response_rate' => $responseRate,
        'questions' => []
    ];

    /**
     * ======================================================
     * NORMALIZER (IMPORTANT FIX FOR MATCHING)
     * ======================================================
     */
    $normalize = function ($value) {
        return preg_replace('/\s+/', ' ', strtolower(trim((string)$value)));
    };

    /**
     * ======================================================
     * QUESTIONS LOOP
     * ======================================================
     */
    foreach ($campaign->questions as $q) {

        $questionId = (int) $q->id;

        Log::info("? Processing Question", [
            'question_id' => $questionId,
            'type' => $q->question_type,
        ]);

        /**
         * ?? FETCH ALL RESPONSES (WHATSAPP + EMAIL)
         */
        $responses = DB::table('survey_responses')
            ->where('campaign_id', $campaignId)
            ->where('question_id', $questionId)
            ->pluck('response_value')
            ->toArray();

        Log::info("?? Responses Fetched", [
            'question_id' => $questionId,
            'responses' => $responses,
        ]);

        /**
         * PARSE OPTIONS SAFELY
         */
        $options = $q->predefined_options;

        if (is_string($options)) {
            $options = json_decode($options, true);
        }

        if (!is_array($options)) {
            $options = [];
        }

        $item = [
            'question_text' => $q->question_text,
            'question_type' => $q->question_type,
            'responses' => [],
            'distribution' => [],
            'average' => 0,
        ];

        /**
         * ======================================================
         * FREE TEXT
         * ======================================================
         */
        if ($q->question_type === 'free_text') {
            $item['responses'] = $responses;
        }

        /**
         * ======================================================
         * RATING / SENTIMENT / CHOICE
         * ======================================================
         */
        else {

            /**
             * NORMALIZE BOTH SIDES (CRITICAL FIX)
             */
            $responses = array_map($normalize, $responses);
            $options = array_map($normalize, $options);

            /**
             * DISTRIBUTION
             */
            $distribution = [];

            foreach ($options as $opt) {
                $distribution[$opt] = collect($responses)
                    ->filter(fn($r) => $r === $opt)
                    ->count();
            }

            $item['distribution'] = $distribution;

            Log::info("?? Distribution Calculated", [
                'question_id' => $questionId,
                'distribution' => $distribution,
            ]);

            /**
             * AVERAGE CALCULATION
             */
            $numeric = collect($responses)
                ->map(function ($r) {
                    $clean = str_replace('%', '', $r);
                    return is_numeric($clean) ? (float) $clean : null;
                })
                ->filter()
                ->values();

            $item['average'] = $numeric->count()
                ? round($numeric->sum() / $numeric->count(), 1)
                : 0;

            Log::info("?? Average Calculated", [
                'question_id' => $questionId,
                'average' => $item['average'],
            ]);
        }

        $stats['questions'][] = $item;
    }

    /**
     * ======================================================
     * RECOMMENDATIONS
     * ======================================================
     */
    $stats['recommendations'] = [];

    if ($responseRate < 30) {
        $stats['recommendations'][] = "Low response rate - improve engagement.";
    }

    if ($completed < $totalRecipients) {
        $stats['recommendations'][] = "Some recipients still incomplete.";
    }

    /**
     * ======================================================
     * AI ANALYSIS
     * ======================================================
     */
    $aiAnalysis = app(AIAnalysisEngine::class)
        ->analyzeCampaign($campaignId);

    Log::info("?? AI Analysis Completed", [
        'has_analysis' => !empty($aiAnalysis),
    ]);

    return view('analytics.show', [
        'campaign' => $campaign,
        'stats' => $stats,
        'aiAnalysis' => $aiAnalysis,
    ]);
}


public function csatNps(Request $request, $campaignId)
{
    $campaign = SurveyCampaign::with([
        'questions.responses'
    ])->findOrFail($campaignId);

    /**
     * ======================================
     * USER FILTERS
     * ======================================
     */
    $days = (int) $request->days;

    if (!in_array($days, [7, 14, 30, 90])) {
        $days = 14;
    }

    $fromDate = now()->subDays($days);

    /**
     * ======================================
     * COLLECT RESPONSES
     * ======================================
     */
    $allResponses = collect();

    foreach ($campaign->questions as $question) {

        foreach ($question->responses as $response) {

            // FILTER BY DATE
            if (Carbon::parse($response->created_at)->lt($fromDate)) {
                continue;
            }

            $allResponses->push([
                'question_id' => $question->id,
                'question' => $question->question_text,
                'type' => $question->question_type,
                'value' => $response->response_value,
                'created_at' => $response->created_at,
            ]);
        }
    }

    /**
     * ======================================
     * NUMERIC RESPONSES
     * ======================================
     */
    $numericResponses = $allResponses->filter(function ($r) {
        return is_numeric($r['value']);
    });

    /**
     * ======================================
     * CSAT
     * ======================================
     */
    $totalCsat = $numericResponses->count();

    $satisfied = $numericResponses
        ->filter(fn($r) => (int)$r['value'] >= 4)
        ->count();

    $neutralCsat = $numericResponses
        ->filter(fn($r) => (int)$r['value'] == 3)
        ->count();

    $negativeCsat = $numericResponses
        ->filter(fn($r) => (int)$r['value'] <= 2)
        ->count();

    $overallCsat = $totalCsat > 0
        ? round(($satisfied / $totalCsat) * 100)
        : 0;

    /**
     * ======================================
     * NPS
     * ======================================
     */
    $totalNps = $numericResponses->count();

    $promoters = $numericResponses
        ->filter(fn($r) => (int)$r['value'] >= 9)
        ->count();

    $passives = $numericResponses
        ->filter(fn($r) => (int)$r['value'] >= 7 && (int)$r['value'] <= 8)
        ->count();

    $detractors = $numericResponses
        ->filter(fn($r) => (int)$r['value'] <= 6)
        ->count();

    $promoterPercent = $totalNps > 0
        ? round(($promoters / $totalNps) * 100)
        : 0;

    $passivePercent = $totalNps > 0
        ? round(($passives / $totalNps) * 100)
        : 0;

    $detractorPercent = $totalNps > 0
        ? round(($detractors / $totalNps) * 100)
        : 0;

    $overallNps = $promoterPercent - $detractorPercent;

    /**
     * ======================================
     * LOW TOKEN AI PAYLOAD
     * ======================================
     */
    $driverPayload = $campaign->questions
        ->map(function ($question) use ($fromDate) {

            $responses = $question->responses
                ->where('created_at', '>=', $fromDate);

            $numeric = $responses
                ->filter(fn($r) => is_numeric($r->response_value));

            // SMALL AGGREGATED PAYLOAD ONLY
            return [
                'question' => $question->question_text,

                'responses_count' => $responses->count(),

                'positive' => $numeric
                    ->filter(fn($r) => (int)$r->response_value >= 4)
                    ->count(),

                'neutral' => $numeric
                    ->filter(fn($r) => (int)$r->response_value == 3)
                    ->count(),

                'negative' => $numeric
                    ->filter(fn($r) => (int)$r->response_value <= 2)
                    ->count(),

                'promoters' => $numeric
                    ->filter(fn($r) => (int)$r->response_value >= 9)
                    ->count(),

                'passives' => $numeric
                    ->filter(fn($r) => (int)$r->response_value >= 7
                        && (int)$r->response_value <= 8)
                    ->count(),

                'detractors' => $numeric
                    ->filter(fn($r) => (int)$r->response_value <= 6)
                    ->count(),
            ];

        })
        ->values()
        ->toArray();

    /**
     * ======================================
     * AI ANALYSIS
     * ======================================
     */
    $csatDrivers = [];
    $npsDrivers = [];
    $aiSummary = '';

    try {

        $ai = OpenAI::chat()->create([

            'model' => 'gpt-4o-mini',

            // LOWER TOKENS
            'max_tokens' => 700,

            'temperature' => 0.2,

            'messages' => [

                [
                    'role' => 'system',
                    'content' => '
You are a CX analytics AI.

Analyze aggregated survey metrics.

IMPORTANT:
- Be concise
- No long explanations
- Return max 4 drivers each
- Return STRICT JSON ONLY

FORMAT:
{
  "summary":"short executive summary",

  "csat_drivers":[
    {
      "name":"Driver",
      "positive":0,
      "neutral":0,
      "negative":0,
      "insight":"short insight"
    }
  ],

  "nps_drivers":[
    {
      "name":"Driver",
      "promoters":0,
      "passives":0,
      "detractors":0,
      "insight":"short insight"
    }
  ]
}
'
                ],

                [
                    'role' => 'user',
                    'content' => json_encode([
                        'campaign' => $campaign->name,
                        'days' => $days,
                        'metrics' => $driverPayload
                    ])
                ]
            ]
        ]);

        $content = $ai->choices[0]->message->content ?? '{}';

        $content = preg_replace('/```json|```/', '', trim($content));

        $json = json_decode($content, true);

        if ($json) {

            $csatDrivers = $json['csat_drivers'] ?? [];

            $npsDrivers = $json['nps_drivers'] ?? [];

            $aiSummary = $json['summary'] ?? '';
        }

    } catch (\Throwable $e) {

        \Log::error('AI CSAT/NPS Failed', [
            'error' => $e->getMessage()
        ]);
    }

    /**
     * ======================================
     * TREND DATA
     * ======================================
     */
    $trendLabels = [];
    $trendCsat = [];
    $trendNps = [];

    for ($i = ($days - 1); $i >= 0; $i--) {

        $date = now()->subDays($i);

        $trendLabels[] = $date->format('d M');

        $dailyResponses = $numericResponses->filter(function ($r) use ($date) {

            return Carbon::parse($r['created_at'])->format('Y-m-d')
                ===
                $date->format('Y-m-d');
        });

        $dailySatisfied = $dailyResponses
            ->filter(fn($r) => (int)$r['value'] >= 4)
            ->count();

        $dailyCsat = $dailyResponses->count() > 0
            ? round(($dailySatisfied / $dailyResponses->count()) * 100)
            : 0;

        $dailyPromoters = $dailyResponses
            ->filter(fn($r) => (int)$r['value'] >= 9)
            ->count();

        $dailyDetractors = $dailyResponses
            ->filter(fn($r) => (int)$r['value'] <= 6)
            ->count();

        $dailyNps = $dailyResponses->count() > 0
            ? round(
                (($dailyPromoters / $dailyResponses->count()) * 100)
                -
                (($dailyDetractors / $dailyResponses->count()) * 100)
            )
            : 0;

        $trendCsat[] = $dailyCsat;
        $trendNps[] = $dailyNps;
    }

    /**
     * ======================================
     * VIEW
     * ======================================
     */
    return view('analytics.csat-nps', [

        'campaign' => $campaign,

        'days' => $days,

        // MAIN METRICS
        'overallCsat' => $overallCsat,
        'overallNps' => $overallNps,

        // NPS %
        'promoterPercent' => $promoterPercent,
        'passivePercent' => $passivePercent,
        'detractorPercent' => $detractorPercent,

        // CSAT COUNTS
        'csatPositive' => $satisfied,
        'csatNeutral' => $neutralCsat,
        'csatNegative' => $negativeCsat,

        // NPS COUNTS
        'promoters' => $promoters,
        'passives' => $passives,
        'detractors' => $detractors,

        // TRENDS
        'trendLabels' => $trendLabels,
        'trendCsat' => $trendCsat,
        'trendNps' => $trendNps,

        // AI
        'csatDrivers' => $csatDrivers,
        'npsDrivers' => $npsDrivers,
        'aiSummary' => $aiSummary,
        'csat14' => $csat14 ?? 0,
        'last30Nps' => $last30Nps ?? 0,
        'overallCsat' => $overallCsat ?? 0,
        'overallNps' => $overallNps ?? 0
    ]);
}
    
}