<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionPlanController extends Controller
{
    /**
     * =====================================================
     * LIST PLANS
     * =====================================================
     */
 public function index()
{
    $plans = SubscriptionPlan::withCount('subscriptions')
        ->latest()
        ->paginate(10);

    return view('subscription_plans.index', compact('plans'));
}
    /**
     * =====================================================
     * CREATE FORM
     * =====================================================
     */
    public function create()
    {
        return view('subscription_plans.create');
    }

    /**
     * =====================================================
     * STORE PLAN
     * =====================================================
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255|unique:subscription_plans,name',
            'price'            => 'required|numeric|min:0',
            'recipient_limit'  => 'required|integer|min:1',
            'billing_cycle'    => 'required|in:monthly,quarterly,yearly,once',
            'description'      => 'nullable|string',
            'status'           => 'required|in:active,inactive',
        ]);

        /**
         * =====================================================
         * GENERATE UNIQUE SLUG
         * =====================================================
         */
        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (
            SubscriptionPlan::where('slug', $slug)->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $data['slug'] = $slug;

        /**
         * =====================================================
         * CREATE PLAN
         * =====================================================
         */
        SubscriptionPlan::create($data);

        return redirect()
            ->route('subscription-plans.index')
            ->with('success', 'Subscription plan created successfully');
    }

    /**
     * =====================================================
     * EDIT FORM
     * =====================================================
     */
    public function edit($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);

        return view('subscription_plans.edit', compact('plan'));
    }

    /**
     * =====================================================
     * UPDATE PLAN
     * =====================================================
     */
    public function update(Request $request, $id)
    {
        $plan = SubscriptionPlan::findOrFail($id);

        $data = $request->validate([
            'name'             => 'required|string|max:255|unique:subscription_plans,name,' . $plan->id,
            'price'            => 'required|numeric|min:0',
            'recipient_limit'  => 'required|integer|min:1',
            'billing_cycle'    => 'required|in:monthly,quarterly,yearly,once',
            'description'      => 'nullable|string',
            'status'           => 'required|in:active,inactive',
        ]);

        /**
         * =====================================================
         * UPDATE SLUG IF NAME CHANGED
         * =====================================================
         */
        if ($plan->name !== $data['name']) {

            $baseSlug = Str::slug($data['name']);
            $slug = $baseSlug;
            $counter = 1;

            while (
                SubscriptionPlan::where('slug', $slug)
                    ->where('id', '!=', $plan->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $data['slug'] = $slug;
        }

        /**
         * =====================================================
         * UPDATE PLAN
         * =====================================================
         */
        $plan->update($data);

        return redirect()
            ->route('subscription-plans.index')
            ->with('success', 'Subscription plan updated successfully');
    }

    /**
     * =====================================================
     * DELETE PLAN
     * =====================================================
     */
    public function destroy($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);

        /**
         * =====================================================
         * PREVENT DELETE IF USED
         * =====================================================
         */
        if ($plan->enterprises()->count() > 0) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Cannot delete plan because enterprises are using it'
                );
        }

        $plan->delete();

        return redirect()
            ->route('subscription-plans.index')
            ->with('success', 'Subscription plan deleted successfully');
    }
}