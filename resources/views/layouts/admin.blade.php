<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - JatimPrivateStay')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="admin-page">
    @php
        $adminUser = Auth::user();
        $sidebarPhoto = $adminUser?->profile_photo ?? null;
        $sidebarPhotoUrl = $sidebarPhoto ? storage_asset($sidebarPhoto) : '';
    @endphp
    <div class="admin-layout">
        <aside class="admin-sidebar offcanvas-lg offcanvas-start border-0" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
            <div class="offcanvas-header admin-sidebar-mobile-head d-lg-none">
                <div class="d-flex align-items-center gap-2">
                    <img class="admin-brand-logo" src="{{ asset('images/logo-jatimprivatestay.png') }}" alt="JatimPrivateStay logo">
                    <div>
                        <div class="admin-brand-title" id="adminSidebarLabel">JatimPrivateStay</div>
                        <div class="admin-brand-sub">Admin Panel</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body admin-sidebar-body">
                <div class="admin-brand-wrap d-none d-lg-flex">
                    <img class="admin-brand-logo" src="{{ asset('images/logo-jatimprivatestay.png') }}" alt="JatimPrivateStay logo">
                    <div>
                        <div class="admin-brand-title">JatimPrivateStay</div>
                        <div class="admin-brand-sub">Admin Panel</div>
                    </div>
                </div>

                <div class="admin-profile">
                    <div class="admin-profile-avatar {{ $sidebarPhoto ? 'has-image' : '' }}" id="sidebarAvatar">
                        <span>{{ strtoupper(substr($adminUser->name ?? 'User', 0, 1)) }}</span>
                        <img src="{{ $sidebarPhotoUrl }}" alt="Foto profil" class="{{ $sidebarPhoto ? 'is-visible' : '' }}" id="sidebarAvatarImg">
                    </div>
                    <div>
                        <p class="admin-profile-name">{{ $adminUser->name ?? 'Admin' }}</p>
                        <span class="admin-profile-role">{{ $adminUser->role ?? 'admin' }}</span>
                    </div>
                </div>

                <nav class="admin-menu">
                    <a href="{{ route('admin.dashboard') }}" class="admin-menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-house-door"></i>Dashboard</a>
                    <a href="{{ route('admin.property') }}" class="admin-menu-item {{ request()->routeIs('admin.property*') ? 'active' : '' }}"><i class="bi bi-buildings"></i>Properti</a>
                    <a href="{{ route('admin.user') }}" class="admin-menu-item {{ request()->routeIs('admin.user*') ? 'active' : '' }}"><i class="bi bi-person"></i>Users</a>
                    <a href="{{ route('admin.owner') }}" class="admin-menu-item {{ request()->routeIs('admin.owner*') ? 'active' : '' }}"><i class="bi bi-people"></i>Owner</a>
                    <a href="{{ route('admin.booking') }}" class="admin-menu-item {{ request()->routeIs('admin.booking*') ? 'active' : '' }}"><i class="bi bi-journal-text"></i>Bookings</a>
                    <a href="{{ route('admin.report') }}" class="admin-menu-item {{ request()->routeIs('admin.report*') ? 'active' : '' }}"><i class="bi bi-credit-card-2-front"></i>Pembayaran & Laporan</a>
                    <a href="{{ route('admin.settings') }}" class="admin-menu-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}"><i class="bi bi-gear"></i>Pengaturan</a>
                </nav>

                <form method="POST" action="{{ route('logout') }}" class="admin-logout-wrap sidebar-logout-inline">
                    @csrf
                    <button type="submit" class="admin-logout-btn"><i class="bi bi-box-arrow-left"></i>Logout</button>
                </form>
            </div>
        </aside>

        <main class="admin-content @yield('main_class')">
            <button
                class="btn admin-mobile-menu-btn d-lg-none"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#adminSidebar"
                aria-controls="adminSidebar"
                aria-label="Buka sidebar admin"
            >
                <i class="bi bi-list"></i>
            </button>
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const sidebar = document.getElementById('adminSidebar');

            if (!sidebar || !window.bootstrap) {
                return;
            }

            sidebar.querySelectorAll('.admin-menu-item').forEach((item) => {
                item.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        bootstrap.Offcanvas.getOrCreateInstance(sidebar).hide();
                    }
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
