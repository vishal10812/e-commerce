<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Access &mdash; {{ config('app.name', 'CommerceHub') }}</title>
    <style>
        :root {
            --bg-page: #f8f9fc;
            --bg-surface: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border: #edf0f5;
            --accent: #ff6b00;
            --accent-hover: #ea580c;
            --indigo: #f95e07;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #b91c1c;
            --success-bg: #f0fdf4;
            --success-border: #bbf7d0;
            --success-text: #166534;
            --shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background:
                radial-gradient(circle at 12% 10%, #ffe8d6 0%, transparent 38%),
                radial-gradient(circle at 90% 90%, #fff1e6 0%, transparent 40%),
                var(--bg-page);
            color: var(--text-primary);
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 28px;
            max-width: 1120px;
            width: 100%;
            margin: 0 auto;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 800;
            font-size: 18px;
            letter-spacing: -0.02em;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--indigo));
            color: #fff;
            display: grid;
            place-items: center;
            box-shadow: 0 6px 14px rgba(249, 115, 22, 0.25);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 13.5px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.15s ease;
        }

        .back-link:hover {
            color: var(--text-primary);
            border-color: #cbd5e1;
            background: #fff;
            transform: translateY(-1px);
        }

        .auth-wrapper {
            flex: 1;
            display: grid;
            place-items: center;
            padding: 16px 16px 48px;
        }

        .auth-shell {
            width: 100%;
            max-width: 1000px;
            background: var(--bg-surface);
            border-radius: 22px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(226, 232, 240, 0.9);
            overflow: hidden;
            display: grid;
            grid-template-columns: 0.96fr 1.14fr;
        }

        .auth-aside {
            background:
                radial-gradient(circle at top right, rgba(255, 255, 255, 0.22), transparent 55%),
                linear-gradient(160deg, #ff7a18 0%, #f95e07 58%, #ea580c 100%);
            color: #ffffff;
            padding: 42px 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 28px;
        }

        .aside-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.32);
            padding: 6px 12px;
            border-radius: 999px;
            width: fit-content;
        }

        .auth-aside h1 {
            margin: 18px 0 10px;
            font-size: 28px;
            line-height: 1.18;
            letter-spacing: -0.025em;
        }

        .auth-aside > div > p {
            margin: 0;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            line-height: 1.6;
        }

        .role-list {
            display: grid;
            gap: 11px;
            margin-top: 24px;
        }

        .role-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 12px 14px;
        }

        .role-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .role-item strong {
            display: block;
            font-size: 13.5px;
            color: #ffffff;
            margin-bottom: 2px;
        }

        .role-item span {
            display: block;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.4;
        }

        .aside-footer {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.85);
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 16px;
        }

        .auth-main {
            padding: 38px 38px 40px;
        }

        .tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 12px;
            margin-bottom: 26px;
        }

        .tab-btn {
            border: 0;
            background: transparent;
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 14px;
            padding: 10px 14px;
            border-radius: 9px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .tab-btn.active {
            background: #ffffff;
            color: var(--text-primary);
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08);
        }

        .panel {
            display: none;
        }

        .panel.active {
            display: block;
        }

        .panel-header {
            margin-bottom: 22px;
        }

        .panel-header h2 {
            margin: 0 0 5px;
            font-size: 23px;
            letter-spacing: -0.025em;
        }

        .panel-header p {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 18px;
            line-height: 1.45;
        }

        .alert-danger {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 18px;
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
            display: grid;
            place-items: center;
        }

        .field input[type="text"],
        .field input[type="email"],
        .field input[type="password"] {
            width: 100%;
            padding: 11px 14px 11px 38px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: var(--text-primary);
            background: #fff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field input.has-toggle {
            padding-right: 58px;
        }

        .field input.is-invalid {
            border-color: #ef4444;
        }

        .field input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.16);
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .toggle-pw {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 6px;
        }

        .toggle-pw:hover {
            color: var(--text-primary);
            background: #f1f5f9;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13.5px;
            color: var(--text-secondary);
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-label input {
            accent-color: var(--accent);
            width: 15px;
            height: 15px;
        }

        .submit-btn {
            width: 100%;
            padding: 12.5px 18px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent-hover));
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.12s ease, box-shadow 0.15s ease;
            box-shadow: 0 10px 22px rgba(249, 115, 22, 0.25);
        }

        .submit-btn:hover {
            box-shadow: 0 12px 26px rgba(249, 115, 22, 0.35);
            transform: translateY(-1px);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .switch-hint {
            margin-top: 20px;
            text-align: center;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .switch-hint button {
            border: 0;
            background: transparent;
            color: var(--accent);
            font-weight: 600;
            cursor: pointer;
            padding: 0;
            font-size: 13.5px;
        }

        .switch-hint button:hover {
            text-decoration: underline;
        }

        @media (max-width: 860px) {
            .auth-shell { grid-template-columns: 1fr; }
            .auth-aside { padding: 28px 24px; }
            .auth-main { padding: 28px 22px; }
            .field-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    @php
        $activeTab = old('form_type') === 'signup'
            ? 'signup'
            : (old('form_type') === 'login' ? 'login' : ($initialTab ?? 'login'));
    @endphp

    <header class="topbar">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </span>
            <span>{{ config('app.name', 'CommerceHub') }}</span>
        </a>
        <a href="{{ route('home') }}" class="back-link">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            Back to Storefront
        </a>
    </header>

    <main class="auth-wrapper">
        <div class="auth-shell">
            <aside class="auth-aside">
                <div>
                    <span class="aside-badge">Role-Based Gateway</span>
                    <h1>One secure gateway for your entire store.</h1>
                    <p>Sign in with your account credentials to reach your dedicated workspace, or create a new customer account in seconds.</p>

                    <div class="role-list">
                        <div class="role-item">
                            <span class="role-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4.2L18.5 21 12 16.8 5.5 21l2-7.8L2 9h7z"/></svg>
                            </span>
                            <div>
                                <strong>Super Admin</strong>
                                <span>Manages the platform and provisions multiple Merchant accounts.</span>
                            </div>
                        </div>
                        <div class="role-item">
                            <span class="role-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            </span>
                            <div>
                                <strong>Merchant</strong>
                                <span>Operates store management under Super Admin governance.</span>
                            </div>
                        </div>
                        <div class="role-item">
                            <span class="role-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <div>
                                <strong>Customer</strong>
                                <span>Self-registers and signs in to access the customer portal.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="aside-footer">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Protected session authentication &amp; active-status verification.</span>
                </div>
            </aside>

            <section class="auth-main">
                <div class="tabs" role="tablist" aria-label="Authentication Mode">
                    <button type="button"
                            class="tab-btn {{ $activeTab === 'login' ? 'active' : '' }}"
                            data-tab-target="login"
                            role="tab"
                            aria-selected="{{ $activeTab === 'login' ? 'true' : 'false' }}">
                        Sign In
                    </button>
                    <button type="button"
                            class="tab-btn {{ $activeTab === 'signup' ? 'active' : '' }}"
                            data-tab-target="signup"
                            role="tab"
                            aria-selected="{{ $activeTab === 'signup' ? 'true' : 'false' }}">
                        Customer Sign Up
                    </button>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="panel-login" class="panel {{ $activeTab === 'login' ? 'active' : '' }}" role="tabpanel">
                    <div class="panel-header">
                        <h2>Welcome back</h2>
                        <p>Sign in as Super Admin, Merchant, or Customer.</p>
                    </div>

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="form_type" value="login">

                        <div class="field">
                            <label for="login-email">Email Address</label>
                            <div class="input-wrap">
                                <span class="input-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                </span>
                                <input id="login-email"
                                       type="email"
                                       name="email"
                                       class="{{ $activeTab === 'login' && $errors->has('email') ? 'is-invalid' : '' }}"
                                       value="{{ $activeTab === 'login' ? old('email') : '' }}"
                                       placeholder="you@example.com"
                                       required
                                       autofocus>
                            </div>
                        </div>

                        <div class="field">
                            <label for="login-password">Password</label>
                            <div class="input-wrap">
                                <span class="input-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                </span>
                                <input id="login-password"
                                       type="password"
                                       name="password"
                                       class="has-toggle {{ $activeTab === 'login' && $errors->has('password') ? 'is-invalid' : '' }}"
                                       placeholder="Enter your password"
                                       required>
                                <button type="button" class="toggle-pw" data-toggle-target="login-password">Show</button>
                            </div>
                        </div>

                        <div class="remember-row">
                            <label class="remember-label">
                                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                                <span>Keep me signed in</span>
                            </label>
                        </div>

                        <button type="submit" class="submit-btn">Sign In</button>
                    </form>

                    <div class="switch-hint">
                        New customer?
                        <button type="button" data-tab-target="signup">Create a customer account</button>
                    </div>
                </div>

                <div id="panel-signup" class="panel {{ $activeTab === 'signup' ? 'active' : '' }}" role="tabpanel">
                    <div class="panel-header">
                        <h2>Customer Sign Up</h2>
                        <p>Create your customer account to start shopping.</p>
                    </div>

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="form_type" value="signup">

                        <div class="field">
                            <label for="signup-name">Full Name</label>
                            <div class="input-wrap">
                                <span class="input-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </span>
                                <input id="signup-name"
                                       type="text"
                                       name="name"
                                       class="{{ $activeTab === 'signup' && $errors->has('name') ? 'is-invalid' : '' }}"
                                       value="{{ $activeTab === 'signup' ? old('name') : '' }}"
                                       placeholder="Enter your full name"
                                       required>
                            </div>
                        </div>

                        <div class="field-row">
                            <div class="field">
                                <label for="signup-email">Email Address</label>
                                <div class="input-wrap">
                                    <span class="input-icon">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                    </span>
                                    <input id="signup-email"
                                           type="email"
                                           name="email"
                                           class="{{ $activeTab === 'signup' && $errors->has('email') ? 'is-invalid' : '' }}"
                                           value="{{ $activeTab === 'signup' ? old('email') : '' }}"
                                           placeholder="you@example.com"
                                           required>
                                </div>
                            </div>

                            <div class="field">
                                <label for="signup-phone">Phone Number</label>
                                <div class="input-wrap">
                                    <span class="input-icon">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    </span>
                                    <input id="signup-phone"
                                           type="text"
                                           name="phone"
                                           class="{{ $activeTab === 'signup' && $errors->has('phone') ? 'is-invalid' : '' }}"
                                           value="{{ $activeTab === 'signup' ? old('phone') : '' }}"
                                           placeholder="+91 98765 43210"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="field-row">
                            <div class="field">
                                <label for="signup-password">Password</label>
                                <div class="input-wrap">
                                    <span class="input-icon">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    </span>
                                    <input id="signup-password"
                                           type="password"
                                           name="password"
                                           class="has-toggle {{ $activeTab === 'signup' && $errors->has('password') ? 'is-invalid' : '' }}"
                                           placeholder="Min. 8 characters"
                                           required>
                                    <button type="button" class="toggle-pw" data-toggle-target="signup-password">Show</button>
                                </div>
                            </div>

                            <div class="field">
                                <label for="signup-password-confirmation">Confirm Password</label>
                                <div class="input-wrap">
                                    <span class="input-icon">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    </span>
                                    <input id="signup-password-confirmation"
                                           type="password"
                                           name="password_confirmation"
                                           class="has-toggle"
                                           placeholder="Repeat password"
                                           required>
                                    <button type="button" class="toggle-pw" data-toggle-target="signup-password-confirmation">Show</button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="submit-btn">Create Customer Account</button>
                    </form>

                    <div class="switch-hint">
                        Already have an account?
                        <button type="button" data-tab-target="login">Sign in here</button>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script>
        (function () {
            const tabButtons = document.querySelectorAll('[data-tab-target]');
            const panels = {
                login: document.getElementById('panel-login'),
                signup: document.getElementById('panel-signup')
            };

            function activateTab(tabName) {
                Object.keys(panels).forEach(function (key) {
                    panels[key].classList.toggle('active', key === tabName);
                });

                document.querySelectorAll('.tab-btn').forEach(function (btn) {
                    const isActive = btn.getAttribute('data-tab-target') === tabName;
                    btn.classList.toggle('active', isActive);
                    btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });
            }

            tabButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activateTab(btn.getAttribute('data-tab-target'));
                });
            });

            document.querySelectorAll('.toggle-pw').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const target = document.getElementById(btn.getAttribute('data-toggle-target'));
                    if (!target) {
                        return;
                    }
                    const isPassword = target.type === 'password';
                    target.type = isPassword ? 'text' : 'password';
                    btn.textContent = isPassword ? 'Hide' : 'Show';
                });
            });
        })();
    </script>
</body>
</html>
