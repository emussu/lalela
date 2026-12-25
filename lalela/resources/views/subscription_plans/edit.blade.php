@extends('dashboard.layout')

@section('content')

<style>
    :root{
        --lakers-gold:#FDB927;
        --lakers-purple:#552583;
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
        background:linear-gradient(135deg,var(--lakers-purple),#6d28d9,var(--lakers-gold));
        padding:30px;
        position:relative;
        overflow:hidden;
        color:white;
    }

    .hero-header::before,
    .hero-header::after{
        content:'';
        position:absolute;
        border-radius:50%;
        background:rgba(255,255,255,0.08);
    }

    .hero-header::before{
        width:200px;height:200px;top:-60px;right:-60px;
    }

    .hero-header::after{
        width:160px;height:160px;bottom:-50px;left:-40px;
        background:rgba(255,255,255,0.05);
    }

    .hero-title{
        font-size:30px;
        font-weight:900;
        margin-bottom:5px;
        position:relative;
        z-index:2;
    }

    .hero-subtitle{
        font-size:13px;
        opacity:.85;
        position:relative;
        z-index:2;
    }

    .glass-btn{
        background:rgba(255,255,255,0.12);
        border:1px solid rgba(255,255,255,0.2);
        color:white;
        padding:10px 16px;
        border-radius:14px;
        font-weight:700;
        display:inline-flex;
        align-items:center;
        gap:8px;
        text-decoration:none;
        transition:.3s;
        position:relative;
        z-index:2;
    }

    .glass-btn:hover{
        background:white;
        color:var(--lakers-purple);
        transform:translateY(-2px);
    }

    .form-card{
        padding:30px;
    }

    .form-label{
        font-weight:700;
        font-size:13px;
        color:#374151;
    }

    .form-control{
        border-radius:14px;
        border:1px solid #e5e7eb;
        padding:12px 14px;
        transition:.3s;
    }

    .form-control:focus{
        border-color:var(--lakers-purple);
        box-shadow:0 0 0 3px rgba(85,37,131,0.12);
    }

    .submit-btn{
        background:linear-gradient(135deg,var(--lakers-purple),#6d28d9);
        color:white;
        border:none;
        padding:12px 18px;
        border-radius:14px;
        font-weight:800;
        display:inline-flex;
        align-items:center;
        gap:8px;
        transition:.3s;
    }

    .submit-btn:hover{
        transform:translateY(-2px);
        opacity:.95;
    }
</style>

<div class="container-fluid py-4">

    <div class="page-card">

        <!-- HEADER -->
        <div class="hero-header d-flex justify-content-between align-items-center">

            <div>

                <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill"
                     style="background:rgba(255,255,255,0.12); font-size:12px; font-weight:700;">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4 h-4"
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

                    Edit Plan

                </div>

                <h1 class="hero-title">
                    Subscription Plan
                </h1>

                <p class="hero-subtitle">
                    Update pricing, limits and billing configuration
                </p>

            </div>

            <a href="{{ route('subscription-plans.index') }}"
               class="glass-btn">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>

                Back

            </a>

        </div>

        <!-- FORM -->
        <div class="form-card">

            <form action="{{ route('subscription-plans.update', $plan->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                @include('subscription_plans.form')

                <div class="mt-4">

                    <button type="submit" class="submit-btn">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        Update Plan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection