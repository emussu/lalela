<?php

// app/Models/EnterpriseSubscription.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnterpriseSubscription extends Model
{
    protected $fillable = [
        'enterprise_id',
        'subscription_plan_id',
        'used_recipients',
        'starts_at',
        'expires_at',
        'status'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function enterprise()
    {
        return $this->belongsTo(Enterprises::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function transactions()
    {
        return $this->hasMany(SubscriptionTransaction::class);
    }
}