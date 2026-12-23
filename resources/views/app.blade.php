<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | F3 Family Farm</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ===== Tema: Peternakan Ayam Petelur ===== */
        :root {
            --yolk: #FFC20E;
            /* kuning emas: menu aktif, tombol, logo */
            --yolk-dark: #0B7A55;
            /* hijau emerald: link, kode, ikon */
            --yolk-soft: #E3F3EC;
            /* hijau sangat muda: kotak ikon */
            --shell: #F4F6F5;
            /* latar halaman */
            --barn: #01331F;
            /* hijau tua: sidebar & banner */
            --barn-2: #0B7A55;
            /* hover menu */
            --text: #14261D;
            --muted: #66766E;
            --border: #DEE6E2;
            --danger: #D2483C;
            --success: #4F8A3C;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--shell);
            color: var(--text);
            font-size: 15px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* ----- Sidebar ----- */
        .sidebar {
            width: 260px;
            background: var(--barn);
            color: #DDEFE6;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            z-index: 30;
            transition: transform .25s;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .brand-logo {
            width: 46px;
            height: 40px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
        }

        .brand-sep {
            width: 1px;
            height: 40px;
            background: rgba(255, 255, 255, .22);
        }

        .brand-name {
            font-weight: 800;
            font-size: 24px;
            line-height: 1;
            color: #fff;
        }

        .brand-sub {
            font-size: 9.5px;
            letter-spacing: .16em;
            color: rgba(255, 255, 255, .72);
            margin-top: 5px;
            white-space: nowrap;
        }

        .menu {
            flex: 1;
            overflow-y: auto;
            padding: 8px 12px;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #FFC20E;
            padding: 16px 12px 6px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            margin-bottom: 2px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            color: #DDEFE6;
            transition: background .15s, color .15s;
        }

        .menu-item i {
            font-size: 17px;
            width: 20px;
            text-align: center;
        }

        .menu-item:hover {
            background: var(--barn-2);
            color: #fff;
        }

        .menu-item.active {
            background: var(--yolk);
            color: var(--barn);
            font-weight: 700;
        }

        .logout {
            width: calc(100% - 24px);
            background: none;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
            margin: 12px;
            padding: 11px 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, .1);
            color: #F6C9B8;
            font-weight: 600;
            font-size: 14px;
        }

        .logout:hover {
            background: rgba(210, 72, 60, .2);
            color: #fff;
        }

        /* ----- Area utama ----- */
        .main {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 32px;
            background: rgba(244, 246, 245, .92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
        }

        .hamburger {
            display: none;
            background: none;
            border: none;
            font-size: 26px;
            cursor: pointer;
            color: var(--text);
        }

        .topbar-title {
            flex: 1;
        }

        .topbar-title h1 {
            font-size: 20px;
            font-weight: 800;
        }

        .topbar-title span {
            font-size: 13px;
            color: var(--muted);
        }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            border: 1px solid var(--border);
            padding: 6px 14px 6px 6px;
            border-radius: 999px;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--yolk-soft);
            color: var(--yolk-dark);
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .user-info strong {
            font-size: 14px;
        }

        .user-info small {
            font-size: 12px;
            color: var(--muted);
        }

        .content {
            padding: 28px 32px;
            flex: 1;
        }

        .footer {
            padding: 16px 32px;
            font-size: 12px;
            color: var(--muted);
            border-top: 1px solid var(--border);
        }

        /* ----- Komponen umum (bisa dipakai semua halaman) ----- */
        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: 0 6px 20px rgba(58, 42, 28, .05);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 42px;
            padding: 0 20px;
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            transition: .15s;
        }

        .btn-primary {
            background: var(--yolk);
            color: var(--barn);
        }

        .btn-primary:hover {
            background: var(--yolk-dark);
            color: #fff;
        }

        .btn-light,
        .btn-secondary {
            background: #fff;
            color: var(--text);
            border-color: var(--border);
        }

        .btn-light:hover,
        .btn-secondary:hover {
            background: var(--yolk-soft);
        }

        .btn-warning {
            background: var(--yolk-soft);
            color: var(--yolk-dark);
        }

        .btn-warning:hover {
            background: var(--yolk);
            color: var(--barn);
        }

        .btn-danger {
            background: #FBE4E1;
            color: var(--danger);
        }

        .btn-danger:hover {
            background: var(--danger);
            color: #fff;
        }

        .btn-sm {
            height: 34px;
            padding: 0 12px;
            font-size: 13px;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #E9F3E3;
            color: #356A25;
            border: 1px solid #CFE3C3;
        }

        .alert-danger {
            background: #FBE4E1;
            color: var(--danger);
            border: 1px solid #F3C6C0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: var(--shell);
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--muted);
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
        }

        .table td {
            padding: 13px 14px;
            border-bottom: 1px solid var(--border);
        }

        .table tr:hover td {
            background: #F0F8F4;
        }

        .overlay {
            display: none;
        }

        /* ----- Cetak laporan ----- */
        @media print {

            .sidebar,
            .topbar,
            .footer,
            .overlay,
            .no-print {
                display: none !important;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 0;
            }

            body {
                background: #fff;
                font-size: 12px;
            }

            .card {
                box-shadow: none;
                border: none;
                padding: 0;
            }

            .table th {
                background: #fff;
                color: #000;
            }

            .table tr:hover td {
                background: none;
            }
        }

        /* ----- Layar kecil ----- */
        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-open .sidebar {
                transform: none;
            }

            .main {
                margin-left: 0;
            }

            .hamburger {
                display: block;
            }

            body.sidebar-open .overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .35);
                z-index: 25;
            }

            .topbar,
            .content,
            .footer {
                padding-left: 18px;
                padding-right: 18px;
            }

            .user-info {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="app">

        {{-- ===== SIDEBAR ===== --}}
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-logo">
                    <svg viewBox="0 0 64 48" width="46" height="35" aria-hidden="true">
                        <path d="M9 7V41M9 7H27M9 24H22" fill="none" stroke="#fff" stroke-width="8"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M33 7H45A8.5 8.5 0 0 1 45 24H39M39 24H46A8.5 8.5 0 0 1 46 41H33" fill="none"
                            stroke="#E8B03F" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div class="brand-sep"></div>
                <div>
                    <div class="brand-name">Farm</div>
                    <div class="brand-sub">FAMILY FARM SYSTEM</div>
                </div>
            </div>

            <nav class="menu">
                <div class="menu-label">Utama</div>
                <a href="{{ route('dashboard') }}"
                    class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                <a href="{{ route('persediaan.index') }}"
                    class="menu-item {{ request()->routeIs('persediaan.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Persediaan
                </a>

                <div class="menu-label">Master Data</div>
                <a href="{{ route('akun.index') }}"
                    class="menu-item {{ request()->routeIs('akun.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> Akun
                </a>
                <a href="{{ route('pelanggan.index') }}"
                    class="menu-item {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Pelanggan
                </a>
                <a href="{{ route('telur.index') }}"
                    class="menu-item {{ request()->routeIs('telur.*') ? 'active' : '' }}">
                    <i class="bi bi-egg"></i> Telur
                </a>
                <a href="{{ route('user.index') }}"
                    class="menu-item {{ request()->routeIs('user.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> User
                </a>

                <div class="menu-label">Transaksi</div>
                <a href="{{ route('panen.index') }}"
                    class="menu-item {{ request()->routeIs('panen.*') ? 'active' : '' }}">
                    <i class="bi bi-basket"></i> Panen Telur
                </a>
                <a href="{{ route('penjualan.index') }}"
                    class="menu-item {{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i> Penjualan
                </a>
                <a href="{{ route('pembayaran.index') }}"
                    class="menu-item {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin"></i> Pembayaran Piutang
                </a>

                <div class="menu-label">Laporan</div>
                <a href="{{ route('laporan.jurnal') }}"
                    class="menu-item {{ request()->routeIs('laporan.jurnal') ? 'active' : '' }}">
                    <i class="bi bi-journal-bookmark"></i> Jurnal Umum
                </a>
                <a href="{{ route('laporan.buku-besar') }}"
                    class="menu-item {{ request()->routeIs('laporan.buku-besar') ? 'active' : '' }}">
                    <i class="bi bi-book"></i> Buku Besar
                </a>
                <a href="{{ route('laporan.penjualan') }}"
                    class="menu-item {{ request()->routeIs('laporan.penjualan') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i> Laporan Penjualan
                </a>
                <a href="{{ route('laporan.penjualan-jenis') }}"
                    class="menu-item {{ request()->routeIs('laporan.penjualan-jenis') ? 'active' : '' }}">
                    <i class="bi bi-pie-chart"></i> Penjualan per Jenis
                </a>
                <a href="{{ route('laporan.piutang') }}"
                    class="menu-item {{ request()->routeIs('laporan.piutang') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> Laporan Piutang
                </a>
                <a href="{{ route('laporan.kartu-piutang') }}"
                    class="menu-item {{ request()->routeIs('laporan.kartu-piutang') ? 'active' : '' }}">
                    <i class="bi bi-card-list"></i> Kartu Piutang
                </a>
                <a href="{{ route('laporan.umur-piutang') }}"
                    class="menu-item {{ request()->routeIs('laporan.umur-piutang') ? 'active' : '' }}">
                    <i class="bi bi-hourglass-split"></i> Umur Piutang
                </a>
            </nav>

            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin logout?')">
                @csrf
                <button type="submit" class="logout"><i class="bi bi-box-arrow-left"></i> Logout</button>
            </form>
        </aside>

        <div class="overlay" onclick="toggleSidebar()"></div>

        {{-- ===== AREA UTAMA ===== --}}
        <div class="main">
            <header class="topbar">
                <button class="hamburger" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>

                <div class="topbar-title">
                    <h1>@yield('page_title', 'Dashboard')</h1>
                    <span>@yield('page_subtitle')</span>
                </div>

                <div class="user">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()?->nama ?? 'User', 0, 1)) }}</div>
                    <div class="user-info">
                        <strong>{{ auth()->user()?->nama ?? 'User' }}</strong>
                        <small>Administrator</small>
                    </div>
                </div>
            </header>

            <main class="content">
                @yield('content')
            </main>

            <footer class="footer">&copy; {{ date('Y') }} F3 Family Farm &middot; Sistem Informasi Peternakan Ayam
                Petelur</footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.body.classList.toggle('sidebar-open');
        }
    </script>
    @stack('scripts')
</body>

</html>