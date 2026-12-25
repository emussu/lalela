<!DOCTYPE html>
<html>
<head>
    <title>Enterprise Survey System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --lakers-purple: #552583;
            --lakers-dark: #2a0f3d;
            --lakers-gold: #FDB927;
        }

        body {
            background: linear-gradient(135deg, #f5f3ff, #ffffff);
            font-family: 'Segoe UI', sans-serif;
        }

        /* NAVBAR */
        .navbar-lakers {
            background: linear-gradient(135deg, var(--lakers-purple), var(--lakers-dark));
        }

        .navbar-lakers .nav-link {
            color: #fff !important;
        }

        .navbar-lakers .nav-link:hover {
            color: var(--lakers-gold) !important;
        }

        .navbar-brand {
            color: var(--lakers-gold) !important;
            font-weight: bold;
        }

        .hero-title {
            font-size: 52px;
            font-weight: 800;
            color: var(--lakers-purple);
        }

        .btn-lakers {
            background: linear-gradient(135deg, var(--lakers-gold), #e6a800);
            color: var(--lakers-purple);
            font-weight: 700;
            border-radius: 6px;
            padding: 12px 25px;
            border: none;
        }

        .btn-lakers:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(253,185,39,0.4);
        }

        .card-soft {
            border: none;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        .stat-number {
            font-size: 34px;
            font-weight: 800;
            color: var(--lakers-purple);
        }

        .campaign-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .badge-active {
            background: var(--lakers-gold);
            color: var(--lakers-purple);
        }
        .bg-dark {
            background: linear-gradient(135deg,#552583,#2a0f3d) !important;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

{{-- ================= NAVBAR ================= --}}
<nav class="navbar navbar-expand-lg navbar-lakers">

    <div class="container">

        <a class="navbar-brand" href="#">
            <i class="fas fa-poll"></i> Lalela Survey System
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('templates.index') }}">
                        <i class="fas fa-file-alt"></i> Surveys
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('campaigns.index') }}">
                        <i class="fas fa-bullhorn"></i> Campaigns
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('triggers.index') }}">
                        <i class="fas fa-chart-line"></i> Data Source
                    </a>
                </li>

		    <li class="nav-item">
                    <a class="nav-link" href="{{ route('analytics.index') }}">
                        <i class="fas fa-chart-line"></i> Analytics
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

{{-- ================= PAGE CONTENT ================= --}}
<div class="container py-5 flex-grow-1">

    <div class="row align-items-center">

        {{-- LEFT HERO --}}
        <div class="col-md-6">

            <h1 class="hero-title">Listen at Scale, Act with Intelligence</h1>

            <p class="lead text-muted">
                Multi-channel surveys via SMS, WhatsApp, and Email with intelligent analytics.
            </p>

            <hr>

            <p class="text-secondary">
                Automatically trigger surveys from database changes, collect responses, and get actionable insights.
            </p>

            <a href="{{ route('login') }}" class="btn btn-lakers btn-lg mt-3">
                Go to Dashboard
            </a>

        </div>

        {{-- RIGHT STATS --}}
        <div class="col-md-6">

            <div class="card card-soft p-4">

                <div class="text-center mb-3">
                    <h5 class="fw-bold text-warning bg-dark p-2 rounded">
                        System Statistics
                    </h5>
                </div>

                <div class="row text-center">

                    <div class="col-6 mb-3">
                        <div class="stat-number">{{ $stats['total_campaigns'] }}</div>
                        <small>Total Campaigns</small>
                    </div>

                    <div class="col-6 mb-3">
                        <div class="stat-number">{{ $stats['total_responses'] }}</div>
                        <small>Total Responses</small>
                    </div>

                    <div class="col-6">
                        <div class="stat-number">{{ $stats['active_campaigns'] }}</div>
                        <small>Active Campaigns</small>
                    </div>

                    <div class="col-6">
                        <div class="stat-number">{{ $stats['response_rate'] }}%</div>
                        <small>Response Rate</small>
                    </div>

                </div>
            </div>

            <div class="card card-soft mt-4 p-4">

                <h5 class="fw-bold text-warning bg-dark p-2 rounded">
                    Recent Campaigns
                </h5>

                @foreach($recentCampaigns as $campaign)
                    <div class="campaign-item">
                        <div>
                            <i class="fas fa-bullhorn text-primary"></i>
                            {{ $campaign->name ?? 'Campaign' }}
                        </div>
                        <span class="badge badge-active">
                            {{ $campaign->status }}
                        </span>
                    </div>
                @endforeach

            </div>

        </div>

    </div>
</div>

{{-- ================= FOOTER (ALWAYS BOTTOM) ================= --}}
<footer class="text-center py-3 mt-auto"
        style="background: linear-gradient(135deg,#552583,#2a0f3d); color:#FDB927;">
    © {{ date('Y') }} Lalela Survey System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
