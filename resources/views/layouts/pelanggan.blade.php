<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Prime Studio')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal-primary: #0d9488;
            --teal-dark: #0f766e;
            --teal-soft: #f0fdfa;
            --blue-accent: #0284c7;
            --slate-dark: #0f172a;
            --slate-body: #334155;
            --slate-muted: #64748b;
            --grey-border: #e2e8f0;
            --grey-bg: #f8fafc;
        }

        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background: #f4f7f9;
            color: var(--slate-dark);
            min-height: 100vh;
            margin: 0;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR PUTIH DENGAN AKSEN TEAL */
        .sidebar {
            width: 270px;
            background: #ffffff;
            border-right: 1px solid var(--grey-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            transition: transform .25s ease;
            padding: 22px 16px;
            box-shadow: 2px 0 12px rgba(15, 23, 42, 0.03);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            padding: 4px 8px 18px;
            border-bottom: 1px solid var(--grey-border);
            margin-bottom: 18px;
        }

        .sidebar-brand img {
            height: 46px;
            width: auto;
            max-width: 74px;
            object-fit: contain;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-name {
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--slate-dark);
            letter-spacing: -.3px;
        }

        .brand-sub {
            font-size: .72rem;
            font-weight: 600;
            color: var(--teal-primary);
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-nav li {
            margin-bottom: 6px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 12px;
            color: var(--slate-body);
            text-decoration: none;
            font-weight: 600;
            font-size: .92rem;
            transition: all .18s ease;
        }

        .sidebar-nav a i {
            font-size: 1.1rem;
            color: var(--slate-muted);
            transition: color .18s ease;
        }

        .sidebar-nav a:hover {
            background: var(--teal-soft);
            color: var(--teal-dark);
        }

        .sidebar-nav a:hover i {
            color: var(--teal-primary);
        }

        .sidebar-nav a.active {
            background: linear-gradient(135deg, var(--teal-primary), var(--blue-accent));
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(13, 148, 136, 0.25);
        }

        .sidebar-nav a.active i {
            color: #ffffff;
        }

        .sidebar-footer {
            border-top: 1px solid var(--grey-border);
            padding-top: 14px;
            margin-top: 12px;
        }

        .user-box {
            background: var(--teal-soft);
            border: 1px solid #99f6e4;
            border-radius: 14px;
            padding: 12px;
            margin-bottom: 10px;
        }

        /* AREA KONTEN KANAN */
        .main-content {
            margin-left: 270px;
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar-mobile {
            display: none;
            background: #ffffff;
            border-bottom: 1px solid var(--grey-border);
            padding: 12px 16px;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .content-inner {
            padding: 30px 34px;
            flex: 1;
        }

        /* KOMPONEN KARTU & TOMBOL SERAGAM */
        .panel-card {
            background: #ffffff;
            border: 1px solid var(--grey-border);
            border-radius: 20px;
            padding: 26px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }

        .eyebrow {
            font-size: .74rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--teal-primary);
            margin-bottom: 6px;
        }

        .hero-title {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.18;
            color: var(--slate-dark);
        }

        .hero-desc {
            color: var(--slate-muted);
            font-size: .94rem;
            line-height: 1.6;
        }

        .photo-card {
            background: var(--grey-bg);
            border: 1px solid var(--grey-border);
            border-radius: 18px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .photo-wrap {
            padding: 12px 12px 0 12px;
        }

        /* FOTO HERO: penuh tanpa bar abu-abu, rasio asli terjaga */
        .studio-photo {
            width: 100%;
            height: auto;
            object-fit: contain;
            border-radius: 12px;
            display: block;
            background: transparent;
        }

        .photo-caption {
            padding: 16px 20px 20px;
        }

        .btn-dark-pill {
            background: linear-gradient(135deg, var(--teal-primary), var(--blue-accent));
            color: #ffffff;
            border-radius: 11px;
            padding: 11px 20px;
            font-weight: 700;
            font-size: .9rem;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: .2s;
        }

        .btn-dark-pill:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(13, 148, 136, 0.28);
        }

        .btn-outline-pill {
            background: #ffffff;
            color: var(--teal-dark);
            border: 1.5px solid #99f6e4;
            border-radius: 11px;
            padding: 10px 18px;
            font-weight: 600;
            font-size: .9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: .2s;
        }

        .btn-outline-pill:hover {
            background: var(--teal-soft);
            border-color: var(--teal-primary);
            color: var(--teal-dark);
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .4);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .topbar-mobile {
                display: flex;
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .content-inner {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>

<div class="app-wrapper">
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    {{-- SIDEBAR KIRI --}}
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('pelanggan.dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('images/logo-prime.png') }}" alt="Logo Prime Studio"
                 onerror="this.onerror=null;this.src='{{ asset('images/logo-prime.jpeg') }}';">
            <div class="brand-text">
                <span class="brand-name">Prime Studio</span>
                <span class="brand-sub">Photography</span>
            </div>
        </a>

        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('pelanggan.dashboard') }}" class="{{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i> Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.profil') }}" class="{{ request()->routeIs('pelanggan.profil') ? 'active' : '' }}">
                    <i class="bi bi-shop"></i> Profil Studio
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.layanan') }}" class="{{ request()->routeIs('pelanggan.layanan') || request()->routeIs('pelanggan.galeri') ? 'active' : '' }}">
                    <i class="bi bi-grid-3x3-gap"></i> Layanan & Paket
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.booking.create') }}" class="{{ request()->routeIs('pelanggan.booking.create') ? 'active' : '' }}">
                    <i class="bi bi-calendar-plus"></i> Booking Jadwal
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.booking.index') }}" class="{{ request()->routeIs('pelanggan.booking.index') || request()->routeIs('pelanggan.booking.receipt') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> Riwayat Booking
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.penyimpanan') }}" class="{{ request()->routeIs('pelanggan.penyimpanan') || request()->routeIs('pelanggan.booking.photos') ? 'active' : '' }}">
                    <i class="bi bi-folder2-open"></i> Penyimpanan Foto
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            @php
                $unreadCount = Auth::user()->unreadNotifications->count();
            @endphp

            <div class="user-box">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-truncate me-2">
                        <div class="fw-bold small text-truncate">{{ Auth::user()->name }}</div>
                        <span class="badge bg-success mt-1">Pelanggan</span>
                    </div>
                    <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-light border position-relative" title="Notifikasi">
                        <i class="bi bi-bell" style="color: var(--teal-primary);"></i>
                        @if($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger w-100 rounded-3 fw-semibold">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- AREA KONTEN KANAN --}}
    <div class="main-content">
        <div class="topbar-mobile">
            <button class="btn btn-outline-secondary btn-sm" onclick="toggleSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            <a href="{{ route('pelanggan.dashboard') }}" class="fw-bold text-dark text-decoration-none d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-prime.png') }}" alt="Logo" style="height: 28px; width: auto;"
                     onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpg') }}';">
                <span>Prime Studio</span>
            </a>
            <span class="badge bg-success">Pelanggan</span>
        </div>

        <div class="content-inner">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarBackdrop').classList.toggle('show');
    }
</script>
</body>
</html>