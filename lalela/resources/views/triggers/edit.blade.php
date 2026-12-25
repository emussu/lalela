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

    .lakers-input, .lakers-select, .lakers-textarea {
        width: 100%;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        outline: none;
        transition: 0.2s;
        background: white;
    }

    .lakers-input:focus,
    .lakers-select:focus,
    .lakers-textarea:focus {
        border-color: var(--lakers-purple);
        box-shadow: 0 0 0 3px rgba(85,37,131,0.15);
    }

    .section-box {
        background: #f9fafb;
        border-radius: 12px;
        padding: 16px;
        border: 1px solid #eee;
    }

    .label {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 4px;
        display: block;
    }
</style>


        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow lakers-card">

                <div>
                    <h2 class="text-2xl font-bold lakers-title flex items-center gap-2">
                        <span class="material-symbols-outlined">edit</span>
                        Edit Data Source
                    </h2>
                    <p class="text-sm text-gray-500">
                        Update data source configuration
                    </p>
                </div>

                <a href="{{ route('triggers.index') }}"
                   class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700">
                    ← Back
                </a>

            </div>

            <!-- FORM CARD -->
            <div class="bg-white p-6 rounded-xl shadow lakers-card">

                <form method="POST" action="{{ route('triggers.update', $trigger->id) }}">
                    @csrf
                    @method('PUT')

                    @php
                        $config = is_string($trigger->source_config)
                            ? json_decode($trigger->source_config, true)
                            : $trigger->source_config;

                        $config = $config ?? [];
                    @endphp

                    <!-- BASIC -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="label">Data Source  / Trigger Name</label>
                            <input type="text"
                                   name="name"
                                   value="{{ $trigger->name }}"
                                   class="lakers-input">
                        </div>


                    </div>

                    <!-- SOURCE TYPE -->
                    <div class="mt-4">
                        <label class="label">Source Type</label>
                        <select name="source_type"
                                id="source_type"
                                class="lakers-select">


                            <option value="file" {{ $trigger->source_type=='file'?'selected':'' }}>
                                CSV File
                            </option>

                            <option value="form" {{ $trigger->source_type=='form'?'selected':'' }}>
                                Manual Form
                            </option>
			    
			    <option value="mysql_external" {{ $trigger->source_type=='mysql_external'?'selected':'' }}>
                                External MySQL Database
                            </option>

			    <option value="mysql_local" {{ $trigger->source_type=='mysql_local'?'selected':'' }}>
                                Local MySQL Database
                            </option>

                        </select>
                    </div>

                    <!-- LOCAL MYSQL -->
                    <div id="mysql_local_config" class="section-box mt-4 source-box">

                        <div class="mb-2">
                            <label class="label">SQL Query</label>
                            <textarea name="local_query"
                                      rows="3"
                                      class="lakers-textarea">{{ $config['query'] ?? '' }}
		"select phone_number_field,email_field from table_name"
			    </textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="label">Phone Column</label>
                                <input type="text"
                                       name="phone_column"
                                       value="{{ $config['phone_column'] ?? 'phone' }}"
                                       class="lakers-input">
                            </div>

                            <div>
                                <label class="label">Email Column</label>
                                <input type="text"
                                       name="email_column"
                                       value="{{ $config['email_column'] ?? 'email' }}"
                                       class="lakers-input">
                            </div>
                        </div>

                    </div>

                    <!-- EXTERNAL MYSQL -->
                    <div id="mysql_external_config" class="section-box mt-4 source-box">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                            <input class="lakers-input" name="ext_host" placeholder="Host"
                                   value="{{ $config['host'] ?? '' }}">

                            <input class="lakers-input" name="ext_port"
                                   value="{{ $config['port'] ?? '3306' }}">

                            <input class="lakers-input" name="ext_dbname" placeholder="Database"
                                   value="{{ $config['database'] ?? '' }}">

                            <input class="lakers-input" name="ext_user" placeholder="User"
                                   value="{{ $config['username'] ?? '' }}">

                            <input class="lakers-input" name="ext_pass" type="password" placeholder="Password"
                                   value="{{ $config['password'] ?? '' }}">

                        </div>

                        <div class="mt-3">
                            <textarea name="ext_query"
                                      rows="3"
                                      class="lakers-textarea">{{ $config['query'] ?? '' }}
			"select phone_number_field,email_field from table_name"    
			</textarea>
					
                        </div>

                    </div>

                    <!-- FILE -->
                    <div id="file_config" class="section-box mt-4 source-box">

                        <input type="file" name="csv_file" class="lakers-input mb-3">

                        <input type="text" name="file_phone_col"
                               value="{{ $config['phone_column'] ?? 'phone' }}"
                               class="lakers-input mb-2">

                        <input type="text" name="file_email_col"
                               value="{{ $config['email_column'] ?? 'email' }}"
                               class="lakers-input">

                    </div>

                    <!-- FORM -->
                    <div id="form_config" class="section-box mt-4 source-box">

                        <textarea name="manual_recipients"
                                  rows="4"
                                  class="lakers-textarea">{{ $config['manual_recipients'] ?? '' }}</textarea>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-6 flex justify-end">
                        <button class="px-5 py-2 rounded-lg lakers-btn-purple flex items-center gap-2">
                            <span class="material-symbols-outlined">save</span>
                            Update Data Source  / Trigger
                        </button>
                    </div>

                </form>

            </div>

        </div>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {

    const select = document.getElementById('source_type');

    function toggle() {
        document.querySelectorAll('.source-box').forEach(el => el.style.display = 'none');

        const active = document.getElementById(select.value + '_config');
        if (active) active.style.display = 'block';
    }

    select.addEventListener('change', toggle);
    toggle();

});
</script>
