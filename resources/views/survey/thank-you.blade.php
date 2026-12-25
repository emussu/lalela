<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f5f8;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Inter, sans-serif;
        }

        .card {
            border: none;
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .check-icon {
            font-size: 60px;
            color: #4e008a;
        }

        .btn-primary {
            background: #4e008a;
            border: none;
        }

        .btn-primary:hover {
            background: #3b006a;
        }

        .hint {
            font-size: 12px;
            color: #888;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="card">

    <div class="check-icon">✔</div>

    <h2 class="mt-3">Thank You!</h2>

    <p class="text-muted mt-2">
        Your response has been successfully recorded.
        We appreciate your feedback.
    </p>

    <button class="btn btn-primary mt-3" onclick="closePage()">
        Close
    </button>

    <div class="hint" id="hint" style="display:none;">
        If the tab does not close automatically, you may close it manually.
    </div>

</div>

<script>
function closePage() {
    window.open('', '_self');

    const closed = window.close();

    // fallback message if browser blocks close
    setTimeout(() => {
        document.getElementById('hint').style.display = 'block';
    }, 500);
}

// optional auto-close attempt after 2 seconds
setTimeout(closePage, 2000);
</script>

</body>
</html>