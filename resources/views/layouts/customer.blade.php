<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Store') &mdash; {{ config('app.name') }}</title>
    <style>
        :root {
            --ink: #1e293b;
            --muted: #64748b;
            --line: #edf0f5;
            --paper: #ffffff;
            --canvas: #f8f9fc;
            --accent: #ff6b00;
            --accent-dark: #ea580c;
            --accent-soft: #fff4eb;
            --dark: #1e293b;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--canvas);
            color: var(--ink);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }

        .customer-header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
        }

        .header-inner {
            max-width: 1240px;
            height: 76px;
            margin: 0 auto;
            padding: 0 28px;
            display: grid;
            grid-template-columns: auto auto minmax(220px, 470px) auto;
            align-items: center;
            gap: 32px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-size: 21px;
            font-weight: 850;
            letter-spacing: -0.04em;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: linear-gradient(135deg, #ff7a18, #f95e07);
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(249, 115, 22, 0.25);
        }

        .header-search {
            height: 43px;
            display: flex;
            align-items: center;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: #fafaf7;
            overflow: hidden;
        }

        .header-search input {
            min-width: 0;
            flex: 1;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            padding: 0 4px 0 18px;
            color: var(--ink);
            font-size: 13px;
        }

        .header-search button {
            width: 42px;
            height: 42px;
            border: 0;
            background: transparent;
            color: var(--ink);
            display: grid;
            place-items: center;
            cursor: pointer;
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .cart-link {
            position: relative;
        }

        .cart-count {
            position: absolute;
            right: -3px;
            top: -4px;
            min-width: 17px;
            height: 17px;
            display: grid;
            place-items: center;
            padding: 0 4px;
            border: 2px solid #fff;
            border-radius: 999px;
            background: #ff6b00;
            color: #ffffff;
            font-size: 9px;
            font-weight: 900;
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .header-nav a {
            position: relative;
            color: #55574f;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 750;
        }

        .header-nav a:hover,
        .header-nav a.active {
            color: var(--ink);
        }

        .header-nav a.active::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -27px;
            height: 2px;
            background: var(--accent);
        }

        .icon-link,
        .logout-button {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 50%;
            background: #fff;
            color: var(--ink);
            text-decoration: none;
            cursor: pointer;
        }

        .logout-button {
            width: auto;
            padding: 0 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 750;
        }

        .main {
            max-width: 1240px;
            width: 100%;
            margin: 0 auto;
            padding: 24px 28px 48px;
        }

        .alert {
            margin-bottom: 16px;
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 13px;
        }

        .alert-success {
            background: #fff4eb;
            color: #c2410c;
            border: 1px solid #fed7aa;
        }

        .customer-footer {
            margin-top: auto;
            border-top: 1px solid var(--line);
            background: #fff;
            padding: 24px 28px;
        }

        .footer-inner {
            max-width: 1184px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 820px) {
            .header-nav { display: none; }
            .header-inner {
                height: auto;
                min-height: 68px;
                grid-template-columns: 1fr auto;
                gap: 10px;
                padding: 10px 16px;
            }
            .header-search {
                grid-column: 1 / -1;
                grid-row: 2;
                width: 100%;
            }
            .logout-button { display: none; }
            .main { padding: 16px; }
            .footer-inner { flex-direction: column; gap: 8px; text-align: center; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
    @endphp

    <header class="customer-header">
        <div class="header-inner">
            <a href="{{ route('customer.dashboard') }}" class="brand">
                <span class="brand-mark">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </span>
                <span>{{ strtoupper(config('app.name')) }}</span>
            </a>

            <nav class="header-nav" aria-label="Main navigation">
                <a class="active" href="{{ route('customer.dashboard') }}">Shop</a>
                <a href="{{ route('customer.dashboard') }}#collection">New arrivals</a>
                <a href="{{ route('customer.dashboard') }}#categories">Categories</a>
            </nav>

            <form class="header-search" method="GET" action="{{ route('customer.dashboard') }}">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search the collection">
                <button type="submit" aria-label="Search">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                </button>
            </form>

            <div class="header-actions">
                <a class="icon-link" href="#categories" aria-label="Account">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                </a>
                <a class="icon-link cart-link" href="{{ route('customer.cart.index') }}" aria-label="Shopping cart">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/><path d="M3 4h2l2.7 10.4A2 2 0 0 0 9.6 16H18a2 2 0 0 0 2-1.6L21 7H6"/></svg>
                    @if ($cartCount > 0)
                        <span class="cart-count">{{ $cartCount }}</span>
                    @endif
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="logout-button" type="submit">Sign out</button>
                </form>
            </div>
        </div>
    </header>

    <main class="main">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="customer-footer">
        <div class="footer-inner">
            <strong>{{ strtoupper(config('app.name')) }}</strong>
            <span>&copy; {{ date('Y') }} {{ $user->name }}</span>
        </div>
    </footer>
</body>
</html>
