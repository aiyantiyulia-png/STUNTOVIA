
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | STUNTOVIA</title>

    <script>
        (function () {
            const theme = localStorage.getItem('stuntovia-theme') || 'light';
            const dark = theme === 'dark' ||
                (theme === 'system' &&
                window.matchMedia('(prefers-color-scheme: dark)').matches);

            document.documentElement.setAttribute(
                'data-theme',
                dark ? 'dark' : 'light'
            );
        })();
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f5f8f5;
            color: #34483d;
            transition: background .25s, color .25s;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            padding: 30px 20px;
            border-right: 1px solid #e8eee9;
            transition: background .25s;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #397653;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 45px;
            padding-left: 8px;
            letter-spacing: .5px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: #e6f1e8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            object-fit: contain;
        }

        .menu-label {
            font-size: 11px;
            color: #a0aea4;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin: 0 0 14px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #718078;
            text-decoration: none;
            border-radius: 11px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar a:hover {
            background: #f2f7f2;
            color: #397653;
        }

        .sidebar a.active {
            background: #e8f2e9;
            color: #397653;
            font-weight: 600;
        }

        .menu-icon {
            font-size: 17px;
            width: 22px;
            text-align: center;
        }

        /* LOGOUT */
        .logout-form {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #edf1ed;
        }

        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border: none;
            border-radius: 11px;
            background: transparent;
            color: #c36b65;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #fff0ef;
            color: #ad514b;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 30px 38px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 23px;
            font-weight: 700;
            color: #34483d;
        }

        .page-subtitle {
            color: #91a097;
            font-size: 13px;
            margin-top: 5px;
        }

        /* PROFILE */
        .profile-dropdown {
            position: relative;
        }

        .profile {
            background: #fff;
            padding: 9px 15px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            box-shadow: 0 3px 12px rgba(40,70,48,.04);
            border: none;
            cursor: pointer;
            color: #34483d;
        }

        .profile:hover {
            background: #f3f8f3;
        }

        .profile-icon {
            background: #e8f2e9;
            width: 32px;
            height: 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
        }

        .profile-menu {
            display: none;
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: 250px;
            background: #fff;
            border: 1px solid #edf1ed;
            border-radius: 14px;
            padding: 10px;
            box-shadow: 0 8px 25px rgba(40,70,48,.12);
            z-index: 1000;
        }

        .profile-menu.show {
            display: block;
        }

        .profile-menu-header {
            padding: 12px;
            border-bottom: 1px solid #edf1ed;
            margin-bottom: 6px;
        }

        .profile-menu-header strong,
        .profile-menu-header small {
            display: block;
        }

        .profile-menu-header small {
            color: #91a097;
            font-size: 11px;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .profile-menu a,
        .profile-menu form button {
            display: block;
            width: 100%;
            padding: 11px 12px;
            text-decoration: none;
            color: #52665a;
            font-size: 13px;
            border: none;
            background: transparent;
            text-align: left;
            border-radius: 8px;
            cursor: pointer;
        }

        .profile-menu a:hover,
        .profile-menu form button:hover {
            background: #e8f2e9;
            color: #315c43;
        }

        .profile-menu form {
            border-top: 1px solid #edf1ed;
            margin-top: 6px;
            padding-top: 6px;
        }

        /* THEME MENU */
        .theme-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 0;
            margin: 6px 0;
            border-top: 1px solid #edf1ed;
            border-bottom: 1px solid #edf1ed;
        }

        .theme-menu-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            padding: 11px 12px;
            margin: 0;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #52665a;
            font-family: inherit;
            font-size: 13px;
            font-weight: 400;
            text-align: left;
            cursor: pointer;
            transition: .2s;
        }

        .theme-menu-title:hover {
            background: #e8f2e9;
            color: #315c43;
        }

        .theme-options {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 0 0 8px;
        }

        .theme-options[hidden] {
            display: none !important;
        }

        .theme-options button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 12px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #718078;
            text-align: left;
            font-size: 13px;
            cursor: pointer;
            transition: .2s;
        }

        .theme-options button:hover,
        .theme-options button.selected {
            background: #e8f2e9;
            color: #315c43;
        }

        /* CONTENT */
        .content {
            background: transparent;
            min-height: 300px;
        }

        /* DASHBOARD */
        .welcome-card {
            background: linear-gradient(120deg, #e3f0e5, #f1f6ed);
            padding: 30px;
            border-radius: 18px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome-card h3 {
            color: #356849;
            font-size: 22px;
            margin-bottom: 9px;
        }

        .welcome-card p {
            color: #718879;
            font-size: 14px;
            line-height: 1.6;
            max-width: 520px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            margin: 28px 0 16px;
            color: #34483d;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .col-md-6 {
            min-width: 0;
        }

        .feature-card {
            background: #fff;
            padding: 23px;
            border-radius: 16px;
            border: 1px solid #edf1ed;
            box-shadow: 0 5px 18px rgba(40,70,48,.035);
            height: 100%;
        }

        .feature-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #eaf3eb;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .feature-card h5 {
            color: #3c6048;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .feature-card p {
            color: #91a097;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-success {
            background: #4f8962;
            color: #fff;
        }

        .btn-success:hover {
            background: #3e7250;
        }

        .btn-primary {
            background: #e8f1e9;
            color: #477653;
        }

        .btn-primary:hover {
            background: #dcebdd;
        }

        .text-muted {
            color: #91a097;
        }

        /* DARK MODE - LAYOUT */
        html[data-theme="dark"] body {
            background: #17231b;
            color: #e5eee7;
        }

        html[data-theme="dark"] .sidebar,
        html[data-theme="dark"] .profile-menu,
        html[data-theme="dark"] .profile {
            background: #223329;
            color: #e5eee7;
            border-color: #354b3c;
        }

        html[data-theme="dark"] .sidebar {
            border-right-color: #354b3c;
        }

        html[data-theme="dark"] .brand {
            color: #a9d4b2;
        }

        html[data-theme="dark"] .brand-icon,
        html[data-theme="dark"] .profile-icon,
        html[data-theme="dark"] .feature-icon {
            background: #304738;
        }

        html[data-theme="dark"] .menu-label {
            color: #91a99a;
        }

        html[data-theme="dark"] .sidebar a {
            color: #b5c7b9;
        }

        html[data-theme="dark"] .sidebar a:hover,
        html[data-theme="dark"] .sidebar a.active {
            background: #304738;
            color: #c6e8cd;
        }

        html[data-theme="dark"] .page-title,
        html[data-theme="dark"] .section-title {
            color: #e5eee7;
        }

        html[data-theme="dark"] .page-subtitle,
        html[data-theme="dark"] .text-muted {
            color: #a7b9ab;
        }

        html[data-theme="dark"] .profile:hover {
            background: #304738;
        }

        html[data-theme="dark"] .profile-menu-header,
        html[data-theme="dark"] .profile-menu form {
            border-color: #354b3c;
        }

        html[data-theme="dark"] .profile-menu-header small {
            color: #a7b9ab;
        }

        html[data-theme="dark"] .profile-menu a,
        html[data-theme="dark"] .profile-menu form button {
            color: #c5d8c9;
        }

        html[data-theme="dark"] .profile-menu a:hover,
        html[data-theme="dark"] .profile-menu form button:hover {
            background: #304738;
            color: #fff;
        }

        html[data-theme="dark"] .theme-menu {
            border-color: #354b3c;
        }

        html[data-theme="dark"] .theme-menu-title {
            color: #c5d8c9;
        }

        html[data-theme="dark"] .theme-menu-title:hover,
        html[data-theme="dark"] .theme-options button:hover,
        html[data-theme="dark"] .theme-options button.selected {
            background: #304738;
            color: #fff;
        }

        html[data-theme="dark"] .theme-options button {
            color: #b5c7b9;
        }

        html[data-theme="dark"] .welcome-card {
            background: linear-gradient(120deg, #263e2e, #223329);
        }

        html[data-theme="dark"] .welcome-card h3,
        html[data-theme="dark"] .feature-card h5 {
            color: #c6e8cd;
        }

        html[data-theme="dark"] .welcome-card p,
        html[data-theme="dark"] .feature-card p {
            color: #b5c7b9;
        }

        html[data-theme="dark"] .feature-card {
            background: #223329;
            border-color: #354b3c;
            box-shadow: none;
        }

        html[data-theme="dark"] .btn-primary {
            background: #304738;
            color: #c6e8cd;
        }

        html[data-theme="dark"] .logout-form {
            border-color: #354b3c;
        }

        /* GLOBAL DARK MODE - USER PAGES */
        html[data-theme="dark"] .recommendation-child,
        html[data-theme="dark"] .recommendation-item,
        html[data-theme="dark"] .empty-recommendation,
        html[data-theme="dark"] .account-settings,
        html[data-theme="dark"] .settings-menu-card,
        html[data-theme="dark"] .security-card,
        html[data-theme="dark"] .password-card,
        html[data-theme="dark"] .card,
        html[data-theme="dark"] .modal-content,
        html[data-theme="dark"] .anak-header,
        html[data-theme="dark"] .empty-anak,
        html[data-theme="dark"] .child-monitor-card,
        html[data-theme="dark"] .empty-monitor {
            background: #223329 !important;
            color: #e5eee7 !important;
            border-color: #354b3c !important;
            box-shadow: none !important;
        }

        html[data-theme="dark"] .recommendation-info,
        html[data-theme="dark"] .recommendation-summary,
        html[data-theme="dark"] .recommendation-action,
        html[data-theme="dark"] .info-anak,
        html[data-theme="dark"] .monitor-info {
            background: #304738 !important;
            color: #c5d8c9 !important;
            border-color: #405b48 !important;
        }

        html[data-theme="dark"] .recommendation-empty {
            background: #443a29 !important;
            color: #f0d39a !important;
        }

        html[data-theme="dark"] .recommendation-error {
            background: #482d2c !important;
            color: #f1b5b1 !important;
        }

        html[data-theme="dark"] .recommendation-warning {
            background: #514127 !important;
            color: #f3d08c !important;
        }

        html[data-theme="dark"] .recommendation-danger {
            background: #512f30 !important;
            color: #f3b5b1 !important;
        }

        html[data-theme="dark"] .success-message {
            background: #304738 !important;
            color: #c6e8cd !important;
        }

        html[data-theme="dark"] .recommendation-header h3,
        html[data-theme="dark"] .recommendation-child h4,
        html[data-theme="dark"] .recommendation-summary strong,
        html[data-theme="dark"] .recommendation-item h5,
        html[data-theme="dark"] .empty-recommendation h4,
        html[data-theme="dark"] .settings-menu-info h6,
        html[data-theme="dark"] .anak-header h3,
        html[data-theme="dark"] .info-anak h5,
        html[data-theme="dark"] .empty-anak h4,
        html[data-theme="dark"] .monitor-header h3,
        html[data-theme="dark"] .child-monitor-title h4,
        html[data-theme="dark"] .empty-monitor h4,
        html[data-theme="dark"] .record-title {
            color: #c6e8cd !important;
        }

        html[data-theme="dark"] .recommendation-header p,
        html[data-theme="dark"] .recommendation-date,
        html[data-theme="dark"] .recommendation-summary span,
        html[data-theme="dark"] .recommendation-item p,
        html[data-theme="dark"] .empty-recommendation p,
        html[data-theme="dark"] .settings-menu-info p,
        html[data-theme="dark"] .anak-header p,
        html[data-theme="dark"] .anak-count,
        html[data-theme="dark"] .info-anak p,
        html[data-theme="dark"] .empty-anak p,
        html[data-theme="dark"] .monitor-header p,
        html[data-theme="dark"] .child-monitor-title p,
        html[data-theme="dark"] .empty-monitor p {
            color: #b5c7b9 !important;
        }

        html[data-theme="dark"] .empty-anak-icon,
        html[data-theme="dark"] .info-anak-icon,
        html[data-theme="dark"] .child-monitor-icon,
        html[data-theme="dark"] .empty-monitor-icon {
            background: #304738 !important;
        }

        html[data-theme="dark"] .anak-count strong {
            color: #e5eee7 !important;
        }

        html[data-theme="dark"] .record-item {
            background: #304738 !important;
            border-color: #405b48 !important;
        }

        html[data-theme="dark"] .record-item span {
            color: #b5c7b9 !important;
        }

        html[data-theme="dark"] .record-item strong {
            color: #e0eee3 !important;
        }

        html[data-theme="dark"] .recommendation-badge {
            background: #304f38 !important;
            color: #c6e8cd !important;
        }

        html[data-theme="dark"] input,
        html[data-theme="dark"] select,
        html[data-theme="dark"] textarea,
        html[data-theme="dark"] .form-control,
        html[data-theme="dark"] .form-select {
            background-color: #17231b !important;
            color: #e5eee7 !important;
            border-color: #49634f !important;
        }

        html[data-theme="dark"] input::placeholder,
        html[data-theme="dark"] textarea::placeholder,
        html[data-theme="dark"] .form-control::placeholder {
            color: #91a99a !important;
        }

        html[data-theme="dark"] input:focus,
        html[data-theme="dark"] select:focus,
        html[data-theme="dark"] textarea:focus {
            border-color: #79a887 !important;
            box-shadow: 0 0 0 3px rgba(121,168,135,.15) !important;
        }

        html[data-theme="dark"] table,
        html[data-theme="dark"] th,
        html[data-theme="dark"] td,
        html[data-theme="dark"] .list-group-item {
            background-color: #223329 !important;
            color: #e5eee7 !important;
            border-color: #354b3c !important;
        }

        html[data-theme="dark"] .card-body,
        html[data-theme="dark"] .panel-body {
            background: transparent !important;
            color: #e5eee7 !important;
        }

        html[data-theme="dark"] .content hr {
            border-color: #405344 !important;
            opacity: 1;
        }

        html[data-theme="dark"] .btn-primary {
            background: #304738 !important;
            color: #c6e8cd !important;
            border-color: #405b48 !important;
        }

        html[data-theme="dark"] [style*="background: white" i],
        html[data-theme="dark"] [style*="background:white" i],
        html[data-theme="dark"] [style*="background: #fff" i],
        html[data-theme="dark"] [style*="background:#fff" i],
        html[data-theme="dark"] [style*="background-color: white" i],
        html[data-theme="dark"] [style*="background-color:white" i],
        html[data-theme="dark"] [style*="background-color: #fff" i],
        html[data-theme="dark"] [style*="background-color:#fff" i] {
            background: #223329 !important;
            color: #e5eee7 !important;
            border-color: #354b3c !important;
        }

        html[data-theme="dark"] .panel,
        html[data-theme="dark"] .info-card,
        html[data-theme="dark"] .stat-card,
        html[data-theme="dark"] .result-card,
        html[data-theme="dark"] .content-card,
        html[data-theme="dark"] .form-card,
        html[data-theme="dark"] .history-card,
        html[data-theme="dark"] .empty-state,
        html[data-theme="dark"] .empty-box {
            background: #223329 !important;
            color: #e5eee7 !important;
            border-color: #354b3c !important;
            box-shadow: none !important;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .sidebar a {
                display: inline-flex;
                margin: 3px;
                padding: 10px;
            }

            .menu-label {
                margin-top: 10px;
            }

            .main {
                margin-left: 0;
                padding: 22px 18px;
            }

            .row {
                grid-template-columns: 1fr;
            }

            .profile {
                display: none;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <img src="{{ asset('images/logo-stuntovia.jpeg') }}"
                 alt="Logo STUNTOVIA"
                 class="brand-icon">
            STUNTOVIA
        </div>

        <div class="menu-label">MENU UTAMA</div>

        {{-- BERANDA --}}
        <a href="{{ route('user.dashboard') }}"
           class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">🏡</span> Beranda
        </a>

        {{-- DATA ANAK --}}
        <a href="{{ route('user.anak') }}"
           class="{{ request()->routeIs('user.anak*') ? 'active' : '' }}">
            <span class="menu-icon">👶</span> Data Anak
        </a>

        {{-- ANALISIS PERTUMBUHAN --}}
        <a href="{{ route('user.pemantauan') }}"
           class="{{ request()->routeIs('user.pemantauan') || request()->routeIs('user.hasil') ? 'active' : '' }}">
            <span class="menu-icon">📈</span> Analisis Pertumbuhan
        </a>

        {{-- KALKULATOR PERTUMBUHAN --}}
        <a href="{{ route('user.kalkulator') }}"
           class="{{ request()->routeIs('user.kalkulator') || request()->routeIs('user.mph') || request()->routeIs('user.pemantauan.create') ? 'active' : '' }}">
            <span class="menu-icon">🧮</span> Kalkulator Pertumbuhan
        </a>

        {{-- REKOMENDASI --}}
        <a href="{{ route('user.rekomendasi') }}"
           class="{{ request()->routeIs('user.rekomendasi') ? 'active' : '' }}">
            <span class="menu-icon">🌱</span> Rekomendasi
        </a>

        {{-- EDUKASI --}}
        <a href="{{ route('user.edukasi') }}"
           class="{{ request()->routeIs('user.edukasi') ? 'active' : '' }}">
            <span class="menu-icon">📚</span> Edukasi
        </a>

    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h2 class="page-title">@yield('title')</h2>
                <p class="page-subtitle">
                    Pantau pertumbuhan anak bersama STUNTOVIA
                </p>
            </div>

            <div class="profile-dropdown">

                <button type="button"
                        class="profile"
                        onclick="toggleProfileMenu()">
                    <span class="profile-icon">👤</span>
                    <span>{{ Auth::user()->name }}</span>
                    <span>⌄</span>
                </button>

                <div class="profile-menu" id="profileMenu">

                    <div class="profile-menu-header">
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>{{ Auth::user()->email }}</small>
                    </div>

                    <a href="{{ route('user.profil') }}">
                        👤 Profil Saya
                    </a>

                    <a href="{{ route('user.profil.pengaturan') }}">
                        ⚙️ Pengaturan Akun
                    </a>

                    {{-- THEME MENU --}}
                    <div class="theme-menu">

                        <button type="button"
                                class="theme-menu-title"
                                onclick="toggleThemeOptions()"
                                aria-expanded="false"
                                aria-controls="themeOptions">
                            <span>🎨 Tema Tampilan</span>
                            <span id="themeArrow">⌄</span>
                        </button>

                        <div class="theme-options"
                             id="themeOptions"
                             hidden>

                            <button type="button"
                                    data-theme-choice="light"
                                    onclick="setTheme('light')">
                                <span>☀️</span>
                                <span>Mode Terang</span>
                            </button>

                            <button type="button"
                                    data-theme-choice="dark"
                                    onclick="setTheme('dark')">
                                <span>🌙</span>
                                <span>Mode Gelap</span>
                            </button>

                            <button type="button"
                                    data-theme-choice="system"
                                    onclick="setTheme('system')">
                                <span>💻</span>
                                <span>Ikuti Sistem</span>
                            </button>

                        </div>
                    </div>

                    <a href="{{ route('user.accounts') }}">
                        🔄 Ganti Akun
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">↪ Keluar</button>
                    </form>

                </div>
            </div>
        </div>

        <div class="content">
            @yield('content')
        </div>

    </main>

    <script>
        /* PROFILE MENU */
        function toggleProfileMenu() {
            const menu = document.getElementById('profileMenu');
            menu.classList.toggle('show');
        }

        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.profile-dropdown');
            const menu = document.getElementById('profileMenu');

            if (dropdown && !dropdown.contains(event.target)) {
                menu.classList.remove('show');
            }
        });

        /* SAVE CURRENT ACCOUNT */
        function saveCurrentAccount() {
            const accounts = JSON.parse(
                localStorage.getItem('stuntovia-accounts') || '[]'
            );

            const currentAccount = {
                name: @json(Auth::user()->name),
                email: @json(Auth::user()->email)
            };

            const existingIndex = accounts.findIndex(
                account => account.email === currentAccount.email
            );

            if (existingIndex !== -1) {
                accounts[existingIndex] = currentAccount;
            } else {
                accounts.push(currentAccount);
            }

            localStorage.setItem(
                'stuntovia-accounts',
                JSON.stringify(accounts)
            );
        }

        saveCurrentAccount();

        /* TOGGLE THEME OPTIONS */
        function toggleThemeOptions() {
            const options = document.getElementById('themeOptions');
            const button = document.querySelector('.theme-menu-title');
            const arrow = document.getElementById('themeArrow');

            options.hidden = !options.hidden;

            button.setAttribute(
                'aria-expanded',
                String(!options.hidden)
            );

            arrow.textContent = options.hidden ? '⌄' : '⌃';
        }

        /* APPLY THEME */
        function applyTheme() {
            const savedTheme =
                localStorage.getItem('stuntovia-theme') || 'light';

            const isDark = savedTheme === 'dark' ||
                (savedTheme === 'system' &&
                window.matchMedia('(prefers-color-scheme: dark)').matches);

            document.documentElement.setAttribute(
                'data-theme',
                isDark ? 'dark' : 'light'
            );

            document.querySelectorAll('[data-theme-choice]').forEach(button => {
                button.classList.toggle(
                    'selected',
                    button.dataset.themeChoice === savedTheme
                );
            });
        }

        /* SET THEME */
        function setTheme(theme) {
            localStorage.setItem('stuntovia-theme', theme);
            applyTheme();
        }

        /* FOLLOW SYSTEM THEME */
        const systemTheme = window.matchMedia(
            '(prefers-color-scheme: dark)'
        );

        if (systemTheme.addEventListener) {
            systemTheme.addEventListener('change', function() {
                if (localStorage.getItem('stuntovia-theme') === 'system') {
                    applyTheme();
                }
            });
        } else {
            systemTheme.addListener(function() {
                if (localStorage.getItem('stuntovia-theme') === 'system') {
                    applyTheme();
                }
            });
        }

        /* INITIALIZE THEME */
        applyTheme();
    </script>

</body>
</html>
