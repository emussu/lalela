<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Lalela Survey System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --lakers-purple: #552583;
            --lakers-dark: #1a0b2e;
            --lakers-gold: #FDB927;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, var(--lakers-purple), var(--lakers-dark));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-box {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        }

        .header {
            background: linear-gradient(135deg, var(--lakers-purple), #3a1f5e);
            color: var(--lakers-gold);
            text-align: center;
            padding: 20px;
        }

        .header h2 {
            margin: 0;
            font-weight: bold;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 13px;
            color: #ddd;
        }

        .body {
            padding: 25px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
        }

        .btn-lakers {
            width: 100%;
            background: linear-gradient(135deg, var(--lakers-gold), #e0a800);
            color: #3a1f5e;
            font-weight: bold;
            border: none;
            border-radius: 30px;
            padding: 10px;
            transition: 0.3s;
        }

        .btn-lakers:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(253,185,39,0.4);
        }

        .footer {
            background: #f5f5f5;
            text-align: center;
            font-size: 12px;
            padding: 10px;
            color: #777;
        }

        .alert {
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="card-box">

    <!-- HEADER -->
    <div class="header">
        <h2><i class="fas fa-basketball-ball"></i> Lalela Survey</h2>
        <p>Reset Your Password Securely</p>
    </div>

    <!-- BODY -->
    <div class="body">

        <!-- ERRORS -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email"
                       name="email"
                       value="{{ request()->email }}"
                       class="form-control"
                       required>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <!-- CONFIRM PASSWORD -->
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       required>
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn btn-lakers">
                🔐 Reset Password
            </button>

        </form>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        © {{ date('Y') }} Lalela Survey System • All Rights Reserved
    </div>

</div>

</body>
</html>