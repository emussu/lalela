<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
</head>

<body style="margin:0;padding:0;background:#1a0b2e;font-family:Arial,sans-serif;">

<div style="max-width:600px;margin:40px auto;background:#ffffff;border-radius:12px;overflow:hidden;">

    <!-- HEADER -->
    <div style="background:linear-gradient(135deg,#552583,#3a1f5e);padding:20px;text-align:center;color:#FDB927;">
        <h2 style="margin:0;">Lalela Survey System</h2>
        <p style="margin:5px 0 0;">Password Reset Request</p>
    </div>

    <!-- BODY -->
    <div style="padding:30px;color:#333;">

        <p style="font-size:16px;">Hello <strong>{{ $name }}</strong>,</p>

        <p>
            We received a request to reset your password for your Lalela Survey System account.
        </p>

        <p>
            Click the button below to set a new password:
        </p>

        <!-- BUTTON -->
        <div style="text-align:center;margin:30px 0;">
            <a href="{{ $url }}"
               style="background:#FDB927;color:#3a1f5e;padding:12px 25px;text-decoration:none;border-radius:30px;font-weight:bold;display:inline-block;">
                Reset Password
            </a>
        </div>

        <p style="font-size:14px;color:#666;">
            ⚠️ This link will expire in 60 minutes for security reasons.
        </p>

        <p style="font-size:14px;color:#666;">
            If you did not request this, you can safely ignore this email.
        </p>

        <p style="margin-top:30px;">
            Regards,<br>
            <strong>{{ $appName }} Team</strong>
        </p>

    </div>

    <!-- FOOTER -->
    <div style="background:#f5f5f5;text-align:center;padding:10px;font-size:12px;color:#888;">
        © {{ date('Y') }} {{ $appName }}. All rights reserved.
    </div>

</div>

</body>
</html>