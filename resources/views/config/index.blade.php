@extends('dashboard.layout')

@section('content')
<style>
    :root {
        --lakers-gold: #FDB927;
        --lakers-purple: #552583;
    }

    .lakers-card {
        border-left: 6px solid var(--lakers-gold);
        border-radius: 16px;
    }

    .lakers-title {
        color: var(--lakers-purple);
    }

    .lakers-btn {
        background: var(--lakers-gold);
        color: var(--lakers-purple);
        font-weight: 700;
        transition: 0.2s;
        border-radius: 10px;
    }

    .lakers-btn:hover {
        background: #e6a800;
        transform: translateY(-1px);
    }

    .lakers-btn-purple {
        background: var(--lakers-purple);
        color: white;
        font-weight: 600;
        border-radius: 10px;
    }

    .lakers-btn-purple:hover {
        opacity: 0.9;
    }

    .lakers-table thead {
        background: var(--lakers-purple);
        color: white;
    }

    .lakers-badge-gold {
        background: var(--lakers-gold);
        color: var(--lakers-purple);
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
    }

    .lakers-badge-purple {
        background: var(--lakers-purple);
        color: white;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
    }

    .lakers-table tr:hover {
        background: rgba(253, 185, 39, 0.08);
    }
</style>

        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

            {{-- HEADER --}}
            <div class="bg-white p-5 rounded-xl shadow lakers-card flex justify-between items-center">

                <div>
                    <h3 class="text-2xl font-bold lakers-title flex items-center gap-2">
                        <span class="material-symbols-outlined text-purple-800">settings</span>
                        Communication Configuration
                    </h3>
                    <p class="text-sm text-gray-500">
                        Manage SMS, WhatsApp & Email settings per enterprise
                    </p>
                </div>

                <a href="{{ route('config.create') }}"
                   class="px-4 py-2 lakers-btn">
                    + Add Configuration
                </a>

            </div>

            {{-- TABLE CARD --}}
            <div class="bg-white rounded-xl shadow lakers-card overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="min-w-full text-sm lakers-table">

                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left">Enterprise</th>
                                <th class="px-4 py-3 text-left">SMS Sender</th>
                                <th class="px-4 py-3 text-left">WhatsApp</th>
                                <th class="px-4 py-3 text-left">Email SMTP</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($settings as $s)

                            <tr>

                                <td class="px-4 py-3 font-semibold text-gray-800">
                                    {{ $s->enterprise->name ?? 'N/A' }}
                                </td>

                                <td class="px-4 py-3">
                                    <span class="lakers-badge-gold">
                                        {{ $s->sms_sender }}
                                    </span>
                                </td>

                                <td class="px-4 py-3">
                                    <span class="lakers-badge-purple">
                                        {{ $s->whatsapp_phone_number_id }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $s->smtp_host }}
                                </td>

                                <td class="px-4 py-3 text-right space-x-2">

                                    <a href="{{ route('config.edit', $s->id) }}"
                                       class="px-3 py-1 bg-yellow-400 text-purple-900 rounded-lg text-xs font-bold hover:bg-yellow-500">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('config.destroy', $s->id) }}"
                                          class="inline-block"
                                          onsubmit="return confirm('Delete this configuration?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="px-3 py-1 bg-purple-700 text-white rounded-lg text-xs hover:bg-purple-800">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-10 text-gray-500">
                                    No communication configurations found.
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