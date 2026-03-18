<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - JatimPrivateStay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="admin-page">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-brand-wrap">
                <div class="admin-brand-icon"><i class="bi bi-file-earmark-text"></i></div>
                <div>
                    <div class="admin-brand-title">JatimPrivateStay</div>
                    <div class="admin-brand-sub">Owner Panel</div>
                </div>
            </div>
            <div class="admin-profile">
                <div class="admin-profile-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'User', 0, 1)) }}</div>
                <div>
                    <p class="admin-profile-name">{{ Auth::user()->name ?? 'Owner' }}</p>
                    <span class="admin-profile-role">{{ Auth::user()->role ?? 'owner' }}</span>
                </div>
            </div>

            <nav class="admin-menu">
                <a href="{{ route('owner.dashboard') }}" class="admin-menu-item active"><i class="bi bi-house-door"></i>Dashboard</a>
                <a href="javascript:void(0)" class="admin-menu-item"><i class="bi bi-buildings"></i>Properti Saya</a>
                <a href="javascript:void(0)" class="admin-menu-item"><i class="bi bi-journal-text"></i>Booking Masuk</a>
                <a href="javascript:void(0)" class="admin-menu-item"><i class="bi bi-bar-chart-line"></i>Statistik</a>
                <a href="javascript:void(0)" class="admin-menu-item"><i class="bi bi-gear"></i>Pengaturan</a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="admin-logout-wrap">
                @csrf
                <button type="submit" class="admin-logout-btn"><i class="bi bi-box-arrow-left"></i>Logout</button>
            </form>
        </aside>

        <main class="admin-content">
            <div class="owner-topbar">
                <div>
                    <h1>Dashboard Owner</h1>
                    <p>Kelola properti dan monitor performa bisnis Anda.</p>
                </div>
                <button type="button" class="owner-add-btn" disabled>
                    <i class="bi bi-plus-lg"></i> Tambah Properti
                </button>
            </div>

            <section class="admin-stats-grid owner-stats-grid">
                <article class="admin-stat-card">
                    <div class="admin-stat-top">
                        <div class="admin-stat-icon green"><i class="bi bi-buildings"></i></div>
                        <span class="admin-stat-growth">+0 baru</span>
                    </div>
                    <h2>Total Properti</h2>
                    <p>-</p>
                </article>

                <article class="admin-stat-card">
                    <div class="admin-stat-top">
                        <div class="admin-stat-icon blue"><i class="bi bi-journal-check"></i></div>
                        <span class="admin-stat-growth">0 pending</span>
                    </div>
                    <h2>Booking Aktif</h2>
                    <p>-</p>
                </article>

                <article class="admin-stat-card">
                    <div class="admin-stat-top">
                        <div class="admin-stat-icon purple"><i class="bi bi-graph-up-arrow"></i></div>
                        <span class="admin-stat-growth">+0%</span>
                    </div>
                    <h2>Total Pendapatan</h2>
                    <p>-</p>
                </article>

                <article class="admin-stat-card">
                    <div class="admin-stat-top">
                        <div class="admin-stat-icon orange"><i class="bi bi-currency-dollar"></i></div>
                        <span class="admin-stat-growth">+0%</span>
                    </div>
                    <h2>Bulan Ini</h2>
                    <p>-</p>
                </article>
            </section>

            <h2 class="owner-section-title">Properti Saya</h2>

            <section class="owner-property-grid">
                @include('components.property_card', [
                    'title' => 'Nama Properti',
                    'location' => 'Kota, Provinsi',
                    'status' => 'Aktif',
                    'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80',
                ])

                @include('components.property_card', [
                    'title' => 'Nama Properti',
                    'location' => 'Kota, Provinsi',
                    'status' => 'Aktif',
                    'image' => 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?auto=format&fit=crop&w=1600&q=80',
                ])

                @include('components.property_card', [
                    'title' => 'Nama Properti',
                    'location' => 'Kota, Provinsi',
                    'status' => 'Pending',
                    'image' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1600&q=80',
                ])
            </section>
        </main>
    </div>
</body>
</html>
