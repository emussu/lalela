<div class="modal fade" id="createCampaignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-xl overflow-hidden">

            <!-- HEADER -->
            <div class="modal-header text-white"
                 style="background: var(--lakers-purple);">

                <h5 class="modal-title fw-bold">
                    <i class="fas fa-bullhorn me-2"></i> Create New Campaign
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('campaigns.store') }}" enctype="multipart/form-data">
                @csrf

               <div class="modal-body p-4">

    <div class="row g-4">

        <!-- LEFT COLUMN -->
        <div class="col-md-6">

            <!-- CAMPAIGN NAME -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Campaign Name</label>
                <input type="text"
                       name="name"
                       class="form-control lakers-input"
                       placeholder="Enter campaign name"
                       required>
            </div>

            <!-- SURVEY -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Select Survey</label>

                <select name="survey_id"
                        class="form-control lakers-select"
                        required>
                    <option value="">-- Choose Survey --</option>
                    @foreach($surveys as $survey)
                        <option value="{{ $survey->id }}">
                            {{ $survey->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- DATA SOURCE -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Data Source</label>

                <select name="data_trigger_id"
                        class="form-control lakers-select">
                    <option value="">-- Optional Trigger --</option>

                    @foreach($triggers ?? [] as $trigger)
                        <option value="{{ $trigger->id }}">
                            {{ $trigger->name }} ({{ ucfirst($trigger->source_type) }})
                        </option>
                    @endforeach
                </select>

                <small class="text-muted">
                    Auto-import recipients from data source
                </small>
            </div>
            <!-- SCHEDULE TYPE -->
<div class="mb-3">
    <label class="form-label fw-semibold">Schedule Type</label>

    <select name="schedule_type"
            class="form-control lakers-select"
            required>

        <option value="once">Once</option>
        <option value="daily">Daily</option>
        <option value="weekly">Weekly</option>
        <option value="monthly">Monthly</option>

    </select>
</div>

<!-- START DATE -->
<div class="mb-3">
    <label class="form-label fw-semibold">Start Date</label>
    <input type="datetime-local"
           name="start_date"
           class="form-control lakers-input">
</div>

<!-- END DATE -->
<div class="mb-3">
    <label class="form-label fw-semibold">End Date</label>
    <input type="datetime-local"
           name="end_date"
           class="form-control lakers-input">
</div>

        </div>

        <!-- RIGHT COLUMN -->
        <div class="col-md-6">

            <!-- CHANNELS -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Communication Channels</label>

                <small class="text-muted d-block mb-2">
                    Drag to set priority
                </small>

                <div class="border rounded p-2 bg-light">

                    <div id="channel-sortable" class="list-group">

                        <div class="list-group-item d-flex justify-content-between align-items-center"
                             data-channel="whatsapp">
                            <span><i class="fab fa-whatsapp text-success me-2"></i>WhatsApp</span>
                            <i class="fas fa-grip-vertical text-muted"></i>
                        </div>

                        <div class="list-group-item d-flex justify-content-between align-items-center"
                             data-channel="email">
                            <span><i class="fas fa-envelope text-primary me-2"></i>Email</span>
                            <i class="fas fa-grip-vertical text-muted"></i>
                        </div>

                        <div class="list-group-item d-flex justify-content-between align-items-center"
                             data-channel="sms">
                            <span><i class="fas fa-comment text-success me-2"></i>SMS</span>
                            <i class="fas fa-grip-vertical text-muted"></i>
                        </div>

                    </div>

                    <input type="hidden"
                           name="channel_sequence"
                           id="channel_sequence"
                           value='["email","sms","whatsapp"]'>
                </div>
            </div>
            <!-- COMPETITORS -->
<div class="mb-3 mt-3">

    <label class="form-label fw-semibold">
        Competitors (AI Comparison)
    </label>

    <input type="text"
           name="competitors"
           class="form-control lakers-input"
           placeholder="e.g. School A, School B, Institution C">

    <small class="text-muted">
        Used for AI SWOT + competitor analysis insights
    </small>

</div>

            <!-- EMAIL SETTINGS (ONLY IF EMAIL) -->
            <div id="email-campaign-fields"
                 class="border rounded p-3 bg-white"
                 style="display:none;">

                <h6 class="fw-bold text-primary mb-3">
                    <i class="fas fa-envelope me-1"></i> Email Content Only
                </h6>

                <div class="mb-2">
                    <input type="text"
                           name="email_subject"
                           class="form-control lakers-input"
                           placeholder="Email Subject">
                </div>

                <div class="mb-2">
                    <input type="text"
                           name="email_title"
                           class="form-control lakers-input"
                           placeholder="Email Title">
                </div>

                <div class="mb-2">
                    <textarea name="email_description"
                              class="form-control lakers-input"
                              rows="3"
                              placeholder="Email Description"></textarea>
                </div>

                <div class="mb-2">
                    <input type="file"
                           name="email_image"
                           class="form-control lakers-input">
                </div>

            </div>

        </div>

    </div>

</div>
                <!-- FOOTER -->
                <div class="modal-footer bg-light d-flex justify-content-between">

                    <button type="button"
                            class="px-4 py-2 rounded-lg bg-gray-300"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="px-4 py-2 rounded-lg lakers-btn-purple">
                        Create Campaign
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script>
    document.querySelector('[name="schedule_type"]').addEventListener('change', function () {
    const endDate = document.querySelector('[name="end_date"]').parentElement;

    if (this.value === 'once') {
        endDate.style.display = 'none';
    } else {
        endDate.style.display = 'block';
    }
});
function getChannels() {
    try {
        return JSON.parse(document.getElementById('channel_sequence').value || '[]');
    } catch (e) {
        return [];
    }
}

function toggleEmailFields() {
    let channels = getChannels();

    console.log("?? Channels updated:", channels);

    const emailBox = document.getElementById('email-campaign-fields');

    if (channels.includes('email')) {
        emailBox.style.display = 'block';
    } else {
        emailBox.style.display = 'none';

        // optional: clear inputs when hidden
        emailBox.querySelectorAll('input, textarea').forEach(el => {
            el.value = '';
        });
    }
}

function updateChannelsFromUI() {
    let channels = [];

    document.querySelectorAll('#channel-sortable .list-group-item')
        .forEach(item => {
            channels.push(item.dataset.channel);
        });

    document.getElementById('channel_sequence').value = JSON.stringify(channels);

    console.log("?? Saved channel order:", channels);

    toggleEmailFields();
}

document.addEventListener('DOMContentLoaded', function () {

    let el = document.getElementById('channel-sortable');

    if (el) {
        new Sortable(el, {
            animation: 150,
            onEnd: updateChannelsFromUI
        });
    }

    // initial state
    updateChannelsFromUI();
});
</script>
