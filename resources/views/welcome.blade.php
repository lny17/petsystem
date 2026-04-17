<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawCare — gentle grooming, happy pets</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bitter:400,500,600,700|manrope:400,500,600,700,800" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sage:#5a8057;--sage-l:#3d5e3a;--sage-d:#8fbd8b;
            --clay:#b8623c;--clay-l:#8b4525;
            --cream:#141a13;--stone:#1c2419;--warm:#232e20;
            --ink:#e8e2d9;--muted:#8a9985;--line:rgba(232,226,217,0.10);
            --card-bg:#1e2a1b;--nav-bg:rgba(20,26,19,0.92);
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Manrope',sans-serif;background:var(--cream);color:var(--ink);overflow-x:hidden;}
        body::before{
            content:'';position:fixed;inset:0;z-index:0;
            background:
                radial-gradient(ellipse 60% 50% at 5% 10%,rgba(90,128,87,0.15) 0%,transparent 55%),
                radial-gradient(ellipse 50% 60% at 95% 90%,rgba(184,98,60,0.10) 0%,transparent 50%),
                radial-gradient(ellipse 40% 40% at 80% 10%,rgba(61,94,58,0.12) 0%,transparent 50%),
                var(--cream);
            pointer-events:none;
        }
        nav{
            position:sticky;top:0;z-index:50;
            background:var(--nav-bg);backdrop-filter:blur(14px);
            border-bottom:1px solid var(--line);
            padding:0 5vw;height:64px;
            display:flex;align-items:center;justify-content:space-between;gap:18px;
        }
        .nav-brand{text-decoration:none;}
        .nav-name{font-family:'Bitter',serif;font-size:20px;color:var(--ink);}
        .nav-actions{display:flex;gap:10px;align-items:center;}
        .btn-nav{padding:8px 20px;border-radius:999px;font-size:14px;font-weight:600;font-family:inherit;cursor:pointer;text-decoration:none;transition:all .18s;}
        .btn-nav-ghost{border:1px solid var(--line);background:transparent;color:var(--ink);}
        .btn-nav-ghost:hover{background:var(--warm);}
        .btn-nav-solid{background:linear-gradient(135deg,var(--sage),#2e4d2b);color:white;border:none;box-shadow:0 4px 14px rgba(0,0,0,.4);}
        .btn-nav-solid:hover{color:white;box-shadow:0 6px 20px rgba(0,0,0,.5);transform:translateY(-1px);}
        .hero{
            position:relative;z-index:1;
            padding:80px 5vw 60px;
            display:flex;align-items:center;justify-content:space-between;
            gap:40px;max-width:1200px;margin:0 auto;
        }
        .hero-text{flex:1;max-width:600px;}
        .hero-eyebrow{
            display:inline-flex;align-items:center;gap:8px;
            background:rgba(90,128,87,0.18);border:1px solid rgba(90,128,87,0.35);
            border-radius:999px;padding:6px 14px;
            font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;
            color:var(--sage-d);margin-bottom:24px;
        }
        .hero-title{
            font-family:'Bitter',serif;
            font-size:clamp(38px,5vw,60px);
            line-height:1.10;color:var(--ink);margin-bottom:20px;
        }
        .hero-title em{font-style:italic;color:var(--sage-d);}
        .hero-desc{font-size:17px;color:var(--muted);line-height:1.75;margin-bottom:36px;max-width:480px;}
        .hero-cta{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:40px;}
        .btn-hero-primary{
            padding:14px 32px;border-radius:999px;font-size:16px;font-weight:700;font-family:inherit;
            background:linear-gradient(135deg,var(--sage),#2e4d2b);color:white;border:none;
            box-shadow:0 6px 22px rgba(0,0,0,.4);cursor:pointer;text-decoration:none;transition:all .2s;
        }
        .btn-hero-primary:hover{color:white;transform:translateY(-2px);box-shadow:0 10px 28px rgba(0,0,0,.5);}
        .btn-hero-ghost{
            padding:14px 28px;border-radius:999px;font-size:15px;font-weight:600;font-family:inherit;
            border:1.5px solid var(--line);background:rgba(255,255,255,0.05);color:var(--ink);
            cursor:pointer;text-decoration:none;transition:all .2s;
        }
        .btn-hero-ghost:hover{background:var(--warm);color:var(--ink);}
        .hero-pills{display:flex;flex-wrap:wrap;gap:8px;}
        .pill{
            display:inline-flex;align-items:center;gap:6px;
            background:var(--warm);border:1px solid var(--line);border-radius:999px;
            padding:6px 14px;font-size:12px;font-weight:600;color:var(--muted);
            box-shadow:0 2px 8px rgba(0,0,0,.2);
        }
        .pill i{color:var(--sage-d);}
        .hero-visual{position:relative;flex-shrink:0;width:360px;}
        .float-card{
            background:rgba(30,42,27,0.97);border:1px solid rgba(232,226,217,0.12);
            border-radius:24px;padding:24px;box-shadow:0 20px 60px rgba(0,0,0,.5);
            animation:floatCard 4s ease-in-out infinite;
        }
        @keyframes floatCard{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
        .float-apt{display:flex;align-items:center;gap:12px;margin-bottom:14px;}
        .float-apt-icon{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#3d5e3a,#5a8057);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
        .float-apt-name{font-weight:700;font-size:15px;color:var(--ink);}
        .float-apt-sub{font-size:12px;color:var(--muted);}
        .float-badge{display:inline-flex;align-items:center;gap:5px;background:rgba(90,128,87,0.22);color:var(--sage-d);border-radius:999px;padding:3px 10px;font-size:11px;font-weight:700;}
        .float-progress{height:6px;background:var(--warm);border-radius:999px;margin:14px 0 6px;overflow:hidden;}
        .float-progress-bar{height:100%;width:68%;background:linear-gradient(90deg,#3d5e3a,#8fbd8b);border-radius:999px;}
        .float-stats{display:flex;gap:12px;margin-top:14px;}
        .float-stat{flex:1;background:var(--warm);border-radius:12px;padding:10px;text-align:center;}
        .float-stat .n{font-family:'Bitter',serif;font-size:22px;color:var(--ink);}
        .float-stat .l{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);}
        .features{max-width:1200px;margin:0 auto;padding:60px 5vw;}
        .features-header{text-align:center;margin-bottom:48px;}
        .features-eyebrow{font-size:11px;font-weight:700;letter-spacing:.10em;text-transform:uppercase;color:var(--sage-d);margin-bottom:10px;}
        .features-title{font-family:'Bitter',serif;font-size:36px;color:var(--ink);margin-bottom:12px;}
        .features-desc{font-size:15px;color:var(--muted);max-width:500px;margin:0 auto;}
        .features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;}
        .feature-card{
            background:var(--card-bg);border:1px solid var(--line);border-radius:20px;
            padding:24px;transition:transform .2s,box-shadow .2s;
        }
        .feature-card:hover{transform:translateY(-4px);box-shadow:0 16px 40px rgba(0,0,0,.35);}
        .feature-icon{width:48px;height:48px;border-radius:14px;background:rgba(90,128,87,0.18);display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:16px;}
        .feature-title{font-weight:700;font-size:15px;color:var(--ink);margin-bottom:6px;}
        .feature-desc{font-size:13px;color:var(--muted);line-height:1.65;}
        .roles{max-width:1200px;margin:0 auto;padding:20px 5vw 80px;}
        .roles-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;}
        .role-card{border-radius:20px;padding:28px;position:relative;overflow:hidden;}
        .role-card.admin{background:linear-gradient(135deg,#1f3d1c,#142e12);border:1px solid rgba(143,189,139,0.15);color:white;}
        .role-card.staff{background:linear-gradient(135deg,#3d1e0e,#2a1208);border:1px solid rgba(184,98,60,0.20);color:white;}
        .role-card.customer{background:var(--card-bg);border:1px solid var(--line);}
        .role-card .r-eyebrow{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.10em;opacity:.7;margin-bottom:8px;}
        .role-card .r-title{font-family:'Bitter',serif;font-size:24px;margin-bottom:16px;}
        .role-card .r-list{list-style:none;display:flex;flex-direction:column;gap:8px;}
        .role-card .r-list li{display:flex;align-items:flex-start;gap:8px;font-size:13px;opacity:.88;}
        .role-card .r-list li i{margin-top:2px;flex-shrink:0;}
        .cta-section{
            position:relative;z-index:1;
            max-width:1200px;margin:0 auto;padding:0 5vw 80px;
        }
        .cta-box{
            background:linear-gradient(135deg,#1a3018 0%,#0e1f0d 100%);
            border:1px solid rgba(143,189,139,0.18);
            border-radius:28px;padding:56px;text-align:center;
            position:relative;overflow:hidden;
        }
        .cta-box::before{content:'';position:absolute;top:-60px;right:-60px;width:220px;height:220px;border-radius:50%;background:rgba(143,189,139,0.06);}
        .cta-box::after{content:'';position:absolute;bottom:-40px;left:-40px;width:160px;height:160px;border-radius:50%;background:rgba(143,189,139,0.04);}
        .cta-title{font-family:'Bitter',serif;font-size:36px;color:white;margin-bottom:12px;position:relative;z-index:1;}
        .cta-desc{font-size:16px;color:rgba(255,255,255,0.55);margin-bottom:32px;position:relative;z-index:1;}
        .cta-btns{display:flex;justify-content:center;gap:12px;flex-wrap:wrap;position:relative;z-index:1;}
        .btn-cta-white{padding:13px 28px;border-radius:999px;font-size:15px;font-weight:700;font-family:inherit;background:var(--sage-d);color:#0e1f0d;border:none;cursor:pointer;text-decoration:none;transition:all .2s;}
        .btn-cta-white:hover{color:#0e1f0d;transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.3);}
        .btn-cta-outline{padding:13px 26px;border-radius:999px;font-size:15px;font-weight:600;font-family:inherit;background:transparent;color:rgba(255,255,255,0.75);border:1.5px solid rgba(255,255,255,0.20);cursor:pointer;text-decoration:none;transition:all .2s;}
        .btn-cta-outline:hover{color:white;background:rgba(255,255,255,.08);}
        footer{text-align:center;padding:24px 5vw;border-top:1px solid var(--line);font-size:13px;color:var(--muted);}
        @media(max-width:768px){
            .hero{flex-direction:column;padding:48px 5vw 40px;}
            .hero-visual{width:100%;max-width:360px;margin:0 auto;}
            .features-grid,.roles-grid{grid-template-columns:1fr;}
            .cta-box{padding:36px 24px;}
        }
        @keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
        .hero-text > *{animation:fadeUp .5s ease both;}
        .hero-eyebrow{animation-delay:.05s;}
        .hero-title{animation-delay:.12s;}
        .hero-desc{animation-delay:.20s;}
        .hero-cta{animation-delay:.28s;}
        .hero-pills{animation-delay:.36s;}
    </style>
</head>
<body>

<nav>
    <a class="nav-brand" href="/">
        <span class="nav-name">PawCare</span>
    </a>
    <div class="nav-actions">
        <a href="{{ route('login') }}" class="btn-nav btn-nav-ghost">Sign in</a>
        <a href="{{ route('register') }}" class="btn-nav btn-nav-solid">Get Started</a>
    </div>
</nav>

<section style="position:relative;z-index:1;">
    <div class="hero">
        <div class="hero-text">
            <div class="hero-eyebrow"><i class="bi bi-stars"></i> trusted by pet parents</div>
            <h1 class="hero-title">
                Gentle care,<br><em>happy tails.</em>
            </h1>
            <p class="hero-desc">
                PawCare brings stress‑free grooming to your doorstep — or our cozy studio. Book baths, trims, and spa treatments with certified stylists who love your pets like their own.
            </p>
            <div class="hero-cta">
                <a href="{{ route('register') }}" class="btn-hero-primary">Book a groom &rarr;</a>
                <a href="{{ route('login') }}" class="btn-hero-ghost">I'm a returning client</a>
            </div>
            <div class="hero-pills">
                @foreach (['Bath & Brush', 'Haircut & Styling', 'Nail Trim', 'Ear Cleaning', 'De-shedding', 'Paw Balm'] as $feat)
                    <span class="pill"><i class="bi bi-check-circle-fill"></i> {{ $feat }}</span>
                @endforeach
            </div>
        </div>

        <div class="hero-visual">
            <div class="float-card">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--sage-d);margin-bottom:14px;">Today's pampering</div>
                <div class="float-apt">
                    <div class="float-apt-icon">&#128054;</div>
                    <div>
                        <div class="float-apt-name">Max · Full groom</div>
                        <div class="float-apt-sub">9:00 AM · with Maria</div>
                    </div>
                    <span class="float-badge" style="margin-left:auto;">Checked in</span>
                </div>
                <div class="float-apt">
                    <div class="float-apt-icon" style="background:linear-gradient(135deg,#5a2a14,#b8623c);">&#128049;</div>
                    <div>
                        <div class="float-apt-name">Luna · Spa bath</div>
                        <div class="float-apt-sub">11:30 AM · with Jake</div>
                    </div>
                    <span class="float-badge" style="margin-left:auto;background:rgba(184,98,60,0.20);color:#d4845e;">Fluff dry</span>
                </div>
                <div style="font-size:12px;font-weight:600;color:var(--muted);margin-bottom:6px;">Weekly happy meter</div>
                <div class="float-progress"><div class="float-progress-bar"></div></div>
                <div style="font-size:11px;color:var(--muted);">68% · 34 wagging tails this week</div>
                <div class="float-stats">
                    <div class="float-stat"><div class="n">12</div><div class="l">furry clients</div></div>
                    <div class="float-stat"><div class="n">28</div><div class="l">appointments</div></div>
                    <div class="float-stat"><div class="n">3</div><div class="l">groomers</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features" style="position:relative;z-index:1;">
    <div class="features-header">
        <div class="features-eyebrow">why pet parents choose us</div>
        <h2 class="features-title">Calm, clean, and completely cared for</h2>
        <p class="features-desc">Every visit is tailored to your pet's comfort. From gentle handling to organic shampoos, we make grooming something to wag about.</p>
    </div>
    <div class="features-grid">
        @foreach ([
            ['icon' => '🛁', 'title' => 'Spa‑quality baths', 'desc' => 'Hypoallergenic shampoos, conditioner & blueberry facials for a shiny, healthy coat.'],
            ['icon' => '✂️', 'title' => 'Breed‑specific cuts', 'desc' => 'Our stylists are trained in standard cuts, teddy trims, and creative styling — always gentle.'],
            ['icon' => '🐾', 'title' => 'Paw & nail care', 'desc' => 'Nail trims, paw pad moisturizing, and sanitary trims to keep your pet comfortable.'],
            ['icon' => '🦷', 'title' => 'Teeth & ear wellness', 'desc' => 'Gentle ear cleaning and optional tooth‑brushing for fresh breath and healthy ears.'],
            ['icon' => '📋', 'title' => 'Personal pet profiles', 'desc' => 'We remember allergies, sensitivities, and favorite treats — every detail matters.'],
            ['icon' => '📸', 'title' => 'Photo updates', 'desc' => 'Receive a little photo diary after each groom — see the fluff and the fun.'],
            ['icon' => '📅', 'title' => 'Easy online booking', 'desc' => 'Reschedule, cancel, or book recurring grooms in just a few taps.'],
            ['icon' => '🏷️', 'title' => 'Loyalty perks', 'desc' => 'Earn points for every groom and redeem free upgrades, treats, or add‑ons.'],
        ] as $feature)
            <div class="feature-card">
                <div class="feature-icon">{!! $feature['icon'] !!}</div>
                <div class="feature-title">{{ $feature['title'] }}</div>
                <div class="feature-desc">{{ $feature['desc'] }}</div>
            </div>
        @endforeach
    </div>
</section>

<section class="roles" style="position:relative;z-index:1;">
    <div class="features-header">
        <div class="features-eyebrow">who uses pawcare</div>
        <h2 class="features-title">Everyone gets the care they deserve</h2>
    </div>
    <div class="roles-grid">
        <div class="role-card customer">
            <div class="r-eyebrow" style="color:var(--sage-d);">for the love of pets</div>
            <div class="r-title" style="color:var(--ink);">Pet Parent</div>
            <ul class="r-list" style="color:var(--muted);">
                <li><i class="bi bi-check-circle-fill" style="color:var(--sage-d);"></i> Create profiles for all your furry family</li>
                <li><i class="bi bi-check-circle-fill" style="color:var(--sage-d);"></i> Book baths, trims & spa packages 24/7</li>
                <li><i class="bi bi-check-circle-fill" style="color:var(--sage-d);"></i> Get real‑time updates & "after" photos</li>
                <li><i class="bi bi-check-circle-fill" style="color:var(--sage-d);"></i> Keep a complete history of every visit</li>
            </ul>
        </div>
        <div class="role-card staff">
            <div class="r-eyebrow">professional care</div>
            <div class="r-title">Groomer</div>
            <ul class="r-list">
                <li><i class="bi bi-check-circle-fill"></i> See a clear, organized daily schedule</li>
                <li><i class="bi bi-check-circle-fill"></i> Access pet notes, allergies & preferences</li>
                <li><i class="bi bi-check-circle-fill"></i> Update status (bath, dry, trim, ready)</li>
                <li><i class="bi bi-check-circle-fill"></i> Upload cute "spa day" photos for parents</li>
            </ul>
        </div>
        <div class="role-card admin">
            <div class="r-eyebrow">business & operations</div>
            <div class="r-title">Shop Manager</div>
            <ul class="r-list">
                <li><i class="bi bi-check-circle-fill"></i> Manage staff calendars and availability</li>
                <li><i class="bi bi-check-circle-fill"></i> Track appointments, revenue & busy times</li>
                <li><i class="bi bi-check-circle-fill"></i> Adjust services, pricing & packages</li>
                <li><i class="bi bi-check-circle-fill"></i> Keep the whole team running smoothly</li>
            </ul>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="cta-box">
        <h2 class="cta-title">Ready for a fresh, fluffy friend?</h2>
        <p class="cta-desc">Join PawCare and give your pet the gentle, loving groom they deserve.</p>
        <div class="cta-btns">
            <a href="{{ route('register') }}" class="btn-cta-white">Create free account</a>
            <a href="{{ route('login') }}" class="btn-cta-outline">Sign in to book</a>
        </div>
    </div>
</section>

<footer>
    &copy; {{ date('Y') }} PawCare — gentle grooming, happy pets. &nbsp;|&nbsp; mini capstone · designed with care
</footer>

</body>
</html>
