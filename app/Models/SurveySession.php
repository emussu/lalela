<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveySession extends Model
{
    protected $fillable = [
        'recipient_id',
        'campaign_id',
        'current_step',
        'current_channel',
        'last_interaction_at',
        'status'
    ];

    protected $casts = [
        'last_interaction_at' => 'datetime'
    ];

    public function recipient()
    {
        return $this->belongsTo(Recipient::class);
    }

    public function campaign()
    {
        return $this->belongsTo(SurveyCampaign::class);
    }
}
