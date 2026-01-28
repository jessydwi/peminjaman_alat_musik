<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Music Inventory')</title>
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
        }

        /* --- TOPBAR MODERN --- */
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
        }

        .navbar-brand {
        font-weight: 800;
        font-size: 1.4rem;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        
        /* Perbaikan: Tambahkan properti standar setelah prefix */
        -webkit-background-clip: text; /* Untuk browser berbasis Webkit (Chrome, Safari) */
        background-clip: text;         /* Properti Standar (Untuk kompatibilitas penuh) */
        
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 12px;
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
            transition: var(--transition);
        }

        .nav-link i {
            font-size: 1.25rem;
            margin-right: 12px;
            transition: var(--transition);
        }

        .nav-link:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .nav-link.active {
            background: var(--primary);
            color: #fff;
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
            padding: 2rem;
        }

        /* --- USER PROFILE DROPDOWN --- */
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

        /* --- CARD & ELEMENT STYLING --- */
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.03);
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05);
        }

        /* --- RESPONSIVE MOBILE --- */
        @media (max-width: 992px) {
            .sidebar { left: calc(var(--sidebar-width) * -1); }
            .sidebar.show { left: 0; }
            .main-content { margin-left: 0; }
            .container-fluid-custom { padding: 1.5rem 1rem; }
        }

        /* Animation Loading */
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

    <nav class="topbar px-4">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none rounded-circle" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <a class="navbar-brand" href="{{ url('/admin') }}">
                    <i class="bi bi-vinyl-fill"></i>
                    <span>MELODY<span style="color: var(--dark-navy)">ADMIN</span></span>
                </a>
            </div>

            <div class="dropdown">
                <div class="user-dropdown dropdown-toggle" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-box">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="d-none d-md-block">
                        <div class="fw-bold" style="font-size: 0.85rem; line-height: 1">{{ Auth::user()->name ?? 'Administrator' }}</div>
                        <small class="text-muted" style="font-size: 0.7rem;">{{ Auth::user()->role ?? 'Admin' }}</small>
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2" style="border-radius: 16px; margin-top: 15px;">
                    <li><a class="dropdown-item rounded-3 py-2" href="{{ route('admin.users.edit', Auth::user()->id) }}"><i class="bi bi-person me-2"></i> Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item rounded-3 py-2 text-danger" href="javascript:void(0)" onclick="handleLogout()"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <aside class="sidebar shadow-sm" id="sidebar">
        <div class="sidebar-scroll">
            <div class="sidebar-label">Utama</div>
            <a href="{{ url('/admin') }}" class="nav-link {{ Request::is('admin') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="sidebar-label">Inventori Musik</div>
            <a href="{{ route('admin.alat.index') }}" class="nav-link {{ Request::is('admin/alat*') ? 'active' : '' }}">
                <i class="bi bi-music-note-list"></i> Daftar Alat
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ Request::is('admin/kategori*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Kategori
            </a>

            <div class="sidebar-label">Aktivitas Transaksi</div>
            <a href="{{ route('admin.peminjaman.index') }}" class="nav-link {{ Request::is('admin/peminjaman*') ? 'active' : '' }}">
                <i class="bi bi-cart-plus"></i> Peminjaman
            </a>
            <a href="{{ route('admin.pengembalian.index') }}" class="nav-link {{ Request::is('admin/pengembalian*') ? 'active' : '' }}">
                <i class="bi bi-arrow-return-left"></i> Pengembalian
            </a>

            <div class="sidebar-label">Sistem</div>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Manajemen User
            </a>
            <a href="{{ route('admin.laporan.aktivitas') }}" class="nav-link {{ Request::is('admin/laporan*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Laporan
            </a>
        </div>
    </aside>

    <main class="main-content" id="main-content">
        <div class="container-fluid-custom fade-in">
            @yield('content')
        </div>
    </main>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        function handleLogout() {
            if(confirm('Apakah Anda yakin ingin keluar dari MelodyAdmin?')) {
                document.getElementById('logout-form').submit();
            }
        }
    </script>
</body>
</html>