<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\EnterpriseSubscription;

class EnterpriseSubscriptionController extends Controller
{
  

public function index(Request $request)
{
    $query = EnterpriseSubscription::with(['enterprise', 'plan']);

    // ?? Filter by enterprise name
    if ($request->filled('enterprise')) {
        $query->whereHas('enterprise', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->enterprise . '%');
        });
    }

    // ?? Filter by subscription plan
    if ($request->filled('plan')) {
        $query->whereHas('plan', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->plan . '%');
        });
    }

    // ?? Filter by status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // ?? Filter by date range (optional)
    if ($request->filled('from')) {
        $query->whereDate('starts_at', '>=', $request->from);
    }

    if ($request->filled('to')) {
        $query->whereDate('expires_at', '<=', $request->to);
    }

    $subscriptions = $query->latest()->paginate(10);

    return view('enterprise_subscriptions.index', compact('subscriptions'));
}}
