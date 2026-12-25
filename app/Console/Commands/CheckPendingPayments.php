<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

use App\Models\SubscriptionTransaction;
use App\Models\SubscriptionPlan;
use App\Models\EnterpriseSubscription;
use App\Models\User;

use App\Mail\SubscriptionActivatedMail;
use Carbon\Carbon;

class CheckPendingPayments extends Command
{
    protected $signature = 'payments:check';
    protected $description = 'Check pending subscription payments from Lenco';

    public function handle()
    {
        $pending = SubscriptionTransaction::where('status', 'pending')->get();

        $this->info("Checking pending payments...");

        foreach ($pending as $transaction) {

            $this->info("Checking reference: {$transaction->transaction_reference}");

            try {

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . env('LENCO_SECRET_KEY'),
                    'accept'        => 'application/json',
                ])->get("https://api.lenco.co/access/v2/collections/status/{$transaction->transaction_reference}");

                $data = $response->json();

                Log::info('Lenco response', [
                    'reference' => $transaction->transaction_reference,
                    'response'  => $data
                ]);

                $status = strtolower($data['data']['status'] ?? 'pending');

                // still pending states
                if (in_array($status, ['pending', 'pay-offline', 'processing'])) {
                    $this->warn("Still pending: {$transaction->transaction_reference}");

                    $transaction->update([
                        'gateway_response' => json_encode($data)
                    ]);

                    continue;
                }

                // failed
                if ($status === 'failed') {

                    $transaction->update([
                        'status' => 'failed',
                        'gateway_response' => json_encode($data)
                    ]);

                    $this->error("Failed: {$transaction->transaction_reference}");

                    continue;
                }

                // successful
                if ($status === 'successful') {

                    $this->info("Success: {$transaction->transaction_reference}");

                    $transaction->update([
                        'status' => 'successful',
                        'paid_at' => now(),
                        'gateway_response' => json_encode($data)
                    ]);

                    $plan = SubscriptionPlan::find($transaction->subscription_plan_id);

                    $subscription = EnterpriseSubscription::create([
                        'enterprise_id'        => $transaction->enterprise_id,
                        'subscription_plan_id' => $plan->id,
                        'used_recipients'      => 0,
                        'starts_at'            => now(),
                        'expires_at'           => Carbon::now()->addDays($plan->duration_days),
                        'status'               => 'active',
                    ]);

                    /*
                    |------------------------------------------------------
                    | SEND EMAIL (FIXED USER LOOKUP)
                    |------------------------------------------------------
                    */
                    $user = User::where('enterprise_id', $transaction->enterprise_id)->first();

                    if ($user && $user->email) {

                        try {
                            Mail::to($user->email)->send(
                                new SubscriptionActivatedMail(
                                    $transaction->enterprise,
                                    $plan,
                                    $subscription
                                )
                            );

                            $this->info("Email sent to {$user->email}");

                        } catch (\Exception $e) {

                            Log::error('Email sending failed', [
                                'error' => $e->getMessage(),
                                'reference' => $transaction->transaction_reference
                            ]);

                            $this->error("Email failed: " . $e->getMessage());
                        }
                    } else {
                        $this->warn("No user email found for enterprise ID {$transaction->enterprise_id}");
                    }

                    continue;
                }

                // fallback
                $this->warn("Unknown status: {$status}");

            } catch (\Exception $e) {

                Log::error('Payment check failed', [
                    'reference' => $transaction->transaction_reference,
                    'error' => $e->getMessage()
                ]);

                $this->error("Error checking {$transaction->transaction_reference}: {$e->getMessage()}");
            }
        }

        $this->info('Payment check completed.');
    }
}