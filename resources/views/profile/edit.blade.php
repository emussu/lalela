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
        font-weight: 700;
    }

    .lakers-btn {
        background: var(--lakers-gold);
        color: var(--lakers-purple);
        font-weight: 600;
        border-radius: 10px;
    }

    .lakers-btn:hover {
        background: #e6a800;
    }

    .lakers-input {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px 12px;
        width: 100%;
    }

    .lakers-input:focus {
        border-color: var(--lakers-purple);
        box-shadow: 0 0 0 2px rgba(85, 37, 131, 0.15);
        outline: none;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--lakers-purple);
        margin-top: 20px;
        margin-bottom: 10px;
    }
</style>

        <div class="flex-1 overflow-y-auto p-6 md:p-8">

            <div class="max-w-4xl mx-auto space-y-6">

                {{-- HEADER --}}
                <div class="bg-white p-5 rounded-xl shadow lakers-card flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl lakers-title flex items-center gap-2">
                            <span class="material-symbols-outlined">person</span>
                            My Profile
                        </h2>
                        <p class="text-gray-500 text-sm">Manage your account details</p>
                    </div>
                </div>

                {{-- ALERTS --}}
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded-lg">
                        <ul class="list-disc ml-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM CARD --}}
                <div class="bg-white p-6 rounded-xl shadow lakers-card">

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf

                        {{-- NAMES --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label>First Name</label>
                                <input type="text" name="fname"
                                       class="lakers-input"
                                       value="{{ old('fname', $user->fname) }}">
                            </div>

                            <div>
                                <label>Last Name</label>
                                <input type="text" name="lname"
                                       class="lakers-input"
                                       value="{{ old('lname', $user->lname) }}">
                            </div>
                        </div>

                        {{-- EMAIL --}}
                        <div class="mt-4">
                            <label>Email</label>
                            <input type="email" name="email"
                                   class="lakers-input"
                                   value="{{ old('email', $user->email) }}">
                        </div>

                        {{-- PASSWORD --}}
                        <div class="section-title">
                            <span class="material-symbols-outlined align-middle">lock</span>
                            Password Update (Optional)
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <input type="password" name="password"
                                       class="lakers-input"
                                       placeholder="New Password">
                            </div>

                            <div>
                                <input type="password" name="password_confirmation"
                                       class="lakers-input"
                                       placeholder="Confirm Password">
                            </div>
                        </div>

                        {{-- BUTTON --}}
                        <div class="mt-6 flex justify-end">
                            <button class="lakers-btn px-6 py-2 flex items-center gap-2">
                                <span class="material-symbols-outlined">save</span>
                                Update Profile
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>

</div>
@endsection