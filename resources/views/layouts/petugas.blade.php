<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Petugas | Melody Inventory')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --primary-soft: rgba(99, 102, 241, 0.1);
            --dark-navy: #0f172a;
            --sidebar-width: 280px;
            --topbar-height: 70px;
            --bg-light: #f8fafc;
            --glass: rgba(255, 255, 255, 0.7);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--dark-navy);
            letter-spacing: -0.01em;
            margin: 0;
        }

        /* --- TOPBAR GLASSMORPHISM --- */
        .topbar {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            height: var(--topbar-height);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1050;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        /* --- SIDEBAR ELEGAN --- */
        .sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: var(--topbar-height);
            border-right: 1px solid #eef2f6;
            transition: var(--transition);
            z-index: 1040;
        }

        .sidebar-scroll {
            height: 100%;
            overflow-y: auto;
            padding: 1.5rem 1rem;
        }

        .sidebar-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 0.1em;
            margin: 1.5rem 0 0.75rem 0.8rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #64748b;
            font-weight: 500;
            border-radius: 12px;
            margin-bottom: 5px;
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-link i {
            font-size: 1.25rem;
            margin-right: 12px;
        }

        .nav-link:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .nav-link.active {
            background: var(--primary);
            color: #fff !important;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }

        .nav-link.active i { color: #fff; }

        /* --- CONTENT AREA --- */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            min-height: 100vh;
            transition: var(--transition);
        }

        .container-fluid-custom {
            padding: 2.5rem;
        }

        /* --- USER DROPDOWN (SAMA DENGAN ADMIN) --- */
        .user-dropdown {
            background: #fff;
            border: 1px solid #eef2f6;
            padding: 5px 15px 5px 5px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .user-dropdown:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .avatar-box {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }

        @media (max-width: 992px) {
            .sidebar { left: calc(var(--sidebar-width) * -1); }
            .sidebar.show { left: 0; }
            .main-content { margin-left: 0; }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <nav class="topbar">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none rounded-circle" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <a class="navbar-brand" href="{{ route('petugas.dashboard') }}">
                    <i class="bi bi-tools"></i>
                    <span>MELODY<span style="color: var(--dark-navy)">STAFF</span></span>
                </a>
            </div>

            <div class="dropdown">
                <div class="user-dropdown dropdown-toggle" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-box">
                        {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
                    </div>
                    <div class="d-none d-md-block text-start">
                        <div class="fw-bold" style="font-size: 0.85rem; line-height: 1">{{ Auth::user()->name }}</div>
                        <small class="text-muted" style="font-size: 0.7rem;">Petugas Sistem</small>
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2" style="border-radius: 16px; margin-top: 15px;">
                    <li class="px-3 py-2 text-center">
                        <div class="avatar-box mx-auto mb-2" style="width: 50px; height: 50px; font-size: 1.2rem;">
                            {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
                        </div>
                        <h6 class="fw-bold mb-0">{{ Auth::user()->name }}</h6>
                        <small class="text-muted">{{ Auth::user()->email }}</small>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item rounded-3 py-2 text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <aside class="sidebar shadow-sm" id="sidebar">
        <div class="sidebar-scroll">
            <div class="sidebar-label">Monitoring</div>
            <a href="{{ route('petugas.dashboard') }}" class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="sidebar-label">Data Asset</div>
            <a href="{{ route('petugas.alat.index') }}" class="nav-link {{ request()->routeIs('petugas.alat.*') ? 'active' : '' }}">
                <i class="bi bi-wrench"></i> Data Alat
            </a>
            <a href="{{ route('petugas.keranjang.index') }}" class="nav-link {{ request()->routeIs('petugas.keranjang.*') ? 'active' : '' }}">
                <i class="bi bi-cart"></i> Keranjang
            </a>

            <div class="sidebar-label">Transaksi</div>
            <a href="{{ route('petugas.peminjaman.index') }}" class="nav-link {{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-up-circle"></i> Peminjaman
            </a>
            <a href="{{ route('petugas.pengembalian.index') }}" class="nav-link {{ request()->routeIs('petugas.pengembalian.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-down-circle"></i> Pengembalian
            </a>

            <div class="sidebar-label">Laporan</div>
            <a href="{{ route('petugas.laporan.index') }}" class="nav-link {{ request()->routeIs('petugas.laporan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Rekap Laporan
            </a>

            <div style="margin-top: 50px; padding: 0 10px;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-4 py-2 small fw-bold">
                        <i class="bi bi-power me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="main-content">
        <div class="container-fluid-custom fade-in">
            <div class="mb-4">
                <h2 class="fw-bold" style="letter-spacing: -0.03em;">@yield('page-title', 'Dashboard Petugas')</h2>
                <p class="text-muted">Selamat bekerja, akses cepat kontrol peminjaman ada di sini.</p>
            </div>
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
    </script>
</body>
</html>