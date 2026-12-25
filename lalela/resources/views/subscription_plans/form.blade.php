<div class="space-y-5">

    <!-- PLAN NAME -->
    <div>

        <label class="form-label d-flex align-items-center gap-2">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4 text-purple-700"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>

            Plan Name

        </label>

        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $plan->name ?? '') }}"
               required>

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <div class="row g-3">

        <!-- PRICE -->
        <div class="col-md-6">

            <label class="form-label d-flex align-items-center gap-2">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4 text-yellow-500"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3 1.343 3 3-1.343 3-3 3m0-12V4m0 16v-2"/>
                </svg>

                Price

            </label>

            <input type="number"
                   step="0.01"
                   name="price"
                   class="form-control @error('price') is-invalid @enderror"
                   value="{{ old('price', $plan->price ?? '') }}"
                   required>

            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <!-- RECIPIENT LIMIT -->
        <div class="col-md-6">

            <label class="form-label d-flex align-items-center gap-2">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4 text-purple-700"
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

                Recipient Limit

            </label>

            <input type="number"
                   name="recipient_limit"
                   class="form-control @error('recipient_limit') is-invalid @enderror"
                   value="{{ old('recipient_limit', $plan->recipient_limit ?? 100) }}"
                   required>

            @error('recipient_limit')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

    </div>

    <div class="row g-3">

        <!-- BILLING CYCLE -->
        <div class="col-md-6">

            <label class="form-label d-flex align-items-center gap-2">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4 text-yellow-500"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 8v4l3 3"/>
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 22a10 10 0 100-20 10 10 0 000 20z"/>
                </svg>

                Billing Cycle

            </label>

            <select name="billing_cycle"
                    class="form-select @error('billing_cycle') is-invalid @enderror"
                    required>

                <option value="">Select Billing Cycle</option>

                <option value="monthly" {{ old('billing_cycle', $plan->billing_cycle ?? '') == 'monthly' ? 'selected' : '' }}>
                    Monthly
                </option>

                <option value="quarterly" {{ old('billing_cycle', $plan->billing_cycle ?? '') == 'quarterly' ? 'selected' : '' }}>
                    Quarterly
                </option>

                <option value="yearly" {{ old('billing_cycle', $plan->billing_cycle ?? '') == 'yearly' ? 'selected' : '' }}>
                    Yearly
                </option>

                <option value="once" {{ old('billing_cycle', $plan->billing_cycle ?? '') == 'once' ? 'selected' : '' }}>
                    Once
                </option>

            </select>

            @error('billing_cycle')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <!-- STATUS -->
        <div class="col-md-6">

            <label class="form-label d-flex align-items-center gap-2">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4 text-green-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 13l4 4L19 7"/>
                </svg>

                Status

            </label>

            <select name="status"
                    class="form-select @error('status') is-invalid @enderror"
                    required>

                <option value="active"
                    {{ old('status', $plan->status ?? 'active') == 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive"
                    {{ old('status', $plan->status ?? '') == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>

            </select>

            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

    </div>

    <!-- DESCRIPTION -->
    <div>

        <label class="form-label d-flex align-items-center gap-2">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4 text-purple-700"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
            </svg>

            Description

        </label>

        <textarea name="description"
                  rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $plan->description ?? '') }}</textarea>

        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>


</div>