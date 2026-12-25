<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageQueue extends Model
{
    protected $table = 'message_queue';

    protected $fillable = [
        'enterprise_id',
        'campaign_id',
        'recipient_id',
        'channel',
        'message_content',
        'status',
        'retry_count',
        'scheduled_at',
        'sent_at'
    ];

    protected $dates = ['scheduled_at', 'sent_at'];

    public function recipient()
    {
        return $this->belongsTo(Recipient::class);
    }

    public function campaign()
    {
        return $this->belongsTo(SurveyCampaign::class);
    }

    public function logs()
    {
        return $this->hasMany(MessageLog::class);
    }
}
