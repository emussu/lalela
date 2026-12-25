<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookInbox extends Model
{
    protected $table = 'webhooks_inbox';

    protected $fillable = [
        'channel',
        'sender',
        'message',
        'raw_payload',
        'processed'
    ];

    protected $casts = [
        'raw_payload' => 'array',
        'processed' => 'boolean'
    ];
}
