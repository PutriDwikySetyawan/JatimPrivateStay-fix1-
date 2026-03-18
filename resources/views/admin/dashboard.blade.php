<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - JatimPrivateStay</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap');

        :root {
            --bg: #f4faf6;
            --bg-soft: #eff8f2;
            --card: #ffffff;
            --ink: #1a2d24;
            --ink-soft: #3f5b4f;
            --muted: #7a988a;
            --accent: #8ed7a8;
            --accent-deep: #3c9b6f;
            --accent-soft: #d7f3e0;
            --line: #dfeee5;
            --shadow: 0 18px 45px rgba(34, 79, 58, 0.10);
        }

        * {
            box-sizing: border-box;
        }

        .admin-content {
            background: radial-gradient(1000px 500px at 10% -10%, #dff3e6 0%, transparent 60%),
                        radial-gradient(900px 520px at 110% 10%, #e8f7ef 0%, transparent 60%),
                        var(--bg);
            min-height: 100vh;
        }

        .page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 28px 80px;
        }

        .header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 28px;
        }

        .title-group h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin: 0 0 8px;
            letter-spacing: 0.4px;
        }

        .title-group p {
            margin: 0;
            color: var(--ink-soft);
            max-width: 640px;
            line-height: 1.6;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: var(--accent-soft);
            color: var(--accent-deep);
            font-size: 20px;
        }

        .stat-label {
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-size: 12px;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
            color: var(--ink);
        }

        .panel-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 18px;
        }

        .panel-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            box-shadow: var(--shadow);
            min-height: 220px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-head h3 {
            margin: 0;
            font-size: 18px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--bg-soft);
            color: var(--accent-deep);
            font-weight: 600;
            font-size: 12px;
        }

        .empty-state {
            flex: 1;
            display: grid;
            place-items: center;
            color: var(--muted);
            border: 1px dashed var(--line);
            border-radius: 14px;
            background: #fbfefc;
        }

        @media (max-width: 900px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body class="admin-page">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-brand-wrap">
                <div class="admin-brand-icon"><i class="bi bi-building"></i></div>
                <div>
                    <div class="admin-brand-title">JatimPrivateStay</div>
                    <div class="admin-brand-sub">Admin Panel</div>
                </div>
            </div>
            <div class="admin-profile">
                <div class="admin-profile-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'User', 0, 1)) }}</div>
                <div>
                    <p class="admin-profile-name">{{ Auth::user()->name ?? 'Admin' }}</p>
                    <span class="admin-profile-role">{{ Auth::user()->role ?? 'admin' }}</span>
                </div>
            </div>

            <nav class="admin-menu">
                <a href="{{ route('admin.dashboard') }}" class="admin-menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-house-door"></i>Dashboard</a>
                <a href="{{ route('admin.property') }}" class="admin-menu-item {{ request()->routeIs('admin.property') ? 'active' : '' }}"><i class="bi bi-buildings"></i>Properti</a>
                <a href="{{ route('admin.user') }}" class="admin-menu-item {{ request()->routeIs('admin.user') ? 'active' : '' }}"><i class="bi bi-people"></i>Users</a>
                <a href="{{ route('admin.booking') }}" class="admin-menu-item {{ request()->routeIs('admin.booking') ? 'active' : '' }}"><i class="bi bi-journal-text"></i>Bookings</a>
                <a href="{{ route('admin.report') }}" class="admin-menu-item {{ request()->routeIs('admin.report') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i>Laporan</a>
                <a href="{{ route('admin.settings') }}" class="admin-menu-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="bi bi-gear"></i>Pengaturan</a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="admin-logout-wrap">
                @csrf
                <button type="submit" class="admin-logout-btn"><i class="bi bi-box-arrow-left"></i>Logout</button>
            </form>
        </aside>

        <main class="admin-content">
            <div class="page">
                <div class="header">
                    <div class="title-group">
                        <h1>Dashboard Admin</h1>
                        <p>Ringkasan performa terbaru untuk memantau pertumbuhan platform dan aktivitas pengguna.</p>
                    </div>
                </div>

                <section class="stats">
                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon"><i class="bi bi-building"></i></div>
                        </div>
                        <div class="stat-label">Total Properti</div>
                        <div class="stat-value">{{ $stats['properties'] ?? 0 }}</div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon"><i class="bi bi-people"></i></div>
                        </div>
                        <div class="stat-label">Total Users</div>
                        <div class="stat-value">{{ $stats['users'] ?? 0 }}</div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon"><i class="bi bi-journal-check"></i></div>
                        </div>
                        <div class="stat-label">Total Booking</div>
                        <div class="stat-value">{{ $stats['bookings'] ?? 0 }}</div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        </div>
                        <div class="stat-label">Total Revenue</div>
                        <div class="stat-value">{{ $stats['revenue'] ?? 0 }}</div>
                    </article>
                </section>

                <section class="panel-grid">
                    <article class="panel-card">
                        <div class="panel-head">
                            <h3>Properti Menunggu Approval</h3>
                            <span class="pill">0 pending</span>
                        </div>
                        <div class="empty-state">Belum ada data.</div>
                    </article>

                    <article class="panel-card">
                        <div class="panel-head">
                            <h3>Booking Terbaru</h3>
                            <span class="pill">0 transaksi</span>
                        </div>
                        <div class="empty-state">Belum ada data.</div>
                    </article>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
