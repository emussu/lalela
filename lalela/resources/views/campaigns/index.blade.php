@extends('dashboard.layout')

@section('content')

<style>
    :root {
        --lakers-gold: #FDB927;
        --lakers-purple: #552583;
    }

    .lakers-card {
        border-left: 6px solid var(--lakers-gold);
        border-radius: 14px;
    }

    .lakers-title {
        color: var(--lakers-purple);
    }

    .lakers-btn {
        background: var(--lakers-gold);
        color: var(--lakers-purple);
        font-weight: 600;
        transition: 0.2s;
    }

    .lakers-btn:hover {
        background: #e6a800;
        transform: translateY(-1px);
    }

    .lakers-btn-purple {
        background: var(--lakers-purple);
        color: white;
        font-weight: 600;
    }

    .lakers-btn-purple:hover {
        opacity: 0.9;
    }

    .lakers-input, .lakers-select {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px 12px;
        width: 100%;
        outline: none;
        background: white;
        transition: 0.2s;
    }

    .lakers-input:focus, .lakers-select:focus {
        border-color: var(--lakers-purple);
        box-shadow: 0 0 0 2px rgba(85, 37, 131, 0.15);
    }

    .filter-bar {
        background: white;
        padding: 16px;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-left: 6px solid var(--lakers-purple);
    }

    .table thead {
        background: var(--lakers-purple);
        color: white;
    }

    .table th {
        color: #000;
    }

    .table tbody tr:hover {
        background: #f7f2ff;
    }

    .badge-status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .progress {
        border-radius: 10px;
    }
</style>

<div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

         <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow lakers-card">

                <div>
                    <h2 class="text-2xl font-bold lakers-title">
                        Survey Campaigns
                    </h2>
                    <p class="text-sm text-gray-500">
                        Manage all survey campaigns and their progress
                    </p>
                </div>

                <button class="px-4 py-2 rounded-lg lakers-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#createCampaignModal">
                    + New Campaign
                </button>

            </div>
 @if ($errors->any())
                <div class="alert alert-warning">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- FILTER BAR -->
            <form method="GET" class="filter-bar grid grid-cols-1 md:grid-cols-6 gap-3">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="lakers-input col-span-2"
                       placeholder="Search campaign...">

                <select name="status" class="lakers-select">
                    <option value="">All Status</option>
                    <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
                    <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
                    <option value="paused" {{ request('status')=='paused'?'selected':'' }}>Paused</option>
                    <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
                </select>

                <select name="survey_id" class="lakers-select">
                    <option value="">All Surveys</option>
                    @foreach($surveys as $survey)
                        <option value="{{ $survey->id }}"
                            {{ request('survey_id') == $survey->id ? 'selected' : '' }}>
                            {{ $survey->name }}
                        </option>
                    @endforeach
                </select>

                <input type="date"
                       name="from_date"
                       value="{{ request('from_date') }}"
                       class="lakers-input">

                <input type="date"
                       name="to_date"
                       value="{{ request('to_date') }}"
                       class="lakers-input">

                @if(auth()->user()->group_id == 1)
                    <select name="enterprise_id" class="lakers-select">
                        <option value="">All Enterprises</option>
                        @foreach(\App\Models\Enterprises::all() as $e)
                            <option value="{{ $e->id }}"
                                {{ request('enterprise_id') == $e->id ? 'selected' : '' }}>
                                {{ $e->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <div class="flex gap-2">
                    <button class="px-4 py-2 rounded-lg lakers-btn w-full">
                        Filter
                    </button>

                    <a href="{{ url()->current() }}"
                       class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 w-full text-center">
                        Reset
                    </a>
                </div>

            </form>

            <!-- TABLE -->
            <div class="bg-white rounded-xl shadow overflow-hidden lakers-card">

                <div class="overflow-x-auto table-scroll">

                    <table class="table align-middle mb-0">

                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Survey</th>
                                <th>Channels</th>
                                <th>Data Source</th>
                                <th>Status</th>
                                <th>Schedule</th>
                                <th>Progress</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($campaigns as $campaign)

                            @php
                                $channels = json_decode($campaign->channel_sequence ?? '["email","sms","whatsapp"]', true);

                                $percent = $campaign->total_recipients > 0
                                    ? round(($campaign->completed_count / $campaign->total_recipients) * 100)
                                    : 0;
                                    $isRunning = $campaign->status === 'active';
                            @endphp

                            <tr>

                                <!-- NAME -->
                                <td>
                                    <strong>{{ $campaign->name }}</strong>
                                </td>

                                <!-- SURVEY -->
                                <td>{{ $campaign->template->name ?? '-' }}</td>

                                <!-- CHANNELS -->
                                
 @php
    $channels = $campaign->channel_sequence;

    // if it's string, decode it
    if (is_string($channels)) {
        $channels = json_decode($channels, true);
    }

    // fallback
    if (!is_array($channels)) {
        $channels = [];
    }
@endphp

<td>
    @foreach($channels as $ch)

        @if($ch === 'email')
            <span class="material-symbols-outlined text-primary me-1"
                  title="Email"
                  style="font-size:20px;">
                mail
            </span>

        @elseif($ch === 'sms')
            <span class="material-symbols-outlined text-success me-1"
                  title="SMS"
                  style="font-size:20px;">
                chat
            </span>

        @elseif($ch === 'whatsapp')
            <span class="material-symbols-outlined text-success me-1"
                  title="WhatsApp"
                  style="font-size:20px;">
                chat_bubble
            </span>

        @endif

    @endforeach
</td>
<td>
    @if($campaign->datatrigger)
        <span class="badge bg-info">
            {{ $campaign->datatrigger->name }}
        </span>
    @else
        <span class="text-muted">No Trigger</span>
    @endif
</td>

                                <!-- STATUS -->
                                <td>
                                    <span class="badge-status
        {{ $campaign->status == 'active' ? 'bg-success text-white' :
           ($campaign->status == 'stopped' ? 'bg-warning text-dark' :
           ($campaign->status == 'completed' ? 'bg-dark text-white' :
           'bg-secondary text-white')) }}">
        {{ ucfirst($campaign->status) }}
    </span>
                                </td>
                                <td>
    @php
        $type = $campaign->schedule_type ?? 'once';
        $start = $campaign->start_date ? \Carbon\Carbon::parse($campaign->start_date)->format('d M Y H:i') : '-';
        $end = $campaign->end_date ? \Carbon\Carbon::parse($campaign->end_date)->format('d M Y H:i') : '-';
    @endphp

    <span class="badge bg-dark mb-1">{{ ucfirst($type) }}</span>

    <div class="text-muted small">
        <div>Start: {{ $start }}</div>
        <div>End: {{ $end }}</div>
    </div>
</td>

                                <!-- PROGRESS -->
                                <td style="min-width:180px;">
                                    <div class="progress" style="height: 16px;">
                                        <div class="progress-bar bg-warning"
                                             style="width: {{ $percent }}%">
                                            {{ $percent }}%
                                        </div>
                                    </div>

                                    <small class="text-muted">
                                        {{ $campaign->completed_count }}/{{ $campaign->total_recipients }}
                                    </small>
                                </td>

                                <!-- CREATED -->
                                <td>
                                    {{ \Carbon\Carbon::parse($campaign->created_at)->format('d M Y') }}
                                </td>

                                <!-- ACTIONS -->
                               <td class="text-nowrap">

    {{-- VIEW --}}
    {{-- RUN --}}
{{-- RUN CAMPAIGN --}}
@if($isRunning)

    <a href="{{ route('campaigns.stop', $campaign->id) }}"
       class="btn btn-sm btn-danger"
       onclick="return confirm('Stop this campaign?')">
        <span class="material-symbols-outlined" style="font-size:18px;">
            stop_circle
        </span>
    </a>

@else

    <span class="material-symbols-outlined" style="font-size:18px; color: gray;">
        stop_circle
    </span>

@endif


 <a href="{{ route('analytics.show', $campaign->id) }}"
    class="btn btn-sm btn-info">

            <span class="material-symbols-outlined" style="font-size:18px;">analytics</span>
                                    </a>

    {{-- EDIT --}}
    <a href="{{ route('campaigns.edit', $campaign->id) }}"
       class="btn btn-sm btn-warning">
        <span class="material-symbols-outlined" style="font-size:18px;">
            edit
        </span>
    </a>

    {{-- DELETE --}}
    <form method="POST"
          action="{{ route('campaigns.destroy', $campaign->id) }}"
          style="display:inline-block;">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-sm btn-danger"
                onclick="return confirm('Delete this campaign?')">

            <span class="material-symbols-outlined" style="font-size:18px;">
                delete
            </span>

        </button>
    </form>

   

</td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>

                                    <h5>No Campaigns Found</h5>
                                    <p class="text-muted">Create your first campaign to get started.</p>

                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>
          

            </div>
      <div class="mt-4 flex justify-center">
    {{ $campaigns->links() }}
</div>
        </div>

</div>

@include('campaigns.modal-create')

@endsection