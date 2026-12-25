<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignAiAnalysis extends Model
{
    protected $table = 'campaign_ai_analyses';

    protected $fillable = [
        'campaign_id',
        'response_hash',
        'analysis_json',
        'tokens_used',
    ];

    protected $casts = [
        'analysis_json' => 'array',
        'tokens_used' => 'integer',
    ];

    /**
     * Relationship: analysis belongs to a campaign
     */
    public function campaign()
    {
        return $this->belongsTo(SurveyCampaign::class, 'campaign_id');
    }

    /**
     * Helper: get SWOT safely
     */
    public function getSwotAttribute()
    {
        return $this->analysis_json['swot'] ?? [
            'strengths' => [],
            'weaknesses' => [],
            'opportunities' => [],
            'threats' => [],
        ];
    }

    /**
     * Helper: sentiment accessor
     */
    public function getSentimentAttribute()
    {
        return $this->analysis_json['sentiment'] ?? [
            'positive_percent' => 0,
            'negative_percent' => 0,
            'neutral_percent' => 0,
            'trend' => 'neutral',
            'insight' => '',
        ];
    }

    /**
     * Helper: summary accessor
     */
    public function getSummaryAttribute()
    {
        return $this->analysis_json['summary'] ?? '';
    }

    /**
     * Helper: recommendations accessor
     */
    public function getRecommendationsAttribute()
    {
        return $this->analysis_json['recommendations'] ?? [];
    }

    /**
     * Helper: competitors accessor
     */
    public function getCompetitorsAttribute()
    {
        return $this->analysis_json['competitors'] ?? [];
    }
}