<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lalela Survey System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --lakers-gold: #FDB927;
            --lakers-purple: #552583;
            --lakers-dark: #3A1F5E;
        }

        body {
            background: linear-gradient(135deg, var(--lakers-purple) 0%, var(--lakers-dark) 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .auth-container {
            max-width: 500px;
            width: 100%;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, var(--lakers-purple) 0%, var(--lakers-dark) 100%);
            color: var(--lakers-gold);
            text-align: center;
            padding: 1.5rem;
        }

        .card-body {
            padding: 2rem;
            background: white;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 0.75rem;
        }

        .form-control:focus {
            border-color: var(--lakers-gold);
            box-shadow: 0 0 0 0.2rem rgba(253,185,39,0.25);
        }

        .btn-lakers {
            background: linear-gradient(135deg, var(--lakers-gold) 0%, #e8a800 100%);
            color: var(--lakers-purple);
            border: none;
            border-radius: 50px;
            padding: 0.75rem;
            font-weight: bold;
            width: 100%;
        }

        .btn-lakers:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(253,185,39,0.4);
        }

        .nav-tabs .nav-link.active {
            color: var(--lakers-purple);
            border-bottom: 3px solid var(--lakers-gold);
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-poll fa-2x mb-2"></i>
            <h3>{{ config('app.name') }}</h3>
            <p class="mb-0">Enterprise Survey Platform</p>
        </div>

        <div class="card-body">

            {{-- Alerts --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#signup">
                        <i class="fas fa-user-plus"></i> Sign Up
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#forgot">
                        <i class="fas fa-key"></i> Reset Password
                    </button>
                </li>
            </ul>

            <div class="tab-content mt-3">

                {{-- LOGIN --}}
                <div class="tab-pane fade show active" id="login">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-lakers">
    Login
</button>
                    </form>
                </div>

                {{-- REGISTER --}}
                <div class="tab-pane fade" id="signup">

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="fname" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="lname" class="form-control" required>
        </div>

      <div class="mb-3">
    <label>Enterprise Name</label>
    <input type="text"
           name="enterprise_name"
           class="form-control"
           placeholder="Enter your enterprise name"
           required>
</div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-lakers">
            Register
        </button>
    </form>

                </div>

                {{-- FORGOT PASSWORD --}}
                <div class="tab-pane fade" id="forgot">
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <button class="btn btn-lakers">Send Reset Link</button>
                    </form>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
