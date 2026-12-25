<?php

// app/Models/SubscriptionTransaction.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionTransaction extends Model
{
    protected $fillable = [
        'enterprise_id',
        'subscription_plan_id',
        'enterprise_subscription_id',
        'amount',
        'currency',
        'payment_method',
        'transaction_reference',
        'gateway_reference',
        'status',
        'gateway_response',
        'paid_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function enterprise()
    {
        return $this->belongsTo(Enterprises::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function subscription()
    {
        return $this->belongsTo(
            EnterpriseSubscription::class,
            'enterprise_subscription_id'
        );
    }
}