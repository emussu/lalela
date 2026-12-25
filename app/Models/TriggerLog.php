<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TriggerLog extends Model
{
    protected $fillable = [
        'trigger_id',
        'campaign_id',
        'total_imported',
        'status',
        'message'
    ];

    public function trigger()
    {
        return $this->belongsTo(DataTrigger::class);
    }
}