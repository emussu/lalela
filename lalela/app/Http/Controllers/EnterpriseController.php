<?php

namespace App\Http\Controllers;

use App\Models\Enterprises;
use App\Models\SubscriptionPlan;
use App\Models\EnterpriseSubscription;
use App\Models\SubscriptionTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EnterpriseController extends Controller
{
    // ?? List
    public function index(Request $request)
    {
        $query = Enterprises::with(['subscriptions.plan']);

        // FILTER: Enterprise name
        if ($request->filled('enterprise')) {
            $query->where('name', 'like', '%' . $request->enterprise . '%');
        }

        // FILTER: Subscription plan
        if ($request->filled('subscription')) {
            $query->whereHas('subscriptions.plan', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->subscription . '%');
            });
        }

        // FILTER: Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $enterprises = $query->latest()->paginate(10);

        return view('enterprises.index', compact('enterprises'));
    }

    // ?? Create form
    public function create()
    {
        $plans = SubscriptionPlan::where('is_active', 1)->get();

        return view('enterprises.create', compact('plans'));
    }

    // ?? Store
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                 => 'required|string|max:255',
            'status'               => 'required|in:active,suspended',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $data['api_key'] = Str::random(40);

        // Generate unique slug
        $baseSlug = Str::slug($data['name']);

        $existingSlugs = Enterprises::where('slug', 'like', $baseSlug . '%')
            ->pluck('slug')
            ->toArray();

        $slug = $baseSlug;

        if (in_array($slug, $existingSlugs)) {
            $count = 2;

            while (in_array($baseSlug . '-' . $count, $existingSlugs)) {
                $count++;
            }

            $slug = $baseSlug . '-' . $count;
        }

        $data['slug'] = $slug;

        // Create enterprise
        $enterprise = Enterprises::create([
            'name'    => $data['name'],
            'status'  => $data['status'],
            'api_key' => $data['api_key'],
            'slug'    => $data['slug'],
        ]);

        // Plan
        $plan = SubscriptionPlan::findOrFail($data['subscription_plan_id']);

        $subscription = EnterpriseSubscription::create([
            'enterprise_id'        => $enterprise->id,
            'subscription_plan_id' => $plan->id,
            'used_recipients'      => 0,
            'starts_at'            => now(),
            'expires_at'           => Carbon::now()->addDays($plan->duration_days),
            'status'               => 'active',
        ]);

        // Cash transaction (USD)
        SubscriptionTransaction::create([
            'enterprise_id'              => $enterprise->id,
            'subscription_plan_id'       => $plan->id,
            'enterprise_subscription_id' => $subscription->id,
            'amount'                     => $plan->price,
            'currency'                   => 'USD',
            'payment_method'             => 'cash',
            'transaction_reference'      => 'CASH-' . strtoupper(Str::random(10)),
            'gateway_reference'          => null,
            'status'                     => 'successful',
            'gateway_response'           => json_encode([
                'message' => 'Cash payment recorded manually'
            ]),
            'paid_at' => now(),
        ]);

        return redirect()->route('enterprises.index')
            ->with('success', 'Enterprise created successfully');
    }

    // ?? Show
    public function show(Enterprises $enterprise)
    {
        $enterprise->load(['subscriptions.plan', 'transactions']);

        return view('enterprises.show', compact('enterprise'));
    }

    // ?? Edit
    public function edit(Enterprises $enterprise)
    {
        $enterprise->load(['subscriptions.plan']);

        $plans = SubscriptionPlan::where('is_active', 1)->get();

        return view('enterprises.edit', compact('enterprise', 'plans'));
    }

    // ?? Update
    public function update(Request $request, Enterprises $enterprise)
    {
        $data = $request->validate([
            'status'               => 'required|in:active,suspended',
            'subscription_plan_id' => 'nullable|exists:subscription_plans,id',
        ]);

        // Update enterprise
        $enterprise->update([
            'status' => $data['status'],
        ]);

        // Update subscription only if plan changed
        if (!empty($data['subscription_plan_id'])) {

            $current = EnterpriseSubscription::where('enterprise_id', $enterprise->id)
                ->latest()
                ->first();

            if (!$current || $current->subscription_plan_id != $data['subscription_plan_id']) {

                if ($current) {
                    $current->update(['status' => 'expired']);
                }

                $plan = SubscriptionPlan::findOrFail($data['subscription_plan_id']);

                $subscription = EnterpriseSubscription::create([
                    'enterprise_id'        => $enterprise->id,
                    'subscription_plan_id' => $plan->id,
                    'used_recipients'      => 0,
                    'starts_at'            => now(),
                    'expires_at'           => Carbon::now()->addDays($plan->duration_days),
                    'status'               => 'active',
                ]);

                SubscriptionTransaction::create([
                    'enterprise_id'              => $enterprise->id,
                    'subscription_plan_id'       => $plan->id,
                    'enterprise_subscription_id' => $subscription->id,
                    'amount'                     => $plan->price,
                    'currency'                   => 'USD',
                    'payment_method'             => 'cash',
                    'transaction_reference'      => 'CASH-' . strtoupper(Str::random(10)),
                    'gateway_reference'          => null,
                    'status'                     => 'successful',
                    'gateway_response'           => json_encode([
                        'message' => 'Cash payment recorded manually'
                    ]),
                    'paid_at' => now(),
                ]);
            }
        }

        return redirect()->route('enterprises.index')
            ->with('success', 'Enterprise updated successfully');
    }

    // ?? Delete
    public function destroy(Enterprises $enterprise)
    {
        $enterprise->delete();

        return redirect()->route('enterprises.index')
            ->with('success', 'Enterprise deleted successfully');
    }
}