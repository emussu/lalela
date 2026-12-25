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

.lakers-input, .lakers-select {
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 10px 12px;
    width: 100%;
    outline: none;
}

.lakers-input:focus, .lakers-select:focus {
    border-color: var(--lakers-purple);
    box-shadow: 0 0 0 2px rgba(85, 37, 131, 0.15);
}

.lakers-btn-purple {
    background: var(--lakers-purple);
    color: white;
    font-weight: 600;
}

.channel-item {
    cursor: move;
}

.channel-item:hover {
    background: #f7f2ff;
}
</style>


<div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

<!-- HEADER -->
<div class="flex justify-between items-center bg-white p-4 rounded-xl shadow lakers-card">
    <div>
        <h2 class="text-2xl font-bold lakers-title">Edit Campaign</h2>
        <p class="text-sm text-gray-500">Update campaign settings</p>
    </div>

    <a href="{{ route('campaigns.index') }}"
       class="px-4 py-2 rounded-lg bg-gray-200">
        ? Back
    </a>
</div>

<!-- FORM -->
<div class="bg-white p-6 rounded-xl shadow lakers-card">

<form method="POST"
      action="{{ route('campaigns.update', $campaign->id) }}"
      enctype="multipart/form-data">

@csrf
@method('PUT')

<!-- BASIC INFO -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <div>
        <label>Campaign Name</label>
        <input type="text"
               name="name"
               value="{{ $campaign->name }}"
               class="lakers-input">
    </div>

    <div>
        <label>Status</label>
        <select name="status" class="lakers-select">
            @foreach(['draft','active','paused','completed'] as $status)
                <option value="{{ $status }}"
                    {{ $campaign->status == $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>

</div>

<!-- SURVEY -->
<div class="mt-4">
    <label>Survey</label>
    <select name="survey_id" class="lakers-select">
        @foreach($surveys as $survey)
            <option value="{{ $survey->id }}"
                {{ $campaign->survey_template_id == $survey->id ? 'selected' : '' }}>
                {{ $survey->name }}
            </option>
        @endforeach
    </select>
</div>

<!-- DATA TRIGGER -->
<div class="mt-4">
    <label>Data Source</label>
    <select name="data_trigger_id" class="lakers-select">
        <option value="">None</option>
        @foreach($triggers ?? [] as $trigger)
            <option value="{{ $trigger->id }}"
                {{ $campaign->data_trigger_id == $trigger->id ? 'selected' : '' }}>
                {{ $trigger->name }}
            </option>
        @endforeach
    </select>
</div>

@php
$selectedChannels = is_string($campaign->channel_sequence)
    ? json_decode($campaign->channel_sequence, true)
    : ($campaign->channel_sequence ?? []);

if (!is_array($selectedChannels) || empty($selectedChannels)) {
    $selectedChannels = ['sms','whatsapp','email'];
}

$allChannels = ['email','sms','whatsapp'];
$orderedChannels = array_values(array_unique(array_merge($selectedChannels, $allChannels)));
$competitors = is_string($campaign->competitors ?? null)
    ? json_decode($campaign->competitors, true)
    : ($campaign->competitors ?? []);
@endphp

<!-- CHANNELS -->
<div class="mt-5">
    <label class="font-semibold">Channels (Drag to reorder)</label>

    <div class="border p-3 rounded bg-gray-50">

        <div id="channel-sortable">
@foreach($selectedChannels as $ch)
    <div class="channel-item flex justify-between p-3 bg-white border rounded mb-2 active"
         data-channel="{{ $ch }}">

        <span>
            @if($ch === 'email')
                <i class="fas fa-envelope text-primary me-2"></i>Email
            @elseif($ch === 'sms')
                <i class="fas fa-comment text-success me-2"></i>SMS
            @elseif($ch === 'whatsapp')
                <i class="fab fa-whatsapp text-success me-2"></i>WhatsApp
            @endif
        </span>

        <span>?</span>
    </div>
@endforeach

        </div>

        <input type="hidden"
               name="channel_sequence"
               id="channel_sequence"
               value='@json($selectedChannels)'>

    </div>
</div>
<!-- COMPETITORS -->
@php
$competitorsText = is_array($competitors ?? [])
    ? implode(', ', $competitors)
    : ($competitors ?? '');
@endphp

<div class="mt-4">
    <label class="font-semibold">
        <i class="fas fa-users text-warning me-2"></i>Competitors
    </label>

    <input type="text"
           name="competitors"
           class="lakers-input"
           value="{{ $competitorsText }}"
           placeholder="e.g. School A, School B, School C">
</div>


<!-- SCHEDULE -->
<div class="mt-4">
    <label>Schedule Type</label>
    <select name="schedule_type" id="schedule_type" class="lakers-select">
        @foreach(['once','daily','weekly','monthly'] as $type)
            <option value="{{ $type }}"
                {{ $campaign->schedule_type == $type ? 'selected' : '' }}>
                {{ ucfirst($type) }}
            </option>
        @endforeach
    </select>
</div>

<!-- DATES -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">

    <div>
        <label>Start Date</label>
        <input type="datetime-local"
               name="start_date"
               class="lakers-input"
               value="{{ $campaign->start_date ? \Carbon\Carbon::parse($campaign->start_date)->format('Y-m-d\TH:i') : '' }}">
    </div>

    <div>
        <label>End Date</label>
        <input type="datetime-local"
               name="end_date"
               class="lakers-input"
               value="{{ $campaign->end_date ? \Carbon\Carbon::parse($campaign->end_date)->format('Y-m-d\TH:i') : '' }}">
    </div>

</div>

<!-- EMAIL -->
@php
$emailSubject = $campaign->email_subject ?? '';
$emailTitle = $campaign->email_title ?? '';
$emailDescription = $campaign->email_description ?? '';
@endphp

<div id="email-campaign-fields"
     class="border p-4 bg-white mt-5"
     style="display:none;">

    <h4 class="font-bold mb-3">Email Content</h4>

    <input type="text"
           name="email_subject"
           class="lakers-input mb-2"
           placeholder="Subject"
           value="{{ $emailSubject }}">

    <input type="text"
           name="email_title"
           class="lakers-input mb-2"
           placeholder="Title"
           value="{{ $emailTitle }}">

    <textarea name="email_description"
              class="lakers-input mb-2"
              rows="3">{{ $emailDescription }}</textarea>

    <input type="file"
           name="email_image"
           class="lakers-input">

</div>

<!-- SAVE -->
<div class="flex justify-end mt-6">
    <button class="px-5 py-2 lakers-btn-purple">
        Update Campaign
    </button>
</div>

</form>

</div>

</div>
</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const el = document.getElementById('channel-sortable');
    const hidden = document.getElementById('channel_sequence');
    const emailBox = document.getElementById('email-campaign-fields');
    const schedule = document.getElementById('schedule_type');

    function updateChannels() {
        let channels = [];

        document.querySelectorAll('#channel-sortable .channel-item')
            .forEach(i => channels.push(i.dataset.channel));

        hidden.value = JSON.stringify(channels);

        emailBox.style.display = channels.includes('email') ? 'block' : 'none';
    }

    new Sortable(el, {
        animation: 150,
        onEnd: updateChannels
    });

    schedule.addEventListener('change', function () {
        const endDate = document.querySelector('[name="end_date"]').parentElement;
        endDate.style.display = this.value === 'once' ? 'none' : 'block';
    });

    updateChannels();

});
</script>
@endsection