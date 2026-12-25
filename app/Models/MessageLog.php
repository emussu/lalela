<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageLog extends Model
{
    protected $fillable = [
        'message_queue_id',
        'provider',
        'provider_message_id',
        'response_payload'
    ];

    protected $casts = [
        'response_payload' => 'array'
    ];

    public function message()
    {
        return $this->belongsTo(MessageQueue::class, 'message_queue_id');
    }
}
