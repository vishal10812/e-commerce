<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'CommerceHub') }} &mdash; Modern E-Commerce Storefront</title>
    <style>
        :root {
            --bg: #f8f9fc;
            --surface: #ffffff;
            --surface-soft: #fff4eb;
            --text: #1e293b;
            --text-secondary: #475569;
            --muted: #64748b;
            --border: #edf0f5;
            --primary: #ff6b00;
            --primary-dark: #ea580c;
            --indigo: #f95e07;
            --dark: #1e293b;
            --shadow-sm: 0 4px 20px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 14px 34px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 24px 54px rgba(249, 115, 22, 0.16);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .announcement {
            background: var(--dark);
            color: #cbd5e1;
            font-size: 12.5px;
            text-align: center;
            padding: 8px 16px;
            letter-spacing: 0.01em;
        }

        .announcement strong {
            color: #fff;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
            gap: 20px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--text);
            font-weight: 800;
            font-size: 19px;
            letter-spacing: -0.025em;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--primary), var(--indigo));
            color: #fff;
            display: grid;
            place-items: center;
            box-shadow: 0 6px 16px rgba(249, 115, 22, 0.26);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 26px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 14px;
            font-weight: 500;
            transition: color 0.15s ease;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.16s ease;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-outline {
            color: var(--text);
            background: #fff;
            border-color: #cbd5e1;
        }

        .btn-outline:hover {
            border-color: #94a3b8;
            background: #f8fafc;
            transform: translateY(-1px);
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.26);
        }

        .btn-primary:hover {
            box-shadow: 0 12px 26px rgba(249, 115, 22, 0.36);
            transform: translateY(-1px);
        }

        .hero {
            padding: 68px 0 64px;
            background:
                radial-gradient(circle at 85% 15%, rgba(255, 107, 0, 0.12), transparent 44%),
                radial-gradient(circle at 12% 80%, rgba(249, 115, 22, 0.08), transparent 40%),
                #f8f9fc;
            border-bottom: 1px solid var(--border);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.95fr;
            gap: 44px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            border-radius: 999px;
            background: #fff4eb;
            border: 1px solid #fed7aa;
            color: var(--primary-dark);
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
        }

        .hero h1 {
            margin: 0 0 18px;
            font-size: clamp(34px, 4.4vw, 50px);
            line-height: 1.1;
            letter-spacing: -0.03em;
            color: var(--text);
        }

        .hero h1 span {
            background: linear-gradient(135deg, var(--primary), var(--indigo));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            margin: 0 0 28px;
            font-size: 16.5px;
            color: var(--muted);
            max-width: 540px;
        }

        .hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 32px;
        }

        .hero-cta .btn {
            padding: 13px 22px;
            font-size: 15px;
        }

        .trust-row {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
            font-size: 13.5px;
            color: var(--text-secondary);
        }

        .trust-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .trust-item svg {
            color: var(--primary);
            flex-shrink: 0;
        }

        .showcase-card {
            background: linear-gradient(160deg, #ff7a18 0%, #f95e07 58%, #ea580c 100%);
            color: #ffffff;
            border-radius: 22px;
            padding: 28px;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.16);
            position: relative;
            overflow: hidden;
        }

        .showcase-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .showcase-top h2 {
            margin: 0;
            font-size: 17px;
            letter-spacing: -0.01em;
        }

        .showcase-badge {
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .tier-list {
            display: grid;
            gap: 12px;
        }

        .tier {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: background 0.15s ease;
        }

        .tier:hover {
            background: rgba(255, 255, 255, 0.09);
        }

        .tier-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .tier-body strong {
            display: block;
            font-size: 14.5px;
            color: #fff;
            margin-bottom: 2px;
        }

        .tier-body span {
            display: block;
            font-size: 12.8px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.45;
        }

        .section {
            padding: 64px 0;
        }

        .section-alt {
            background: #ffffff;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 30px;
        }

        .section-title {
            margin: 0 0 6px;
            font-size: 26px;
            letter-spacing: -0.025em;
        }

        .section-sub {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
        }

        .cat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .cat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .cat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: #fed7aa;
        }

        .cat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #fff4eb;
            color: var(--primary);
            display: grid;
            place-items: center;
            margin-bottom: 14px;
        }

        .cat-card h3 {
            margin: 0 0 6px;
            font-size: 16px;
        }

        .cat-card p {
            margin: 0;
            font-size: 13.5px;
            color: var(--muted);
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px;
            box-shadow: var(--shadow-sm);
        }

        .card-num {
            display: inline-grid;
            place-items: center;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #fff4eb;
            color: var(--primary);
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .card h3 {
            margin: 0 0 8px;
            font-size: 17px;
        }

        .card p {
            margin: 0;
            font-size: 14px;
            color: var(--muted);
        }

        .cta-banner {
            background: linear-gradient(135deg, #ff7a18 0%, #f95e07 100%);
            color: #fff;
            border-radius: 20px;
            padding: 38px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            box-shadow: var(--shadow-md);
        }

        .cta-banner h2 {
            margin: 0 0 6px;
            font-size: 24px;
            letter-spacing: -0.02em;
        }

        .cta-banner p {
            margin: 0;
            color: rgba(255, 255, 255, 0.9);
            font-size: 15px;
        }

        .cta-banner .btn-white {
            background: #fff;
            color: var(--dark);
            padding: 12px 22px;
        }

        .cta-banner .btn-white:hover {
            background: #f1f5f9;
        }

        footer {
            background: #fff;
            border-top: 1px solid var(--border);
            padding: 26px 0;
            color: var(--muted);
            font-size: 13.5px;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        @media (max-width: 960px) {
            .hero-grid { grid-template-columns: 1fr; }
            .cat-grid { grid-template-columns: repeat(2, 1fr); }
            .cards { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .cta-banner { flex-direction: column; align-items: flex-start; }
        }

        @media (max-width: 540px) {
            .cat-grid { grid-template-columns: 1fr; }
            .navbar-inner { height: 64px; }
        }
    </style>
</head>
<body>
    <div class="announcement">
        <strong>{{ config('app.name', 'CommerceHub') }}</strong> &mdash; Secure Multi-Role E-Commerce Platform for Teams &amp; Customers
    </div>

    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                        <path d="M3 6h18"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </span>
                <span>{{ config('app.name', 'CommerceHub') }}</span>
            </a>

            <nav class="nav-links" aria-label="Primary">
                <a href="#collections">Storefront</a>
                <a href="#architecture">Role Workflow</a>
                <a href="{{ route('login') }}">Account Portal</a>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('login') }}" class="btn btn-outline">Sign In</a>
                <a href="{{ route('login', ['tab' => 'signup']) }}" class="btn btn-primary">Customer Sign Up</a>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    Role-Based E-Commerce Platform
                </span>
                <h1>Shop seamlessly. Manage your <span>entire store</span> with clarity.</h1>
                <p class="hero-desc">
                    A unified commerce experience where Customers sign up and shop effortlessly,
                    Merchants handle daily catalog operations, and Super Admins oversee every Merchant account.
                </p>
                <div class="hero-cta">
                    <a href="{{ route('login', ['tab' => 'signup']) }}" class="btn btn-primary">
                        Create Customer Account
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline">Sign In to Portal</a>
                </div>

                <div class="trust-row">
                    <span class="trust-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Role-Protected Routes
                    </span>
                    <span class="trust-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Multi-Merchant Governance
                    </span>
                    <span class="trust-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
                        Verified Customer Accounts
                    </span>
                </div>
            </div>

            <div class="showcase-card">
                <div class="showcase-top">
                    <h2>Access Architecture</h2>
                    <span class="showcase-badge">3 Role Tiers</span>
                </div>

                <div class="tier-list">
                    <div class="tier">
                        <div class="tier-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4.2L18.5 21 12 16.8 5.5 21l2-7.8L2 9h7z"/></svg>
                        </div>
                        <div class="tier-body">
                            <strong>Super Admin</strong>
                            <span>Creates, updates, activates/deactivates, and manages multiple Merchant accounts centrally.</span>
                        </div>
                    </div>

                    <div class="tier">
                        <div class="tier-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        </div>
                        <div class="tier-body">
                            <strong>Merchant Workspace</strong>
                            <span>Dedicated operations dashboard provisioned by Super Admin for store &amp; catalog workflows.</span>
                        </div>
                    </div>

                    <div class="tier">
                        <div class="tier-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div class="tier-body">
                            <strong>Customer Portal</strong>
                            <span>Self-service signup and authenticated login straight to the customer dashboard.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="collections" class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Storefront Experience</h2>
                    <p class="section-sub">Designed for clean product discovery, fast checkout, and organized store administration.</p>
                </div>
                <a href="{{ route('login', ['tab' => 'signup']) }}" class="btn btn-outline">Join as Customer</a>
            </div>

            <div class="cat-grid">
                <article class="cat-card">
                    <div class="cat-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>
                    </div>
                    <h3>Electronics</h3>
                    <p>Curated gadgets, workspace gear, and everyday tech essentials.</p>
                </article>

                <article class="cat-card">
                    <div class="cat-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg>
                    </div>
                    <h3>Apparel</h3>
                    <p>Modern essentials, seasonal collections, and everyday wear.</p>
                </article>

                <article class="cat-card">
                    <div class="cat-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <h3>Home &amp; Living</h3>
                    <p>Thoughtful decor, lighting, and functional living pieces.</p>
                </article>

                <article class="cat-card">
                    <div class="cat-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                    </div>
                    <h3>Accessories</h3>
                    <p>Watches, travel organizers, and signature everyday carry.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="architecture" class="section section-alt">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2 class="section-title">How Access Works</h2>
                    <p class="section-sub">Every user signs in through one unified gateway and lands in their authorized workspace.</p>
                </div>
            </div>

            <div class="cards">
                <article class="card">
                    <span class="card-num">01</span>
                    <h3>Customer Self Sign Up</h3>
                    <p>Customers register directly from the unified auth page and are immediately signed in to their customer dashboard.</p>
                </article>

                <article class="card">
                    <span class="card-num">02</span>
                    <h3>Super Admin Provisioning</h3>
                    <p>Super Admins create multiple Merchant accounts, track who created them, edit profiles, and toggle active status anytime.</p>
                </article>

                <article class="card">
                    <span class="card-num">03</span>
                    <h3>Active Status Guard</h3>
                    <p>Only active accounts can sign in. Inactive Merchants are automatically blocked at authentication.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cta-banner">
                <div>
                    <h2>Ready to enter your workspace?</h2>
                    <p>Sign in with your Super Admin, Merchant, or Customer credentials, or sign up as a new Customer.</p>
                </div>
                <div class="nav-actions">
                    <a href="{{ route('login') }}" class="btn btn-white">Open Account Portal</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'CommerceHub') }}. All rights reserved.</span>
            <span>Secure Role-Based E-Commerce Platform</span>
        </div>
    </footer>
</body>
</html>
