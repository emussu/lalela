@extends('dashboard.layout')

@section('content')

<div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-8 bg-gray-50 min-h-screen">

<div class="container-fluid space-y-8">

    {{-- ========================= --}}
    {{-- HEADER --}}
    {{-- ========================= --}}
    <div class="bg-gradient-to-r from-purple-700 to-purple-900 text-white p-6 rounded-2xl shadow flex justify-between items-center">

        <div class="flex items-start gap-4">

            <div class="p-3 bg-white/20 rounded-xl">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 3a8 8 0 100 16 8 8 0 000-16zm8 18l-4-4"/>
                </svg>
            </div>

            <div>
                <h2 class="text-2xl md:text-3xl font-extrabold">
                    Dashboard Overview
                </h2>
                <p class="text-white/70 text-sm mt-1">
                    Track campaigns, responses, and performance insights
                </p>
            </div>

        </div>

    </div>

    {{-- ========================= --}}
    {{-- ALERTS --}}
    {{-- ========================= --}}
    @foreach($alerts as $alert)
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-4 rounded-xl shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.64 19h14.72a1 1 0 00.85-1.5l-7.5-13a1 1 0 00-1.72 0z"/>
            </svg>
            <span class="text-sm font-medium">{{ $alert }}</span>
        </div>
    @endforeach

    {{-- ========================= --}}
    {{-- STATS GRID --}}
    {{-- ========================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        {{-- Campaigns --}}
        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="p-3 rounded-xl bg-purple-100 text-purple-800 w-fit">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0H5m4-14h6m-6 4h6m-6 4h6"/>
                </svg>
            </div>
            <p class="text-gray-500 text-xs mt-4 uppercase">Campaigns</p>
            <h3 class="text-2xl font-extrabold text-purple-800">{{ $totalCampaigns }}</h3>
        </div>

        {{-- Recipients --}}
        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="p-3 rounded-xl bg-indigo-100 text-indigo-700 w-fit">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6"/>
                </svg>
            </div>
            <p class="text-gray-500 text-xs mt-4 uppercase">Recipients</p>
            <h3 class="text-2xl font-extrabold text-indigo-700">{{ $totalRecipients }}</h3>
        </div>

        {{-- Completed --}}
        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="p-3 rounded-xl bg-green-100 text-green-700 w-fit">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <p class="text-gray-500 text-xs mt-4 uppercase">Completed</p>
            <h3 class="text-2xl font-extrabold text-green-600">{{ $totalCompleted }}</h3>
        </div>

        {{-- Response Rate --}}
        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="p-3 rounded-xl bg-yellow-100 text-yellow-700 w-fit">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </div>
            <p class="text-gray-500 text-xs mt-4 uppercase">Response Rate</p>
            <h3 class="text-2xl font-extrabold text-yellow-600">{{ $responseRate }}%</h3>
        </div>

    </div>

    {{-- ========================= --}}
    {{-- PLAN STATS --}}
    {{-- ========================= --}}
    @if(auth()->user()->group_id == 1 && isset($planStats))

    <div class="bg-white rounded-2xl shadow p-6 space-y-4">

        <h5 class="text-lg font-bold text-purple-900">
            Subscription Overview
        </h5>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            @foreach($planStats as $plan)
                <div class="border rounded-xl p-4 hover:shadow-md transition bg-gray-50">
                    <h6 class="font-bold text-purple-800">{{ $plan['plan'] }}</h6>
                    <p class="text-sm text-gray-600">
                        Subscriptions: <strong>{{ $plan['subscriptions'] }}</strong>
                    </p>
                    <p class="text-sm text-gray-600">
                        Revenue:
                        <strong class="text-green-600">
                            ${{ number_format($plan['revenue'], 2) }}
                        </strong>
                    </p>
                </div>
            @endforeach

        </div>

    </div>

    @endif

    {{-- ========================= --}}
    {{-- CHARTS --}}
    {{-- ========================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        @if(auth()->user()->group_id == 1)
        <div class="bg-white rounded-2xl shadow p-6">
            <h5 class="text-purple-900 font-bold mb-4">Plan Performance</h5>
            <canvas id="planChart" height="120"></canvas>
        </div>
        @endif

        <div class="bg-white rounded-2xl shadow p-6">
            <h5 class="text-purple-900 font-bold mb-4">Response Trends</h5>
            <canvas id="trendChart" height="120"></canvas>
        </div>

    </div>

    {{-- ========================= --}}
    {{-- RECENT CAMPAIGNS --}}
    {{-- ========================= --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-5 border-b bg-gray-50">
            <h5 class="font-bold text-purple-900">Recent Campaigns</h5>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Recipients</th>
                        <th class="p-3 text-left">Completed</th>
                        <th class="p-3 text-left">Rate</th>
                        <th class="p-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentCampaigns as $c)

                        @php
                            $rate = $c->total_recipients > 0
                                ? round(($c->completed_count / $c->total_recipients) * 100)
                                : 0;
                        @endphp

                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-3 font-semibold">{{ $c->name }}</td>
                            <td class="p-3">{{ $c->total_recipients }}</td>
                            <td class="p-3 text-green-600 font-semibold">{{ $c->completed_count }}</td>

                            <td class="p-3">
                                <span class="px-2 py-1 rounded-full text-xs font-bold
                                    {{ $rate >= 70 ? 'bg-green-100 text-green-700'
                                       : ($rate >= 40 ? 'bg-yellow-100 text-yellow-700'
                                       : 'bg-red-100 text-red-700') }}">
                                    {{ $rate }}%
                                </span>
                            </td>

                            <td class="p-3 text-right">
                                <a href="{{ route('analytics.show', $c->id) }}"
                                   class="px-3 py-1 rounded-lg bg-purple-700 text-white text-xs font-bold hover:bg-purple-800">
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center p-6 text-gray-500">
                                No campaigns yet
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- ========================= --}}
{{-- CHART JS --}}
{{-- ========================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: @json($trendData->pluck('date')),
        datasets: [{
            label: 'Completed Responses',
            data: @json($trendData->pluck('completed')),
            borderWidth: 3,
            tension: 0.4,
            borderColor: '#7C3AED',
            backgroundColor: 'rgba(124,58,237,0.1)'
        }]
    }
});

@if(auth()->user()->group_id == 1)

new Chart(document.getElementById('planChart'), {
    data: {
        labels: @json($planLabels ?? []),
        datasets: [
            {
                type: 'bar',
                label: 'Subscriptions',
                data: @json($planSubscriptions ?? []),
                backgroundColor: '#6366F1'
            },
            {
                type: 'line',
                label: 'Revenue',
                data: @json($planRevenue ?? []),
                borderColor: '#10B981',
                tension: 0.4
            }
        ]
    }
});

@endif
</script>

</div>

@endsection