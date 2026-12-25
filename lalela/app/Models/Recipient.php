<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    protected $fillable = [
        'enterprise_id',
        'campaign_id',
        'phone_number',
        'email',
        'external_id',
        'status',
        'current_question',
        'current_channel',
        'channel_sequence',
        'source_trigger_id'
    ];

    protected $casts = [
        'channel_sequence' => 'array'
    ];

    public function enterprise()
    {
        return $this->belongsTo(Enterprise::class);
    }

    public function campaign()
    {
        return $this->belongsTo(SurveyCampaign::class);
    }

    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }

    public function messages()
    {
        return $this->hasMany(MessageQueue::class);
    }

    public function trigger()
    {
        return $this->belongsTo(DataTrigger::class, 'source_trigger_id');
    }

}
