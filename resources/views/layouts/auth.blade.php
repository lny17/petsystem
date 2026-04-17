<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PawCare')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bitter:400,500,600,700|manrope:400,500,600,700,800" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sage:#5a8057; --sage-l:#3d5e3a; --sage-d:#8fbd8b;
            --clay:#b8623c; --clay-l:#8b4525; --clay-d:#d4845e;
            --cream:#141a13; --stone:#1c2419; --warm:#232e20;
            --ink:#e8e2d9; --muted:#8a9985; --line:rgba(232,226,217,0.10);
            --card-bg:#1e2a1b; --nav-bg:rgba(20,26,19,0.92);
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        body {
            font-family:'Manrope',sans-serif;
            background:var(--cream);
            min-height:100vh;
            display:flex;
            align-items:stretch;
            color:var(--ink);
        }
        body::before {
            content:'';position:fixed;inset:0;z-index:0;
            background:
                radial-gradient(ellipse 60% 50% at 5% 10%,rgba(90,128,87,0.15) 0%,transparent 55%),
                radial-gradient(ellipse 50% 60% at 95% 90%,rgba(184,98,60,0.10) 0%,transparent 50%),
                radial-gradient(ellipse 40% 40% at 80% 10%,rgba(61,94,58,0.12) 0%,transparent 50%),
                var(--cream);
            pointer-events:none;
        }
        .auth-split { display:flex; width:100%; position:relative; z-index:1; }
        .auth-left {
            width:420px; flex-shrink:0;
            background:
                radial-gradient(circle at top right, rgba(255,255,255,0.06), transparent 34%),
                linear-gradient(165deg, #1f3d1c 0%, #142e12 58%, #0e1f0d 100%);
            display:flex; flex-direction:column; justify-content:center;
            padding:60px 48px;
            position:relative; overflow:hidden;
            border-right:1px solid var(--line);
        }
        .auth-left::before {
            content:'';position:absolute;
            top:-60px;right:-60px;
            width:260px;height:260px;border-radius:50%;
            background:rgba(255,255,255,0.08);
        }
        .auth-left::after {
            content:'';position:absolute;
            bottom:-40px;left:-40px;
            width:180px;height:180px;border-radius:50%;
            background:rgba(184,98,60,0.10);
        }
        .auth-left-pattern {
            position:absolute; inset:auto 28px 30px auto;
            width:170px; height:170px; border-radius:28px;
            border:1px solid rgba(255,255,255,0.10);
            background:
                linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02)),
                repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0 10px, transparent 10px 20px);
            transform:rotate(12deg);
            pointer-events:none;
        }
        .auth-left-inner { position:relative; z-index:1; }
        .auth-logo {
            width:56px;height:56px;border-radius:16px;
            background:linear-gradient(135deg, rgba(255,255,255,0.24), rgba(255,255,255,0.10));
            border:1px solid rgba(255,255,255,0.18);
            display:flex;align-items:center;justify-content:center;
            font-size:26px;margin-bottom:22px;
        }
        .auth-kicker {
            display:inline-flex;align-items:center;gap:8px;
            width:max-content;margin-bottom:18px;
            background:rgba(255,255,255,0.10);
            border:1px solid rgba(255,255,255,0.14);
            color:rgba(255,255,255,0.86);
            border-radius:999px;
            padding:7px 14px;
            font-size:11px;font-weight:800;letter-spacing:.10em;
            text-transform:uppercase;
        }
        .auth-brand {
            font-family:'Bitter',serif;
            font-size:32px;color:white;margin-bottom:12px;
        }
        .auth-tagline {
            font-size:15px;color:rgba(255,255,255,0.76);
            line-height:1.7;margin-bottom:24px;max-width:290px;
        }
        .auth-story {
            font-family:'Bitter',serif;
            font-size:34px;line-height:1.12;color:white;
            margin-bottom:18px;max-width:300px;
        }
        .auth-story span { color:#d8f0e4; }
        .auth-caption {
            font-size:14px;line-height:1.75;color:rgba(255,255,255,0.70);
            margin-bottom:28px;max-width:310px;
        }
        .auth-highlight {
            display:grid;grid-template-columns:repeat(2,minmax(0,1fr));
            gap:12px;margin-bottom:30px;max-width:320px;
        }
        .auth-highlight-card {
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.12);
            border-radius:18px;
            padding:14px 14px 12px;
            backdrop-filter:blur(4px);
        }
        .auth-highlight-value {
            font-family:'Bitter',serif;
            font-size:24px;color:white;margin-bottom:2px;
        }
        .auth-highlight-label {
            font-size:11px;font-weight:700;letter-spacing:.06em;
            text-transform:uppercase;color:rgba(255,255,255,0.64);
        }
        .auth-features { list-style:none; }
        .auth-features li {
            display:flex;align-items:flex-start;gap:12px;
            font-size:14px;color:rgba(255,255,255,0.84);
            margin-bottom:16px;line-height:1.55;
        }
        .auth-features li i {
            color:#bfe5d3;font-size:16px;margin-top:2px;flex-shrink:0;
        }
        .auth-right {
            flex:1;display:flex;align-items:center;justify-content:center;
            padding:40px 32px;
        }
        .auth-card {
            width:100%;max-width:420px;
            background:linear-gradient(180deg, rgba(30,42,27,0.96), rgba(20,26,19,0.92));
            border:1px solid rgba(232,226,217,0.12);
            border-radius:30px;
            padding:34px 30px 28px;
            box-shadow:0 26px 70px rgba(0,0,0,0.42), 0 10px 26px rgba(0,0,0,0.22);
            backdrop-filter:blur(20px);
            position:relative;
            overflow:hidden;
        }
        .auth-card::before {
            content:'';
            position:absolute; inset:0 0 auto 0; height:5px;
            background:linear-gradient(90deg, var(--clay), var(--sage-d), var(--sage));
        }
        .auth-card::after {
            content:'';
            position:absolute; top:-90px; right:-70px;
            width:180px; height:180px; border-radius:50%;
            background:radial-gradient(circle, rgba(90,128,87,0.14) 0%, transparent 70%);
            pointer-events:none;
        }
        .auth-card-header { margin-bottom:32px; position:relative; z-index:1; }
        .auth-card-eyebrow {
            font-size:11px;font-weight:700;letter-spacing:.10em;
            text-transform:uppercase;color:var(--sage-d);margin-bottom:8px;
        }
        .auth-card-title {
            font-family:'Bitter',serif;
            font-size:28px;color:var(--ink);margin-bottom:6px;
        }
        .auth-card-desc { font-size:14px;color:var(--muted);line-height:1.65; }
        .form-group { margin-bottom:18px; position:relative; z-index:1; }
        .form-label { font-size:13px;font-weight:600;color:var(--ink);display:block;margin-bottom:6px; }
        .form-input {
            width:100%;background:rgba(255,255,255,0.04);
            border:1.5px solid var(--line);border-radius:12px;
            padding:13px 14px;font-size:14px;font-family:inherit;
            color:var(--ink);outline:none;transition:all .18s;
        }
        .form-input:focus {
            border-color:var(--sage);
            box-shadow:0 0 0 3px rgba(90,128,87,0.18), 0 10px 20px rgba(90,128,87,0.08);
            background:rgba(255,255,255,0.06);
        }
        .form-input::placeholder { color:var(--muted);opacity:.6; }
        .btn-submit {
            width:100%;background:linear-gradient(135deg,var(--sage),#2e4d2b);
            color:white;border:none;border-radius:999px;
            padding:13px;font-size:15px;font-weight:700;font-family:inherit;
            cursor:pointer;transition:all .2s;
            box-shadow:0 12px 24px rgba(0,0,0,.30);
            position:relative; z-index:1;
        }
        .btn-submit:hover { box-shadow:0 16px 30px rgba(0,0,0,.40);transform:translateY(-1px);filter:saturate(1.05); }
        .auth-link {
            font-size:14px;color:var(--muted);text-align:center;margin-top:20px;
            position:relative; z-index:1;
        }
        .auth-link a { color:var(--sage-d);font-weight:700;text-decoration:none; }
        .auth-link a:hover { text-decoration:underline; }
        .auth-alert {
            border-radius:12px;
            padding:12px 14px;
            font-size:13px;
            margin-bottom:20px;
            transition:opacity .35s ease, transform .35s ease, max-height .35s ease, margin .35s ease, padding .35s ease;
            max-height:220px;
            overflow:hidden;
        }
        .auth-alert-error {
            background:rgba(184,98,60,0.12);
            border:1px solid rgba(184,98,60,0.28);
            color:#f0b08e;
        }
        .auth-alert-dismissed {
            opacity:0;
            transform:translateY(-8px);
            max-height:0;
            margin-bottom:0;
            padding-top:0;
            padding-bottom:0;
            border-width:0;
        }
        .select-input { appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%238a9985' d='M6 8L1 3h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center;padding-right:36px; }
        .error-msg { font-size:12px;color:#f0b08e;margin-top:4px; }
        @media(max-width:768px){
            .auth-left{display:none;}
            .auth-right{padding:32px 20px;}
        }
        @media(max-width:480px){
            .auth-card{padding:28px 22px 24px;border-radius:24px;}
        }
        @keyframes fadeIn { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
        .auth-card { animation:fadeIn .4s ease both; }
    </style>
</head>
<body>
<div class="auth-split">
    <div class="auth-left">
        <div class="auth-left-pattern"></div>
        <div class="auth-left-inner">
            <div class="auth-logo">&#128062;</div>
            <div class="auth-kicker"><i class="bi bi-heart-pulse-fill"></i> Grooming made gentle</div>
            <div class="auth-brand">PawCare</div>
            <p class="auth-tagline">A calmer way to run appointments, care routines, and pet parent updates in one welcoming place.</p>
            <div class="auth-story">Where every visit feels <span>organized, warm, and worry-free.</span></div>
            <p class="auth-caption">From check-in to pick-up, PawCare helps your team stay ready while giving pet parents confidence that every furry guest is cared for.</p>
            <div class="auth-highlight">
                <div class="auth-highlight-card">
                    <div class="auth-highlight-value">24/7</div>
                    <div class="auth-highlight-label">Online booking</div>
                </div>
                <div class="auth-highlight-card">
                    <div class="auth-highlight-value">Live</div>
                    <div class="auth-highlight-label">Status updates</div>
                </div>
            </div>
            <ul class="auth-features">
                <li><i class="bi bi-check-circle-fill"></i> Smooth scheduling for baths, trims, spa packages, and repeat visits.</li>
                <li><i class="bi bi-check-circle-fill"></i> Rich pet profiles with notes, photos, reminders, and care preferences.</li>
                <li><i class="bi bi-check-circle-fill"></i> Clear updates for staff, admins, and pet parents at every step.</li>
                <li><i class="bi bi-check-circle-fill"></i> Reports and records that keep your shop polished and easy to manage.</li>
            </ul>
        </div>
    </div>
    <div class="auth-right">
        <div class="auth-card">
            @yield('auth-content')
        </div>
    </div>
</div>
<script>
    document.querySelectorAll('[data-auto-dismiss]').forEach((alertEl) => {
        const delay = Number(alertEl.dataset.autoDismiss || 5000);
        window.setTimeout(() => {
            alertEl.classList.add('auth-alert-dismissed');
            window.setTimeout(() => alertEl.remove(), 400);
        }, delay);
    });
</script>
</body>
</html>
