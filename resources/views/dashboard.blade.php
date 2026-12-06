<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FoodRescue</title>

    <style>
        :root {
            --green-dark: #174d35;
            --green-main: #237a45;
            --green-light: #e4f0e6;
            --green-soft: #f1f6f1;
            --background: #f5f7f5;
            --text: #26352b;
            --muted: #849087;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--green-dark);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            padding: 27px 18px;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px;
            margin-bottom: 38px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: #79a96b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand-name {
            font-size: 23px;
            font-weight: bold;
            letter-spacing: .3px;
        }

        .profile {
            background: rgba(255,255,255,.09);
            padding: 17px 13px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }

        .avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #79a96b;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 19px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .profile-info {
            min-width: 0;
        }

        .profile-info strong {
            display: block;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .profile-info span {
            display: block;
            color: #b8d0bd;
            font-size: 12px;
            margin-top: 5px;
        }

        .menu-label {
            color: #9db9a4;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 0 13px;
            margin-bottom: 12px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 14px;
            color: #d7e7da;
            font-size: 14px;
            border-radius: 9px;
            transition: .2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #2b6948;
            color: white;
        }

        .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 18px;
        }

        .nav-count {
            margin-left: auto;
            background: #e9b949;
            color: #26352b;
            font-size: 11px;
            font-weight: bold;
            padding: 4px 8px;
            border-radius: 20px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: rgba(255,255,255,.09);
            color: #fff;
            border-radius: 9px;
            padding: 13px;
            cursor: pointer;
            text-align: left;
            font-size: 14px;
        }

        .logout-button:hover {
            background: #a33d3d;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* TOPBAR */

        .topbar {
            height: 76px;
            background: #102d20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            gap: 20px;
            color: white;
            position: sticky;
            top: 0;
            z-index: 500;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 18px;
            flex: 1;
        }

        .toggle-button {
            border: none;
            background: rgba(255,255,255,.12);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 19px;
        }

        .search-box {
            width: 310px;
            max-width: 100%;
            background: rgba(255,255,255,.13);
            border-radius: 25px;
            padding: 11px 17px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: white;
            font-size: 13px;
        }

        .search-box input::placeholder {
            color: #c7d5ca;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .topbar-right a {
            color: white;
        }

        .topbar-icon {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.13);
            position: relative;
            font-size: 17px;
        }

        .topbar-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e9b949;
            color: #26352b;
            font-size: 10px;
            font-weight: bold;
            min-width: 18px;
            height: 18px;
            padding: 2px;
            border-radius: 50%;
            text-align: center;
        }

        .user-top {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }

        /* CONTENT */

        .content {
            padding: 35px;
            max-width: 1500px;
            margin: auto;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-size: 25px;
            margin: 0 0 8px;
            color: #25392c;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .date-label {
            color: #718077;
            font-size: 13px;
            background: white;
            padding: 11px 15px;
            border-radius: 8px;
            border: 1px solid #e8ede8;
        }

        /* WELCOME BANNER */

        .welcome-banner {
            background: linear-gradient(115deg, #174d35, #398354);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            overflow: hidden;
        }

        .welcome-banner h2 {
            margin: 0 0 10px;
            font-size: 23px;
        }

        .welcome-banner p {
            margin: 0;
            color: #d8eadc;
            line-height: 1.6;
            font-size: 14px;
        }

        .welcome-emoji {
            font-size: 65px;
            opacity: .9;
        }

        /* SECTION */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 28px 0 17px;
        }

        .section-heading h3 {
            margin: 0;
            font-size: 17px;
        }

        .section-heading span {
            font-size: 12px;
            color: var(--muted);
        }

        /* STAT CARDS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
        }

        .stat-card {
            background: white;
            padding: 21px;
            border-radius: 12px;
            border: 1px solid #edf0ed;
            box-shadow: 0 3px 12px rgba(0,0,0,.025);
            min-height: 145px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-title {
            color: #7d8980;
            font-size: 13px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .icon-green {
            background: #e3f1e6;
            color: #237a45;
        }

        .icon-yellow {
            background: #fff3d8;
            color: #bb861e;
        }

        .icon-blue {
            background: #e6effa;
            color: #4779b7;
        }

        .icon-red {
            background: #fbe9e6;
            color: #c65d4c;
        }

        .stat-card h2 {
            margin: 17px 0 5px;
            font-size: 25px;
            color: #26352b;
        }

        .stat-card p {
            margin: 0;
            color: #8b958e;
            font-size: 12px;
        }

        /* QUICK MENU */

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .feature-card {
            background: white;
            border: 1px solid #edf0ed;
            border-radius: 13px;
            padding: 23px;
            transition: .2s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,.06);
        }

        .feature-icon {
            width: 47px;
            height: 47px;
            background: var(--green-light);
            color: var(--green-main);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 17px;
        }

        .feature-card h4 {
            margin: 0 0 9px;
            font-size: 16px;
            color: #26352b;
        }

        .feature-card p {
            color: #849087;
            font-size: 13px;
            line-height: 1.6;
            min-height: 40px;
            margin: 0 0 17px;
        }

        .feature-link {
            color: var(--green-main);
            font-weight: bold;
            font-size: 13px;
        }

        .feature-link:hover {
            color: var(--green-dark);
        }

        /* NOTIFICATION */

        .notification-card {
            background: white;
            border: 1px solid #f0dca6;
            border-left: 5px solid #e9b949;
            border-radius: 13px;
            padding: 23px;
            margin-top: 28px;
            box-shadow: 0 3px 12px rgba(0,0,0,.025);
        }

        .notification-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 10px;
        }

        .notification-header h3 {
            margin: 0;
            font-size: 17px;
            color: #795a19;
        }

        .notification-count {
            background: #fff2ce;
            color: #8a6200;
            padding: 7px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
        }

        .notification-description {
            color: #879087;
            font-size: 13px;
            line-height: 1.6;
        }

        .notification-item {
            padding: 15px 0;
            border-bottom: 1px solid #edf0ed;
        }

        .notification-item:last-of-type {
            border-bottom: none;
        }

        .notification-item strong {
            color: #34483a;
            font-size: 14px;
        }

        .notification-item p {
            color: #7b877e;
            font-size: 13px;
            margin: 7px 0 0;
        }

        .notification-link {
            display: inline-block;
            background: var(--green-main);
            color: white;
            padding: 11px 17px;
            border-radius: 8px;
            margin-top: 13px;
            font-size: 13px;
            font-weight: bold;
        }

        .notification-link:hover {
            background: var(--green-dark);
        }

        .empty-notification {
            background: white;
            border: 1px solid #edf0ed;
            padding: 22px;
            border-radius: 12px;
            margin-top: 28px;
        }

        .empty-notification h3 {
            font-size: 16px;
            margin: 0 0 8px;
        }

        .empty-notification p {
            font-size: 13px;
            color: #849087;
            margin: 0;
        }

        footer {
            padding: 25px 0 5px;
            text-align: center;
            color: #9aa49d;
            font-size: 12px;
        }

        /* MOBILE */

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .feature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content {
                padding: 27px;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 900;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: 65px;
                padding: 0 15px;
            }

            .topbar-left {
                gap: 10px;
            }

            .search-box {
                width: 100%;
                max-width: 190px;
                padding: 10px 13px;
            }

            .topbar-right {
                gap: 9px;
            }

            .user-top span {
                display: none;
            }

            .content {
                padding: 22px 16px;
            }

            .welcome-banner {
                padding: 23px;
            }

            .welcome-banner h2 {
                font-size: 19px;
            }

            .welcome-emoji {
                font-size: 43px;
            }

            .page-heading h1 {
                font-size: 21px;
            }
        }

        @media (max-width: 480px) {
            .stats-grid,
            .feature-grid {
                grid-template-columns: 1fr;
            }

            .search-box {
                max-width: 145px;
            }

            .topbar-right {
                gap: 7px;
            }

            .topbar-icon {
                width: 34px;
                height: 34px;
            }

            .date-label {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

@php
    $pendingCount = isset($pendingClaims) ? $pendingClaims->count() : 0;
@endphp

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-icon">♻</div>
        <div class="brand-name">FoodRescue</div>
    </div>

    <div class="profile">
        <div class="avatar">
            @auth
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            @else
                F
            @endauth
        </div>

        <div class="profile-info">
            @auth
                <strong>{{ Auth::user()->name }}</strong>
                <span>FoodRescue Member</span>
            @else
                <strong>Guest User</strong>
                <span>Welcome to FoodRescue</span>
            @endauth
        </div>
    </div>

    <div class="menu-label">MAIN MENU</div>

    <nav class="nav-menu">

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>

        <a href="{{ route('merchants.index') }}"
           class="{{ request()->routeIs('merchants.*') ? 'active' : '' }}">
            <span class="nav-icon">▣</span>
            Merchant
        </a>

        <a href="{{ route('food-surpluses.index') }}"
           class="{{ request()->routeIs('food-surpluses.*') ? 'active' : '' }}">
            <span class="nav-icon">♧</span>
            Food Surplus
        </a>

        <a href="{{ route('claims.index') }}"
           class="{{ request()->routeIs('claims.*') ? 'active' : '' }}">
            <span class="nav-icon">▤</span>
            Claim

            @if($pendingCount > 0)
                <span class="nav-count">{{ $pendingCount }}</span>
            @endif
        </a>

        <a href="{{ route('claims.create') }}">
            <span class="nav-icon">＋</span>
            Cari Makanan
        </a>

    </nav>

    <div class="sidebar-bottom">
        <div class="menu-label">ACCOUNT</div>

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ &nbsp; Logout
                </button>
            </form>
        @else
            <nav class="nav-menu">
                <a href="{{ route('login') }}">
                    <span class="nav-icon">↪</span>
                    Login
                </a>

                <a href="{{ route('register') }}">
                    <span class="nav-icon">＋</span>
                    Register
                </a>
            </nav>
        @endauth
    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay"
     onclick="closeSidebar()"></div>


{{-- MAIN --}}
<div class="main">

    {{-- TOPBAR --}}
    <header class="topbar">

        <div class="topbar-left">

            <button class="toggle-button"
                    type="button"
                    onclick="toggleSidebar()">
                ☰
            </button>

            <div class="search-box">
                <input type="text"
                       id="dashboardSearch"
                       placeholder="Search menu...">
                <span>⌕</span>
            </div>

        </div>

        <div class="topbar-right">

            @auth
                <a href="{{ route('claims.index') }}" class="topbar-icon"
                   title="Lihat claim">
                    ♧

                    @if($pendingCount > 0)
                        <span class="topbar-badge">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <div class="user-top">
                    <div class="avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            @else
                <a href="{{ route('login') }}" class="user-top">
                    Login
                </a>
            @endauth

        </div>

    </header>


    {{-- DASHBOARD CONTENT --}}
    <main class="content">

        <div class="page-heading">

            <div>
                <h1>Dashboard</h1>
                <p>Ringkasan aktivitas FoodRescue kamu.</p>
            </div>

            <div class="date-label">
                📅 {{ now()->format('d F Y') }}
            </div>

        </div>


        {{-- WELCOME --}}
        <section class="welcome-banner">

            <div>
                @auth
                    <h2>Halo, {{ Auth::user()->name }}! 👋</h2>
                @else
                    <h2>Selamat Datang di FoodRescue! 👋</h2>
                @endauth

                <p>
                    Food worth saving. Bagikan makanan berlebih,
                    temukan makanan yang tersedia, dan kurangi
                    pemborosan makanan bersama kami.
                </p>
            </div>

            <div class="welcome-emoji">🥗</div>

        </section>


        {{-- RINGKASAN --}}
        <div class="section-heading">
            <h3>Ringkasan Aktivitas</h3>
            <span>FoodRescue Overview</span>
        </div>

        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">Merchant</span>
                    <div class="stat-icon icon-green">▣</div>
                </div>
                <h2>Merchant</h2>
                <p>Kelola toko makanan milikmu</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">Food Surplus</span>
                    <div class="stat-icon icon-yellow">♧</div>
                </div>
                <h2>Food</h2>
                <p>Kelola makanan berlebih</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">Claim</span>
                    <div class="stat-icon icon-blue">▤</div>
                </div>
                <h2>Claim</h2>
                <p>Kelola permintaan makanan</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">Pending Claim</span>
                    <div class="stat-icon icon-red">♧</div>
                </div>
                <h2>{{ $pendingCount }}</h2>
                <p>Pengajuan menunggu persetujuan untuk tokomu</p>
            </div>

        </section>




        {{-- NOTIFIKASI CLAIM --}}
        @auth
            @if($pendingCount > 0)

                <section class="notification-card">

                    <div class="notification-header">
                        <h3>🔔 Pengajuan Claim Masuk</h3>

                        <span class="notification-count">
                            {{ $pendingCount }} Pending
                        </span>
                    </div>

                    <p class="notification-description">
                        Ada pengajuan makanan baru yang menunggu
                        persetujuan dari tokomu.
                    </p>

                    @foreach($pendingClaims as $claim)

                        <div class="notification-item">

                            <strong>
                                {{ $claim->foodSurplus->food_name ?? 'Makanan' }}
                            </strong>

                            <p>
                                Pembeli:
                                {{ $claim->user->name ?? 'Pengguna' }}
                            </p>

                            <p>
                                Jumlah:
                                {{ $claim->quantity }} porsi
                            </p>

                            <p>
                                Tanggal:
                                {{ $claim->created_at->format('d-m-Y H:i') }}
                            </p>

                        </div>

                    @endforeach

                    <a href="{{ route('claims.index') }}"
                       class="notification-link">
                        Kelola Pengajuan →
                    </a>

                </section>

            @else

                <section class="empty-notification">
                    <h3>🔔 Notifikasi</h3>
                    <p>
                        Belum ada pengajuan claim baru yang menunggu
                        persetujuan untuk tokomu.
                    </p>
                </section>

            @endif
        @endauth


        <footer>
            © {{ date('Y') }} FoodRescue. Food worth saving.
        </footer>

    </main>

</div>


<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (window.innerWidth <= 700) {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        } else {
            sidebar.classList.toggle('open-desktop');

            if (sidebar.classList.contains('open-desktop')) {
                sidebar.style.transform = 'translateX(-100%)';
                document.querySelector('.main').style.marginLeft = '0';
            } else {
                sidebar.style.transform = 'translateX(0)';
                document.querySelector('.main').style.marginLeft = '260px';
            }
        }
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }

    // Pencarian menu dashboard
    document.getElementById('dashboardSearch').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const cards = document.querySelectorAll('.feature-card');

        cards.forEach(function (card) {
            const content = card.innerText.toLowerCase();
            card.style.display = content.includes(keyword) ? '' : 'none';
        });
    });
</script>

</body>
</html>
