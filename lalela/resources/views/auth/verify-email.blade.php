<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Email - Lalela Survey System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --lakers-purple: #552583;
            --lakers-gold: #FDB927;
            --lakers-dark: #2a1450;
        }

        body {
            background: linear-gradient(135deg, var(--lakers-purple), var(--lakers-dark));
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .card {
            max-width: 520px;
            width: 100%;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .card-header {
            background: var(--lakers-purple);
            color: var(--lakers-gold);
            text-align: center;
            padding: 25px;
            font-weight: bold;
        }

        .btn-lakers {
            background: var(--lakers-gold);
            color: var(--lakers-purple);
            font-weight: bold;
            border-radius: 50px;
            padding: 10px 20px;
            border: none;
        }

        .btn-lakers:hover {
            background: #e6a800;
        }

        .text-muted-custom {
            color: #ddd;
        }
    </style>
</head>

<body>

<div class="card">

    <div class="card-header">
        🏀 Lalela Survey System
        <div class="small">Email Verification</div>
    </div>

    <div class="card-body bg-white p-4">

        {{-- MESSAGE --}}
        <p class="text-muted">
            Thanks for signing up! Before getting started, please verify your email address by clicking the link we sent you.
        </p>

        <p class="text-muted">
            If you did not receive the email, you can request another below.
        </p>

        {{-- SUCCESS MESSAGE --}}
        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success">
                A new verification link has been sent to your email address.
            </div>
        @endif

        {{-- ACTION BUTTONS --}}
        <div class="d-flex justify-content-between mt-4">

            {{-- RESEND EMAIL --}}
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-lakers">
                    Resend Email
                </button>
            </form>

            {{-- LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">
                    Logout
                </button>
            </form>

        </div>

    </div>
</div>

</body>
</html>