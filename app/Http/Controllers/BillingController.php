<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\EnterpriseSubscription;
use App\Models\SubscriptionTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\SubscriptionActivatedMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    protected $secretKey;

    public function __construct()
    {
        $this->secretKey = env('LENCO_SECRET_KEY');
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $user = Auth::user();

        $subscriptionQuery = EnterpriseSubscription::with(['plan', 'enterprise']);

        if ($user->group_id != 1) {
            $subscriptionQuery->where('enterprise_id', $user->enterprise_id);
        }

        $subscriptions = $subscriptionQuery->latest()->get();

        $transactionQuery = SubscriptionTransaction::with(['plan', 'enterprise']);

        if ($user->group_id != 1) {
            $transactionQuery->where('enterprise_id', $user->enterprise_id);
        }

        if ($request->filled('status')) {
            $transactionQuery->where('status', $request->status);
        }

        if ($request->filled('method')) {
            $transactionQuery->where('payment_method', $request->method);
        }

        $transactions = $transactionQuery->latest()->paginate(10);

        return view('billings.index', compact('subscriptions', 'transactions'));
    }

    /*
    |--------------------------------------------------------------------------
    | PLANS
    |--------------------------------------------------------------------------
    */
    public function plans()
    {
        $plans = SubscriptionPlan::where('is_active', '1')
            ->where('name', '!=', 'Free Trial')
            ->orderBy('price')
            ->get();

        return view('billings.plans', compact('plans'));
    }

    /*
    |--------------------------------------------------------------------------
    | SUBSCRIBE PAGE
    |--------------------------------------------------------------------------
    */
    public function subscribe(SubscriptionPlan $plan)
    {
        return view('billings.subscribe', compact('plan'));
    }

    /*
    |--------------------------------------------------------------------------
    | MOBILE MONEY
    |--------------------------------------------------------------------------
    */
    public function mobileMoney(Request $request)
    {
        $request->validate([
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'operator'             => 'required|in:airtel,mtn,zamtel',
            'phone'                => 'required|string',
        ]);

        $user = auth()->user();
        $plan = SubscriptionPlan::findOrFail($request->subscription_plan_id);

        $reference = 'SUB-' . strtoupper(Str::random(12));

        $transaction = SubscriptionTransaction::create([
            'enterprise_id'         => $user->enterprise_id,
            'subscription_plan_id'  => $plan->id,
            'amount'                => $plan->price,
            'currency'              => 'USD',
            'payment_method'        => 'mobile_money',
            'transaction_reference' => $reference,
            'status'                => 'pending',
        ]);

        Log::info('Mobile Money Init', [
            'reference' => $reference,
            'plan' => $plan->id,
            'phone' => $request->phone
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
            'accept'        => 'application/json',
            'content-type'  => 'application/json',
        ])->post(
            'https://api.lenco.co/access/v2/collections/mobile-money',
            [
                "operator" => $request->operator,
                "bearer"   => "merchant",
                "amount"   => $plan->price,
                "reference"=> $reference,
                "phone"    => $request->phone,
                "country"  => "zm"
            ]
        );

        $result = $response->json();

        Log::info('Lenco Mobile Response', $result ?? []);

        $transaction->update([
            'gateway_response' => json_encode($result)
        ]);

        return redirect()->route('billings.verify', $reference);
    }

    /*
    |--------------------------------------------------------------------------
    | CARD PAYMENT
    |--------------------------------------------------------------------------
    */
    public function cardPayment(Request $request)
    {
        $request->validate([
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'email'                => 'required|email',
            'first_name'           => 'required|string',
            'last_name'            => 'required|string',
            'card_number'          => 'required|string',
            'cvv'                  => 'required|string',
            'expiry_month'         => 'required|string',
            'expiry_year'          => 'required|string',
        ]);

        $user = auth()->user();
        $plan = SubscriptionPlan::findOrFail($request->subscription_plan_id);

        $reference = 'CARD-' . strtoupper(Str::random(12));

        $transaction = SubscriptionTransaction::create([
            'enterprise_id'         => $user->enterprise_id,
            'subscription_plan_id'  => $plan->id,
            'amount'                => $plan->price,
            'currency'              => 'USD',
            'payment_method'        => 'card',
            'transaction_reference' => $reference,
            'status'                => 'pending',
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
            'accept'        => 'application/json',
            'content-type'  => 'application/json',
        ])->post(
            'https://api.lenco.co/access/v2/collections/card',
            [
                "reference" => $reference,
                "email"     => $request->email,
                "amount"    => $plan->price,
                "currency"  => "USD",
                "bearer"    => "merchant",

                "customer" => [
                    "firstName" => $request->first_name,
                    "lastName"  => $request->last_name,
                ],

                "billing" => [
                    "streetAddress" => "Lusaka",
                    "city"          => "Lusaka",
                    "state"         => "Lusaka",
                    "postalCode"    => "10101",
                    "country"       => "ZM"
                ],

                "card" => [
                    "number"      => $request->card_number,
                    "cvv"         => $request->cvv,
                    "expiryMonth" => $request->expiry_month,
                    "expiryYear"  => $request->expiry_year,
                ],

                "redirectUrl" => route('billings.verify', $reference)
            ]
        );

        $result = $response->json();

        Log::info('Card Payment Response', $result ?? []);

        $transaction->update([
            'gateway_response' => json_encode($result)
        ]);

        if (isset($result['data']['authorization_url'])) {
            return redirect($result['data']['authorization_url']);
        }

        return back()->with('error', 'Unable to process payment');
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY PAYMENT (FIXED + LOGGED)
    |--------------------------------------------------------------------------
    */
public function verify($reference)
{
    \Log::info('?? Starting payment verification', [
        'reference' => $reference
    ]);

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $this->secretKey,
        'accept'        => 'application/json',
    ])->get("https://api.lenco.co/access/v2/collections/status/{$reference}");

    $data = $response->json();

    \Log::info('?? Lenco response', [
        'reference' => $reference,
        'response'   => $data
    ]);

    $transaction = SubscriptionTransaction::where(
        'transaction_reference',
        $reference
    )->first();

    if (!$transaction) {
        \Log::error('? Transaction not found', ['reference' => $reference]);

        return redirect()->route('billings.plans')
            ->with('error', 'Transaction not found.');
    }

    $lencoStatus = strtolower($data['data']['status'] ?? 'pending');

    /**
     * ==========================================================
     * NORMALIZE STATUSES
     * ==========================================================
     * treat these as "still waiting"
     */
    $pendingStates = ['pending', 'processing', 'pay-offline', 'initiated'];

    if (in_array($lencoStatus, $pendingStates)) {

        \Log::info('? Payment still pending', [
            'reference' => $reference,
            'status'    => $lencoStatus
        ]);

        $transaction->update([
            'status' => 'pending',
            'gateway_response' => json_encode($data),
        ]);

        return redirect()->route('billings.plans')
            ->with('info', 'Payment is still processing. We will confirm automatically.');
    }

    /**
     * ==========================================================
     * FAILED
     * ==========================================================
     */
    if ($lencoStatus === 'failed') {

        \Log::warning('? Payment failed', [
            'reference' => $reference,
            'response'  => $data
        ]);

        $transaction->update([
            'status' => 'failed',
            'gateway_response' => json_encode($data),
        ]);

        return redirect()->route('billings.plans')
            ->with('error', 'Payment failed.');
    }

    /**
     * ==========================================================
     * SUCCESS
     * ==========================================================
     */
    if ($lencoStatus === 'successful') {

        \Log::info('? Payment successful', [
            'reference' => $reference
        ]);

        $transaction->update([
            'status'  => 'successful',
            'paid_at' => now(),
            'gateway_response' => json_encode($data),
        ]);

        $plan = SubscriptionPlan::find($transaction->subscription_plan_id);

        if (!$plan) {
            \Log::error('? Plan not found', ['transaction' => $reference]);

            return redirect()->route('billings.plans')
                ->with('error', 'Plan not found.');
        }

        // DO NOT delete old subscriptions — just add new
        $subscription = EnterpriseSubscription::create([
            'enterprise_id'        => $transaction->enterprise_id,
            'subscription_plan_id' => $plan->id,
            'used_recipients'      => 0,
            'starts_at'            => now(),
            'expires_at'           => Carbon::now()->addDays($plan->duration_days),
            'status'               => 'active',
        ]);

        \Log::info('?? Subscription created', [
            'enterprise_id' => $transaction->enterprise_id,
            'plan_id'       => $plan->id
        ]);

        // optional email
        try {
            $enterprise = $transaction->enterprise;

            if ($enterprise && $enterprise->user) {
                Mail::to($enterprise->users->first()?->email)
                    ->send(new SubscriptionActivatedMail(
                        $enterprise,
                        $plan,
                        $subscription
                    ));
            }
        } catch (\Exception $e) {
            \Log::error('Email failed', [
                'error' => $e->getMessage()
            ]);
        }

        return redirect()->route('billings.plans')
            ->with('success', 'Subscription activated successfully.');
    }

    \Log::error('Unknown Lenco status', [
        'status' => $lencoStatus,
        'raw'    => $data
    ]);

    return redirect()->route('billings.plans')
        ->with('error', 'Unable to verify payment status.');
}}