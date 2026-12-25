<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verify Email - Lalela</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .header {
            background: #552583;
            color: #FDB927;
            padding: 20px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }

        .body {
            padding: 30px;
            color: #333;
        }

        .btn {
            display: inline-block;
            background: #FDB927;
            color: #552583;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            margin-top: 20px;
        }

        .footer {
            font-size: 12px;
            color: #888;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        🏀 Lalela Survey System
    </div>

    <div class="body">

        <h3>Hello {{ $user->fname ?? 'User' }},</h3>

        <p>
            Welcome to <strong>Lalela Survey System</strong>.
            You're one step away from accessing your dashboard.
        </p>

        <p>
            Please verify your email address to activate your account.
        </p>

        <a href="{{ $url }}" class="btn">
            Verify My Account
        </a>

        <p style="margin-top:20px;">
            This link will expire in 60 minutes for security reasons.
        </p>

        <p>
            If you did not create this account, you can ignore this email.
        </p>

    </div>

    <div class="footer">
        © {{ date('Y') }} Lalela Survey System. All rights reserved.
    </div>

</div>

</body>
</html>