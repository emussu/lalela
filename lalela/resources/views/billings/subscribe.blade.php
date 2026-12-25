<!-- HOPE UI -->
<link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css') }}?v=4.0.0">

@vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
    :root{
        --lakers-gold:#FDB927;
        --lakers-purple:#552583;
    }

    body{
        background:
            radial-gradient(circle at top right, rgba(85,37,131,0.10), transparent 25%),
            radial-gradient(circle at bottom left, rgba(253,185,39,0.12), transparent 30%),
            #f5f5f7;
    }

    .payment-card{
        background:#fff;
        border-radius:24px;
        padding:30px;
        box-shadow:0 10px 35px rgba(0,0,0,.08);
    }

    .section-title{
        color:var(--lakers-purple);
        font-weight:800;
        font-size:22px;
    }

    .plan-box{
        background:linear-gradient(135deg, rgba(85,37,131,0.04), rgba(253,185,39,0.06));
        border:1px solid #ede9fe;
        border-radius:18px;
        padding:20px;
        margin-top:15px;
    }

    .plan-name{
        font-size:22px;
        font-weight:900;
        color:var(--lakers-purple);
    }

    .plan-price{
        font-size:36px;
        font-weight:900;
        margin-top:10px;
        color:var(--lakers-gold);
    }

    .plan-duration{
        color:#6b7280;
        font-size:14px;
    }

    .feature-item{
        display:flex;
        align-items:center;
        gap:10px;
        font-size:14px;
        color:#374151;
        margin-top:12px;
    }

    .feature-icon{
        width:34px;
        height:34px;
        display:flex;
        align-items:center;
        justify-content:center;
        background:rgba(85,37,131,0.08);
        border-radius:10px;
        color:var(--lakers-purple);
    }

    .input{
        width:100%;
        border:1px solid #ddd;
        border-radius:14px;
        padding:13px 15px;
        outline:none;
    }

    .input:focus{
        border-color:var(--lakers-purple);
        box-shadow:0 0 0 3px rgba(85,37,131,.15);
    }

    .btn-purple{
        background:var(--lakers-purple);
        color:white;
        border:none;
        padding:14px;
        border-radius:14px;
        font-weight:800;
        width:100%;
        margin-top:15px;
        transition:.2s;
    }

    .btn-purple:hover{
        background:#4a1f72;
    }

    .btn-gold{
        background:var(--lakers-gold);
        color:var(--lakers-purple);
        border:none;
        padding:14px;
        border-radius:14px;
        font-weight:900;
        width:100%;
        margin-top:15px;
        transition:.2s;
    }

    .btn-gold:hover{
        filter:brightness(0.95);
    }

    .back-btn{
        display:inline-flex;
        align-items:center;
        gap:6px;
        margin-bottom:15px;
        font-weight:700;
        color:var(--lakers-purple);
        text-decoration:none;
    }

    .hidden{ display:none; }

    .method-box{
        display:flex;
        gap:15px;
        margin-bottom:20px;
    }

    .method-card{
        flex:1;
        border:2px solid #eee;
        padding:15px;
        border-radius:16px;
        cursor:pointer;
        text-align:center;
        font-weight:800;
        transition:.2s;
        display:flex;
        flex-direction:column;
        align-items:center;
        gap:6px;
    }

    .method-card svg{
        width:22px;
        height:22px;
    }

    .method-card.active{
        border-color:var(--lakers-purple);
        background:rgba(85,37,131,0.06);
        color:var(--lakers-purple);
    }

    .method-card:hover{
        border-color:var(--lakers-gold);
    }
</style>

<div class="p-6 md:p-10">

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

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- PLAN -->
        <div class="payment-card">

            <h2 class="section-title">
                Selected Plan
            </h2>

            <div class="plan-box">

                <div class="plan-name">
                    {{ $plan->name }}
                </div>

                <div class="plan-price">
                    USD {{ number_format($plan->price, 2) }}
                </div>

                <div class="plan-duration">
                    {{ $plan->duration_days }} Days Access
                </div>

                <div class="mt-8 space-y-1">

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 7h18M3 12h18M3 17h18"/>
                            </svg>
                        </div>
                        <span>{{ number_format($plan->recipient_limit) }} Recipients</span>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span>Full Dashboard Access</span>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16h6"/>
                            </svg>
                        </div>
                        <span>WhatsApp + SMS Integration</span>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 19V6l-2 2m2-2l2 2"/>
                            </svg>
                        </div>
                        <span>Advanced Analytics</span>
                    </div>

                </div>

            </div>

        </div>

        <!-- PAYMENT -->
        <div class="payment-card">

            <h2 class="section-title mb-4">
                Choose Payment Method
            </h2>

            <!-- METHOD SELECT -->
            <div class="method-box">

                <div class="method-card active" onclick="showMethod('mobile')">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 18h.01M8 4h8a2 2 0 012 2v12a2 2 0 01-2 2H8a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                    </svg>
                    Mobile Money
                </div>

                <div class="method-card" onclick="showMethod('card')">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 10h18M7 15h.01M11 15h2"/>
                    </svg>
                    Card Payment
                </div>

            </div>

            <!-- MOBILE MONEY -->
            <form id="mobileForm"
                  method="POST"
                  action="{{ route('billings.mobile-money') }}">

                @csrf

                <input type="hidden" name="subscription_plan_id" value="{{ $plan->id }}">

                <input type="text" name="phone" class="input" placeholder="097XXXXXXX" required>

                <select name="operator" class="input mt-3" required>
                    <option value="">Select Operator</option>
                    <option value="airtel">Airtel</option>
                    <option value="mtn">MTN</option>
                    <option value="zamtel">Zamtel</option>
                </select>

                <button class="btn-gold">
                    Pay with Mobile Money
                </button>

            </form>

            <!-- CARD -->
            <form id="cardForm"
                  method="POST"
                  action="{{ route('billings.card-payment') }}"
                  class="hidden">

                @csrf

                <input type="hidden" name="subscription_plan_id" value="{{ $plan->id }}">

                <input type="text" name="first_name" class="input" placeholder="First Name" required>
                <input type="text" name="last_name" class="input mt-3" placeholder="Last Name" required>
                <input type="email" name="email" class="input mt-3" placeholder="Email" required>
                <input type="text" name="card_number" class="input mt-3" placeholder="Card Number" required>

                <div class="grid grid-cols-3 gap-3 mt-3">
                    <input type="text" name="expiry_month" class="input" placeholder="MM">
                    <input type="text" name="expiry_year" class="input" placeholder="YYYY">
                    <input type="text" name="cvv" class="input" placeholder="CVV">
                </div>

                <button class="btn-purple">
                    Pay with Card
                </button>

            </form>

        </div>

    </div>

</div>

<script>
function showMethod(type){
    document.getElementById('mobileForm').classList.add('hidden');
    document.getElementById('cardForm').classList.add('hidden');

    document.querySelectorAll('.method-card').forEach(el => el.classList.remove('active'));

    if(type === 'mobile'){
        document.getElementById('mobileForm').classList.remove('hidden');
        document.querySelectorAll('.method-card')[0].classList.add('active');
    } else {
        document.getElementById('cardForm').classList.remove('hidden');
        document.querySelectorAll('.method-card')[1].classList.add('active');
    }
}
</script>