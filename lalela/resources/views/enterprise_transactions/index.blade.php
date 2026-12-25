@extends('dashboard.layout')

@section('content')

<style>
    :root{
        --lakers-purple:#552583;
        --lakers-gold:#FDB927;
    }

    body{
        background:
            radial-gradient(circle at top right, rgba(85,37,131,0.10), transparent 25%),
            radial-gradient(circle at bottom left, rgba(253,185,39,0.10), transparent 30%),
            #f5f5f7;
    }

    .page-card{
        background:rgba(255,255,255,0.92);
        backdrop-filter:blur(10px);
        border-radius:26px;
        box-shadow:0 20px 45px rgba(85,37,131,0.08);
        border:1px solid rgba(255,255,255,0.5);
        overflow:hidden;
    }

    .hero{
        background:linear-gradient(135deg,var(--lakers-purple),#6d28d9,var(--lakers-gold));
        color:white;
        padding:30px;
        position:relative;
        overflow:hidden;
    }

    .hero::before,
    .hero::after{
        content:'';
        position:absolute;
        border-radius:50%;
        background:rgba(255,255,255,0.08);
    }

    .hero::before{width:220px;height:220px;top:-70px;right:-60px;}
    .hero::after{width:180px;height:180px;bottom:-60px;left:-40px;}

    .hero-title{
        font-size:28px;
        font-weight:900;
        margin-bottom:4px;
    }

    .hero-sub{
        font-size:13px;
        opacity:.85;
    }

    .filter-card{
        background:white;
        border-radius:18px;
        padding:18px;
        box-shadow:0 10px 25px rgba(0,0,0,0.04);
        margin-top:-20px;
        position:relative;
        z-index:2;
    }

    .input{
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:10px 12px;
        width:100%;
        font-size:14px;
        transition:.3s;
    }

    .input:focus{
        outline:none;
        border-color:var(--lakers-purple);
        box-shadow:0 0 0 3px rgba(85,37,131,0.12);
    }

    .btn{
        border:none;
        border-radius:12px;
        padding:10px 14px;
        font-weight:700;
        display:inline-flex;
        align-items:center;
        gap:8px;
        transition:.3s;
        cursor:pointer;
    }

    .btn-primary{
        background:linear-gradient(135deg,var(--lakers-purple),#6d28d9);
        color:white;
    }

    .btn-gray{
        background:#f3f4f6;
        color:#111827;
    }

    .table-card{
        background:white;
        border-radius:18px;
        overflow:hidden;
        box-shadow:0 10px 25px rgba(0,0,0,0.04);
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    thead{
        background:#f6f1ff;
    }

    th{
        text-align:left;
        padding:14px;
        font-size:12px;
        text-transform:uppercase;
        letter-spacing:.5px;
        color:var(--lakers-purple);
        font-weight:800;
    }

    td{
        padding:14px;
        border-top:1px solid #f3f4f6;
        font-size:14px;
    }

    tr:hover{
        background:#faf7ff;
    }

   .badge{
    padding:6px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:800;
    display:inline-flex;
    align-items:center;
    gap:6px;
    text-transform:capitalize;
}

/* SUCCESS (your "paid") */
.badge-successful{
    background:rgba(34,197,94,0.15);
    color:#15803d;
}

/* PENDING */
.badge-pending{
    background:rgba(234,179,8,0.15);
    color:#a16207;
}

/* FAILED */
.badge-failed{
    background:rgba(239,68,68,0.15);
    color:#b91c1c;
}

/* CANCELLED */
.badge-cancelled{
    background:rgba(107,114,128,0.15);
    color:#4b5563;
}
    svg{
        width:16px;
        height:16px;
    }
</style>

<div class="container-fluid py-4">

    <div class="page-card">

        <!-- HERO -->
        <div class="hero">

            <div class="hero-title">
                Subscription Transactions
            </div>

            <div class="hero-sub">
                Track payments, billing activity and subscription revenue
            </div>

        </div>

        <!-- FILTERS -->
        <div class="filter-card mx-4">

            <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-3">

                <input type="text"
                       name="enterprise"
                       value="{{ request('enterprise') }}"
                       placeholder="Enterprise"
                       class="input">

                <input type="text"
                       name="plan"
                       value="{{ request('plan') }}"
                       placeholder="Plan"
                       class="input">

             <select name="status" class="input">
    <option value="">Status</option>

    <option value="pending" {{ request('status')=='pending'?'selected':'' }}>
        Pending
    </option>

    <option value="successful" {{ request('status')=='successful'?'selected':'' }}>
        Successful
    </option>

    <option value="failed" {{ request('status')=='failed'?'selected':'' }}>
        Failed
    </option>

    <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>
        Cancelled
    </option>
</select>
                <select name="method" class="input">
                    <option value="">Method</option>
                    <option value="cash" {{ request('method')=='cash'?'selected':'' }}>Cash</option>
  <option value="mobile_money" {{ request('method')=='mobile_money'?'selected':'' }}>Mobile Money</option>

                    <option value="card" {{ request('method')=='card'?'selected':'' }}>Card</option>
                </select>

                <input type="date"
                       name="from"
                       value="{{ request('from') }}"
                       class="input">

                <input type="date"
                       name="to"
                       value="{{ request('to') }}"
                       class="input">

                <div class="flex gap-2 md:col-span-6">

                    <button class="btn btn-primary">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2l-6 6v6l-4 2v-8L3 6V4z"/>
                        </svg>

                        Filter

                    </button>

                    <a href="{{ route('enterprise_transactions.index') }}"
                       class="btn btn-gray">

                        Reset

                    </a>

                </div>

            </form>

        </div>

        <!-- TABLE -->
        <div class="p-4">

            <div class="table-card">

                <table>

                    <thead>
                        <tr>
                            <th>Enterprise</th>
                            <th>Plan</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transactions as $tx)

                            <tr>

                                <td class="font-semibold">
                                    {{ $tx->enterprise->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $tx->plan->name ?? '-' }}
                                </td>

                                <td>
                                    <span class="font-bold text-purple-700">
                                        USD {{ number_format($tx->amount, 2) }}
                                    </span>
                                </td>

                                <td class="capitalize">
                                    {{ $tx->payment_method }}
                                </td>

                                <td>
                                    <span class="badge badge-{{ $tx->status }}">
                                        {{ $tx->status }}
                                    </span>
                                </td>

                                <td class="text-xs text-gray-500">
                                    {{ $tx->transaction_reference }}
                                </td>

                                <td>
                                    {{ $tx->created_at->format('d M Y') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500">
                                    No transactions found
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="p-4">
            {{ $transactions->links() }}
        </div>

    </div>

</div>

@endsection