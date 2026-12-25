@extends('dashboard.layout')

@section('content')

<style>
    :root {
        --lakers-gold: #FDB927;
        --lakers-purple: #552583;
    }

    .lakers-btn {
        background: var(--lakers-gold);
        color: var(--lakers-purple);
        font-weight: 700;
        transition: 0.2s;
    }

    .lakers-btn:hover {
        background: #e6a800;
        transform: translateY(-1px);
    }

    .lakers-card {
        border-left: 6px solid var(--lakers-gold);
        border-radius: 16px;
    }

    .lakers-title {
        color: var(--lakers-purple);
    }

    .lakers-input,
    .lakers-select {
        border: 1px solid #ddd;
        border-radius: 12px;
        padding: 12px 14px;
        width: 100%;
        outline: none;
        transition: 0.2s;
        background: #fff;
    }

    .lakers-input:focus,
    .lakers-select:focus {
        border-color: var(--lakers-purple);
        box-shadow: 0 0 0 3px rgba(85, 37, 131, 0.15);
    }

    .lakers-btn-primary {
        background: var(--lakers-purple);
        color: white;
        font-weight: 700;
        transition: 0.2s;
    }

    .lakers-btn-primary:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        display: block;
    }

    .info-card {
        background: #faf7ff;
        border: 1px solid #ede9fe;
        border-radius: 14px;
        padding: 16px;
    }

    .badge-active {
        background: #dcfce7;
        color: #166534;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-suspended {
        background: #fee2e2;
        color: #991b1b;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .error-text {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }

    .readonly-box {
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px;
        font-size: 14px;
        color: #4b5563;
        word-break: break-all;
    }

    .assigned-user {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 14px;
    }

    @media(max-width: 640px) {
        .mobile-padding {
            padding: 16px;
        }
    }
</style>

<div class="flex-1 overflow-y-auto p-4 md:p-8">

    <div class="flex items-start justify-center">

        <div class="bg-white w-full max-w-3xl p-6 md:p-8 rounded-2xl shadow-lg lakers-card mobile-padding">

            <!-- Header -->
            <div class="mb-8">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold lakers-title">
                            Edit Enterprise
                        </h2>

                        <p class="text-gray-500 text-sm mt-1">
                            Update enterprise information, subscription and assigned user
                        </p>
                    </div>

                    <a href="{{ route('enterprises.index') }}"
                       class="text-sm font-semibold text-purple-700 hover:underline">
                        ? Back to Enterprises
                    </a>

                </div>

            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                    <ul class="text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $subscription = $enterprise->subscriptions->first();
                $plan = $subscription?->plan;
            @endphp

           <!-- Enterprise Info -->
<div class="info-card mb-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <!-- Subscription -->
        <div>

            <p class="text-xs uppercase text-gray-500 mb-1">
                Current Subscription
            </p>

            @if($plan)

                <div class="font-semibold text-purple-700">
                    {{ $plan->name }}
                </div>

                <div class="text-sm text-gray-500 mt-1">
                    USD {{ number_format($plan->price, 2) }}
                    • {{ $plan->duration_days }} Days
                </div>

            @else

                <span class="text-gray-400">
                    No Active Plan
                </span>

            @endif

        </div>

        <!-- Status -->
        <div>

            <p class="text-xs uppercase text-gray-500 mb-1">
                Subscription Status
            </p>

            @if($enterprise->status == 'active')

                <span class="badge-active">
                    Active
                </span>

            @else

                <span class="badge-suspended">
                    Suspended
                </span>

            @endif

            @if($subscription)

                <div class="text-sm text-gray-500 mt-2">
                    Expires:
                    {{ \Carbon\Carbon::parse($subscription->expires_at)->format('d M Y') }}
                </div>

            @endif

        </div>

    </div>

</div>
            <!-- Form -->
            <form method="POST"
                  action="{{ route('enterprises.update', $enterprise) }}"
                  class="space-y-6">

                @csrf
                @method('PUT')

                <!-- Enterprise Name -->
                <div>

                    <label class="form-label">
                        Enterprise Name
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $enterprise->name) }}"
                           class="lakers-input"
                           required>

                    @error('name')
                        <div class="error-text">
                            {{ $message }}
                        </div>
                    @enderror

                </div>
                <!-- Status -->
                <div>

                    <label class="form-label">
                        Enterprise Status
                    </label>

                    <select name="status"
                            class="lakers-select"
                            required>

                        <option value="active"
                            {{ old('status', $enterprise->status) == 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="suspended"
                            {{ old('status', $enterprise->status) == 'suspended' ? 'selected' : '' }}>
                            Suspended
                        </option>

                    </select>

                </div>

                <!-- Subscription Plan -->
                <div>

                    <label class="form-label">
                        Subscription Plan
                    </label>

                    <select name="subscription_plan_id"
                            id="subscription_plan_id"
                            class="lakers-select">

                        <option value="">
                            Select Subscription Plan
                        </option>

                        @foreach($plans as $item)

                            <option value="{{ $item->id }}"
                                    data-price="{{ $item->price }}"
                                    data-duration="{{ $item->duration_days }}"
                                    {{ $plan && $plan->id == $item->id ? 'selected' : '' }}>

                                {{ $item->name }}
                                - USD {{ number_format($item->price, 2) }}
                                - {{ $item->duration_days }} Days

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Plan Preview -->
                <div id="planPreview"
                     class="info-card hidden">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>

                            <p class="text-xs uppercase text-gray-500 mb-1">
                                Plan Amount
                            </p>

                            <p id="planPrice"
                               class="text-xl font-bold text-purple-700">
                                --
                            </p>

                        </div>

                        <div>

                            <p class="text-xs uppercase text-gray-500 mb-1">
                                Validity Period
                            </p>

                            <p id="planDuration"
                               class="text-lg font-semibold text-gray-700">
                                --
                            </p>

                        </div>

                    </div>

                    <div class="mt-4 text-sm text-gray-500">

                        Updating the subscription will create a

                        <span class="font-semibold text-green-600">
                            CASH transaction
                        </span>

                        in USD currency.

                    </div>

                </div>

                <!-- API Key -->
                <div>

                    <label class="form-label">
                        API Key
                    </label>

                    <div class="readonly-box">
                        {{ $enterprise->api_key }}
                    </div>

                </div>

                <!-- Slug -->
                <div>

                    <label class="form-label">
                        Slug
                    </label>

                    <div class="readonly-box">
                        {{ $enterprise->slug }}
                    </div>

                </div>

                <!-- Buttons -->
                <div class="pt-4 flex flex-col sm:flex-row gap-3 sm:justify-between">

                    <a href="{{ url()->previous() }}"
                       class="px-5 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 text-center">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl lakers-btn-primary">
                        Update Enterprise
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
    const planSelect = document.getElementById('subscription_plan_id');
    const planPreview = document.getElementById('planPreview');
    const planPrice = document.getElementById('planPrice');
    const planDuration = document.getElementById('planDuration');

    function updatePlanPreview() {

        const selected = planSelect.options[planSelect.selectedIndex];

        const price = selected.getAttribute('data-price');
        const duration = selected.getAttribute('data-duration');

        if (price && duration) {

            planPreview.classList.remove('hidden');

            planPrice.innerHTML = 'USD ' + parseFloat(price).toFixed(2);

            planDuration.innerHTML = duration + ' Days';

        } else {

            planPreview.classList.add('hidden');

        }
    }

    planSelect.addEventListener('change', updatePlanPreview);

    updatePlanPreview();
</script>

@endsection