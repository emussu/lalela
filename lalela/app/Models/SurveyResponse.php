<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    protected $fillable = [
        'enterprise_id',
        'recipient_id',
        'campaign_id',
        'question_id',
        'response_value',
        'channel_used'
    ];

    public function recipient()
    {
        return $this->belongsTo(Recipient::class);
    }

    public function campaign()
    {
        return $this->belongsTo(SurveyCampaign::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
