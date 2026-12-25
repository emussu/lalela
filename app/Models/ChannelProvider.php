<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChannelProvider extends Model
{
    protected $fillable = [
        'enterprise_id',
        'channel',
        'provider',
        'credentials',
        'is_active'
    ];

    protected $casts = [
        'credentials' => 'array',
        'is_active' => 'boolean'
    ];

    public function enterprise()
    {
        return $this->belongsTo(Enterprise::class);
    }
}