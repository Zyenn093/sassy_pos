<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sassy Latte')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Apply theme before paint to avoid flash -->
    <script>
        (function() {
            var t = localStorage.getItem('sassy_theme') || 'light';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>

    <style>
        :root {
            --bg: #f3f7fb;
            --text: #1c2432;
            --muted: #6f7b8f;
            --primary: #1f6fff;
            --line: #e6edf5;
            --shadow: 0 10px 30px rgba(16, 24, 40, 0.08);
            --radius: 18px;
            --nav-bg: rgba(255,255,255,0.85);
            --card-bg: rgba(255,255,255,0.85);
            --input-bg: #ffffff;
        }

        /* ── DARK MODE ── */
        [data-theme="dark"] {
            --bg: #0d0d0d;
            --text: #f0f0f0;
            --muted: #8a95a3;
            --line: #1f1f1f;
            --shadow: 0 10px 30px rgba(0,0,0,0.4);
            --nav-bg: rgba(15,15,15,0.92);
            --card-bg: rgba(20,20,20,0.95);
            --input-bg: #1a1a1a;
        }

        /* ── SMOOTH TRANSITIONS ── */
        *, *::before, *::after {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }

        [data-theme="dark"] body {
            background:
                radial-gradient(circle at 10% -10%, rgba(31,111,255,0.08), transparent 40%),
                radial-gradient(circle at 90% -20%, rgba(31,111,255,0.05), transparent 35%),
                var(--bg);
        }

        [data-theme="dark"] .site-header {
            background: var(--nav-bg);
            border-bottom-color: var(--line);
        }

        [data-theme="dark"] .content-surface {
            background: var(--card-bg);
            border-color: var(--line);
        }

        [data-theme="dark"] .site-nav a { color: var(--muted); }
        [data-theme="dark"] .site-nav a:hover { background: #1a1a1a; color: #fff; }
        [data-theme="dark"] .brand { color: var(--text); }

        [data-theme="dark"] .btn-auth--ghost {
            background: #1a1a1a;
            border-color: #2a2a2a;
            color: #d0d0d0;
        }
        [data-theme="dark"] .btn-auth--ghost:hover { background: #222; }

        [data-theme="dark"] .dropdown-menu {
            background: #1a1a1a !important;
            border-color: #2a2a2a !important;
        }
        [data-theme="dark"] .dropdown-item { color: #d0d0d0 !important; }
        [data-theme="dark"] .dropdown-item:hover { background: #252525 !important; }
        [data-theme="dark"] .dropdown-divider { border-color: #2a2a2a !important; }

        [data-theme="dark"] .auth-modal__main {
            background: #111 !important;
        }
        [data-theme="dark"] .auth-tabs { background: #1f1f1f; }
        [data-theme="dark"] .auth-tab { color: #888; }
        [data-theme="dark"] .auth-tab.active { background: #2a2a2a; color: #60a5fa; }
        [data-theme="dark"] .auth-input {
            background: #1a1a1a !important;
            border-color: #2a2a2a !important;
            color: #f0f0f0 !important;
        }
        [data-theme="dark"] .auth-field label { color: #9ca3af; }
        [data-theme="dark"] .auth-subtitle { color: #6b7280; }
        [data-theme="dark"] .auth-social__btn {
            background: #1a1a1a;
            border-color: #2a2a2a;
            color: #9ca3af;
        }
        [data-theme="dark"] .auth-divider { color: #4b5563; }
        [data-theme="dark"] .auth-divider::before,
        [data-theme="dark"] .auth-divider::after { background: #2a2a2a; }
        [data-theme="dark"] .auth-check { color: #9ca3af; }
        [data-theme="dark"] .auth-switch { color: #6b7280; }

        /* ── THEME TOGGLE BUTTON ── */
        .theme-toggle-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--line);
            background: var(--card-bg);
            color: var(--muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }
        .theme-toggle-btn:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            transform: rotate(20deg);
        }
        .theme-toggle-btn .t-sun,
        .theme-toggle-btn .t-moon {
            position: absolute;
            font-size: 1rem;
            transition: all 0.35s ease;
        }
        .theme-toggle-btn .t-sun  { opacity: 1; transform: scale(1) rotate(0deg); }
        .theme-toggle-btn .t-moon { opacity: 0; transform: scale(0.4) rotate(90deg); }
        [data-theme="dark"] .theme-toggle-btn .t-sun  { opacity: 0; transform: scale(0.4) rotate(-90deg); }
        [data-theme="dark"] .theme-toggle-btn .t-moon { opacity: 1; transform: scale(1) rotate(0deg); }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 10% -10%, rgba(79,172,254,0.22), transparent 40%),
                radial-gradient(circle at 90% -20%, rgba(31,111,255,0.15), transparent 35%),
                var(--bg);
            display: flex;
            flex-direction: column;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: var(--nav-bg);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
        }

        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text);
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .brand i {
            color: var(--primary);
            font-size: 1.2rem;
        }

        .site-nav {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .site-nav a {
            text-decoration: none;
            color: var(--muted);
            font-weight: 600;
            font-size: 0.9rem;
            padding: 8px 14px;
            border-radius: 999px;
            transition: all 0.25s ease;
        }

        .site-nav a:hover {
            color: var(--primary);
            background: #eef5ff;
        }

        .btn-auth {
            border-radius: 999px;
            padding: 8px 16px;
            font-weight: 700;
            letter-spacing: -0.2px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
        }

        .btn-auth--ghost {
            background: #ffffff;
            border: 1px solid #dbe7f7;
            color: #4b5b73;
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.06);
        }

        .btn-auth--ghost:hover {
            background: #eef5ff;
            border-color: #c7d9f6;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(31, 111, 255, 0.15);
        }

        .btn-auth--solid {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            color: white;
            box-shadow: 0 8px 18px rgba(31, 111, 255, 0.25);
        }

        .btn-auth--solid:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(31, 111, 255, 0.3);
        }

        .main-content {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 20px 36px;
            flex: 1;
        }

        .content-surface {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 8px;
        }

        #footer {
            margin-top: auto;
            width: 100%;
            background: #1a0f0a;
            color: #e8d5c4;
        }

        .footer-top {
            padding: 48px 30px 28px 30px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            text-align: left;
            border-bottom: 1px solid rgba(210,160,110,0.15);
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section {
            padding: 0 15px;
        }

        .footer-section h5 {
            color: #f5c98a;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .5px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-section h5::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 36px;
            height: 2px;
            background: linear-gradient(90deg, #c97b3a, #f5c98a);
            border-radius: 2px;
        }

        .footer-section ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .footer-section ul li {
            display: block;
            padding: 7px 0;
        }

        .footer-section ul li a {
            color: rgba(232,213,196,0.7);
            text-decoration: none;
            transition: all 0.25s ease;
            font-size: 13.5px;
        }

        .footer-section ul li a:hover {
            color: #f5c98a;
            padding-left: 6px;
        }

        .social-links {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: rgba(201,123,58,0.15);
            border: 1px solid rgba(201,123,58,0.25);
            border-radius: 10px;
            color: #c97b3a;
            text-decoration: none;
            transition: all 0.25s ease;
            font-size: 16px;
        }

        .social-links a:hover {
            background: #c97b3a;
            border-color: #c97b3a;
            color: #fff;
            transform: translateY(-2px);
        }

        .footer-middle {
            padding: 22px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            border-bottom: 1px solid rgba(210,160,110,0.15);
            max-width: 1200px;
            margin: 0 auto;
        }

        .newsletter-form {
            display: flex;
            gap: 8px;
        }

        .newsletter-form input {
            padding: 10px 16px;
            border: 1px solid rgba(201,123,58,0.3);
            border-radius: 50px;
            background: rgba(201,123,58,0.08);
            color: #e8d5c4;
            outline: none;
            width: 240px;
            font-size: 13.5px;
        }

        .newsletter-form input::placeholder {
            color: rgba(232,213,196,0.4);
        }

        .newsletter-form button {
            padding: 10px 22px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #c97b3a, #f5c98a);
            color: #1a0f0a;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .newsletter-form button:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(201,123,58,0.35);
        }

        .footer-bottom {
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            font-size: 13px;
            background: rgba(0,0,0,0.35);
            max-width: 1200px;
            margin: 0 auto;
            color: rgba(232,213,196,0.5);
        }

        .payment-methods {
            display: flex;
            gap: 14px;
            font-size: 22px;
            color: rgba(232,213,196,0.5);
        }

        .payment-methods i {
            transition: all 0.25s ease;
        }

        .payment-methods i:hover {
            color: #f5c98a;
            transform: translateY(-2px);
        }

        .footer-bottom-links a {
            color: rgba(232,213,196,0.5);
            text-decoration: none;
            margin-left: 20px;
            transition: color 0.25s ease;
        }

        .footer-bottom-links a:hover {
            color: #f5c98a;
        }

        .auth-modal .modal-dialog {
            max-width: 920px;
        }

        .auth-modal__content {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.25);
        }

        .auth-modal__close {
            position: absolute;
            right: 24px;
            top: 24px;
            z-index: 5;
            filter: invert(1);
            opacity: 0.8;
        }

        .auth-modal__grid {
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            min-height: 520px;
        }

        .auth-modal__aside {
            position: relative;
            padding: 40px 36px;
            color: white;
            background: linear-gradient(145deg, #0f172a, #2563eb);
            overflow: hidden;
        }

        .auth-modal__brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 24px;
        }

        .auth-modal__brand i {
            font-size: 1.4rem;
        }

        .auth-modal__aside h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .auth-modal__aside p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            margin-bottom: 28px;
        }

        .auth-modal__features {
            display: grid;
            gap: 14px;
        }

        .auth-modal__feature {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
        }

        .auth-modal__feature i {
            background: rgba(255, 255, 255, 0.15);
            padding: 8px;
            border-radius: 12px;
        }

        .auth-modal__pattern {
            position: absolute;
            inset: auto -40px -60px auto;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.25), transparent 70%);
            border-radius: 50%;
            opacity: 0.7;
        }

        .auth-modal__main {
            background: #f8fafc;
            padding: 36px 38px 32px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .auth-tabs {
            display: inline-flex;
            background: #e2e8f0;
            border-radius: 999px;
            padding: 4px;
            gap: 4px;
            align-self: flex-start;
        }

        .auth-tab {
            border: none;
            background: transparent;
            padding: 8px 18px;
            border-radius: 999px;
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
        }

        .auth-tab.active {
            background: white;
            color: #1f6fff;
            box-shadow: 0 6px 18px rgba(30, 64, 175, 0.15);
        }

        .auth-alert {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 0.9rem;
        }

        .auth-alert--success {
            background: #dcfce7;
            color: #15803d;
        }

        .auth-alert--error {
            background: #fee2e2;
            color: #b91c1c;
        }

        .auth-panel {
            display: none;
        }

        .auth-panel.active {
            display: block;
        }

        .auth-panel h4 {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .auth-subtitle {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 18px;
        }

        .auth-form {
            display: grid;
            gap: 16px;
        }

        .auth-field label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }

        .auth-input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: white;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .auth-input:focus {
            outline: none;
            border-color: #1f6fff;
            box-shadow: 0 0 0 4px rgba(31, 111, 255, 0.12);
        }

        .auth-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
        }

        .auth-check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #475569;
        }

        .auth-check input {
            width: 18px;
            height: 18px;
            accent-color: #1f6fff;
        }

        .auth-check--terms {
            align-items: flex-start;
        }

        .auth-check--terms a {
            color: #1f6fff;
            text-decoration: none;
        }

        .auth-link {
            color: #1f6fff;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-submit {
            border: none;
            border-radius: 12px;
            padding: 12px 16px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: white;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .auth-submit--login {
            background: linear-gradient(135deg, #1f6fff, #4dabf7);
        }

        .auth-submit--register {
            background: linear-gradient(135deg, #22c55e, #14b8a6);
        }

        .auth-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.15);
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 10px 0 4px;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            height: 1px;
            flex: 1;
            background: #e2e8f0;
        }

        .auth-social {
            display: flex;
            gap: 12px;
        }

        .auth-social__btn {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: white;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .auth-social__btn:hover {
            border-color: #1f6fff;
            color: #1f6fff;
            transform: translateY(-1px);
        }

        .auth-switch {
            font-size: 0.85rem;
            color: #64748b;
        }

        .auth-switch__link {
            border: none;
            background: none;
            color: #1f6fff;
            font-weight: 600;
            padding: 0;
        }

        .auth-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .password-strength {
            margin-top: 8px;
        }

        .strength-bar {
            height: 4px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0;
            transition: all 0.3s ease;
            border-radius: 999px;
        }

        .strength-fill.weak {
            width: 33%;
            background: #dc2626;
        }

        .strength-fill.medium {
            width: 66%;
            background: #f59e0b;
        }

        .strength-fill.strong {
            width: 100%;
            background: #22c55e;
        }

        .strength-text {
            font-size: 0.72rem;
            margin-top: 6px;
            color: #64748b;
        }

        @media (max-width: 992px) {
            .footer-top {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-middle {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .footer-bottom-links a {
                margin: 0 10px;
            }
        }

        @media (max-width: 640px) {
            .header-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .main-content {
                padding: 16px 12px 28px;
            }

            .content-surface {
                border-radius: 14px;
                padding: 6px;
            }

            .footer-top {
                grid-template-columns: 1fr;
            }

            .newsletter-form {
                flex-direction: column;
                width: 100%;
            }

            .newsletter-form input {
                width: 100%;
            }
        }

        @media (max-width: 900px) {
            .auth-modal__grid {
                grid-template-columns: 1fr;
            }

            .auth-modal__aside {
                border-radius: 0;
            }

            .auth-modal__main {
                padding: 28px 24px 26px;
            }
        }

        @media (max-width: 600px) {
            .auth-modal__content {
                border-radius: 18px;
            }

            .auth-grid {
                grid-template-columns: 1fr;
            }

            .auth-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>

    @yield('cs')
</head>
<body>
    @php
        $headerCart = json_decode(session('cart', '[]'), true) ?? [];
        $headerCartCount = collect($headerCart)->sum('quantity');
    @endphp
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ url('/home') }}" class="brand">
                <span>Sassy Latte</span>
            </a>

    <nav class="site-nav">
                <a href="{{ url('/home') }}" data-shop-i18n="home">Home</a>
                <a href="{{ route('about') }}" data-shop-i18n="about">About</a>
                <a href="{{ route('contact') }}" data-shop-i18n="contact">Contact</a>
                
                <!-- Cart Icon -->
                <a href="{{ route('cart.index') }}" class="position-relative me-3" title="Shopping Cart">
                    <i class="bi bi-cart3"></i>
                    <span class="cart-count badge bg-danger" style="position: absolute; top: -5px; right: -8px; font-size: 0.7rem; {{ $headerCartCount > 0 ? '' : 'display: none;' }}">{{ $headerCartCount }}</span>
                </a>

                <!-- Dark Mode Toggle -->
                <button class="theme-toggle-btn" id="themeToggle" title="Toggle Dark/Light Mode">
                    <i class="bi bi-sun-fill t-sun"></i>
                    <i class="bi bi-moon-fill t-moon"></i>
                </button>

                <!-- Language Switcher -->
                <div style="position:relative;" id="shopLangWrap">
                    <button onclick="toggleShopLang()" style="width:38px;height:38px;border-radius:50%;border:1px solid var(--line);background:var(--card-bg);color:var(--muted);display:inline-flex;flex-direction:column;align-items:center;justify-content:center;gap:1px;cursor:pointer;flex-shrink:0;font-size:.6rem;font-weight:700;" title="Language">
                        <span id="shopLangFlag" style="font-size:1rem;line-height:1;">🇺🇸</span>
                        <span id="shopLangLabel" style="font-size:.55rem;font-weight:700;color:var(--muted);line-height:1;">EN</span>
                    </button>
                    <div id="shopLangMenu" style="display:none;position:absolute;top:calc(100% + 8px);right:0;background:var(--card-bg);border:1px solid var(--line);border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.12);min-width:130px;z-index:9999;overflow:hidden;">
                        <button onclick="setShopLang('en')"  id="shopLangOpt-en"  style="display:flex;align-items:center;gap:10px;width:100%;padding:10px 14px;background:transparent;border:none;color:var(--text);font-size:.85rem;font-weight:600;cursor:pointer;">🇺🇸 English</button>
                        <button onclick="setShopLang('km')"  id="shopLangOpt-km"  style="display:flex;align-items:center;gap:10px;width:100%;padding:10px 14px;background:transparent;border:none;color:var(--text);font-size:.85rem;font-weight:600;cursor:pointer;">🇰🇭 ខ្មែរ</button>
                        <button onclick="setShopLang('zh')"  id="shopLangOpt-zh"  style="display:flex;align-items:center;gap:10px;width:100%;padding:10px 14px;background:transparent;border:none;color:var(--text);font-size:.85rem;font-weight:600;cursor:pointer;">🇨🇳 中文</button>
                    </div>
                </div>
                
                <!-- User Authentication -->
                @auth
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration:none;color:var(--text);">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/'.Auth::user()->avatar) }}" class="rounded-circle" style="width:30px;height:30px;object-fit:cover;border:2px solid var(--line);">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1f6fff&color=fff&size=60" class="rounded-circle" style="width:30px;height:30px;">
                            @endif
                            <span style="font-weight:600;font-size:.9rem;">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="border-radius:14px;border:1px solid var(--line);padding:8px;min-width:200px;">
                            <li class="px-3 py-2 d-flex align-items-center gap-2">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/'.Auth::user()->avatar) }}" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1f6fff&color=fff&size=80" class="rounded-circle" style="width:36px;height:36px;">
                                @endif
                                <div>
                                    <div style="font-weight:700;font-size:.85rem;color:var(--text);">{{ Auth::user()->name }}</div>
                                    <div style="font-size:.75rem;color:var(--muted);">{{ Auth::user()->email }}</div>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="#"
                                   data-bs-toggle="modal" data-bs-target="#userProfileModal"
                                   style="border-radius:8px;padding:9px 12px;font-weight:500;">
                                    <i class="bi bi-person-circle" style="color:#1f6fff;"></i>My Profile
                                </a>
                            </li>
                            <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('user.orders') }}" style="border-radius:8px;padding:9px 12px;font-weight:500;"><i class="bi bi-bag" style="color:#10b981;"></i>My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('user.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger" style="border-radius:8px;padding:9px 12px;font-weight:500;">
                                        <i class="bi bi-box-arrow-right"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="#" class="btn btn-auth btn-auth--ghost btn-sm me-2" role="button" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-open="login">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                    <a href="#" class="btn btn-auth btn-auth--solid btn-sm" role="button" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-open="register">
                        <i class="bi bi-person-plus me-1"></i>Sign Up
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="content-surface">
            @yield('content')
        </div>
    </main>

    <footer id="footer">
        <div class="footer-top">
            <div class="footer-section">
                <h5><i class="bi bi-building me-2"></i>About Us</h5>
                <p style="color: rgba(232,213,196,0.65); font-size: 13.5px; line-height: 1.7;">
                    We provide quality products and services to our customers with dedication and passion.
                </p>
                <div class="social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h5><i class="bi bi-link me-2"></i>Quick Links</h5>
                <ul>
                    <li><a href="#"><i class="bi bi-chevron-right me-2"></i>About Us</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Our Services</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Privacy Policy</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Terms & Conditions</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right me-2"></i>FAQ</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h5><i class="bi bi-telephone me-2"></i>Contact Info</h5>
                <ul>
                    <li><i class="bi bi-geo-alt me-2"></i> 123 Veng Sreng, Phnom Penh</li>
                    <li><i class="bi bi-telephone me-2"></i> +855 97 807 7809</li>
                    <li><i class="bi bi-envelope me-2"></i> info@Rithveasna093@gmail.com</li>
                    <li><i class="bi bi-clock me-2"></i> Mon-Fri: 8:00 AM - 6:00 PM</li>
                </ul>
            </div>

            <div class="footer-section">
                <h5><i class="bi bi-clock-history me-2"></i>Working Hours</h5>
                <ul>
                    <li>Monday - Friday: 8am - 6pm</li>
                    <li>Saturday: 9am - 4pm</li>
                    <li>Sunday: 9am - 4pm</li>
                    <li><span class="badge bg-warning text-dark mt-2">24/7 Support Available</span></li>
                </ul>
            </div>
        </div>

        <div class="footer-middle">
            <div>
                <h5 style="margin-bottom: 5px; color: #f5c98a;"><i class="bi bi-envelope-paper me-2"></i>Subscribe to Newsletter</h5>
                <p style="color: rgba(232,213,196,0.55); font-size: 13px;">Get latest updates and offers</p>
            </div>
            <div class="newsletter-form">
                <input type="email" placeholder="Enter your email">
                <button type="submit"><i class="bi bi-send me-2"></i>Subscribe</button>
            </div>
        </div>

        <div class="footer-bottom">
            <div>
                <i class="bi bi-c-circle me-2"></i>{{ date('Y') }} Sassy Latte. All rights reserved.
            </div>
            <div class="payment-methods">
                <i class="bi bi-credit-card" title="Visa"></i>
                <i class="bi bi-credit-card-2-front" title="Mastercard"></i>
                <i class="bi bi-paypal" title="PayPal"></i>
                <i class="bi bi-bank" title="Bank Transfer"></i>
                <i class="bi bi-cash" title="Cash on Delivery"></i>
            </div>
            <div class="footer-bottom-links">
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
                <a href="#">Cookies</a>
                <a href="#">Sitemap</a>
            </div>
        </div>
    </footer>

    @include('auth.modal')

    @php
        $openAuthModal = false;
        $authTab = 'login';
        if ($errors->any() || session('error')) {
            $openAuthModal = true;
        }
        if (old('name') || old('password_confirmation') || request()->routeIs('user.register')) {
            $authTab = 'register';
        }
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- ── USER PROFILE MODAL ── --}}
    @auth
    <div class="modal fade" id="userProfileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
            <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.15);">
                {{-- Header --}}
                <div style="background:linear-gradient(135deg,#0f172a,#2563eb);padding:28px;position:relative;">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" style="position:absolute;top:16px;right:16px;"></button>
                    <div class="d-flex align-items-center gap-4">
                        <div style="position:relative;display:inline-block;">
                            <img id="userAvatarPreview"
                                 src="{{ Auth::user()->avatar ? asset('storage/'.Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=1f6fff&color=fff&size=160' }}"
                                 class="rounded-circle" style="width:80px;height:80px;object-fit:cover;border:3px solid rgba(255,255,255,.25);">
                            <label for="userAvatarInput" style="position:absolute;bottom:0;right:0;width:26px;height:26px;background:#2563eb;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;border:2px solid #0f172a;">
                                <i class="bi bi-camera-fill" style="font-size:.65rem;color:#fff;"></i>
                            </label>
                        </div>
                        <div style="color:#fff;">
                            <h5 style="font-weight:700;margin-bottom:3px;">{{ Auth::user()->name }}</h5>
                            <p style="opacity:.7;font-size:.82rem;margin-bottom:6px;">{{ Auth::user()->email }}</p>
                            <span style="background:rgba(255,255,255,.15);color:rgba(255,255,255,.9);padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:600;">
                                <i class="bi bi-person-check me-1"></i>Customer
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Body --}}
                <div style="padding:24px;background:#fff;">
                    @if(session('profile_success'))
                        <div class="alert alert-success d-flex align-items-center gap-2 mb-3" style="border-radius:10px;font-size:.875rem;">
                            <i class="bi bi-check-circle-fill"></i> {{ session('profile_success') }}
                        </div>
                    @endif
                    @if($errors->has('name') || $errors->has('phone') || $errors->has('password'))
                        <div class="alert alert-danger mb-3" style="border-radius:10px;font-size:.875rem;">
                            @foreach(['name','phone','password'] as $f)
                                @error($f)<div><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="avatar" id="userAvatarInput" accept="image/*" style="display:none;" onchange="previewUserAvatar(this)">

                        <div class="mb-3">
                            <label style="font-size:.82rem;font-weight:600;color:#475569;display:block;margin-bottom:6px;">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required
                                style="border-radius:10px;border:1px solid #e2e8f0;padding:11px 14px;">
                        </div>
                        <div class="mb-3">
                            <label style="font-size:.82rem;font-weight:600;color:#475569;display:block;margin-bottom:6px;">Email Address</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" disabled
                                style="border-radius:10px;border:1px solid #e2e8f0;padding:11px 14px;opacity:.6;">
                            <small style="color:#94a3b8;font-size:.75rem;">Email cannot be changed</small>
                        </div>
                        <div class="mb-3">
                            <label style="font-size:.82rem;font-weight:600;color:#475569;display:block;margin-bottom:6px;">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="+855 xx xxx xxxx"
                                value="{{ old('phone', Auth::user()->phone) }}"
                                style="border-radius:10px;border:1px solid #e2e8f0;padding:11px 14px;">
                        </div>
                        <hr style="border-color:#f1f5f9;margin:16px 0;">
                        <div class="mb-3">
                            <label style="font-size:.82rem;font-weight:600;color:#475569;display:block;margin-bottom:6px;">
                                New Password <span style="color:#94a3b8;font-weight:400;">(leave blank to keep current)</span>
                            </label>
                            <div style="position:relative;">
                                <input type="password" name="password" id="userPwd" class="form-control" placeholder="Min 6 characters"
                                    style="border-radius:10px;border:1px solid #e2e8f0;padding:11px 44px 11px 14px;">
                                <span onclick="toggleUserPwd('userPwd','userPwdIcon')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:#94a3b8;">
                                    <i class="bi bi-eye" id="userPwdIcon"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label style="font-size:.82rem;font-weight:600;color:#475569;display:block;margin-bottom:6px;">Confirm Password</label>
                            <div style="position:relative;">
                                <input type="password" name="password_confirmation" id="userPwdC" class="form-control" placeholder="Repeat new password"
                                    style="border-radius:10px;border:1px solid #e2e8f0;padding:11px 44px 11px 14px;">
                                <span onclick="toggleUserPwd('userPwdC','userPwdCIcon')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:#94a3b8;">
                                    <i class="bi bi-eye" id="userPwdCIcon"></i>
                                </span>
                            </div>
                        </div>
                        <button type="submit" class="btn w-100 py-2 fw-bold" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;border:none;border-radius:12px;font-size:.95rem;">
                            <i class="bi bi-check-lg me-2"></i>Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(session('profile_success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('userProfileModal')).show();
        });
    </script>
    @endif
    @endauth

    <script>
        function previewUserAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => document.getElementById('userAvatarPreview').src = e.target.result;
                reader.readAsDataURL(input.files[0]);
            }
        }
        function toggleUserPwd(inputId, iconId) {
            const inp = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            inp.type = inp.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        }
    </script>
    <script>
        // ── DARK / LIGHT MODE ──
        (function () {
            const html = document.documentElement;
            const btn  = document.getElementById('themeToggle');
            const KEY  = 'sassy_theme';
            if (btn) {
                btn.addEventListener('click', function () {
                    const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                    html.setAttribute('data-theme', next);
                    localStorage.setItem(KEY, next);
                });
            }
        })();
        if (window.__openAuthModal === undefined) {
            window.__openAuthModal = {{ $openAuthModal ? 'true' : 'false' }};
        }
        if (window.__authTab === undefined) {
            window.__authTab = "{{ $authTab }}";
        }

        const authModal = document.getElementById('authModal');
        if (authModal) {
            const tabs = authModal.querySelectorAll('[data-auth-tab]');
            const panels = authModal.querySelectorAll('[data-auth-panel]');

            const setTab = (tab) => {
                tabs.forEach((btn) => btn.classList.toggle('active', btn.dataset.authTab === tab));
                panels.forEach((panel) => panel.classList.toggle('active', panel.dataset.authPanel === tab));
                authModal.dataset.activeTab = tab;
            };

            authModal.addEventListener('click', (event) => {
                const tabButton = event.target.closest('[data-auth-tab]');
                if (!tabButton) return;
                event.preventDefault();
                setTab(tabButton.dataset.authTab);
            });

            document.querySelectorAll('[data-auth-open]').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    setTab(trigger.dataset.authOpen || 'login');
                });
            });

            if (window.__authTab) {
                setTab(window.__authTab);
            } else {
                setTab('login');
            }

            if (window.__openAuthModal) {
                const instance = bootstrap.Modal.getOrCreateInstance(authModal);
                instance.show();
            }

            const passwordField = document.getElementById('register_password');
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');

            const updateStrength = (password) => {
                if (!strengthFill || !strengthText) return;
                let strength = 0;
                if (password.length >= 6) strength++;
                if (password.length >= 10) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;

                strengthFill.className = 'strength-fill';

                if (password.length === 0) {
                    strengthText.textContent = '';
                } else if (strength < 3) {
                    strengthFill.classList.add('weak');
                    strengthText.textContent = 'Weak password';
                    strengthText.style.color = '#dc2626';
                } else if (strength < 5) {
                    strengthFill.classList.add('medium');
                    strengthText.textContent = 'Medium password';
                    strengthText.style.color = '#f59e0b';
                } else {
                    strengthFill.classList.add('strong');
                    strengthText.textContent = 'Strong password';
                    strengthText.style.color = '#22c55e';
                }
            };

            if (passwordField) {
                passwordField.addEventListener('keyup', (event) => updateStrength(event.target.value));
            }
        }
    </script>
    <script>
        // ── SHOP LANGUAGE SWITCHER ──
        const shopI18n = {
            en: {
                all: 'All',
                category: 'CATEGORY',
                home: 'Home', about: 'About', contact: 'Contact',
                login: 'Login', signup: 'Sign Up', logout: 'Logout',
                my_profile: 'My Profile', my_orders: 'My Orders',
                search: 'Search products...',
                explore_menu: 'Explore Menu', view_specials: 'View Specials', order_now: 'Order Now',
                in_stock: 'In Stock', low_stock: 'Low Stock', out_of_stock: 'Out of Stock',
                add: 'Add', sold_out: 'Sold Out',
                no_products: 'No Products Available', check_back: 'Check back soon!',
                no_results: 'No results for', try_different: 'Try a different search term.',
                clear_search: 'Clear Search',
                // category names
                coffee: 'Coffee', tea: 'Tea', pastries: 'Pastries',
                'cold drinks': 'Cold Drinks', snacks: 'Snacks',
                food: 'Food', drinks: 'Drinks', desserts: 'Desserts',
                // cart
                shopping_cart: 'Shopping Cart', order_summary: 'Order Summary',
                subtotal: 'Subtotal', delivery: 'Delivery', discount: 'Discount', total: 'Total',
                checkout: 'Checkout', order_type: 'ORDER TYPE',
                dine_in: 'Dine In', pick_up: 'Pick Up', delivery_opt: 'Delivery',
                table_number: 'Table Number', payment_method: 'PAYMENT METHOD',
                qr_pay: 'QR Pay', pay_with_qr: 'Pay with QR',
                login_to_checkout: 'Login to Checkout',
                your_cart_is_empty: 'Your cart is empty',
                cart_empty_desc: "Looks like you haven't added anything yet.",
                continue_shopping: 'Continue Shopping',
                free: 'Free',
            },
            km: {
                all: 'ទាំងអស់',
                category: 'ប្រភេទ',
                home: 'ទំព័រដើម', about: 'អំពីយើង', contact: 'ទំនាក់ទំនង',
                login: 'ចូល', signup: 'ចុះឈ្មោះ', logout: 'ចាកចេញ',
                my_profile: 'គណនីខ្ញុំ', my_orders: 'ការបញ្ជាទិញ',
                search: 'ស្វែងរកផលិតផល...',
                explore_menu: 'មើលម៉ឺនុយ', view_specials: 'មើលពិសេស', order_now: 'បញ្ជាទិញ',
                in_stock: 'មានស្តុក', low_stock: 'ស្តុកទាប', out_of_stock: 'អស់ស្តុក',
                add: 'បន្ថែម', sold_out: 'អស់ហើយ',
                no_products: 'មិនមានផលិតផល', check_back: 'សូមមកម្តងទៀត!',
                no_results: 'រកមិនឃើញ', try_different: 'សាកល្បងពាក្យផ្សេង។',
                clear_search: 'សម្អាតការស្វែងរក',
                coffee: 'កាហ្វេ', tea: 'តែ', pastries: 'នំ',
                'cold drinks': 'ភេសជ្ជៈត្រជាក់', snacks: 'អាហារសម្រន់',
                food: 'អាហារ', drinks: 'ភេសជ្ជៈ', desserts: 'បង្អែម',
                // cart
                shopping_cart: 'រទេះទិញទំនិញ', order_summary: 'សង្ខេបការបញ្ជាទិញ',
                subtotal: 'សរុបរង', delivery: 'ដឹកជញ្ជូន', discount: 'បញ្ចុះតម្លៃ', total: 'សរុប',
                checkout: 'ទូទាត់', order_type: 'ប្រភេទការបញ្ជាទិញ',
                dine_in: 'ញ៉ាំនៅទីនេះ', pick_up: 'យកទៅ', delivery_opt: 'ដឹកជញ្ជូន',
                table_number: 'លេខតុ', payment_method: 'វិធីបង់ប្រាក់',
                qr_pay: 'បង់តាម QR', pay_with_qr: 'បង់តាម QR',
                login_to_checkout: 'ចូលដើម្បីទូទាត់',
                your_cart_is_empty: 'រទេះរបស់អ្នកទទេ',
                cart_empty_desc: 'អ្នកមិនទាន់បន្ថែមអ្វីទេ។',
                continue_shopping: 'បន្តទិញទំនិញ',
                free: 'ឥតគិតថ្លៃ',
            },
            zh: {
                all: '全部',
                category: '分类',
                home: '首页', about: '关于', contact: '联系',
                login: '登录', signup: '注册', logout: '退出',
                my_profile: '我的资料', my_orders: '我的订单',
                search: '搜索商品...',
                explore_menu: '浏览菜单', view_specials: '查看特惠', order_now: '立即订购',
                in_stock: '有库存', low_stock: '库存不足', out_of_stock: '缺货',
                add: '添加', sold_out: '售罄',
                no_products: '暂无商品', check_back: '请稍后再来！',
                no_results: '未找到', try_different: '请尝试其他关键词。',
                clear_search: '清除搜索',
                coffee: '咖啡', tea: '茶', pastries: '糕点',
                'cold drinks': '冷饮', snacks: '小吃',
                food: '食物', drinks: '饮料', desserts: '甜点',
                // cart
                shopping_cart: '购物车', order_summary: '订单摘要',
                subtotal: '小计', delivery: '配送', discount: '折扣', total: '总计',
                checkout: '结账', order_type: '订单类型',
                dine_in: '堂食', pick_up: '自取', delivery_opt: '外卖',
                table_number: '桌号', payment_method: '支付方式',
                qr_pay: '扫码支付', pay_with_qr: '扫码支付',
                login_to_checkout: '登录结账',
                your_cart_is_empty: '购物车为空',
                cart_empty_desc: '您还没有添加任何商品。',
                continue_shopping: '继续购物',
                free: '免费',
            }
        };

        let shopLang = localStorage.getItem('sassy_shop_lang') || 'en';

        function applyShopLang(lang) {
            shopLang = lang;
            localStorage.setItem('sassy_shop_lang', lang);
            const t = shopI18n[lang] || shopI18n.en;
            const flagMap  = { en:'🇺🇸', km:'🇰🇭', zh:'🇨🇳' };
            const labelMap = { en:'EN',  km:'KH',  zh:'ZH'  };
            const flagEl  = document.getElementById('shopLangFlag');
            const labelEl = document.getElementById('shopLangLabel');
            if (flagEl)  flagEl.textContent  = flagMap[lang]  || '🇺🇸';
            if (labelEl) labelEl.textContent = labelMap[lang] || 'EN';
            // data-i18n elements
            document.querySelectorAll('[data-shop-i18n]').forEach(el => {
                const key = el.getAttribute('data-shop-i18n');
                if (t[key] !== undefined) el.textContent = t[key];
            });
            // data-shop-i18n-placeholder
            document.querySelectorAll('[data-shop-i18n-placeholder]').forEach(el => {
                const key = el.getAttribute('data-shop-i18n-placeholder');
                if (t[key] !== undefined) el.placeholder = t[key];
            });
            // Category pills with data-name-en
            document.querySelectorAll('.cat-pill[data-name-en]').forEach(btn => {
                const enName = btn.getAttribute('data-name-en').toLowerCase();
                btn.textContent = t[enName] || btn.getAttribute('data-name-en');
            });
            // "All" pill
            const allPill = document.querySelector('.cat-pill[data-shop-i18n="all"]');
            if (allPill) allPill.textContent = t.all;
        }

        function toggleShopLang() {
            const menu = document.getElementById('shopLangMenu');
            menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }

        function setShopLang(lang) {
            applyShopLang(lang);
            document.getElementById('shopLangMenu').style.display = 'none';
        }

        document.addEventListener('click', function(e) {
            const wrap = document.getElementById('shopLangWrap');
            if (wrap && !wrap.contains(e.target)) {
                const menu = document.getElementById('shopLangMenu');
                if (menu) menu.style.display = 'none';
            }
        });

        document.addEventListener('DOMContentLoaded', function() { applyShopLang(shopLang); });
    </script>

@if(session('receipt_order_id'))
@php
    $receiptOrder = \App\Models\Order::with(['orderItems.product','user'])
        ->find(session('receipt_order_id'));
@endphp
@if($receiptOrder)
{{-- Receipt Popup Modal --}}
<div id="orderReceiptModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:99999;align-items:center;justify-content:center;padding:16px;">
  <div style="background:#fff;border-radius:22px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;box-shadow:0 24px 64px rgba(0,0,0,.3);position:relative;">
  <div id="orderReceiptPrintable">

    {{-- Header --}}
    <div class="rh" style="background:linear-gradient(135deg,#2d3748,#1a202c);color:#fff;padding:28px 32px 44px;text-align:center;position:relative;border-radius:22px 22px 0 0;">
      <div class="rh-logo" style="font-size:1.6rem;font-weight:800;margin-bottom:3px;">☕ Sassy Latte</div>
      <div class="rh-sub" style="opacity:.8;font-size:.88rem;">Order Receipt</div>
      @if($receiptOrder->status === 'completed')
      <div style="margin-top:10px;">
        <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(34,197,94,.2);border:1px solid rgba(34,197,94,.4);color:#86efac;border-radius:999px;padding:5px 14px;font-size:.78rem;font-weight:700;">
          <i class="bi bi-check-circle-fill"></i> Payment Successful
        </span>
      </div>
      @endif
      <div style="position:absolute;bottom:-18px;left:0;right:0;height:36px;background:#fff;border-radius:50% 50% 0 0/100% 100% 0 0;"></div>
      <button onclick="closeOrderReceiptModal()" style="position:absolute;top:12px;right:14px;background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:.9rem;display:flex;align-items:center;justify-content:center;">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    {{-- Body --}}
    <div style="padding:28px 32px;">

      {{-- Info grid --}}
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;padding-bottom:20px;border-bottom:2px dashed #e2e8f0;">
        <div>
          <div style="font-size:.68rem;text-transform:uppercase;letter-spacing:1px;color:#a0aec0;font-weight:700;margin-bottom:8px;">Order Details</div>
          <div style="font-size:1.3rem;font-weight:800;color:#2d3748;">#{{ str_pad($receiptOrder->id,6,'0',STR_PAD_LEFT) }}</div>
          <div style="color:#718096;font-size:.82rem;margin-bottom:8px;">{{ $receiptOrder->created_at->format('M d, Y · h:i A') }}</div>
          @php $t=$receiptOrder->order_type??'dine_in'; $tl=['dine_in'=>'☕ Dine In','takeaway'=>'🛍️ Takeaway','delivery'=>'🚲 Delivery']; @endphp
          <div style="font-weight:600;font-size:.85rem;">{{ $tl[$t]??'☕ Dine In' }}@if($t==='dine_in'&&$receiptOrder->table_number) — {{ $receiptOrder->table_number }}@endif</div>
          <div style="margin-top:8px;">
            <span style="display:inline-block;padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:700;
              {{ $receiptOrder->status==='completed' ? 'background:#d1fae5;color:#065f46;' : 'background:#fef3c7;color:#92400e;' }}">
              {{ ucfirst($receiptOrder->status) }}
            </span>
          </div>
        </div>
        <div>
          <div style="font-size:.68rem;text-transform:uppercase;letter-spacing:1px;color:#a0aec0;font-weight:700;margin-bottom:8px;">Customer</div>
          <div style="font-weight:700;color:#2d3748;margin-bottom:4px;">{{ $receiptOrder->customer_name ?? ($receiptOrder->user->name ?? 'Guest') }}</div>
          @if($receiptOrder->customer_email)<div style="font-size:.82rem;color:#718096;"><i class="bi bi-envelope me-1"></i>{{ $receiptOrder->customer_email }}</div>@endif
          @if($receiptOrder->customer_phone)<div style="font-size:.82rem;color:#718096;"><i class="bi bi-telephone me-1"></i>{{ $receiptOrder->customer_phone }}</div>@endif
          @if($receiptOrder->customer_address)<div style="font-size:.82rem;color:#718096;margin-top:3px;line-height:1.4;"><i class="bi bi-geo-alt-fill me-1" style="color:#ef4444;"></i>{{ $receiptOrder->customer_address }}</div>@endif
          <div style="font-size:.8rem;color:#718096;margin-top:6px;">
            <i class="bi bi-credit-card me-1"></i>{{ ucfirst($receiptOrder->payment_method??'cash') }} ·
            <span style="font-weight:700;color:{{ ($receiptOrder->status==='completed'||$receiptOrder->payment_status==='paid') ? '#16a34a' : '#b45309' }};">
              {{ ($receiptOrder->status==='completed'||$receiptOrder->payment_status==='paid') ? 'Paid' : 'Unpaid' }}
            </span>
          </div>
        </div>
      </div>

      {{-- Items --}}
      <table style="width:100%;border-collapse:collapse;margin-bottom:20px;font-size:.85rem;">
        <thead>
          <tr style="background:#f7fafc;">
            <th style="padding:10px 12px;text-align:left;font-size:.68rem;text-transform:uppercase;letter-spacing:1px;color:#718096;font-weight:700;border-bottom:2px solid #e2e8f0;">Item</th>
            <th style="padding:10px 12px;text-align:center;font-size:.68rem;text-transform:uppercase;letter-spacing:1px;color:#718096;font-weight:700;border-bottom:2px solid #e2e8f0;">Qty</th>
            <th style="padding:10px 12px;text-align:right;font-size:.68rem;text-transform:uppercase;letter-spacing:1px;color:#718096;font-weight:700;border-bottom:2px solid #e2e8f0;">Price</th>
            <th style="padding:10px 12px;text-align:right;font-size:.68rem;text-transform:uppercase;letter-spacing:1px;color:#718096;font-weight:700;border-bottom:2px solid #e2e8f0;">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach($receiptOrder->orderItems as $item)
          <tr>
            <td style="padding:12px;color:#2d3748;border-bottom:1px solid #f0f0f0;font-weight:600;">{{ $item->product->name ?? 'Product' }}</td>
            <td style="padding:12px;text-align:center;color:#718096;border-bottom:1px solid #f0f0f0;">{{ $item->quantity }}</td>
            <td style="padding:12px;text-align:right;border-bottom:1px solid #f0f0f0;">
              @if($item->discount_percent > 0 && $item->original_price && $item->original_price != $item->unit_price)
                <span style="text-decoration:line-through;color:#a0aec0;font-size:.75rem;display:block;">${{ number_format($item->original_price,2) }}</span>
                <span style="color:#16a34a;font-weight:700;">${{ number_format($item->unit_price,2) }}</span>
              @else
                ${{ number_format($item->unit_price,2) }}
              @endif
            </td>
            <td style="padding:12px;text-align:right;font-weight:700;color:#2d3748;border-bottom:1px solid #f0f0f0;">${{ number_format($item->subtotal,2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>

      {{-- Totals --}}
      @php $saved=$receiptOrder->orderItems->sum(fn($i)=>$i->discount_percent>0&&$i->original_price?($i->original_price-$i->unit_price)*$i->quantity:0); @endphp
      <div style="background:#f7fafc;padding:16px 20px;border-radius:14px;margin-bottom:24px;">
        <div style="display:flex;justify-content:space-between;padding:7px 0;font-size:.88rem;color:#718096;"><span>Subtotal</span><span>${{ number_format($receiptOrder->total_amount,2) }}</span></div>
        @if($saved > 0.005)
        <div style="display:flex;justify-content:space-between;padding:7px 0;font-size:.88rem;color:#16a34a;font-weight:600;"><span>🎉 You saved</span><span>-${{ number_format($saved,2) }}</span></div>
        @endif
        <div style="display:flex;justify-content:space-between;padding:7px 0;font-size:.88rem;color:#718096;"><span>Delivery</span><span style="color:#16a34a;font-weight:600;">Free</span></div>
        <div style="display:flex;justify-content:space-between;padding:12px 0 4px;font-size:1.1rem;font-weight:800;color:#2d3748;border-top:2px solid #e2e8f0;margin-top:6px;"><span>Total</span><span>${{ number_format($receiptOrder->total_amount,2) }}</span></div>
      </div>

      {{-- Actions --}}
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button onclick="printReceiptPopup()" style="flex:1;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#2d3748,#1a202c);color:#fff;font-weight:700;font-size:.85rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
          <i class="bi bi-printer"></i> Print
        </button>
        <a href="{{ route('user.orders') }}" style="flex:1;padding:11px;border-radius:11px;border:none;background:linear-gradient(135deg,#16a34a,#22c55e);color:#fff;font-weight:700;font-size:.85rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;text-decoration:none;">
          <i class="bi bi-bag-check"></i> My Orders
        </a>
        <button onclick="closeOrderReceiptModal()" style="padding:11px 18px;border-radius:11px;border:1.5px solid #e2e8f0;background:transparent;color:#718096;font-weight:700;font-size:.85rem;cursor:pointer;">
          Close
        </button>
      </div>

    </div>

    {{-- Footer --}}
    <div class="footer" style="text-align:center;padding:16px 32px 20px;background:#f7fafc;border-top:2px dashed #e2e8f0;border-radius:0 0 22px 22px;">
      <p style="color:#718096;font-size:.82rem;margin:0;">Thank you for your order! We'll have it ready soon.</p>
    </div>

  </div>{{-- end printable --}}
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('orderReceiptModal').style.display = 'flex';
  });
  function closeOrderReceiptModal() {
    document.getElementById('orderReceiptModal').style.display = 'none';
  }
  // Close on backdrop click
  document.getElementById('orderReceiptModal').addEventListener('click', function(e) {
    if (e.target === this) closeOrderReceiptModal();
  });
  function printReceiptPopup() {
    var content = document.getElementById('orderReceiptPrintable').innerHTML;
    var win = window.open('', '_blank', 'width=680,height=900');
    win.document.write(`<!DOCTYPE html><html><head>
      <meta charset="UTF-8">
      <title>Receipt — Sassy Latte</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
      <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:#fff;color:#1a202c;padding:16px;}
        button,a[href]{display:none!important;}
        .rh{background:linear-gradient(135deg,#2d3748,#1a202c);color:#fff;padding:20px 24px 36px;text-align:center;border-radius:12px 12px 0 0;position:relative;}
        .rh::after{content:'';position:absolute;bottom:-14px;left:0;right:0;height:28px;background:#fff;border-radius:50% 50% 0 0/100% 100% 0 0;}
        .rh-logo{font-size:1.2rem;font-weight:800;margin-bottom:2px;}
        .rh-sub{opacity:.75;font-size:.78rem;}
        div[style*="padding:28px 32px"]{padding:20px 22px!important;}
        div[style*="gap:20px"]{gap:12px!important;margin-bottom:16px!important;padding-bottom:14px!important;}
        div[style*="font-size:1.3rem"]{font-size:1.1rem!important;}
        table{width:100%;border-collapse:collapse;margin-bottom:12px;font-size:.78rem;}
        th{padding:7px 8px;font-size:.62rem;text-transform:uppercase;letter-spacing:1px;color:#718096;font-weight:700;border-bottom:2px solid #e2e8f0;background:#f7fafc;}
        td{padding:8px;border-bottom:1px solid #f0f0f0;color:#2d3748;}
        div[style*="background:#f7fafc;padding:16px"]{padding:12px 14px!important;margin-bottom:12px!important;}
        .footer{text-align:center;padding:12px;background:#f7fafc;border-top:2px dashed #e2e8f0;font-size:.75rem;color:#718096;}
        @media print{
          @page{size:A5 portrait;margin:5mm;}
          body{padding:0;}
          button,a[href]{display:none!important;}
        }
      </style>
    </head><body>${content}</body></html>`);
    win.document.close();
    win.focus();
    setTimeout(function(){ win.print(); win.close(); }, 500);
  }
</script>
@endif
@endif

</body>
</html>
