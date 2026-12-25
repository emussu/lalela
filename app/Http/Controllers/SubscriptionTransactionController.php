<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionTransaction;
use Illuminate\Http\Request;

class SubscriptionTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = SubscriptionTransaction::with([
            'enterprise',
            'plan',
            'subscription'
        ]);

        // Filter by enterprise
        if ($request->filled('enterprise')) {
            $query->whereHas('enterprise', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->enterprise . '%');
            });
        }

        // Filter by plan
        if ($request->filled('plan')) {
            $query->whereHas('plan', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->plan . '%');
            });
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [
                $request->from,
                $request->to
            ]);
        }

        $transactions = $query->latest()->paginate(15);

        return view('enterprise_transactions.index', compact('transactions'));
    }
}