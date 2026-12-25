@extends('dashboard.layout')

@section('content')

<style>
    :root{
        --lakers-gold:#FDB927;
        --lakers-purple:#552583;
        --lakers-dark:#1a1a1a;
        --lakers-light:#faf7ff;
        --border:#ece5ff;
    }

    body{
        background:
            radial-gradient(circle at top right, rgba(253,185,39,0.12), transparent 25%),
            radial-gradient(circle at bottom left, rgba(85,37,131,0.10), transparent 30%),
            #f5f5f7;
    }

    .page-card{
        background:rgba(255,255,255,0.92);
        backdrop-filter:blur(10px);
        border-radius:28px;
        border:1px solid rgba(255,255,255,0.4);
        box-shadow:0 20px 45px rgba(85,37,131,0.08);
        overflow:hidden;
    }

    .hero-header{
        background:
            linear-gradient(135deg,
            var(--lakers-purple) 0%,
            #6d28d9 50%,
            var(--lakers-gold) 100%);
        padding:35px;
        position:relative;
        overflow:hidden;
    }

    .hero-header::before{
        content:'';
        position:absolute;
        width:250px;
        height:250px;
        border-radius:50%;
        background:rgba(255,255,255,0.08);
        top:-80px;
        right:-70px;
    }

    .hero-header::after{
        content:'';
        position:absolute;
        width:180px;
        height:180px;
        border-radius:50%;
        background:rgba(255,255,255,0.05);
        bottom:-60px;
        left:-40px;
    }

    .hero-title{
        font-size:34px;
        font-weight:900;
        color:white;
        margin-bottom:6px;
        position:relative;
        z-index:2;
    }

    .hero-subtitle{
        color:rgba(255,255,255,0.85);
        font-size:14px;
        position:relative;
        z-index:2;
    }

    .glass-btn{
        background:rgba(255,255,255,0.12);
        color:white;
        border:1px solid rgba(255,255,255,0.18);
        border-radius:16px;
        padding:12px 20px;
        font-weight:700;
        transition:.3s ease;
        backdrop-filter:blur(8px);
        position:relative;
        z-index:2;
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        gap:10px;
    }

    .glass-btn:hover{
        background:white;
        color:var(--lakers-purple);
        transform:translateY(-2px);
    }

    .custom-alert{
        border:none;
        border-radius:18px;
        padding:16px 18px;
        font-weight:600;
        box-shadow:0 8px 20px rgba(0,0,0,0.04);
    }

    .table-wrapper{
        padding:30px;
    }

    .custom-table{
        border-collapse:separate;
        border-spacing:0 14px;
    }

    .custom-table thead th{
        border:none;
        background:#f6f1ff;
        color:var(--lakers-purple);
        font-size:13px;
        text-transform:uppercase;
        letter-spacing:.6px;
        padding:16px;
        font-weight:800;
        white-space:nowrap;
    }

    .custom-table thead th:first-child{
        border-radius:14px 0 0 14px;
    }

    .custom-table thead th:last-child{
        border-radius:0 14px 14px 0;
    }

    .custom-table tbody tr{
        background:white;
        box-shadow:0 8px 18px rgba(0,0,0,0.04);
        transition:.3s ease;
    }

    .custom-table tbody tr:hover{
        transform:translateY(-3px);
        box-shadow:0 15px 30px rgba(85,37,131,0.10);
    }

    .custom-table tbody td{
        border:none;
        padding:18px 16px;
        vertical-align:middle;
    }

    .custom-table tbody td:first-child{
        border-radius:18px 0 0 18px;
    }

    .custom-table tbody td:last-child{
        border-radius:0 18px 18px 0;
    }

    .plan-name{
        font-size:16px;
        font-weight:800;
        color:#111827;
    }

    .plan-slug{
        color:#6b7280;
        font-size:12px;
    }

    .price-text{
        font-size:18px;
        font-weight:900;
        color:var(--lakers-purple);
    }

    .custom-badge{
        padding:8px 14px;
        border-radius:999px;
        font-size:12px;
        font-weight:800;
        display:inline-flex;
        align-items:center;
        gap:6px;
        white-space:nowrap;
    }

    .badge-gold{
        background:rgba(253,185,39,0.18);
        color:#9a6700;
    }

    .badge-purple{
        background:rgba(85,37,131,0.12);
        color:var(--lakers-purple);
    }

    .badge-success{
        background:rgba(34,197,94,0.14);
        color:#15803d;
    }

    .badge-danger{
        background:rgba(239,68,68,0.14);
        color:#b91c1c;
    }

    .action-btn{
        border:none;
        border-radius:12px;
        padding:9px 14px;
        font-size:13px;
        font-weight:700;
        transition:.3s ease;
        display:inline-flex;
        align-items:center;
        gap:8px;
    }

    .btn-edit{
        background:linear-gradient(135deg,#facc15,#f59e0b);
        color:#111827;
        text-decoration:none;
    }

    .btn-delete{
        background:linear-gradient(135deg,#ef4444,#dc2626);
        color:white;
    }

    .action-btn:hover{
        transform:translateY(-2px);
        opacity:.92;
    }

    .empty-state{
        padding:70px 20px;
        text-align:center;
    }

    .empty-icon{
        width:90px;
        height:90px;
        border-radius:50%;
        background:linear-gradient(135deg,var(--lakers-purple),var(--lakers-gold));
        display:flex;
        align-items:center;
        justify-content:center;
        color:white;
        margin:auto;
        margin-bottom:20px;
    }

    .pagination{
        gap:8px;
    }

    .page-link{
        border:none !important;
        border-radius:12px !important;
        color:var(--lakers-purple);
        font-weight:700;
        padding:10px 16px;
    }

    .page-item.active .page-link{
        background:linear-gradient(135deg,var(--lakers-purple),#7c3aed);
        color:white;
    }

    svg{
        width:18px;
        height:18px;
    }

    @media(max-width:768px){

        .hero-header{
            padding:25px;
        }

        .hero-title{
            font-size:26px;
        }

        .table-wrapper{
            padding:18px;
        }

        .custom-table{
            min-width:950px;
        }
    }
</style>

<div class="container-fluid py-4">

    <div class="page-card">

        <!-- HEADER -->
        <div class="hero-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">

            <div>

                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-3"
                     style="background:rgba(255,255,255,0.12); color:white; font-size:13px; font-weight:700;">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 17v-2a4 4 0 014-4h6"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M13 7V3m0 0L9 7m4-4l4 4"/>
                    </svg>

                    Premium Dashboard

                </div>

                <h1 class="hero-title">
                    Subscription Plans
                </h1>

                <p class="hero-subtitle mb-0">
                    Manage plans, pricing tiers, enterprise subscriptions and billing cycles
                </p>

            </div>

            <a href="{{ route('subscription-plans.create') }}"
               class="glass-btn">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 4v16m8-8H4"/>
                </svg>

                Add New Plan

            </a>

        </div>

        <!-- BODY -->
        <div class="table-wrapper">

            @if(session('success'))
                <div class="alert alert-success custom-alert mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger custom-alert mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table custom-table align-middle">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Plan</th>
                            <th>Price</th>
                            <th>Recipient Limit</th>
                            <th>Billing Cycle</th>
                            <th>Enterprises</th>
                            <th>Status</th>
                            <th width="190">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($plans as $plan)

                            <tr>

                                <td>
                                    <strong>#{{ $plan->id }}</strong>
                                </td>

                                <td>

                                    <div class="plan-name">
                                        {{ $plan->name }}
                                    </div>

                                    <div class="plan-slug">
                                        {{ $plan->slug }}
                                    </div>

                                </td>

                                <td>

                                    <div class="price-text">
                                        K{{ number_format($plan->price, 2) }}
                                    </div>

                                </td>

                                <td>

                                    <span class="custom-badge badge-purple">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="2">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M17 20h5V4H2v16h5"/>
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M9 20h6"/>
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M12 16v4"/>
                                        </svg>

                                        {{ number_format($plan->recipient_limit) }}

                                    </span>

                                </td>

                                <td>

                                    <span class="custom-badge badge-gold">

                                        {{
                                            match($plan->duration_days) {
                                                7 => 'Weekly',
                                                30 => 'Monthly',
                                                90 => 'Quarterly',
                                                365 => 'Yearly',
                                                default => $plan->duration_days . ' Days'
                                            }
                                        }}

                                    </span>

                                </td>

                                <td>

                                    <span class="custom-badge badge-purple">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="2">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M3 21h18"/>
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M5 21V7l8-4v18"/>
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M19 21V11l-6-4"/>
                                        </svg>

                                        {{ $plan->enterprises_count }}

                                    </span>

                                </td>

                                <td>

                                    @if($plan->is_active == '1')

                                        <span class="custom-badge badge-success">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="2">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M5 13l4 4L19 7"/>
                                            </svg>

                                            Active

                                        </span>

                                    @else

                                        <span class="custom-badge badge-danger">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="2">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M6 18L18 6M6 6l12 12"/>
                                            </svg>

                                            Inactive

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="d-flex gap-2">

                                        <a href="{{ route('subscription-plans.edit', $plan->id) }}"
                                           class="action-btn btn-edit">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="2">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>

                                            Edit

                                        </a>

                                        <form action="{{ route('subscription-plans.destroy', $plan->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this plan?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="action-btn btn-delete">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     fill="none"
                                                     viewBox="0 0 24 24"
                                                     stroke="currentColor"
                                                     stroke-width="2">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/>
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          d="M10 11v6"/>
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          d="M14 11v6"/>
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          d="M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                                </svg>

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8">

                                    <div class="empty-state">

                                        <div class="empty-icon">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="w-10 h-10"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="2">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6"/>

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M4 13h16v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6z"/>

                                            </svg>

                                        </div>

                                        <h4 class="fw-bold mb-2">
                                            No Subscription Plans
                                        </h4>

                                        <p class="text-muted mb-0">
                                            Create your first subscription plan to get started.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-4">
                {{ $plans->links() }}
            </div>

        </div>

    </div>

</div>

@endsection