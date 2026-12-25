
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-900 via-black to-purple-800">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-6">

        <div class="text-center mb-4">
            <div class="text-3xl text-purple-900 font-bold">
                Lalela Survey
            </div>
            <p class="text-gray-500">Reset your password</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100">
                Send Reset Link
            </button>

        </form>

    </div>
</div>