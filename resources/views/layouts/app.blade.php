<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') &mdash; {{ config('app.name', 'CommerceHub') }}</title>
    <style>
        :root {
            --bg-page: #f8f9fc;
            --bg-card: #ffffff;
            --bg-sidebar: #ffffff;
            --text: #1e293b;
            --text-secondary: #475569;
            --muted: #64748b;
            --border: #edf0f5;
            --primary: #ff6b00;
            --primary-dark: #ea580c;
            --primary-soft: #fff4eb;
            --indigo: #f95e07;
            --success-bg: #dcfce7;
            --success-text: #166534;
            --danger-bg: #fee2e2;
            --danger-text: #991b1b;
            --warning-bg: #fff3e0;
            --warning-text: #c2410c;
            --shadow-sm: 0 4px 20px rgba(15, 23, 42, 0.04);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: var(--bg-page);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        .shell {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            background: #ffffff;
            color: var(--text);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 22px 16px;
            border-right: 1px solid var(--border);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            left: -20px;
            right: -20px;
            bottom: -36px;
            height: 108px;
            background: linear-gradient(135deg, #ff7a18 0%, #ff5e00 100%);
            border-radius: 55% 45% 0 0 / 48px 34px 0 0;
            opacity: 0.92;
            pointer-events: none;
            z-index: 0;
        }

        .sidebar > div {
            position: relative;
            z-index: 1;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 8px 20px;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
            color: var(--text);
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #ff7a18, #f95e07);
            color: #fff;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(249, 115, 22, 0.28);
        }

        .brand-text strong {
            display: block;
            font-size: 15.5px;
            letter-spacing: -0.015em;
            color: var(--text);
        }

        .brand-text span {
            display: block;
            font-size: 11.5px;
            color: var(--muted);
        }

        .nav-section {
            margin-top: 22px;
        }

        .nav-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #94a3b8;
            padding: 0 10px 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .nav-item:hover {
            background: var(--primary-soft);
            color: var(--primary-dark);
        }

        .nav-item.active {
            background: linear-gradient(135deg, #ff7a18, #f95e07);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 8px 18px rgba(249, 115, 22, 0.26);
        }

        .sidebar-footer {
            border-top: 1px solid var(--border);
            padding-top: 14px;
            padding-bottom: 44px;
            position: relative;
            z-index: 1;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            background: #fff9f4;
            border: 1px solid #ffe4cc;
            border-radius: 12px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            background: linear-gradient(135deg, #ff7a18, #f95e07);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .sidebar-user-meta strong {
            display: block;
            font-size: 13.5px;
            color: var(--text);
        }

        .sidebar-user-meta span {
            display: block;
            font-size: 12px;
            color: var(--muted);
        }

        .main-area {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
            height: 64px;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .menu-toggle {
            display: none;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            width: 36px;
            height: 36px;
            border-radius: 9px;
            cursor: pointer;
            place-items: center;
        }

        .workspace-crumb {
            font-size: 13.5px;
            color: var(--muted);
            font-weight: 500;
        }

        .workspace-crumb strong {
            color: var(--text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid #fed7aa;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: var(--text);
            padding: 8px 13px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .logout-btn:hover {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .app-main {
            padding: 28px 28px 48px;
            max-width: 1240px;
            width: 100%;
            margin: 0 auto;
        }

        .page-head {
            margin-bottom: 24px;
        }

        .page-head h1 {
            margin: 0 0 6px;
            font-size: 26px;
            letter-spacing: -0.025em;
        }

        .page-head p {
            margin: 0;
            color: var(--muted);
            font-size: 14.5px;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success-text);
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid #fecaca;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 18px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            box-shadow: var(--shadow-sm);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .badge-active {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .badge-inactive {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        .sidebar-backdrop {
            display: none;
        }

        @media (max-width: 960px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                width: 260px;
                z-index: 45;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
            }
            .sidebar.open { transform: translateX(0); }
            .sidebar-backdrop.open {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.5);
                z-index: 40;
            }
            .menu-toggle { display: grid; }
            .topbar { padding: 0 16px; }
            .app-main { padding: 20px 16px 36px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $roleName = $user->role?->name ?? 'User';
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('') ?: 'U';
    @endphp

    <div class="shell">
        <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

        <aside class="sidebar" id="app-sidebar">
            <div>
                <a href="{{ route('home') }}" class="sidebar-brand">
                    <span class="brand-mark">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </span>
                    <div class="brand-text">
                        <strong>{{ config('app.name', 'CommerceHub') }}</strong>
                        <span>@yield('workspace_label', 'Workspace')</span>
                    </div>
                </a>

                <nav class="nav-section" aria-label="Workspace Navigation">
                    <div class="nav-label">Navigation</div>
                    @if ($roleName === 'Super Admin')
                        <a href="{{ route('super-admin.dashboard') }}" class="nav-item active">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                            Super Admin Console
                        </a>
                        <a href="#merchant-directory" class="nav-item">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            Merchant Directory
                        </a>
                    @elseif ($roleName === 'Merchant')
                        <a href="{{ route('merchant.dashboard') }}" class="nav-item {{ request()->routeIs('merchant.dashboard') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                            Merchant Dashboard
                        </a>
                        <a href="{{ route('merchant.products.index') }}" class="nav-item {{ request()->routeIs('merchant.products.index') || request()->routeIs('merchant.products.edit') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            My Products
                        </a>
                        <a href="{{ route('merchant.products.create') }}" class="nav-item {{ request()->routeIs('merchant.products.create') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                            Add Product
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="nav-item active">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Customer Portal
                        </a>
                    @endif
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <span class="avatar">{{ $initials }}</span>
                    <div class="sidebar-user-meta">
                        <strong>{{ $user->name }}</strong>
                        <span>{{ $roleName }}</span>
                    </div>
                </div>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Toggle Menu">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <div class="workspace-crumb">
                        Portal / <strong>@yield('workspace_label', 'Dashboard')</strong>
                    </div>
                </div>

                <div class="topbar-right">
                    <span class="role-pill">{{ $roleName }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Sign Out
                        </button>
                    </form>
                </div>
            </header>

            <main class="app-main">
                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink:0;margin-top:1px;"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const toggle = document.getElementById('menu-toggle');
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            if (!toggle || !sidebar || !backdrop) {
                return;
            }

            function closeMenu() {
                sidebar.classList.remove('open');
                backdrop.classList.remove('open');
            }

            toggle.addEventListener('click', function () {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('open');
            });

            backdrop.addEventListener('click', closeMenu);
        })();
    </script>
    @stack('scripts')
</body>
</html>
