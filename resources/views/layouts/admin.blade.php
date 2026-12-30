<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - Prime Studio')</title>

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
        body { background: #f4f7f9; color: var(--slate-dark); min-height: 100vh; margin: 0; }
        .app-wrapper { display: flex; min-height: 100vh; }

        .sidebar {
            width: 270px; background: #fff; border-right: 1px solid var(--grey-border);
            display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0;
            z-index: 1040; transition: transform .25s ease; padding: 22px 16px;
            box-shadow: 2px 0 12px rgba(15,23,42,.03);
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 12px; text-decoration: none;
            padding: 4px 8px 18px; border-bottom: 1px solid var(--grey-border); margin-bottom: 14px;
        }
        .sidebar-brand img { height: 46px; width: auto; max-width: 74px; object-fit: contain; }
        .brand-text { display: flex; flex-direction: column; line-height: 1.1; }
        .brand-name { font-weight: 800; font-size: 1.15rem; color: var(--slate-dark); letter-spacing: -.3px; }
        .brand-sub { font-size: .72rem; font-weight: 700; color: var(--blue-accent); text-transform: uppercase; letter-spacing: .8px; }

        .sidebar-nav { list-style: none; padding: 0; margin: 0; flex: 1; overflow-y: auto; }
        .sidebar-nav li { margin-bottom: 4px; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 11px; padding: 10px 13px; border-radius: 11px;
            color: var(--slate-body); text-decoration: none; font-weight: 600; font-size: .89rem; transition: all .18s ease;
        }
        .sidebar-nav a i { font-size: 1.05rem; color: var(--slate-muted); }
        .sidebar-nav a:hover { background: var(--teal-soft); color: var(--teal-dark); }
        .sidebar-nav a:hover i { color: var(--teal-primary); }
        .sidebar-nav a.active {
            background: linear-gradient(135deg, var(--teal-primary), var(--blue-accent));
            color: #fff; box-shadow: 0 6px 16px rgba(13,148,136,.25);
        }
        .sidebar-nav a.active i { color: #fff; }

        .sidebar-footer { border-top: 1px solid var(--grey-border); padding-top: 14px; margin-top: 10px; }
        .user-box { background: var(--teal-soft); border: 1px solid #99f6e4; border-radius: 14px; padding: 12px; margin-bottom: 10px; }

        .main-content { margin-left: 270px; flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar-desktop {
            background: #fff; border-bottom: 1px solid var(--grey-border);
            padding: 14px 32px; display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 1030;
        }
        .topbar-mobile {
            display: none; background: #fff; border-bottom: 1px solid var(--grey-border);
            padding: 12px 16px; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030;
        }
        .content-inner { padding: 28px 32px; flex: 1; }

        .panel-card {
            background: #fff; border: 1px solid var(--grey-border);
            border-radius: 20px; padding: 24px; box-shadow: 0 8px 24px rgba(15,23,42,.04);
        }
        .eyebrow {
            font-size: .72rem; font-weight: 700; letter-spacing: 1.2px;
            text-transform: uppercase; color: var(--teal-primary); margin-bottom: 5px;
        }
        .btn-dark-pill {
            background: linear-gradient(135deg, var(--teal-primary), var(--blue-accent));
            color: #fff; border-radius: 11px; padding: 10px 18px; font-weight: 700; font-size: .88rem;
            border: none; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; transition: .2s;
        }
        .btn-dark-pill:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 8px 18px rgba(13,148,136,.28); }
        .btn-outline-pill {
            background: #fff; color: var(--teal-dark); border: 1.5px solid #99f6e4;
            border-radius: 11px; padding: 9px 16px; font-weight: 600; font-size: .88rem;
            text-decoration: none; display: inline-flex; align-items: center; gap: 7px; transition: .2s;
        }
        .btn-outline-pill:hover { background: var(--teal-soft); border-color: var(--teal-primary); color: var(--teal-dark); }
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(15,23,42,.4); z-index: 1035; }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .topbar-desktop { display: none; }
            .topbar-mobile { display: flex; }
            .sidebar-backdrop.show { display: block; }
            .content-inner { padding: 18px 15px; }
        }
    </style>
    @stack('styles')
</head>
<body>

@php
    $pendingBookingsCount = \App\Models\Booking::where('status', 'menunggu')->count();
    $pendingPaymentsCount = \App\Models\Payment::where('status_pembayaran', 'menunggu')->count();
    $unreadNotifCount = Auth::user()->unreadNotifications->count();
    $adminNotifCount = $pendingBookingsCount + $pendingPaymentsCount + $unreadNotifCount;
@endphp

<div class="app-wrapper">
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('images/logo2.jpeg') }}" alt="Logo Prime Studio"
                 onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
            <div class="brand-text">
                <span class="brand-name">Prime Studio</span>
                <span class="brand-sub">Admin Panel</span>
            </div>
        </a>

        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.bookings.index') }}" class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check"></i> Kelola Booking
                    @if($pendingBookingsCount > 0)
                        <span class="badge bg-warning text-dark ms-auto">{{ $pendingBookingsCount }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Kelola Layanan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Kelola Paket Foto
                </a>
            </li>
            <li>
                <a href="{{ route('admin.photos.index') }}" class="{{ request()->routeIs('admin.photos.*') ? 'active' : '' }}">
                    <i class="bi bi-images"></i> Penyimpanan Foto
                </a>
            </li>
            <li>
                <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.index') ? 'active' : '' }}">
                    <i class="bi bi-credit-card-2-front"></i> Transaksi Pembayaran
                    @if($pendingPaymentsCount > 0)
                        <span class="badge bg-danger ms-auto">{{ $pendingPaymentsCount }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.transactions.history') }}" class="{{ request()->routeIs('admin.transactions.history') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat Transaksi
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Laporan Keuangan
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="user-box">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-truncate me-2">
                        <div class="fw-bold small text-truncate">{{ Auth::user()->name }}</div>
                        <span class="badge bg-primary mt-1">Administrator</span>
                    </div>
                    <a href="{{ route('admin.notifications.index') }}" class="btn btn-sm btn-light border position-relative" title="Notifikasi Admin">
                        <i class="bi bi-bell" style="color:var(--blue-accent);"></i>
                        @if($unreadNotifCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadNotifCount }}</span>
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

    <div class="main-content">
        <div class="topbar-desktop">
            <div>
                <div class="eyebrow mb-0">Panel Administrator</div>
                <div class="fw-bold fs-6">@yield('title', 'Dashboard Admin')</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.notifications.index') }}" class="btn btn-sm btn-light border position-relative">
                    <i class="bi bi-bell me-1"></i> Notifikasi
                    @if($unreadNotifCount > 0)
                        <span class="badge bg-danger ms-1">{{ $unreadNotifCount }}</span>
                    @endif
                </a>
                <span class="badge bg-dark px-3 py-2">{{ Auth::user()->name }} (Admin)</span>
            </div>
        </div>

        <div class="topbar-mobile">
            <button class="btn btn-outline-secondary btn-sm" onclick="toggleSidebar()"><i class="bi bi-list fs-5"></i></button>
            <a href="{{ route('admin.dashboard') }}" class="fw-bold text-dark text-decoration-none d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo2.jpeg') }}" alt="Logo" style="height: 26px;"
                     onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
                <span>Prime Admin</span>
            </a>
            <span class="badge bg-primary">Admin</span>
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
@stack('scripts')
</body>
</html>