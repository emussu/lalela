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
    }

    .badge-green{
        background:rgba(34,197,94,0.15);
        color:#15803d;
    }

    .badge-red{
        background:rgba(239,68,68,0.15);
        color:#b91c1c;
    }

    .badge-purple{
        background:rgba(85,37,131,0.12);
        color:var(--lakers-purple);
    }

    .badge-gold{
        background:rgba(253,185,39,0.15);
        color:#9a6700;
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
                Enterprise Subscriptions
            </div>

            <div class="hero-sub">
                Monitor usage, plans, limits and subscription lifecycle
            </div>

        </div>

        <!-- FILTERS -->
        <div class="filter-card mx-4">

            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">

                <input type="text"
                       name="enterprise"
                       value="{{ request('enterprise') }}"
                       placeholder="Enterprise name"
                       class="input">

                <input type="text"
                       name="plan"
                       value="{{ request('plan') }}"
                       placeholder="Plan name"
                       class="input">

                <select name="status" class="input">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
                    <option value="expired" {{ request('status')=='expired'?'selected':'' }}>Expired</option>
                </select>

                <input type="date"
                       name="from"
                       value="{{ request('from') }}"
                       class="input">

                <input type="date"
                       name="to"
                       value="{{ request('to') }}"
                       class="input">

                <div class="flex gap-2 md:col-span-5">

                    <button class="btn btn-primary">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2l-6 6v6l-4 2v-8L3 6V4z"/>
                        </svg>

                        Filter

                    </button>

                    <a href="{{ route('enterprise_subscriptions.index') }}"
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
                            <th>Limit</th>
                            <th>Used</th>
                            <th>Remaining</th>
                            <th>Start</th>
                            <th>Expiry</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($subscriptions as $sub)

                            @php
                                $limit = $sub->plan->recipient_limit ?? 0;
                                $used = $sub->used_recipients;
                                $remaining = $limit - $used;
                            @endphp

                            <tr>

                                <td class="font-semibold">
                                    {{ $sub->enterprise->name ?? 'N/A' }}
                                </td>

                                <td>
                                    <span class="badge badge-purple">
                                        {{ $sub->plan->name ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-gold">
                                        {{ number_format($limit) }}
                                    </span>
                                </td>

                                <td>
                                    {{ number_format($used) }}
                                </td>

                                <td>
                                    <span class="badge {{ $remaining > 0 ? 'badge-green' : 'badge-red' }}">
                                        {{ number_format($remaining) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $sub->starts_at ? \Carbon\Carbon::parse($sub->starts_at)->format('d M Y') : '-' }}
                                </td>

                                <td>
                                    {{ $sub->expires_at ? \Carbon\Carbon::parse($sub->expires_at)->format('d M Y') : '-' }}
                                </td>

                                <td>
                                    @if($sub->status == 'active')
                                        <span class="badge badge-green">

                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5 13l4 4L19 7"/>
                                            </svg>

                                            Active
                                        </span>
                                    @else
                                        <span class="badge badge-red">
                                            {{ ucfirst($sub->status) }}
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <div class="p-4">
            {{ $subscriptions->links() }}
        </div>

    </div>

</div>

@endsection