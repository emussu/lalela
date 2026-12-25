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
        border-radius:28px;
        overflow:hidden;
        border:1px solid rgba(255,255,255,0.4);
        box-shadow:0 20px 50px rgba(85,37,131,0.08);
    }

    .hero{
        background:
            linear-gradient(
                135deg,
                var(--lakers-purple),
                #6d28d9,
                var(--lakers-gold)
            );
        color:white;
        padding:32px;
        position:relative;
        overflow:hidden;
    }

    .hero::before,
    .hero::after{
        content:'';
        position:absolute;
        border-radius:999px;
        background:rgba(255,255,255,0.08);
        pointer-events:none;
        z-index:1;
    }

    .hero::before{
        width:240px;
        height:240px;
        top:-80px;
        right:-70px;
    }

    .hero::after{
        width:180px;
        height:180px;
        bottom:-60px;
        left:-40px;
    }

    .hero > *{
        position:relative;
        z-index:2;
    }

    .hero-title{
        font-size:30px;
        font-weight:900;
        line-height:1.1;
    }

    .hero-sub{
        margin-top:8px;
        font-size:14px;
        opacity:.88;
    }

    .glass-btn{
        background:rgba(255,255,255,0.15);
        border:1px solid rgba(255,255,255,0.20);
        backdrop-filter:blur(10px);
        color:white;
        padding:12px 18px;
        border-radius:14px;
        font-weight:700;
        text-decoration:none;
        transition:.3s ease;
        box-shadow:0 10px 25px rgba(0,0,0,0.12);
    }

    .glass-btn:hover{
        background:white;
        color:var(--lakers-purple);
        transform:translateY(-2px);
    }

    .section-card{
        background:white;
        border-radius:20px;
        padding:22px;
        border:1px solid #f1f5f9;
        box-shadow:0 10px 30px rgba(0,0,0,0.04);
    }

    .section-title{
        font-size:18px;
        font-weight:800;
        color:var(--lakers-purple);
        margin-bottom:18px;
    }

    .sub-card{
        border:1px solid #eee;
        border-radius:16px;
        padding:18px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        transition:.3s ease;
        background:white;
    }

    .sub-card:hover{
        background:#faf7ff;
        border-color:#e9d5ff;
        transform:translateY(-2px);
    }

    .badge{
        padding:6px 12px;
        border-radius:999px;
        font-size:11px;
        font-weight:800;
        display:inline-flex;
        align-items:center;
        justify-content:center;
    }

    .badge-green{
        background:rgba(34,197,94,0.15);
        color:#15803d;
    }

    .badge-red{
        background:rgba(239,68,68,0.15);
        color:#b91c1c;
    }

    .badge-yellow{
        background:rgba(234,179,8,0.15);
        color:#a16207;
    }

    .filter-input{
        border:1px solid #e5e7eb;
        border-radius:14px;
        padding:12px 14px;
        width:100%;
        transition:.3s ease;
        background:white;
    }

    .filter-input:focus{
        outline:none;
        border-color:var(--lakers-purple);
        box-shadow:0 0 0 4px rgba(85,37,131,0.12);
    }

    .btn{
        border:none;
        border-radius:14px;
        padding:12px 16px;
        font-weight:800;
        cursor:pointer;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        transition:.3s ease;
    }

    .btn-primary{
        background:linear-gradient(
            135deg,
            var(--lakers-purple),
            #6d28d9
        );
        color:white;
    }

    .btn-primary:hover{
        transform:translateY(-2px);
        box-shadow:0 10px 20px rgba(85,37,131,0.18);
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    thead{
        background:#faf5ff;
    }

    th{
        text-align:left;
        padding:16px;
        font-size:12px;
        text-transform:uppercase;
        letter-spacing:.5px;
        color:var(--lakers-purple);
        font-weight:800;
    }

    td{
        padding:16px;
        border-top:1px solid #f3f4f6;
        font-size:14px;
        color:#374151;
    }

    tbody tr{
        transition:.2s ease;
    }

    tbody tr:hover{
        background:#faf7ff;
    }

    .table-wrapper{
        overflow-x:auto;
        border-radius:18px;
    }

    .empty-state{
        padding:40px 20px;
        text-align:center;
        color:#9ca3af;
    }
</style>

<div class="container-fluid py-4">

    <div class="page-card">

        <!-- HERO -->
        <div class="hero flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>

                <div class="hero-title">
                    Billings
                </div>

                <div class="hero-sub">
                    Subscription plan details & transaction history
                </div>

            </div>

            <div>

                <a href="{{ route('billings.plans') }}"
                   class="glass-btn inline-flex items-center gap-2">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3 1.343 3 3-1.343 3-3 3m0-12V4m0 16v-2"/>

                    </svg>

                    Subscribe

                </a>

            </div>

        </div>

        <div class="p-4 md:p-6 space-y-6">

            <!-- SUBSCRIPTIONS -->
            <div class="section-card">

                <div class="section-title">
                    Subscription Details
                </div>

                <div class="space-y-4">

                    @forelse($subscriptions as $sub)

                        <div class="sub-card flex-col md:flex-row gap-4">

                            <div>

                                <div class="font-bold text-gray-800 text-lg">
                                    {{ $sub->enterprise->name ?? '-' }}
                                </div>

                                <div class="text-sm text-gray-500 mt-1">

                                    {{ $sub->plan->name ?? '-' }}

                                    <span class="mx-2">•</span>

                                    {{ $sub->starts_at }}
                                    ?
                                    {{ $sub->expires_at }}

                                </div>

                            </div>

                            <div class="text-left md:text-right">

                                <div class="font-extrabold text-xl text-purple-700">
                                    USD {{ number_format($sub->plan->price ?? 0, 2) }}
                                </div>

                                <div class="text-xs text-gray-500 mt-1">
                                    Used Recipients:
                                    {{ number_format($sub->used_recipients) }}
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="empty-state">
                            No subscriptions found
                        </div>

                    @endforelse

                </div>

            </div>

            <!-- FILTERS -->
            <form method="GET"
                  class="section-card grid grid-cols-1 md:grid-cols-3 gap-4">

                <select name="status" class="filter-input">

                    <option value="">Status</option>

                    <option value="pending">
                        Pending
                    </option>

                    <option value="successful">
                        Successful
                    </option>

                    <option value="failed">
                        Failed
                    </option>

                    <option value="cancelled">
                        Cancelled
                    </option>

                </select>

                <select name="method" class="filter-input">

                    <option value="">Payment Method</option>

                    <option value="cash">
                        Cash
                    </option>

                    <option value="card">
                        Card
                    </option>

                </select>

                <button class="btn btn-primary">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         class="w-5 h-5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2l-6 6v6l-4 2v-8L3 6V4z"/>

                    </svg>

                    Filter Transactions

                </button>

            </form>

            <!-- TRANSACTIONS -->
            <div class="section-card">

                <div class="section-title">
                    Transaction History
                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>Enterprise</th>
                                <th>Plan</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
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

                                    <td class="font-bold text-purple-700">
                                        USD {{ number_format($tx->amount, 2) }}
                                    </td>

                                    <td>
                                        {{ ucfirst($tx->payment_method) }}
                                    </td>

                                    <td>

                                        <span class="badge
                                            {{ $tx->status == 'successful'
                                                ? 'badge-green'
                                                : ($tx->status == 'pending'
                                                    ? 'badge-yellow'
                                                    : 'badge-red') }}">

                                            {{ ucfirst($tx->status) }}

                                        </span>

                                    </td>

                                    <td>
                                        {{ $tx->created_at->format('d M Y') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6">

                                        <div class="empty-state">
                                            No transactions found
                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- PAGINATION -->
            <div>
                {{ $transactions->links() }}
            </div>

        </div>

    </div>

</div>

@endsection