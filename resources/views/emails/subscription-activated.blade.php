<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Subscription Activated</title>
</head>

<body style="margin:0;padding:0;background:#f5f5f7;font-family:Arial, sans-serif;">

    <!-- CONTAINER -->
    <div style="max-width:600px;margin:40px auto;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.08);">

        <!-- HEADER -->
        <div style="background:linear-gradient(135deg,#552583,#3b1b5c);padding:25px;text-align:center;color:#fff;">
            <h1 style="margin:0;font-size:22px;">
                Subscription Activated
            </h1>
            <p style="margin:5px 0 0;font-size:13px;opacity:0.85;">
                Your plan is now active and ready to use
            </p>
        </div>

        <!-- BODY -->
        <div style="padding:25px;">

            <p style="font-size:14px;color:#333;">
                Hello <strong>{{ $enterprise->name }}</strong>,
            </p>

            <p style="font-size:14px;color:#555;line-height:1.6;">
                Great news! Your subscription has been successfully activated. You now have full access to your selected plan features.
            </p>

            <hr style="border:none;border-top:1px solid #eee;margin:20px 0;">

            <!-- PLAN DETAILS -->
            <h3 style="color:#552583;margin-bottom:15px;">Plan Details</h3>

            <table style="width:100%;font-size:14px;color:#444;border-collapse:collapse;">

                <tr>
                    <td style="padding:8px 0;color:#777;">Plan</td>
                    <td style="padding:8px 0;font-weight:600;">{{ $plan->name }}</td>
                </tr>

                <tr>
                    <td style="padding:8px 0;color:#777;">Price</td>
                    <td style="padding:8px 0;font-weight:600;color:#FDB927;">
                        USD {{ number_format($plan->price, 2) }}
                    </td>
                </tr>

                <tr>
                    <td style="padding:8px 0;color:#777;">Duration</td>
                    <td style="padding:8px 0;font-weight:600;">
                        {{ $plan->duration_days }} days
                    </td>
                </tr>

                <tr>
                    <td style="padding:8px 0;color:#777;">Start Date</td>
                    <td style="padding:8px 0;font-weight:600;">
                        {{ $subscription->starts_at }}
                    </td>
                </tr>

                <tr>
                    <td style="padding:8px 0;color:#777;">Expiry Date</td>
                    <td style="padding:8px 0;font-weight:600;">
                        {{ $subscription->expires_at }}
                    </td>
                </tr>

                <tr>
                    <td style="padding:8px 0;color:#777;">Recipient Limit</td>
                    <td style="padding:8px 0;font-weight:600;">
                        {{ number_format($plan->recipient_limit) }}
                    </td>
                </tr>

            </table>

            <hr style="border:none;border-top:1px solid #eee;margin:20px 0;">

            <!-- INFO BOX -->
            <div style="background:#f9f7ff;border-left:4px solid #552583;padding:12px 15px;border-radius:8px;font-size:13px;color:#555;">
                You can now access all premium features in your dashboard anytime.
            </div>

            <!-- CTA -->
            <div style="text-align:center;margin-top:25px;">
                <a href="{{ url('/dashboard') }}"
                   style="background:#FDB927;color:#552583;text-decoration:none;padding:12px 20px;border-radius:10px;font-weight:700;display:inline-block;">
                    Go to Dashboard
                </a>
            </div>

            <p style="margin-top:30px;font-size:13px;color:#777;">
                Regards,<br>
                <strong style="color:#552583;">System Team</strong>
            </p>

        </div>

    </div>

</body>
</html>