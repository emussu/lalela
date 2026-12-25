<?php

// app/Models/SubscriptionPlan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'price',
        'recipient_limit',
        'duration_days',
        'has_whatsapp',
        'has_sms',
        'has_email',
        'is_trial',
        'is_active',
        'description'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'has_whatsapp' => 'boolean',
        'has_sms' => 'boolean',
        'has_email' => 'boolean',
        'is_trial' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function subscriptions()
    {
        return $this->hasMany(EnterpriseSubscription::class);
    }
 public function enterprises()
    {
        return $this->hasMany(Enterprises::class, 'subscription_plan_id');
    }
}