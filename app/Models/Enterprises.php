<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EnterpriseSubscription;
use App\Models\User;


class Enterprises extends Model
{
    protected $fillable = [
        'name',
        'api_key',
        'status'
    ];


public function user()
{
    return $this->hasMany(User::class, 'enterprise_id');
}
public function subscriptions()
{
    return $this->hasMany(EnterpriseSubscription::class, 'enterprise_id');
}

    public function campaigns()
    {
        return $this->hasMany(SurveyCampaign::class);
    }

    public function templates()
    {
        return $this->hasMany(SurveyTemplates::class);
    }

    public function triggers()
    {
        return $this->hasMany(DataTrigger::class);
    }

    public function recipients()
    {
        return $this->hasMany(Recipient::class);
    }

    public function providers()
    {
        return $this->hasMany(ChannelProvider::class);
    }

      
public function users()
{
    return $this->hasMany(User::class, 'enterprise_id', 'id');
}

    /**
     * COMMUNICATION SETTINGS
     */
    public function communicationSettings()
    {
        return $this->hasOne(EnterpriseCommunicationSetting::class, 'enterprise_id');
    }
}
