<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataTrigger extends Model
{
    protected $fillable = [
        'name',
        'campaign_id',
        'source_type',
        'source_config',
        'enterprise_id',
        'is_active',
        'last_triggered'
    ];

    protected $casts = [
        'source_config' => 'array',
        'is_active' => 'boolean',
        'last_triggered' => 'datetime'
    ];

    public function enterprise()
    {
        return $this->belongsTo(Enterprises::class);
    }

public function campaigns()
{
    return $this->belongsToMany(
        SurveyCampaign::class,
        'campaign_data_trigger',
        'data_trigger_id',
        'campaign_id'
    );
}

    public function logs()
    {
        return $this->hasMany(TriggerLog::class, 'trigger_id');
    }
}
