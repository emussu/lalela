<?php

namespace App\Mail;

use App\Models\Enterprises;
use App\Models\SubscriptionPlan;
use App\Models\EnterpriseSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionActivatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $enterprise;
    public $plan;
    public $subscription;

    /**
     * Create a new message instance.
     */
    public function __construct(
        Enterprises $enterprise,
        SubscriptionPlan $plan,
        EnterpriseSubscription $subscription
    ) {
        $this->enterprise = $enterprise;
        $this->plan = $plan;
        $this->subscription = $subscription;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Subscription is Now Active')
            ->view('emails.subscription-activated');
    }
}