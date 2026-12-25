 <!-- HOPE UI -->
    <link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css') }}?v=4.0.0">

    <!-- VITE (TAILWIND / APP CSS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
    :root{
        --lakers-gold:#FDB927;
        --lakers-purple:#552583;
    }

    body{
        background:
            radial-gradient(circle at top right, rgba(85,37,131,0.10), transparent 25%),
            radial-gradient(circle at bottom left, rgba(253,185,39,0.10), transparent 30%),
            #f5f5f7;
        font-family: 'Inter', sans-serif;
    }

    .billing-wrapper{
        padding:30px;
    }

    .hero-section{
        background:linear-gradient(135deg,var(--lakers-purple),#6d28d9,var(--lakers-gold));
        border-radius:28px;
        padding:35px;
        color:white;
        margin-bottom:35px;
        position:relative;
        overflow:hidden;
        box-shadow:0 20px 45px rgba(85,37,131,.18);
    }

    .hero-section::before{
        content:'';
        position:absolute;
        width:260px;
        height:260px;
        border-radius:50%;
        background:rgba(255,255,255,.08);
        top:-100px;
        right:-80px;
    }

    .hero-section::after{
        content:'';
        position:absolute;
        width:180px;
        height:180px;
        border-radius:50%;
        background:rgba(255,255,255,.06);
        bottom:-70px;
        left:-50px;
    }

    .page-title{
        font-size:38px;
        font-weight:900;
        position:relative;
        z-index:2;
    }

    .page-subtitle{
        color:rgba(255,255,255,.85);
        margin-top:10px;
        position:relative;
        z-index:2;
    }

    .back-btn{
        background:rgba(255,255,255,.16);
        backdrop-filter:blur(10px);
        color:white;
        border:1px solid rgba(255,255,255,.2);
        padding:12px 18px;
        border-radius:14px;
        font-weight:700;
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        gap:10px;
        transition:.25s;
        position:relative;
        z-index:2;
    }

    .back-btn:hover{
        background:white;
        color:var(--lakers-purple);
        transform:translateY(-2px);
    }

    .pricing-card{
        background:#fff;
        border-radius:24px;
        padding:32px 24px;
        height:100%;
        border:1px solid #ececec;
        transition:.25s ease;
        position:relative;
        overflow:hidden;
        box-shadow:0 10px 30px rgba(0,0,0,.05);
    }

    .pricing-card:hover{
        transform:translateY(-6px);
        box-shadow:0 20px 40px rgba(85,37,131,.12);
    }

    .pricing-card.featured{
        border:2px solid var(--lakers-gold);
    }

    .plan-name{
        color:var(--lakers-purple);
        font-size:26px;
        font-weight:900;
        margin-top:18px;
    }

    .price{
        font-size:42px;
        font-weight:900;
        color:var(--lakers-purple);
        margin:18px 0 6px;
    }

    .billing-cycle{
        color:#6b7280;
        font-size:14px;
    }

    .feature-list{
        margin-top:25px;
        list-style:none;
        padding:0;
    }

    .feature-list li{
        padding:12px 0;
        border-bottom:1px dashed #ececec;
        font-size:14px;
        color:#4b5563;
        display:flex;
        align-items:center;
        gap:10px;
    }

    .subscribe-btn{
        background:linear-gradient(135deg,var(--lakers-gold),#ffcf57);
        color:var(--lakers-purple);
        border:none;
        padding:14px;
        border-radius:16px;
        width:100%;
        font-weight:800;
        margin-top:28px;
        transition:.2s;
        text-decoration:none;
        display:flex;
        align-items:center;
        justify-content:center;
        gap:10px;
    }

    .subscribe-btn:hover{
        transform:translateY(-2px);
        color:var(--lakers-purple);
        box-shadow:0 10px 25px rgba(253,185,39,.35);
    }

    .contact-btn{
        background:transparent;
        border:2px solid var(--lakers-purple);
        color:var(--lakers-purple);
    }

    .contact-btn:hover{
        background:var(--lakers-purple);
        color:white;
    }

    .popular-badge{
        position:absolute;
        top:18px;
        right:-38px;
        background:var(--lakers-purple);
        color:#fff;
        padding:8px 42px;
        transform:rotate(45deg);
        font-size:12px;
        font-weight:800;
        letter-spacing:.5px;
    }

    .plan-icon{
        width:62px;
        height:62px;
        border-radius:18px;
        background:rgba(85,37,131,.08);
        display:flex;
        align-items:center;
        justify-content:center;
        color:var(--lakers-purple);
    }

    .offer-box{
        background:linear-gradient(135deg,#fff7d6,#ffffff);
        border:1px solid rgba(253,185,39,.4);
        border-radius:22px;
        padding:20px;
        margin-bottom:30px;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:20px;
        flex-wrap:wrap;
    }

    .offer-badge{
        background:var(--lakers-gold);
        color:var(--lakers-purple);
        font-size:12px;
        font-weight:900;
        padding:8px 14px;
        border-radius:999px;
    }

    @media(max-width:768px){

        .billing-wrapper{
            padding:18px;
        }

        .hero-section{
            padding:25px;
        }

        .page-title{
            font-size:30px;
        }

        .price{
            font-size:34px;
        }
    }
</style>

<div class="billing-wrapper">

    <div class="hero-section flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <div>

            <h1 class="page-title">
                Subscription Plans
            </h1>

            <p class="page-subtitle">
                Choose the perfect subscription package for your enterprise campaigns and analytics.
            </p>

        </div>

        <div>

            <a href="{{ route('billings.index') }}"
               class="back-btn">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M15 19l-7-7 7-7" />

                </svg>

                Back

            </a>

        </div>

    </div>

    <div class="offer-box">

        <div class="flex items-center gap-4">

            <div class="plan-icon">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-8 h-8"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M13 10V3L4 14h7v7l9-11h-7z"/>

                </svg>

            </div>

            <div>

                <div class="offer-badge mb-2">
                    LIMITED OFFER
                </div>

                <h3 class="text-2xl font-extrabold text-purple-900">
                    Get Premium Analytics & Priority Support
                </h3>

                <p class="text-gray-600 mt-1">
                    Subscribe today and unlock enterprise-grade survey tools with advanced reporting.
                </p>

            </div>

        </div>

    </div>

         @if (session('success'))
    <div class="alert alert-success custom-alert mb-4">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger custom-alert mb-4">
        {{ session('error') }}
    </div>
@endif

@if (session('info'))
    <div class="alert alert-info custom-alert mb-4">
        {{ session('info') }}
    </div>
@endif

@if (session('warning'))
    <div class="alert alert-warning custom-alert mb-4">
        {{ session('warning') }}
    </div>
@endif
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-7">

        @foreach($plans as $plan)

            <div class="pricing-card {{ $loop->iteration == 2 ? 'featured' : '' }}">

                @if($loop->iteration == 2)
                    <div class="popular-badge">
                        POPULAR
                    </div>
                @endif

                <div class="plan-icon">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-8 h-8"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3 1.343 3 3-1.343 3-3 3m0-12V4m0 16v-2"/>

                    </svg>

                </div>

                <h3 class="plan-name">
                    {{ $plan->name }}
                </h3>

                <div class="price">
                    USD {{ number_format($plan->price, 2) }}
                </div>

                <p class="billing-cycle">
                    {{ $plan->duration_days }} Days Access
                </p>

                <hr class="my-6">

                <ul class="feature-list">

                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5 text-green-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        {{ number_format($plan->recipient_limit) }} Recipient Limit
                    </li>

                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5 text-green-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        Full Survey Access
                    </li>

                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5 text-green-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        Email, WhatsApp & SMS Support
                    </li>

                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5 text-green-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        Analytics Dashboard
                    </li>

                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5 text-green-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        Enterprise Support
                    </li>

                </ul>

                <a href="{{ route('billings.subscribe', $plan->id) }}"
                   class="subscribe-btn">

                    Subscribe Now

                </a>

            </div>

        @endforeach

        <div class="pricing-card">

            <div class="plan-icon">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-8 h-8"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M19 11H5m14-7H5m14 14H5"/>

                </svg>

            </div>

            <h3 class="plan-name">
                Enterprise
            </h3>

            <div class="price">
                Custom
            </div>

            <p class="billing-cycle">
                Contact us
            </p>

            <hr class="my-6">

            <ul class="feature-list">

                <li>Unlimited surveys</li>
                <li>All channels</li>
                <li>Custom analytics</li>
                <li>24/7 dedicated support</li>
                <li>SLA agreement</li>

            </ul>

            <a href="#contact"
               class="subscribe-btn contact-btn">

                Contact Sales

            </a>

        </div>

    </div>

</div>