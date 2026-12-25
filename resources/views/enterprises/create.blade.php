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

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        display: block;
    }

    .plan-card {
        background: #faf7ff;
        border: 1px solid #ede9fe;
        border-radius: 12px;
        padding: 12px;
    }

    .plan-price {
        color: var(--lakers-purple);
        font-weight: bold;
    }

    .error-text {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }

    @media(max-width: 640px) {
        .mobile-padding {
            padding: 16px;
        }
    }
</style>

<div class="flex-1 overflow-y-auto p-4 md:p-8">

    <div class="flex items-start justify-center">

        <div class="bg-white w-full max-w-2xl p-6 md:p-8 rounded-2xl shadow-lg lakers-card mobile-padding">

            <!-- Header -->
            <div class="mb-8">

                <div class="flex items-center justify-between flex-wrap gap-3">

                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold lakers-title">
                            Create Enterprise
                        </h2>

                        <p class="text-gray-500 text-sm mt-1">
                            Add a new enterprise and assign a subscription plan
                        </p>
                    </div>

                    <a href="{{ route('enterprises.index') }}"
                       class="text-sm font-semibold text-purple-700 hover:underline">
                        ? Back to List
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

            <!-- Form -->
            <form method="POST"
                  action="{{ route('enterprises.store') }}"
                  class="space-y-6">

                @csrf

                <!-- Enterprise Name -->
                <div>
                    <label class="form-label">
                        Enterprise Name
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="lakers-input"
                           placeholder="Enter enterprise name"
                           required>

                    @error('name')
                        <div class="error-text">{{ $message }}</div>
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

                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>
                            Suspended
                        </option>

                    </select>

                    @error('status')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Subscription Plan -->
                <div>

                    <label class="form-label">
                        Subscription Plan
                    </label>

                    <select name="subscription_plan_id"
                            id="subscription_plan_id"
                            class="lakers-select"
                            required>

                        <option value="">
                            Select Subscription Plan
                        </option>

                        @foreach($plans as $plan)

                            <option value="{{ $plan->id }}"
                                    data-price="{{ $plan->price }}"
                                    data-duration="{{ $plan->duration_days }}"
                                    {{ old('subscription_plan_id') == $plan->id ? 'selected' : '' }}>

                                {{ $plan->name }}
                                - USD {{ number_format($plan->price, 2) }}
                                - {{ $plan->duration_days }} Days

                            </option>

                        @endforeach

                    </select>

                    @error('subscription_plan_id')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

                <!-- Plan Preview -->
                <div id="planPreview"
                     class="plan-card hidden">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <p class="text-xs uppercase text-gray-500">
                                Subscription Amount
                            </p>

                            <p id="planPrice"
                               class="text-lg plan-price">
                                --
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase text-gray-500">
                                Validity
                            </p>

                            <p id="planDuration"
                               class="text-lg font-semibold text-gray-700">
                                --
                            </p>
                        </div>

                    </div>

                    <div class="mt-4 text-sm text-gray-500">
                        Payment method will automatically be recorded as
                        <span class="font-semibold text-green-600">
                            CASH
                        </span>.
                    </div>

                </div>

                <!-- Submit -->
                <div class="pt-3 flex flex-col sm:flex-row gap-3 sm:justify-end">

                    <a href="{{ route('enterprises.index') }}"
                       class="px-5 py-3 rounded-xl border text-center font-semibold text-gray-600 hover:bg-gray-50">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl lakers-btn">
                        Save Enterprise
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