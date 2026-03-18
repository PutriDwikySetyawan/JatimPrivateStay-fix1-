<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Properti | Jatim Private Stay</title>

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

        .crumbs {
            font-size: 14px;
            color: var(--muted);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 999px;
            box-shadow: var(--shadow);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: var(--shadow);
        }

        .stat-card span {
            display: block;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card strong {
            font-size: 26px;
            color: var(--ink);
            font-weight: 700;
        }

        .filter-panel {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 24px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            align-items: end;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field label {
            font-size: 13px;
            color: var(--ink-soft);
            font-weight: 600;
        }

        .field input,
        .field select {
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: var(--bg-soft);
            font-size: 14px;
            color: var(--ink);
            outline: none;
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--accent-deep);
            box-shadow: 0 0 0 3px rgba(60, 155, 111, 0.18);
        }

        .btn-primary {
            padding: 12px 18px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-deep) 100%);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(60, 155, 111, 0.25);
        }

        .btn-primary:hover {
            opacity: 0.95;
        }

        .table-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            text-align: left;
            font-size: 13px;
            color: var(--ink-soft);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 16px 18px;
            background: var(--bg-soft);
            border-bottom: 1px solid var(--line);
        }

        tbody td {
            padding: 18px;
            border-bottom: 1px solid var(--line);
            font-size: 14px;
            color: var(--ink);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .property {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .thumb {
            width: 56px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #d6f2e1 0%, #bde7ce 100%);
            border: 1px solid var(--line);
            display: grid;
            place-items: center;
            font-weight: 700;
            color: var(--accent-deep);
            font-size: 12px;
        }

        .owner {
            color: var(--muted);
            font-size: 12px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: var(--accent-soft);
            color: var(--accent-deep);
        }

        .badge.pending {
            background: #fff2d9;
            color: #a46a1f;
        }

        .badge.nonaktif {
            background: #f3e4e4;
            color: #944444;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: #fff;
            font-size: 12px;
            font-weight: 600;
            color: var(--ink);
            cursor: pointer;
        }

        .btn.success {
            background: #e7f7ef;
            color: var(--accent-deep);
            border-color: #c8eedb;
        }

        .btn.danger {
            background: #f8e9e9;
            color: #b15252;
            border-color: #f1cfcf;
        }

        .btn.warn {
            background: #fff5de;
            color: #a46a1f;
            border-color: #f3e2ba;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 18px;
            color: var(--muted);
            font-size: 13px;
        }

        .pagination {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .page-btn {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--ink);
            font-size: 12px;
            font-weight: 600;
        }

        .page-btn.active {
            background: var(--accent);
            color: #fff;
            border-color: transparent;
        }

        @media (max-width: 900px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .table-card {
                overflow-x: auto;
            }

            table {
                min-width: 900px;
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
                        <h1>Kelola Properti</h1>
                        <p>Kelola semua properti yang didaftarkan oleh owner. Admin dapat meninjau, mengaktifkan, atau menonaktifkan properti sebelum tampil di website.</p>
                    </div>
                </div>

                <section class="stats">
                    <div class="stat-card">
                        <span>Total Properti</span>
                        <strong>—</strong>
                    </div>
                    <div class="stat-card">
                        <span>Villa</span>
                        <strong>—</strong>
                    </div>
                    <div class="stat-card">
                        <span>Homestay</span>
                        <strong>—</strong>
                    </div>
                    <div class="stat-card">
                        <span>Properti Aktif</span>
                        <strong>—</strong>
                    </div>
                    <div class="stat-card">
                        <span>Properti Pending</span>
                        <strong>—</strong>
                    </div>
                    <div class="stat-card">
                        <span>Properti Nonaktif</span>
                        <strong>—</strong>
                    </div>
                </section>

                <section class="filter-panel">
                    <div class="filter-grid">
                        <div class="field">
                            <label for="search">Cari Properti</label>
                            <input id="search" type="text" placeholder="Masukkan nama properti...">
                        </div>
                        <div class="field">
                            <label for="city">Filter Kota</label>
                            <select id="city">
                                <option>Semua Kota</option>
                                <option>Batu</option>
                                <option>Malang</option>
                                <option>Bromo (Probolinggo/Pasuruan)</option>
                                <option>Trawas</option>
                                <option>Tretes (Prigen)</option>
                                <option>Banyuwangi</option>
                                <option>Lumajang</option>
                                <option>Pacitan</option>
                                <option>Situbondo</option>
                                <option>Bondowoso (Ijen area)</option>
                                <option>Kediri</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="type">Tipe Properti</label>
                            <select id="type">
                                <option>Semua Tipe</option>
                                <option>Villa</option>
                                <option>Homestay</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="status">Status</label>
                            <select id="status">
                                <option>Semua Status</option>
                                <option>Aktif</option>
                                <option>Pending</option>
                                <option>Nonaktif</option>
                            </select>
                        </div>
                        <button class="btn-primary">Terapkan Filter</button>
                    </div>
                </section>

                <section class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Properti</th>
                                <th>Owner</th>
                                <th>Kota</th>
                                <th>Tipe</th>
                                <th>Harga / Malam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="8" style="text-align:center; color: var(--muted); padding: 28px;">
                                    Belum ada data properti.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <div class="footer">
                    <div class="pagination">
                        <span class="page-btn">&lt; Sebelumnya</span>
                        <span class="page-btn active">1</span>
                        <span class="page-btn">2</span>
                        <span class="page-btn">3</span>
                        <span class="page-btn">4</span>
                        <span class="page-btn">5</span>
                        <span class="page-btn">Selanjutnya &gt;</span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
