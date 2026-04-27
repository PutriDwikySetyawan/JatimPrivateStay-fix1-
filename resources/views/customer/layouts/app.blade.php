<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Customer - JatimPrivateStay')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="admin-page">
    <div class="admin-layout customer-layout">
        <aside class="admin-sidebar">
            <div class="admin-brand-wrap">
                <img class="admin-brand-logo" src="{{ asset('images/logo-jatimprivatestay.png') }}" alt="JatimPrivateStay logo">
                <div>
                    <div class="admin-brand-title">JatimPrivateStay</div>
                    <div class="admin-brand-sub">Customer Panel</div>
                </div>
            </div>

            <nav class="admin-menu">
                <a href="{{ route('customer.dashboard') }}" class="admin-menu-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}"><i class="bi bi-house-door"></i>Dashboard</a>
                <a href="{{ route('customer.search') }}" class="admin-menu-item {{ request()->routeIs('customer.search') ? 'active' : '' }}"><i class="bi bi-buildings"></i>Cari Properti</a>
                <a href="{{ route('customer.booking.history') }}" class="admin-menu-item {{ request()->routeIs('customer.booking.history') ? 'active' : '' }}"><i class="bi bi-journal-text"></i>Booking Saya</a>
                <a href="{{ route('customer.settings') }}" class="admin-menu-item {{ request()->routeIs('customer.settings') ? 'active' : '' }}"><i class="bi bi-gear"></i>Pengaturan</a>
            </nav>

            <div class="admin-profile">
                @php
                    $sidebarPhoto = Auth::user()->profile_photo;
                    $sidebarPhotoUrl = $sidebarPhoto ? storage_asset($sidebarPhoto) : '';
                @endphp
                <div class="admin-profile-avatar {{ $sidebarPhoto ? 'has-image' : '' }}" id="sidebarAvatar">
                    <span>{{ strtoupper(substr(Auth::user()->name ?? 'User', 0, 1)) }}</span>
                    <img src="{{ $sidebarPhotoUrl }}" alt="Foto profil" class="{{ $sidebarPhoto ? 'is-visible' : '' }}" id="sidebarAvatarImg">
                </div>
                <div>
                    <p class="admin-profile-name">{{ Auth::user()->name ?? 'Customer' }}</p>
                    <span class="admin-profile-role">{{ Auth::user()->role ?? 'customer' }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="admin-logout-wrap sidebar-logout-inline">
                @csrf
                <button type="submit" class="admin-logout-btn"><i class="bi bi-box-arrow-left"></i>Logout</button>
            </form>
        </aside>

        <main class="admin-content customer-content">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
