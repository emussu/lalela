@extends('dashboard.layout')

@section('content')

<style>
    :root {
        --lakers-gold: #FDB927;
        --lakers-purple: #552583;
    }

    .lakers-bg {
        background: var(--lakers-purple);
    }

    .lakers-text {
        color: var(--lakers-purple);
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

    .card-lakers {
        border-left: 6px solid var(--lakers-gold);
        border-radius: 14px;
    }

    .table thead {
        background: var(--lakers-purple);
        color: white;
    }

    .table tbody tr:hover {
        background: #f7f2ff;
    }

    .status-active {
        background: #dcfce7;
        color: #166534;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .plan-badge {
        background: #ede9fe;
        color: #5b21b6;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    .api-key {
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: inline-block;
    }

    .filter-input,
    .filter-select {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px 12px;
        width: 100%;
        outline: none;
        transition: 0.2s;
    }

    .filter-input:focus,
    .filter-select:focus {
        border-color: var(--lakers-purple);
        box-shadow: 0 0 0 3px rgba(85, 37, 131, 0.15);
    }

    .amount-text {
        color: #166534;
        font-weight: 700;
    }

    @media(max-width: 768px) {
        .responsive-table {
            overflow-x: auto;
        }

        table {
            min-width: 1200px;
        }
    }
</style>

<div class="flex-1 overflow-y-auto p-4 md:p-8 space-y-6">

    <!-- Header -->
    <div class="bg-white p-5 rounded-xl shadow card-lakers flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold lakers-text">Enterprises</h2>
            <p class="text-gray-500 text-sm">
                Manage all registered enterprises and subscriptions
            </p>
        </div>

        <a href="{{ route('enterprises.create') }}"
           class="px-4 py-2 rounded-lg lakers-btn text-center">
            + Add Enterprise
        </a>

    </div>

    <!-- Success -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters (IMPROVED) -->
    <div class="bg-white p-5 rounded-xl shadow">

        <form method="GET" action="{{ route('enterprises.index') }}">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 items-end">

                <!-- Enterprise -->
                <div>
                    <label class="text-sm font-semibold text-gray-600 mb-2 block">
                        Enterprise
                    </label>

                    <input type="text"
                           name="enterprise"
                           value="{{ request('enterprise') }}"
                           placeholder="Search enterprise..."
                           class="filter-input h-11">
                </div>

                <!-- Subscription -->
                <div>
                    <label class="text-sm font-semibold text-gray-600 mb-2 block">
                        Subscription Plan
                    </label>

                    <input type="text"
                           name="subscription"
                           value="{{ request('subscription') }}"
                           placeholder="Search subscription..."
                           class="filter-input h-11">
                </div>

                <!-- Status -->
                <div>
                    <label class="text-sm font-semibold text-gray-600 mb-2 block">
                        Status
                    </label>

                    <select name="status"
                            class="filter-select h-11">

                        <option value="">All Statuses</option>

                        <option value="active"
                            {{ request('status') == 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="suspended"
                            {{ request('status') == 'suspended' ? 'selected' : '' }}>
                            Suspended
                        </option>

                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 sm:items-end">

                    <button type="submit"
                            class="px-5 h-11 rounded-lg lakers-btn w-full sm:w-auto">
                        Filter
                    </button>

                    <a href="{{ route('enterprises.index') }}"
                       class="px-5 h-11 rounded-lg bg-gray-200 text-gray-700 font-semibold flex items-center justify-center w-full sm:w-auto">
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </div>

    <!-- Table -->
    <div class="bg-white text-gray-800 shadow rounded-xl overflow-hidden">

        <div class="responsive-table">

            <table class="w-full text-sm table">

                <thead>
                    <tr>
                        <th class="p-4 text-left">Enterprise</th>
                        <th class="p-4 text-left">Subscription Plan</th>
                        <th class="p-4 text-left">Amount (USD)</th>
                        <th class="p-4 text-left">Start Date</th>
                        <th class="p-4 text-left">Expiry Date</th>
                        <th class="p-4 text-left">API Key</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($enterprises as $enterprise)

                        @php
                            $subscription = $enterprise->subscriptions->first();
                            $plan = $subscription?->plan;
                        @endphp

                        <tr class="border-b">

                            <td class="p-4">
                                <div class="font-semibold text-gray-800">
                                    {{ $enterprise->name }}
                                </div>
                                <div class="text-xs text-gray-400 mt-1">
                                    {{ $enterprise->slug }}
                                </div>
                            </td>

                            <td class="p-4">
                                @if($plan)
                                    <span class="plan-badge">
                                        {{ $plan->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400">No Plan</span>
                                @endif
                            </td>

                            <td class="p-4">
                                @if($plan)
                                    <span class="amount-text">
                                        USD {{ number_format($plan->price, 2) }}
                                    </span>
                                @else
                                    --
                                @endif
                            </td>

                            <td class="p-4">
                                {{ $subscription ? \Carbon\Carbon::parse($subscription->starts_at)->format('d M Y') : '--' }}
                            </td>

                            <td class="p-4">
                                {{ $subscription ? \Carbon\Carbon::parse($subscription->expires_at)->format('d M Y') : '--' }}
                            </td>

                            <td class="p-4">
                                <span class="bg-gray-100 px-3 py-2 rounded text-xs api-key">
                                    {{ $enterprise->api_key }}
                                </span>
                            </td>

                            <td class="p-4">
                                @if($enterprise->status == 'active')
                                    <span class="status-active">Active</span>
                                @else
                                    <span class="status-inactive">Suspended</span>
                                @endif
                            </td>

                            <td class="p-4">
                                <div class="flex flex-wrap gap-2">

                                    <a href="{{ route('enterprises.edit', $enterprise) }}"
                                       class="px-3 py-2 text-sm rounded bg-yellow-400 text-purple-900 font-semibold">
                                        Edit
                                    </a>

                                    <form action="{{ route('enterprises.destroy', $enterprise) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this enterprise?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-2 text-sm rounded bg-red-500 text-white">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="p-6 text-center text-gray-500">
                                No enterprises found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- Pagination -->
    <div>
        {{ $enterprises->appends(request()->query())->links() }}
    </div>

</div>

@endsection