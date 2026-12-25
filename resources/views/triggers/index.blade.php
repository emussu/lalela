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

    .lakers-input, .lakers-select {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px 12px;
        width: 100%;
        background: white;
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
</style>

<div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow lakers-card">

                <div>
                    <h2 class="text-2xl font-bold lakers-title flex items-center gap-2">
                        <span class="material-symbols-outlined">database</span>
                        Data Source / Triggers
                    </h2>
                    <p class="text-sm text-gray-500">
                        Automatically import recipients into campaigns
                    </p>
                </div>

                <button class="px-4 py-2 rounded-lg lakers-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#createTriggerModal">
                    + New Data Source / Trigger
                </button>

            </div>

            <!-- FILTER -->
            <form method="GET" action="{{ route('triggers.index') }}"
                  class="filter-bar grid grid-cols-1 md:grid-cols-6 gap-3">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="lakers-input col-span-2"
                       placeholder="Search data source...">

                <select name="status" class="lakers-select">
                    <option value="">All Status</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>

                <input type="date"
                       name="from"
                       value="{{ request('from') }}"
                       class="lakers-input">

                <input type="date"
                       name="to"
                       value="{{ request('to') }}"
                       class="lakers-input">

                @if(auth()->user()->group_id == 1)
                    <select name="enterprise_id" class="lakers-select">
                        <option value="">All Enterprises</option>
                        @foreach($enterprises as $enterprise)
                            <option value="{{ $enterprise->id }}"
                                {{ request('enterprise_id') == $enterprise->id ? 'selected' : '' }}>
                                {{ $enterprise->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <div class="flex gap-2">
                    <button class="px-4 py-2 rounded-lg lakers-btn w-full">
                        Filter
                    </button>

                    <a href="{{ route('triggers.index') }}"
                       class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 w-full text-center">
                        Reset
                    </a>
                </div>

            </form>

            <!-- TABLE -->
            <div class="bg-white rounded-xl shadow overflow-hidden lakers-card">

                <div class="overflow-x-auto">

                    <table class="table align-middle mb-0">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Source</th>
                                <th>Status</th>
                                <th>Last Used</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($triggers as $trigger)

                            @php
                                $sourceLabel = match($trigger->source_type) {
                                    'mysql_local' => 'Local MySQL',
                                    'mysql_external' => 'External MySQL',
                                    'file' => 'CSV File',
                                    'form' => 'Manual Form',
                                    default => $trigger->source_type
                                };
                            @endphp

                            <tr>

                                <td>{{ $trigger->id }}</td>

                                <td>
                                    <strong>{{ $trigger->name }}</strong>
                                </td>


                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $sourceLabel }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-{{ $trigger->is_active ? 'success' : 'secondary' }}">
                                        {{ $trigger->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $trigger->last_triggered ?? 'Never' }}
                                </td>

                                <td class="text-end">

                                    <a href="{{ route('triggers.show', $trigger->id) }}"
                                       class="btn btn-sm btn-info">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </a>

                                    <a href="{{ route('triggers.edit', $trigger->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>

                                    <button onclick="deleteTrigger({{ $trigger->id }})"
                                            class="btn btn-sm btn-danger">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <span class="material-symbols-outlined text-muted" style="font-size:48px;">
                                        database
                                    </span>

                                    <p class="mt-2">No data sources or triggers found.</p>

                                    <button class="btn btn-primary mt-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#createTriggerModal">
                                        Create First Data Source  / Trigger
                                    </button>

                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

</div>
@endsection

{{-- CREATE MODAL --}}
@include('triggers.modal-create')

{{-- JS --}}
<script>
function toggleTrigger(id) {
    fetch(`/triggers/toggle/${id}`)
        .then(res => res.json())
        .then(() => location.reload());
}

function deleteTrigger(id) {
    if (!confirm('Delete this data source ?')) return;

    fetch(`/triggers/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(() => location.reload());
}
</script>
