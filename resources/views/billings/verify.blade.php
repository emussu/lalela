@extends('dashboard.layout')

@section('content')

<style>
    :root{
        --lakers-gold:#FDB927;
        --lakers-purple:#552583;
    }

    .verify-card{
        background:#fff;
        border-radius:24px;
        padding:40px;
        max-width:700px;
        margin:auto;
        text-align:center;
        box-shadow:0 10px 35px rgba(0,0,0,.08);
    }

    .success-icon{
        width:100px;
        height:100px;
        border-radius:999px;
        background:#dcfce7;
        color:#15803d;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:50px;
        margin:auto;
    }

    .pending-icon{
        width:100px;
        height:100px;
        border-radius:999px;
        background:#fef9c3;
        color:#a16207;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:50px;
        margin:auto;
    }

    .failed-icon{
        width:100px;
        height:100px;
        border-radius:999px;
        background:#fee2e2;
        color:#b91c1c;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:50px;
        margin:auto;
    }
</style>

<div class="p-6 md:p-10">

    <div class="verify-card">

        @if(session('success'))

            <div class="success-icon">
                ?
            </div>

            <h2 class="text-4xl font-black text-green-700 mt-6">
                Payment Successful
            </h2>

            <p class="text-gray-500 mt-4">
                Your subscription has been activated successfully.
            </p>

        @elseif(session('error'))

            <div class="failed-icon">
                ?
            </div>

            <h2 class="text-4xl font-black text-red-700 mt-6">
                Payment Failed
            </h2>

            <p class="text-gray-500 mt-4">
                Your transaction could not be completed.
            </p>

        @else

            <div class="pending-icon">
                ?
            </div>

            <h2 class="text-4xl font-black text-yellow-600 mt-6">
                Payment Pending
            </h2>

            <p class="text-gray-500 mt-4">
                We are waiting for payment confirmation.
            </p>

        @endif

        <div class="mt-8">

            <a href="{{ route('billings.plans') }}"
               class="inline-block px-8 py-4 rounded-xl bg-purple-800 text-white font-bold">
                Back to Plans
            </a>

        </div>

    </div>

</div>

@endsection