@extends('dashboard.layout')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="p-6 space-y-6 bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white rounded-3xl p-7 shadow-xl">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold flex items-center gap-3">
                    <span class="material-symbols-outlined text-5xl">analytics</span>
                    Experience Intelligence Dashboard
                </h1>

                <p class="mt-2 text-indigo-100 text-sm md:text-base">
                    AI-powered customer experience analytics for
                    <span class="font-semibold text-white">{{ $campaign->name }}</span>
                </p>
            </div>

            <a href="{{ route('analytics.show', $campaign->id) }}"
               class="bg-white text-indigo-700 px-5 py-3 rounded-2xl font-bold shadow-md hover:shadow-xl hover:scale-105 transition flex items-center gap-2 w-fit">

                <span class="material-symbols-outlined">arrow_back</span>
                Back to Analytics
            </a>

        </div>
    </div>

    <!-- FILTERS -->
    <div class="bg-white rounded-3xl p-6 shadow border border-gray-100">

        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- TIME RANGE -->
            <div>
                <label class="text-sm font-semibold text-gray-700 mb-2 block">
                    Time Range
                </label>

                <select name="days"
                        class="w-full rounded-2xl border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-700">
                    <option value="7" {{ $days == 7 ? 'selected' : '' }}>Last 7 Days</option>
                    <option value="14" {{ $days == 14 ? 'selected' : '' }}>Last 14 Days</option>
                    <option value="30" {{ $days == 30 ? 'selected' : '' }}>Last 30 Days</option>
                    <option value="90" {{ $days == 90 ? 'selected' : '' }}>Last 90 Days</option>
                </select>
            </div>

            <!-- DRIVER FILTER -->
            <div>
                <label class="text-sm font-semibold text-gray-700 mb-2 block">
                    Experience Driver
                </label>

                <select name="driver"
                        class="w-full rounded-2xl border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-700">
                    <option value="">All Drivers</option>
                    <option value="support">Support</option>
                    <option value="product">Product Experience</option>
                    <option value="pricing">Pricing</option>
                    <option value="service">Service Quality</option>
                    <option value="ux">User Experience</option>
                </select>
            </div>

            <!-- BUTTON -->
            <div class="flex items-end">
                <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl py-3 font-bold shadow-md transition">
                    Apply Filters
                </button>
            </div>

        </form>
    </div>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white rounded-3xl p-6 shadow border">
            <div class="text-sm text-gray-500 font-semibold">Overall CSAT</div>
            <div class="text-4xl font-extrabold text-indigo-700 mt-2">{{ $overallCsat }}%</div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow border">
            <div class="text-sm text-gray-500 font-semibold">Net Promoter Score</div>
            <div class="text-4xl font-extrabold text-green-600 mt-2">{{ $overallNps }}</div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow border">
            <div class="text-sm text-gray-500 font-semibold">CSAT (14 Days)</div>
            <div class="text-4xl font-extrabold text-yellow-500 mt-2">{{ $csat14 }}</div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow border">
            <div class="text-sm text-gray-500 font-semibold">NPS (30 Days)</div>
            <div class="text-4xl font-extrabold text-red-500 mt-2">{{ $last30Nps }}</div>
        </div>

    </div>

    <!-- CHARTS -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="bg-white rounded-3xl p-6 shadow border">
            <h3 class="font-bold text-lg mb-4 text-gray-800">Performance Trends</h3>
            <canvas id="trendChart"></canvas>
        </div>

    </div>

    <!-- CSAT DRIVERS CHART -->
    <div class="bg-white rounded-3xl p-6 shadow border">
        <h3 class="font-bold text-lg mb-4 text-gray-800">CSAT Drivers Breakdown</h3>
        <canvas id="csatDriverChart" height="120"></canvas>
    </div>

    <!-- NPS DRIVERS CHART -->
    <div class="bg-white rounded-3xl p-6 shadow border">
        <h3 class="font-bold text-lg mb-4 text-gray-800">NPS Drivers (Last 30 Days)</h3>
        <canvas id="npsDriverChart" height="120"></canvas>
    </div>

    <!-- AI SUMMARY -->
    @if(!empty($aiSummary))
    <div class="bg-gray-900 text-gray-100 rounded-3xl p-7 shadow-xl">

        <h3 class="text-2xl font-bold mb-3 text-white">AI Insights</h3>

        <p class="text-gray-300 leading-7 text-sm md:text-base">
            {!! nl2br(e($aiSummary)) !!}
        </p>

    </div>
    @endif

    <!-- CSAT DRIVERS -->
    <div class="bg-white rounded-3xl p-6 shadow border">
        <h3 class="font-bold text-lg mb-5 text-gray-800">CSAT Experience Drivers</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            @foreach($csatDrivers as $driver)
                <div class="p-5 border rounded-2xl bg-gray-50">

                    <div class="font-bold text-lg text-gray-800">{{ $driver['name'] }}</div>

                    <div class="text-sm text-gray-600 mt-2 leading-6">
                        {{ $driver['insight'] }}
                    </div>

                    <div class="mt-4 grid grid-cols-3 text-center text-sm">

                        <div class="text-green-600 font-bold">
                            {{ $driver['positive'] }}
                            <div class="text-xs text-gray-500 font-medium">Positive</div>
                        </div>

                        <div class="text-yellow-600 font-bold">
                            {{ $driver['neutral'] }}
                            <div class="text-xs text-gray-500 font-medium">Neutral</div>
                        </div>

                        <div class="text-red-600 font-bold">
                            {{ $driver['negative'] }}
                            <div class="text-xs text-gray-500 font-medium">Negative</div>
                        </div>

                    </div>

                </div>
            @endforeach

        </div>
    </div>

    <!-- NPS DRIVERS -->
    <div class="bg-white rounded-3xl p-6 shadow border">
        <h3 class="font-bold text-lg mb-5 text-gray-800">NPS Experience Drivers</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            @foreach($npsDrivers as $driver)
                <div class="p-5 border rounded-2xl bg-gray-50">

                    <div class="font-bold text-lg text-gray-800">{{ $driver['name'] }}</div>

                    <div class="text-sm text-gray-600 mt-2 leading-6">
                        {{ $driver['insight'] }}
                    </div>

                    <div class="mt-4 grid grid-cols-3 text-center text-sm">

                        <div class="text-green-600 font-bold">
                            {{ $driver['promoters'] }}
                            <div class="text-xs text-gray-500 font-medium">Promoters</div>
                        </div>

                        <div class="text-yellow-600 font-bold">
                            {{ $driver['passives'] }}
                            <div class="text-xs text-gray-500 font-medium">Passives</div>
                        </div>

                        <div class="text-red-600 font-bold">
                            {{ $driver['detractors'] }}
                            <div class="text-xs text-gray-500 font-medium">Detractors</div>
                        </div>

                    </div>

                </div>
            @endforeach

        </div>
    </div>

</div>

<script>
/**
 * TREND
 */
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: @json($trendLabels),
        datasets: [
            {
                label: 'CSAT',
                data: @json($trendCsat),
                borderColor: '#4f46e5',
                tension: 0.4
            },
            {
                label: 'NPS',
                data: @json($trendNps),
                borderColor: '#16a34a',
                tension: 0.4
            }
        ]
    }
});

/**
 * NPS
 */
const npsDrivers = @json($npsDrivers);

const npsLabels = npsDrivers.map(d => d.name);

const promoters = npsDrivers.map(d => Number(d.promoters ?? 0));
const passives  = npsDrivers.map(d => Number(d.passives ?? 0));
const detractors = npsDrivers.map(d => Number(d.detractors ?? 0));

new Chart(document.getElementById('npsDriverChart'), {
    type: 'bar',

    data: {
        labels: npsLabels,

        datasets: [
            {
                label: 'Promoters',
                data: promoters,
                backgroundColor: '#16a34a',
                stack: 'nps'
            },
            {
                label: 'Passives',
                data: passives,
                backgroundColor: '#eab308',
                stack: 'nps'
            },
            {
                label: 'Detractors',
                data: detractors,
                backgroundColor: '#ef4444',
                stack: 'nps'
            }
        ]
    },

    options: {
        responsive: true,
        indexAxis: 'y', // ?? makes it horizontal like your image

        plugins: {
            legend: {
                position: 'bottom'
            },
            title: {
                display: false
            }
        },

        scales: {
            x: {
                stacked: true,
                grid: {
                    color: '#e5e7eb'
                },
                beginAtZero: true
            },
            y: {
                stacked: true,
                grid: {
                    display: false
                }
            }
        }
    }
});

/**
 * CSAT
 */
/**
 * ============================================
 * CSAT DRIVERS STACKED HORIZONTAL CHART
 * ============================================
 */
const csatDrivers = @json($csatDrivers);

const driverLabels = csatDrivers.map(d => d.name);

const positiveData = csatDrivers.map(d => Number(d.positive ?? 0));
const neutralData  = csatDrivers.map(d => Number(d.neutral ?? 0));
const negativeData = csatDrivers.map(d => Number(d.negative ?? 0));

new Chart(document.getElementById('csatDriverChart'), {
    type: 'bar',

    data: {
        labels: driverLabels,

        datasets: [
            {
                label: 'Positive',
                data: positiveData,
                backgroundColor: '#16a34a',
                stack: 'csat'
            },
            {
                label: 'Neutral',
                data: neutralData,
                backgroundColor: '#facc15',
                stack: 'csat'
            },
            {
                label: 'Negative',
                data: negativeData,
                backgroundColor: '#ef4444',
                stack: 'csat'
            }
        ]
    },

    options: {
        responsive: true,

        indexAxis: 'y', // ?? makes it horizontal like your screenshot

        plugins: {
            legend: {
                position: 'bottom'
            }
        },

        scales: {
            x: {
                stacked: true,
                beginAtZero: true
            },
            y: {
                stacked: true
            }
        }
    }
});
</script>

@endsection