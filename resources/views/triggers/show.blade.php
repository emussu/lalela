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
    }

    .lakers-btn-purple {
        background: var(--lakers-purple);
        color: white;
        font-weight: 600;
    }

    .info-label {
        font-size: 12px;
        color: #6b7280;
    }

    .info-value {
        font-weight: 600;
        color: #9e9fa2;
    }

    pre.json-box {
        background: #9e9fa2;
        color: #e5e7eb;
        padding: 14px;
        border-radius: 12px;
        max-height: 420px;
        overflow: auto;
        font-size: 12px;
    }
</style>


        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow lakers-card">

                <div>
                    <h2 class="text-2xl font-bold lakers-title flex items-center gap-2">
                        <span class="material-symbols-outlined">database</span>
                        Daya Source  / Trigger Details
                    </h2>
                    <p class="text-sm text-gray-500">
                        View data source configuration and execution status
                    </p>
                </div>

                <a href="{{ route('triggers.index') }}"
                   class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700">
                    ← Back
                </a>

            </div>

            <!-- MAIN CARD -->
            <div class="bg-white p-6 rounded-xl shadow lakers-card">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- LEFT -->
                    <div>

                        <h4 class="text-lg font-bold mb-4 lakers-title">
                            Basic Information
                        </h4>

                        <div class="space-y-3">

                            <div>
                                <div class="info-label">Name</div>
                                <div class="info-value">{{ $trigger->name }}</div>
                            </div>

                            <div>
                                <div class="info-label">Source Type</div>

                                @php
                                    $sourceLabel = match($trigger->source_type) {
                                        'mysql_local' => 'Local MySQL',
                                        'mysql_external' => 'External MySQL',
                                        'file' => 'CSV File',
                                        'form' => 'Manual Form',
                                        default => $trigger->source_type
                                    };
                                @endphp

                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
                                    {{ $sourceLabel }}
                                </span>
                            </div>

                            <div>
                                <div class="info-label">Status</div>

                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    {{ $trigger->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                                    {{ $trigger->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            <div>
                                <div class="info-label">Last Used</div>
                                <div class="info-value">
                                    {{ $trigger->last_triggered ?? 'Never' }}
                                </div>
                            </div>

                            <div>
                                <div class="info-label">Created At</div>
                                <div class="info-value">
                                    {{ $trigger->created_at }}
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div>

                        <h4 class="text-lg font-bold mb-4 lakers-title">
                            Source Configuration
                        </h4>

                        @php
                            $config = is_string($trigger->source_config)
                                ? json_decode($trigger->source_config, true)
                                : $trigger->source_config;
                        @endphp

                        <pre class="json-box">
{{ json_encode($config, JSON_PRETTY_PRINT) }}
                        </pre>

                    </div>

                </div>

                <!-- ACTIONS -->
                <div class="mt-6 flex flex-wrap gap-3">

                    <a href="{{ route('triggers.edit', $trigger->id) }}"
                       class="px-4 py-2 rounded-lg lakers-btn-purple flex items-center gap-2">

                        <span class="material-symbols-outlined">edit</span>
                        Edit Trigger
                    </a>

                    <button onclick="deleteTrigger({{ $trigger->id }})"
                            class="px-4 py-2 rounded-lg bg-red-500 text-white font-semibold flex items-center gap-2">

                        <span class="material-symbols-outlined">delete</span>
                        Delete
                    </button>

                </div>

            </div>

        </div>

</div>
@endsection
<script>
function toggleTrigger(id) {
    fetch(`/triggers/toggle/${id}`)
        .then(res => res.json())
        .then(() => location.reload());
}

function deleteTrigger(id) {
    if (!confirm('Delete this data source?')) return;

    fetch(`/triggers/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(() => window.location.href = "{{ route('triggers.index') }}");
}
</script>
