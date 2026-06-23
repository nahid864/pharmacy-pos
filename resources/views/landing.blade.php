<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaCare POS — Pharmacy Management Software</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:   #1B2A4A;
            --green:  #1F8A70;
            --green2: #7CC242;
            --white:  #ffffff;
            --gray:   #6c757d;
            --light:  #f8f9fa;
        }

        body { font-family: 'Poppins', sans-serif; color: #444; line-height: 1.7; }

        a { text-decoration: none; color: inherit; }

        /* ── TOP UTILITY BAR ────────────────────────────────────────── */
        .top-bar {
            background: var(--light);
            border-bottom: 1px solid #e5e7eb;
            padding: 6px 0;
            font-size: 13px;
            color: var(--gray);
        }
        .top-bar .container { display: flex; justify-content: space-between; align-items: center; }
        .top-bar .contacts span { margin-right: 20px; }
        .top-bar .contacts i  { color: var(--green); margin-right: 5px; }
        .top-bar .btn-login-sm {
            background: var(--green);
            color: #fff;
            padding: 4px 18px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .5px;
            transition: background .2s;
        }
        .top-bar .btn-login-sm:hover { background: var(--navy); }

        /* ── STICKY HEADER ──────────────────────────────────────────── */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fff;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
            padding: 14px 0;
        }
        .site-header .container { display: flex; justify-content: space-between; align-items: center; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon {
            width: 44px; height: 44px;
            background: var(--green);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 22px; font-weight: 900;
        }
        .brand-name { font-size: 22px; font-weight: 800; color: var(--navy); line-height: 1.1; }
        .brand-name span { display: block; font-size: 11px; font-weight: 400; color: var(--gray); letter-spacing: 1.5px; }
        .btn-login {
            background: var(--green);
            color: #fff;
            padding: 10px 30px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: .5px;
            transition: all .2s;
            border: 2px solid var(--green);
        }
        .btn-login:hover { background: var(--navy); border-color: var(--navy); }

        /* ── CONTAINER ──────────────────────────────────────────────── */
        .container { max-width: 1180px; margin: 0 auto; padding: 0 20px; }

        /* ── HERO ───────────────────────────────────────────────────── */
        .hero {
            background: linear-gradient(135deg, var(--navy) 0%, #0f1e36 60%, #1a3a2a 100%);
            color: #fff;
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231F8A70' fill-opacity='0.07'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }
        .hero-content { position: relative; z-index: 1; max-width: 720px; }
        .hero-kicker {
            display: inline-block;
            background: rgba(31,138,112,.25);
            border: 1px solid rgba(31,138,112,.4);
            color: #7CC242;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            padding: 5px 16px;
            border-radius: 20px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }
        .hero h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 20px;
            color: #fff;
        }
        .hero h1 em { color: var(--green2); font-style: normal; }
        .hero-tagline {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 36px;
            font-size: 16px;
            color: rgba(255,255,255,.75);
            flex-wrap: wrap;
        }
        .hero-tagline .dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
        .dot-green  { background: #7CC242; }
        .dot-blue   { background: #38bdf8; }
        .dot-orange { background: #fb923c; }
        .hero-tagline span { font-weight: 600; color: #fff; }
        .btn-hero {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--green);
            color: #fff;
            padding: 14px 38px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            transition: all .25s;
            box-shadow: 0 8px 24px rgba(31,138,112,.35);
        }
        .btn-hero:hover { background: #7CC242; transform: translateY(-2px); box-shadow: 0 12px 28px rgba(124,194,66,.35); }

        /* ── SECTION COMMONS ────────────────────────────────────────── */
        section { padding: 80px 0; }
        .section-kicker {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 12px; font-weight: 700; color: var(--green);
            text-transform: uppercase; letter-spacing: 1.5px;
            margin-bottom: 12px;
        }
        .section-kicker::before {
            content: ''; width: 4px; height: 18px;
            background: var(--green); border-radius: 2px;
        }
        .section-title {
            font-size: clamp(1.5rem, 3vw, 2.2rem);
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 16px;
            line-height: 1.25;
        }
        .section-body { color: var(--gray); font-size: 15px; max-width: 520px; line-height: 1.8; }

        /* ── ABOUT US ───────────────────────────────────────────────── */
        .about { background: var(--light); }
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
        .about-visual { position: relative; }
        .exp-badge {
            background: var(--green);
            color: #fff;
            border-radius: 16px;
            padding: 30px 28px;
            display: inline-block;
            text-align: center;
            box-shadow: 0 12px 30px rgba(31,138,112,.3);
        }
        .exp-badge .num { font-size: 52px; font-weight: 900; line-height: 1; }
        .exp-badge .plus { font-size: 32px; vertical-align: top; }
        .exp-badge .label { font-size: 13px; letter-spacing: 1px; opacity: .9; margin-top: 4px; }
        .about-illustration {
            background: linear-gradient(135deg, #e8f5f2 0%, #d0ece6 100%);
            border-radius: 20px;
            padding: 40px;
            margin-top: 20px;
            text-align: center;
            font-size: 72px;
        }
        .feature-list { margin-top: 28px; display: flex; flex-direction: column; gap: 12px; }
        .feature-item { display: flex; align-items: center; gap: 12px; font-size: 14px; color: #444; }
        .feature-item i { color: var(--green); font-size: 16px; flex-shrink: 0; }

        /* ── WHY CHOOSE US ──────────────────────────────────────────── */
        .why { background: #fff; }
        .why .two-col { direction: rtl; }
        .why .two-col > * { direction: ltr; }
        .grid-2x2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 28px; }
        .why-card {
            background: var(--light);
            border-radius: 12px;
            padding: 22px 18px;
            border-left: 4px solid var(--green);
        }
        .why-card i { font-size: 22px; color: var(--green); margin-bottom: 10px; }
        .why-card h4 { font-size: 14px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
        .why-card p  { font-size: 13px; color: var(--gray); }

        /* ── FOOTER ─────────────────────────────────────────────────── */
        .site-footer { background: var(--navy); color: rgba(255,255,255,.75); padding: 60px 0 40px; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 40px; }
        .footer-brand .brand-name { color: #fff; font-size: 20px; }
        .footer-brand .brand-name span { color: rgba(255,255,255,.5); }
        .footer-tagline { margin-top: 14px; font-size: 14px; line-height: 1.7; color: rgba(255,255,255,.6); }
        .social-links { display: flex; gap: 10px; margin-top: 20px; }
        .social-link {
            width: 36px; height: 36px; border-radius: 8px;
            background: var(--green);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 14px;
            transition: background .2s;
        }
        .social-link:hover { background: var(--green2); }
        .footer-col h5 { color: #fff; font-weight: 700; margin-bottom: 16px; font-size: 15px; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 10px; font-size: 13px; }
        .footer-col ul li i { margin-right: 8px; color: var(--green); }

        /* ── BOTTOM BAR ─────────────────────────────────────────────── */
        .bottom-bar {
            background: #111c30;
            padding: 14px 0;
            font-size: 12px;
            color: rgba(255,255,255,.45);
        }
        .bottom-bar .container { display: flex; justify-content: space-between; align-items: center; }
        .bottom-bar a { color: var(--green2); }
        .back-to-top {
            width: 32px; height: 32px; border-radius: 6px;
            background: var(--green); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; cursor: pointer; transition: background .2s;
        }
        .back-to-top:hover { background: var(--green2); }

        /* ── RESPONSIVE ─────────────────────────────────────────────── */
        @media (max-width: 768px) {
            .two-col, .footer-grid { grid-template-columns: 1fr; }
            .why .two-col { direction: ltr; }
            .hero { padding: 60px 0 50px; }
            .top-bar .contacts { display: none; }
        }
    </style>
</head>
<body>

<!-- ═══════════════════════════════════════════════════
     TOP UTILITY BAR
════════════════════════════════════════════════════ -->
<div class="top-bar">
    <div class="container">
        <div class="contacts">
            <span><i class="fas fa-phone-alt"></i>+880 1XXX-XXXXXX</span>
            <span><i class="fas fa-envelope"></i>info@pharmacare.com</span>
            <span><i class="fas fa-clock"></i>Sat–Thu: 8:00 AM – 9:00 PM</span>
        </div>
        <a href="{{ route('login') }}" class="btn-login-sm">LOGIN</a>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════
     STICKY HEADER
════════════════════════════════════════════════════ -->
<header class="site-header">
    <div class="container">
        <div class="brand">
            <div class="brand-name">
                PharmaCare
                <span>POS & Management</span>
            </div>
        </div>
        <a href="{{ route('login') }}" class="btn-login">
            <i class="fas fa-sign-in-alt" style="margin-right:6px;"></i> LOGIN
        </a>
    </div>
</header>

<!-- ═══════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════ -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-kicker">Welcome to PharmaCare</div>
            <h1>Pharmacy <em>POS</em> &amp;<br>Management Software</h1>
            <div class="hero-tagline">
                <span class="dot dot-green"></span>
                <span>Retail</span>
                <span class="dot dot-blue"></span>
                <span>Wholesale</span>
                <span class="dot dot-orange"></span>
                <span>Inventory</span>
            </div>
            <a href="{{ route('login') }}" class="btn-hero">
                <i class="fas fa-sign-in-alt"></i> Login to Dashboard
            </a>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════
     ABOUT US
════════════════════════════════════════════════════ -->
<section class="about">
    <div class="container">
        <div class="two-col">

            <div class="about-visual">
                <div class="exp-badge">
                    <div class="num">5<span class="plus">+</span></div>
                    <div class="label">YEARS OF EXPERIENCE</div>
                </div>
                <div class="about-illustration">
                    💊
                </div>
            </div>

            <div>
                <div class="section-kicker">ABOUT US</div>
                <h2 class="section-title">Smart Solutions For Pharmacy Management!</h2>
                <p class="section-body">
                    PharmaCare POS delivers a complete pharmacy management experience — from fast
                    point-of-sale billing to real-time stock control and financial reporting. Designed
                    for retail and wholesale pharmacies, our system keeps your business running
                    smoothly every day.
                </p>
                <div class="feature-list">
                    <div class="feature-item"><i class="fas fa-check-circle"></i> Fast billing &amp; invoicing</div>
                    <div class="feature-item"><i class="fas fa-check-circle"></i> Batch &amp; expiry tracking</div>
                    <div class="feature-item"><i class="fas fa-check-circle"></i> Verified stock control</div>
                    <div class="feature-item"><i class="fas fa-check-circle"></i> Multi-role access (Admin / Manager / Cashier)</div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════
     WHY CHOOSE US
════════════════════════════════════════════════════ -->
<section class="why">
    <div class="container">
        <div class="two-col">

            <div>
                <div class="section-kicker">WHY CHOOSE US</div>
                <h2 class="section-title">Everything Your Pharmacy Needs in One System</h2>
                <p class="section-body">
                    Built specifically for pharmacies, PharmaCare POS combines POS checkout, inventory
                    management, customer tracking, and financial reporting under one roof — saving time
                    and reducing errors across your entire operation.
                </p>
                <div class="grid-2x2">
                    <div class="why-card">
                        <i class="fas fa-cash-register"></i>
                        <h4>Quick POS Checkout</h4>
                        <p>Fast, accurate billing for retail and wholesale sales.</p>
                    </div>
                    <div class="why-card">
                        <i class="fas fa-boxes"></i>
                        <h4>Real-Time Inventory</h4>
                        <p>Live stock updates with low-stock and expiry alerts.</p>
                    </div>
                    <div class="why-card">
                        <i class="fas fa-users"></i>
                        <h4>Customer &amp; Due Management</h4>
                        <p>Track customers, outstanding dues and purchase history.</p>
                    </div>
                    <div class="why-card">
                        <i class="fas fa-chart-bar"></i>
                        <h4>Accounts &amp; Reports</h4>
                        <p>Profit/loss summaries, daily sales and salary reports.</p>
                    </div>
                </div>
            </div>

            <div class="about-visual">
                <div class="exp-badge">
                    <div class="num">100<span class="plus">%</span></div>
                    <div class="label">PHARMACY FOCUSED</div>
                </div>
                <div class="about-illustration">
                    🏥
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════
     FOOTER
════════════════════════════════════════════════════ -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="brand">
                    <div class="brand-name">
                        PharmaCare
                        <span>POS & Management</span>
                    </div>
                </div>
                <p class="footer-tagline">
                    A complete POS &amp; management solution built for modern pharmacies.
                    Fast, reliable, and easy to use.
                </p>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h5>Address</h5>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i>123 Pharmacy Road,<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Dhaka, Bangladesh</li>
                    <li><i class="fas fa-phone-alt"></i>+880 1XXX-XXXXXX</li>
                    <li><i class="fas fa-envelope"></i>info@pharmacare.com</li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Hours</h5>
                <ul>
                    <li><i class="fas fa-clock"></i>Sat–Thu: 8 AM – 9 PM</li>
                    <li><i class="fas fa-clock"></i>Friday: 2 PM – 9 PM</li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<!-- ═══════════════════════════════════════════════════
     BOTTOM BAR
════════════════════════════════════════════════════ -->
<div class="bottom-bar">
    <div class="container">
        <span>&copy; {{ date('Y') }} PharmaCare POS. All rights reserved.</span>
        <div style="display:flex;align-items:center;gap:14px;">
            <span>Developed by <a href="#">YourName / Dev Studio</a></span>
            <a href="#" class="back-to-top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">
                <i class="fas fa-chevron-up"></i>
            </a>
        </div>
    </div>
</div>

</body>
</html>
