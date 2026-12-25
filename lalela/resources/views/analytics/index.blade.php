@extends('dashboard.layout')

@section('content')

<div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6 bg-gray-50 min-h-screen">

    <!-- HEADER -->
    <div class="bg-white p-5 rounded-2xl shadow border border-gray-100 flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                <span class="material-symbols-outlined text-indigo-600">analytics</span>
                Survey Analytics
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Monitor campaign performance and response rates
            </p>
        </div>

    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl shadow border border-gray-100 p-4">

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <!-- HEADER -->
                <thead>
                    <tr class="text-left border-b text-gray-600 bg-gray-50">
                        <th class="py-3 px-3 font-semibold">Campaign</th>
                        <th class="py-3 px-3 font-semibold">Created</th>
                        <th class="py-3 px-3 font-semibold">Response Rate</th>
                        <th class="py-3 px-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($campaigns as $campaign)

                    @php
                        $rate = ($campaign->total_recipients ?? 0) > 0
                            ? round((($campaign->completed_count ?? 0) / ($campaign->total_recipients ?? 1)) * 100)
                            : 0;
                    @endphp

                    <tr class="border-b hover:bg-gray-50 transition">

                        <!-- CAMPAIGN -->
                        <td class="py-3 px-3 font-semibold text-gray-800 flex items-center gap-2">
                            <span class="material-symbols-outlined text-indigo-600">
                                campaign
                            </span>
                            {{ $campaign->name }}
                        </td>

                        <!-- CREATED -->
                        <td class="py-3 px-3 text-gray-600">
                            {{ \Carbon\Carbon::parse($campaign->created_at)->format('d M Y') }}
                        </td>

                        <!-- RATE -->
                        <td class="py-3 px-3">
                            <span class="
                                inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                {{ $rate >= 70 ? 'bg-green-100 text-green-700' : '' }}
                                {{ $rate >= 40 && $rate < 70 ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $rate < 40 ? 'bg-red-100 text-red-700' : '' }}
                            ">
                                {{ $rate }}% Response
                            </span>
                        </td>

                        <!-- ACTIONS -->
                        <td class="py-3 px-3 text-right">

                            <div class="flex justify-end gap-2">

                                <a href="{{ route('analytics.show', $campaign->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">

                                    <span class="material-symbols-outlined text-sm">
                                        visibility
                                    </span>
                                    View
                                </a>

                                <a href="{{ route('analytics.csat-nps', $campaign->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-purple-600 text-white text-sm font-semibold hover:bg-purple-700 transition">

                                    <span class="material-symbols-outlined text-sm">
                                        analytics
                                    </span>
                                    CSAT & NPS
                                </a>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center py-12 text-gray-500">

                            <span class="material-symbols-outlined text-5xl block mb-2 text-gray-300">
                                analytics
                            </span>

                            No campaigns found.

                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection