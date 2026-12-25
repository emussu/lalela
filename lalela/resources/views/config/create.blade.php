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

    .section-title {
        font-weight: 700;
        color: var(--lakers-purple);
        margin-bottom: 10px;
    }

    .lakers-input {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px 12px;
        width: 100%;
        transition: 0.2s;
    }

    .lakers-input:focus {
        border-color: var(--lakers-purple);
        box-shadow: 0 0 0 2px rgba(85, 37, 131, 0.15);
        outline: none;
    }

    .lakers-btn {
        background: var(--lakers-gold);
        color: var(--lakers-purple);
        font-weight: 700;
        border-radius: 10px;
        padding: 10px 18px;
        transition: 0.2s;
    }

    .lakers-btn:hover {
        background: #e6a800;
        transform: translateY(-1px);
    }

    .section-box {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-left: 5px solid var(--lakers-purple);
    }
</style>


        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

            {{-- HEADER --}}
            <div class="bg-white p-5 rounded-xl shadow lakers-card">
                <h2 class="text-2xl font-bold lakers-title flex items-center gap-2">
                    <span class="material-symbols-outlined text-purple-800">settings</span>
                    Communication Configuration
                </h2>
                <p class="text-sm text-gray-500">
                    Configure SMS, WhatsApp and Email SMTP settings
                </p>
            </div>

            {{-- FORM --}}
            <div class="section-box">

                <form method="POST"
                      action="{{ isset($setting) ? route('config.update', $setting->id) : route('config.store') }}">

                    @csrf
                    @if(isset($setting)) @method('PUT') @endif

                    <input type="hidden" name="enterprise_id"
                           value="{{ $setting->enterprise_id ?? auth()->user()->enterprise_id }}">

                    {{-- SMS --}}
                    <div class="mb-4">
                        <h5 class="section-title">📩 SMS Settings</h5>
                        <input name="sms_sender"
                               class="lakers-input"
                               placeholder="SMS Sender"
                               value="{{ $setting->sms_sender ?? '' }}">
                    </div>

                    <hr>

                    {{-- WHATSAPP --}}
                    <div class="mb-4">
                        <h5 class="section-title">💬 WhatsApp Settings</h5>

                        <input name="whatsapp_token"
                               class="lakers-input mb-2"
                               placeholder="WhatsApp Token"
                               value="{{ $setting->whatsapp_token ?? '' }}">

                        <input name="whatsapp_phone_number_id"
                               class="lakers-input"
                               placeholder="Phone Number ID"
                               value="{{ $setting->whatsapp_phone_number_id ?? '' }}">
                    </div>

                    <hr>

                    {{-- SMTP --}}
                    <div class="mb-4">
                        <h5 class="section-title">📧 Email SMTP Settings</h5>

                        <input name="smtp_host"
                               class="lakers-input mb-2"
                               placeholder="SMTP Host"
                               value="{{ $setting->smtp_host ?? '' }}">

                        <input name="smtp_port"
                               class="lakers-input mb-2"
                               placeholder="SMTP Port"
                               value="{{ $setting->smtp_port ?? '' }}">

                        <input name="smtp_user"
                               class="lakers-input mb-2"
                               placeholder="SMTP User"
                               value="{{ $setting->smtp_user ?? '' }}">

                        <input name="smtp_pass"
                               class="lakers-input mb-2"
                               placeholder="SMTP Password"
                               value="{{ $setting->smtp_pass ?? '' }}">

                        <input name="smtp_from"
                               class="lakers-input mb-2"
                               placeholder="From Email"
                               value="{{ $setting->smtp_from ?? '' }}">

                        <input name="mail_from_name"
                               class="lakers-input"
                               placeholder="From Name"
                               value="{{ $setting->mail_from_name ?? '' }}">
                    </div>

                    {{-- BUTTON --}}
                    <div class="mt-4 text-right">
                        <button class="lakers-btn">
                            Save Configuration
                        </button>
                    </div>

                </form>

            </div>

        </div>
</div>
@endsection