@extends('dashboard.layout')

@section('content')

<style>
    :root{
        --primary:#4f46e5;
        --primary-light:#eef2ff;
        --success:#16a34a;
        --success-light:#f0fdf4;
        --danger:#dc2626;
        --danger-light:#fef2f2;
        --warning:#d97706;
        --warning-light:#fffbeb;
        --info:#2563eb;
        --info-light:#eff6ff;
        --dark:#828487;
        --muted:#6b7280;
        --card:#ffffff;
        --border:#e5e7eb;
    }

    body{
        background:#f3f4f6;
    }

    .analytics-card{
        background:var(--card);
        border-radius:18px;
        border:1px solid var(--border);
        box-shadow:0 10px 25px rgba(0,0,0,0.04);
    }

    .gradient-header{
        background:linear-gradient(135deg,#4f46e5,#7c3aed);
        color:white;
    }

    .stat-card{
        border-radius:18px;
        padding:24px;
        background:white;
        border:1px solid #ececec;
        box-shadow:0 4px 18px rgba(0,0,0,0.05);
        transition:.3s ease;
    }

    .stat-card:hover{
        transform:translateY(-3px);
    }

    .stat-icon{
        width:50px;
        height:50px;
        border-radius:14px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:22px;
        color:white;
    }

    .stat-value{
        font-size:32px;
        font-weight:800;
        color:var(--dark);
    }

    .stat-label{
        color:var(--muted);
        font-size:13px;
        margin-top:4px;
    }

    .ai-panel{
        background:linear-gradient(135deg,#828487,#87868a);
        color:white;
        border-radius:22px;
        padding:28px;
        box-shadow:0 10px 30px rgba(0,0,0,0.15);
    }

    .section-heading{
        font-size:18px;
        font-weight:700;
        margin-bottom:16px;
    }

    .swot-box{
        border-radius:18px;
        padding:18px;
        border:1px solid rgba(255,255,255,0.08);
        height:100%;
    }

    .swot-item{
        background:white;
        border-radius:12px;
        padding:14px;
        margin-bottom:12px;
        color:#828487;
        box-shadow:0 2px 10px rgba(0,0,0,0.05);
    }

    .swot-title{
        font-size:18px;
        font-weight:700;
        margin-bottom:16px;
        display:flex;
        align-items:center;
        gap:8px;
    }

    .swot-description{
        color:#4b5563;
        font-size:13px;
        margin-top:6px;
        line-height:1.5;
    }

    .sentiment-bar{
        height:26px;
        overflow:hidden;
        border-radius:999px;
        display:flex;
        background:#374151;
    }

    .sentiment-segment{
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:12px;
        font-weight:700;
        color:white;
    }

    .recommendation-card{
        background:#87868a;
        border:1px solid rgba(255,255,255,0.08);
        border-radius:16px;
        padding:16px;
    }

    .priority{
        padding:4px 10px;
        border-radius:999px;
        font-size:11px;
        font-weight:700;
        display:inline-block;
    }

    .question-card{
        background:white;
        border-radius:18px;
        border:1px solid #ececec;
        padding:22px;
        box-shadow:0 3px 15px rgba(0,0,0,0.04);
    }

    .distribution-row{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:10px 0;
        border-bottom:1px solid #f3f4f6;
    }

    .metric-pill{
        background:#eef2ff;
        color:#4338ca;
        padding:6px 12px;
        border-radius:999px;
        font-size:12px;
        font-weight:700;
    }

    .summary-box{
        background:#828487;
        border-radius:16px;
        padding:18px;
        margin-top:24px;
        border:1px solid rgba(255,255,255,0.08);
    }

    .free-response{
        padding:12px;
        border-radius:12px;
        background:#f9fafb;
        border:1px solid #f3f4f6;
        margin-bottom:10px;
    }

</style>

<div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

    <!-- HEADER -->
    <div class="analytics-card gradient-header p-6 flex justify-between items-center">

        <div>
            <h1 class="text-3xl font-bold flex items-center gap-2">
                <span class="material-symbols-outlined">analytics</span>
                Campaign Analytics
            </h1>

            <p class="text-sm text-indigo-100 mt-2">
                AI-powered insights, SWOT intelligence, competitor positioning and sentiment analytics
            </p>
        </div>

        <a href="{{ route('analytics.index') }}"
           class="bg-indigo text-indigo px-5 py-2 rounded-xl font-semibold shadow hover:bg-indigo-50 transition">
            <span class="material-symbols-outlined">arrow_back</span> Back
        </a>

    </div>

    <!-- STATS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <div class="stat-card">

            <div class="flex justify-between items-center">
                <div>
                    <div class="stat-value">
                        {{ $stats['total_recipients'] ?? 0 }}
                    </div>

                    <div class="stat-label">
                        Total Recipients
                    </div>
                </div>

                <div class="stat-icon bg-primary">
                <span class="material-symbols-outlined">group</span>
            </div>
            </div>

        </div>

        <div class="stat-card">

            <div class="flex justify-between items-center">
                <div>
                    <div class="stat-value">
                        {{ $stats['completed'] ?? 0 }}
                    </div>

                    <div class="stat-label">
                        Completed Responses
                    </div>
                </div>

                <div class="stat-icon bg-primary">
                    <span class="material-symbols-outlined">check_circle</span>
                </div>
            </div>

        </div>

        <div class="stat-card">

            <div class="flex justify-between items-center">
                <div>
                    <div class="stat-value">
                        {{ $stats['response_rate'] ?? 0 }}%
                    </div>

                    <div class="stat-label">
                        Response Rate
                    </div>
                </div>

                <div class="stat-icon bg-yellow-500">
                    <span class="material-symbols-outlined">trending_up</span>
                </div>
            </div>

        </div>

    </div>

    <!-- AI ANALYSIS -->
    @if(!empty($aiAnalysis))

        @php
            $ai = $aiAnalysis;
            $swot = $ai['swot'] ?? [];
            $sentiment = $ai['sentiment'] ?? [];
            $recs = $ai['recommendations'] ?? [];
            $competitors = $ai['competitors'] ?? [];
        @endphp

        <div class="ai-panel">

            <div class="flex items-center justify-between mb-6">

                <div>
                    <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                        <span class="material-symbols-outlined">trending_up</span> AI Intelligence Report
                    </h2>

                    <p class="text-gray-300 text-sm mt-1">
                        Generated from campaign questions, response patterns and customer sentiment
                    </p>
                </div>

                <div class="metric-pill">
                    {{ ucfirst($sentiment['trend'] ?? 'neutral') }} Trend
                </div>

            </div>

           <!-- SWOT -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">

    <!-- Strengths -->
    <div class="swot-box bg-green-50">
<div class="swot-title text-green-700">
<span class="material-symbols-outlined">trending_up</span> Strengths
</div>

        @forelse($swot['strengths'] ?? [] as $s)

            <div class="swot-item">

                <div class="font-semibold">
                    {{ is_array($s) ? ($s['title'] ?? '') : $s }}
                </div>

                @if(is_array($s) && !empty($s['explanation']))
                    <div class="swot-description">
                        {{ $s['explanation'] }}
                    </div>
                @endif

            </div>

        @empty
            <p class="text-sm text-gray-500">
                No strengths identified
            </p>
        @endforelse

    </div>

    <!-- Weaknesses -->
    <div class="swot-box bg-red-50">
<div class="swot-title text-red-700">
<span class="material-symbols-outlined">trending_down</span> Weaknesses
</div>

        @forelse($swot['weaknesses'] ?? [] as $w)

            <div class="swot-item">

                <div class="font-semibold">
                    {{ is_array($w) ? ($w['title'] ?? '') : $w }}
                </div>

                @if(is_array($w) && !empty($w['explanation']))
                    <div class="swot-description">
                        {{ $w['explanation'] }}
                    </div>
                @endif

            </div>

        @empty
            <p class="text-sm text-gray-500">
                No weaknesses identified
            </p>
        @endforelse

    </div>

    <!-- Opportunities -->
    <div class="swot-box bg-blue-50">

        <div class="swot-title text-blue-700">
            <span class="material-symbols-outlined">lightbulb</span> Opportunities
        </div>

        @forelse($swot['opportunities'] ?? [] as $o)

            <div class="swot-item">

                <div class="font-semibold">
                    {{ is_array($o) ? ($o['title'] ?? '') : $o }}
                </div>

                @if(is_array($o) && !empty($o['explanation']))
                    <div class="swot-description">
                        {{ $o['explanation'] }}
                    </div>
                @endif

            </div>

        @empty
            <p class="text-sm text-gray-500">
                No opportunities identified
            </p>
        @endforelse

    </div>

    <!-- Threats -->
    <div class="swot-box bg-yellow-50">

        <div class="swot-title text-yellow-700">
            <span class="material-symbols-outlined">warning</span> Threats
        </div>

        @forelse($swot['threats'] ?? [] as $t)

            <div class="swot-item">

                <div class="font-semibold">
                    {{ is_array($t) ? ($t['title'] ?? '') : $t }}
                </div>

                @if(is_array($t) && !empty($t['explanation']))
                    <div class="swot-description">
                        {{ $t['explanation'] }}
                    </div>
                @endif

            </div>

        @empty
            <p class="text-sm text-gray-500">
                No threats identified
            </p>
        @endforelse

    </div>

</div>
          <!-- COMPETITOR ANALYSIS -->
@if(!empty($competitors))

    <div class="mb-8">
	<h2 class="text-2xl font-bold text-white flex items-center gap-2"> <span class="material-symbols-outlined">swords</span> Competitor Intelligence </h2>
      <!--  <h3 class="section-heading text-indigo-500"> <span class="material-symbols-outlined">people</span> Competitor Intelligence </h3> -->

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            @foreach($competitors as $c)

                <div class="recommendation-card">

                    <div class="font-bold text-lg mb-2 text-white">
                        {{ $c['name'] ?? $c['title'] ?? 'Unknown Competitor' }}
                    </div>

                    <div class="text-gray-300 text-sm leading-6">
                        {{ $c['insight'] ?? $c['analysis'] ?? 'No insight available' }}
                    </div>

                </div>

            @endforeach

        </div>

    </div>

@endif

            <!-- SENTIMENT -->
            <div class="mb-8">

                <h3 class="section-heading text-green-500">
                    <span class="material-symbols-outlined">mood</span> Sentiment Analysis
                </h3>

                <div class="sentiment-bar">

                    <div class="sentiment-segment bg-green-500"
                         style="width: {{ $sentiment['positive_percent'] ?? 0 }}%">
                        {{ $sentiment['positive_percent'] ?? 0 }}%
                    </div>

                    <div class="sentiment-segment bg-gray-500"
                         style="width: {{ $sentiment['neutral_percent'] ?? 0 }}%">
                        {{ $sentiment['neutral_percent'] ?? 0 }}%
                    </div>

                    <div class="sentiment-segment bg-red-500"
                         style="width: {{ $sentiment['negative_percent'] ?? 0 }}%">
                        {{ $sentiment['negative_percent'] ?? 0 }}%
                    </div>

                </div>

                <div class="grid grid-cols-3 gap-3 mt-4 text-center">

                    <div class="bg-green-500/20 rounded-xl p-3">
                        <div class="text-2xl font-bold text-green-300">
                            {{ $sentiment['positive_percent'] ?? 0 }}%
                        </div>
                        <div class="text-xs text-green-100">
                            Positive
                        </div>
                    </div>

                    <div class="bg-gray-500/20 rounded-xl p-3">
                        <div class="text-2xl font-bold text-gray-200">
                            {{ $sentiment['neutral_percent'] ?? 0 }}%
                        </div>
                        <div class="text-xs text-gray-200">
                            Neutral
                        </div>
                    </div>

                    <div class="bg-red-500/20 rounded-xl p-3">
                        <div class="text-2xl font-bold text-red-300">
                            {{ $sentiment['negative_percent'] ?? 0 }}%
                        </div>
                        <div class="text-xs text-red-100">
                            Negative
                        </div>
                    </div>

                </div>

            </div>

            <!-- RECOMMENDATIONS -->
            <div class="mb-8">

                <h3 class="section-heading text-yellow-500">
                    <span class="material-symbols-outlined">lightbulb</span> AI Recommendations
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    @forelse($recs as $rec)

                        <div class="recommendation-card">

                            <div class="mb-3">

                                <span class="priority
                                    @if(($rec['priority'] ?? '') === 'CRITICAL') bg-red-500 text-white
                                    @elseif(($rec['priority'] ?? '') === 'HIGH') bg-yellow-500 text-black
                                    @elseif(($rec['priority'] ?? '') === 'MEDIUM') bg-blue-500 text-white
                                    @else bg-gray-500 text-white
                                    @endif">

                                    {{ $rec['priority'] ?? 'LOW' }}

                                </span>

                            </div>

                            <div class="font-bold text-white text-lg">
                                {{ $rec['title'] ?? '' }}
                            </div>

                            <div class="text-gray-300 text-sm mt-2 leading-6">
                                {{ $rec['action'] ?? '' }}
                            </div>

                        </div>

                    @empty

                        <div class="text-gray-300">
                            No recommendations available
                        </div>

                    @endforelse

                </div>

            </div>

            <!-- SUMMARY -->
            <div class="summary-box">

                <div class="text-lg font-bold mb-2">
                    <span class="material-symbols-outlined">description</span> Executive Summary
                </div>

                <div class="text-gray-300 leading-7">
                    {!! nl2br(e($ai['summary'] ?? 'No summary available')) !!}
                </div>

            </div>

        </div>

    @endif

    <!-- QUESTIONS -->
    @forelse($stats['questions'] ?? [] as $index => $q)

        <div class="question-card">

            <div class="flex justify-between items-start mb-5">

                <div>

                    <h4 class="text-lg font-bold text-gray-800">
                        Q{{ $index + 1 }}. {{ $q['question_text'] ?? '' }}
                    </h4>

                    <div class="mt-2">
                        <span class="metric-pill">
                            {{ ucfirst($q['question_type'] ?? 'unknown') }}
                        </span>
                    </div>

                </div>

            </div>

            <!-- FREE TEXT -->
            @if(($q['question_type'] ?? '') === 'free_text')

                <div class="space-y-2">

                    @forelse($q['responses'] ?? [] as $r)

                        <div class="free-response">
                            {{ $r }}
                        </div>

                    @empty

                        <div class="text-gray-500">
                            No responses available
                        </div>

                    @endforelse

                </div>

            @else

                <!-- DISTRIBUTION -->
                <div class="space-y-2">

                    @forelse($q['distribution'] ?? [] as $opt => $cnt)

                        <div class="distribution-row">

                            <div class="text-gray-700">
                                {{ $opt }}
                            </div>

                            <div class="font-bold text-indigo-700">
                                {{ $cnt }}
                            </div>

                        </div>

                    @empty

                        <div class="text-gray-500">
                            No data available
                        </div>

                    @endforelse

                </div>

                <!-- AVERAGE -->
                <div class="mt-5">

                    @if(($q['question_type'] ?? '') === 'rating')

                        <div class="bg-indigo-50 text-indigo-700 rounded-xl px-4 py-3 inline-block font-bold">
                            <span class="material-symbols-outlined">star</span> Average Rating: {{ $q['average'] ?? 0 }}/10
                        </div>

                    @elseif(($q['question_type'] ?? '') === 'sentiment')

                        <div class="bg-green-50 text-green-700 rounded-xl px-4 py-3 inline-block font-bold">
                            <span class="material-symbols-outlined">mood</span> Sentiment Score: {{ $q['average'] ?? 0 }}
                        </div>

                    @elseif(($q['question_type'] ?? '') === 'percentage')

                        <div class="bg-yellow-50 text-yellow-700 rounded-xl px-4 py-3 inline-block font-bold">
                            <span class="material-symbols-outlined">trending_up</span> Average Percentage: {{ $q['average'] ?? 0 }}%
                        </div>

                    @else

                        <div class="bg-gray-100 text-gray-700 rounded-xl px-4 py-3 inline-block font-bold">
                            <span class="material-symbols-outlined">bar_chart</span> Average: {{ $q['average'] ?? 0 }}
                        </div>

                    @endif

                </div>

            @endif

        </div>

    @empty

        <div class="analytics-card p-10 text-center text-gray-500">
            No questions found for this campaign.
        </div>

    @endforelse

</div>

@endsection
