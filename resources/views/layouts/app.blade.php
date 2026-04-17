<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PawCare') - Pet Grooming System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bitter:400,500,600,700|manrope:400,500,600,700,800" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sage: #5a8057;
            --sage-l: #3d5e3a;
            --sage-d: #8fbd8b;
            --clay: #b8623c;
            --clay-l: #8b4525;
            --clay-d: #d4845e;
            --cream: #141a13;
            --stone: #1c2419;
            --warm: #232e20;
            --ink: #e8e2d9;
            --muted: #8a9985;
            --line: rgba(232,226,217,0.10);
            --card-bg: rgba(30,42,27,0.84);
            --card-bg-strong: rgba(30,42,27,0.94);
            --glow-sage: rgba(90,128,87,0.22);
            --glow-clay: rgba(184,98,60,0.18);
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-xl: 32px;
            --shadow-sm: 0 8px 24px rgba(0,0,0,0.22);
            --shadow-md: 0 16px 40px rgba(0,0,0,0.30);
            --shadow-lg: 0 24px 70px rgba(0,0,0,0.40);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Manrope', sans-serif;
            background: var(--cream);
            color: var(--ink);
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: -1;
            background:
                radial-gradient(ellipse 60% 50% at 5% 10%, rgba(90,128,87,0.15) 0%, transparent 55%),
                radial-gradient(ellipse 50% 60% at 95% 90%, rgba(184,98,60,0.10) 0%, transparent 50%),
                radial-gradient(ellipse 40% 40% at 80% 10%, rgba(61,94,58,0.12) 0%, transparent 50%),
                var(--cream);
            pointer-events: none;
        }

        a { text-decoration: none; color: inherit; }

        .top-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(20,26,19,0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
        }

        .navbar-inner {
            max-width: 1440px;
            margin: 0 auto;
            padding: 14px 24px;
        }

        .auth-nav-group {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            justify-content: flex-end;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-name {
            font-family: 'Bitter', serif;
            font-size: 24px;
            color: var(--ink);
            line-height: 1;
        }

        .brand-sub {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            margin-top: 4px;
        }

        .nav-link-item {
            display: inline-flex;
            align-items: center;
            padding: 10px 14px;
            border-radius: 999px;
            color: var(--muted);
            font-weight: 600;
            font-size: 14px;
            transition: all .18s ease;
        }

        .nav-link-item:hover {
            background: rgba(90,128,87,0.14);
            color: var(--ink);
            box-shadow: inset 0 0 0 1px rgba(90,128,87,0.10);
        }

        .nav-link-item.active {
            background: linear-gradient(135deg, rgba(90,128,87,0.22), rgba(35,46,32,0.85));
            color: var(--ink);
            box-shadow: 0 8px 18px rgba(0,0,0,0.18);
        }

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(30,42,27,0.96), rgba(35,46,32,0.88));
            border: 1px solid var(--line);
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--clay), var(--sage));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .user-name { font-size: 13px; font-weight: 700; color: var(--ink); line-height: 1.1; }
        .user-role { font-size: 10px; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; }

        .page-shell {
            max-width: 1440px;
            margin: 0 auto;
            padding: 28px 24px 32px;
        }

        .card {
            background: linear-gradient(180deg, var(--card-bg-strong) 0%, var(--card-bg) 100%);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .card-body-custom { padding: 24px 28px 28px; }

        .stat-card {
            background: linear-gradient(180deg, rgba(30,42,27,0.96) 0%, rgba(28,36,25,0.88) 100%);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 24px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .stat-card::after {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            opacity: .06;
        }
        .stat-card.sage::after { background: var(--sage); }
        .stat-card.clay::after { background: var(--clay); }
        .stat-card.ink::after { background: var(--ink); }
        .stat-card.warm::after { background: #d4a57a; }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }
        .stat-icon.sage { background: rgba(90,128,87,0.18); color: var(--sage-d); }
        .stat-icon.clay { background: rgba(184,98,60,0.15); color: var(--clay-d); }
        .stat-icon.ink { background: rgba(232,226,217,0.08); color: var(--ink); }
        .stat-icon.warm { background: rgba(35,46,32,0.95); color: var(--sage-d); }

        .stat-value {
            font-family: 'Bitter', serif;
            font-size: 36px;
            color: var(--ink);
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label { font-size: 13px; font-weight: 500; color: var(--muted); }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--sage), #2e4d2b);
            color: white;
            border: none;
            border-radius: 999px;
            padding: 10px 22px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 10px 24px rgba(0,0,0,0.28);
        }

        .btn-primary-custom:hover { color: white; box-shadow: 0 14px 28px rgba(0,0,0,0.38); transform: translateY(-1px); filter: saturate(1.05); }

        .btn-secondary-custom {
            background: linear-gradient(135deg, rgba(30,42,27,0.92), rgba(35,46,32,0.88));
            color: var(--ink);
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all .18s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-secondary-custom:hover { background: linear-gradient(135deg, rgba(35,46,32,0.95), rgba(61,94,58,0.85)); color: var(--ink); }

        .btn-danger-custom {
            background: rgba(185,60,60,0.08);
            color: #b93c3c;
            border: 1px solid rgba(185,60,60,0.15);
            border-radius: 999px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .18s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-danger-custom:hover { background: rgba(185,60,60,0.15); color: #8b2020; }
        .btn-sm-custom { padding: 6px 14px; font-size: 12px; }

        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--line);
            background: var(--stone);
            color: var(--muted);
            cursor: pointer;
            transition: all .18s;
            font-size: 14px;
        }

        .btn-icon:hover { background: var(--warm); color: var(--ink); }

        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 6px;
            display: block;
        }

        .form-control-custom {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1.5px solid var(--line);
            border-radius: var(--radius-sm);
            padding: 11px 14px;
            font-size: 14px;
            color: var(--ink);
            transition: border-color .18s, box-shadow .18s;
            outline: none;
        }

        .form-control-custom:focus {
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(90,128,87,0.18), 0 10px 20px rgba(90,128,87,0.08);
            background: rgba(255,255,255,0.06);
        }

        .form-control-custom::placeholder { color: var(--muted); opacity: .7; }
        select.form-control-custom {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%238a9985' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
        }

        select.form-control-custom option {
            color: #1c2419;
            background: #f6f1e7;
        }

        .table-wrap {
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1px solid rgba(31,42,36,0.08);
        }

        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom thead th {
            background: linear-gradient(180deg, rgba(35,46,32,0.95), rgba(28,36,25,0.82));
            padding: 13px 16px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }
        .table-custom tbody td {
            padding: 14px 16px;
            font-size: 14px;
            color: var(--ink);
            border-bottom: 1px solid rgba(232,226,217,0.05);
            vertical-align: middle;
        }
        .table-custom tbody tr:last-child td { border-bottom: none; }
        .table-custom tbody tr { transition: background .15s; }
        .table-custom tbody tr:hover { background: linear-gradient(90deg, rgba(90,128,87,0.10), rgba(35,46,32,0.28)); }

        .badge-custom {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
        }
        .badge-custom::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }
        .badge-pending { background: rgba(184,98,60,0.14); color: #f0b08e; }
        .badge-confirmed { background: rgba(90,128,87,0.20); color: var(--sage-d); }
        .badge-completed { background: rgba(90,128,87,0.14); color: var(--ink); }
        .badge-cancelled { background: rgba(184,98,60,0.10); color: #f0b08e; }

        .alert-custom {
            padding: 14px 18px;
            border-radius: var(--radius-md);
            font-size: 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
            transition: opacity .35s ease, transform .35s ease, max-height .35s ease, margin .35s ease, padding .35s ease;
            max-height: 220px;
            overflow: hidden;
        }
        .alert-success { background: linear-gradient(135deg, rgba(90,128,87,0.16), rgba(30,42,27,0.84)); color: var(--sage-d); border: 1px solid rgba(90,128,87,0.24); }
        .alert-error { background: linear-gradient(135deg, rgba(184,98,60,0.12), rgba(30,42,27,0.84)); color: #f0b08e; border: 1px solid rgba(184,98,60,0.22); }
        .alert-dismissed {
            opacity: 0;
            transform: translateY(-8px);
            max-height: 0;
            margin-bottom: 0;
            padding-top: 0;
            padding-bottom: 0;
            border-width: 0;
        }

        .page-header { margin-bottom: 28px; }
        .page-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .10em;
            text-transform: uppercase;
            color: var(--sage-d);
            margin-bottom: 6px;
        }
        .page-title-lg {
            font-family: 'Bitter', serif;
            font-size: 32px;
            color: var(--ink);
            line-height: 1.15;
            margin-bottom: 6px;
        }
        .page-desc { font-size: 14px; color: var(--muted); }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, rgba(30,42,27,0.95), rgba(35,46,32,0.92));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }
        .empty-title {
            font-family: 'Bitter', serif;
            font-size: 20px;
            color: var(--ink);
            margin-bottom: 8px;
        }
        .empty-desc { font-size: 14px; color: var(--muted); margin-bottom: 24px; }

        .pagination { gap: 4px; }
        .page-link { border-radius: var(--radius-sm) !important; border: 1px solid var(--line) !important; color: var(--ink) !important; background: rgba(30,42,27,0.80) !important; font-size: 13px !important; }
        .page-item.active .page-link { background: linear-gradient(135deg, var(--sage), #2e4d2b) !important; border-color: var(--sage) !important; color: white !important; }
        .page-link:hover { background: linear-gradient(135deg, rgba(35,46,32,0.95), var(--stone)) !important; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-up { animation: fadeUp .4s ease both; }
        .fade-up-1 { animation-delay: .05s; }
        .fade-up-2 { animation-delay: .10s; }
        .fade-up-3 { animation-delay: .15s; }
        .fade-up-4 { animation-delay: .20s; }

        @media (max-width: 991px) {
            .navbar-inner,
            .page-shell { padding-left: 16px; padding-right: 16px; }

            .auth-nav-group {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="top-navbar">
    <div class="navbar navbar-expand-lg navbar-light navbar-inner">
        <a class="navbar-brand brand-wrap me-4" href="{{ route('home') }}">
            <div>
                <div class="brand-name">PawCare</div>
                <div class="brand-sub">Grooming System</div>
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            @auth
                <div class="auth-nav-group mt-3 mt-lg-0">
                    <div class="navbar-nav gap-lg-1">
                        <a href="{{ route('home') }}" class="nav-link-item {{ request()->routeIs('home') ? 'active' : '' }}">Dashboard</a>
                        <a href="{{ route('appointments.index') }}" class="nav-link-item {{ request()->routeIs('appointments.*') ? 'active' : '' }}">Appointments</a>
                        <a href="{{ route('pets.index') }}" class="nav-link-item {{ request()->routeIs('pets.*') ? 'active' : '' }}">Pets</a>
                        @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                            <a href="{{ route('appointments.statistics') }}" class="nav-link-item {{ request()->routeIs('appointments.statistics') ? 'active' : '' }}">Analytics</a>
                        @endif
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('reports.index') }}" class="nav-link-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
                        @endif
                    </div>

                    <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                        <div class="dropdown">
                            <button class="btn user-pill dropdown-toggle border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                                <div class="text-start">
                                    <div class="user-name">{{ auth()->user()->name }}</div>
                                    <div class="user-role">{{ auth()->user()->role }}</div>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Sign out</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</nav>

<main class="page-shell">
    @if(session('success'))
        <div class="alert-custom alert-success fade-up" data-auto-dismiss="5000">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-custom alert-error fade-up" data-auto-dismiss="5000">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert-custom alert-error fade-up" data-auto-dismiss="5000">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('[data-auto-dismiss]').forEach((alertEl) => {
        const delay = Number(alertEl.dataset.autoDismiss || 5000);
        window.setTimeout(() => {
            alertEl.classList.add('alert-dismissed');
            window.setTimeout(() => alertEl.remove(), 400);
        }, delay);
    });
</script>
@stack('scripts')
</body>
</html>
