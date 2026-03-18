<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Laporan | Jatim Private Stay</title>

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
            max-width: 680px;
            line-height: 1.6;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .summary-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: var(--shadow);
        }

        .summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 20px;
            color: var(--accent-deep);
            background: var(--accent-soft);
        }

        .summary-card span {
            display: block;
            color: var(--muted);
            font-size: 13px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .summary-card strong {
            font-size: 22px;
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

        .field input {
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: var(--bg-soft);
            font-size: 14px;
            color: var(--ink);
            outline: none;
        }

        .field input:focus {
            border-color: var(--accent-deep);
            box-shadow: 0 0 0 3px rgba(60, 155, 111, 0.18);
        }

        .action-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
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

        .btn-outline {
            padding: 12px 18px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--accent-deep);
            font-weight: 600;
            cursor: pointer;
        }

        .table-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .table-head {
            padding: 18px 20px;
            border-bottom: 1px solid var(--line);
        }

        .table-head h3 {
            margin: 0;
            font-weight: 700;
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

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: var(--accent-soft);
            color: var(--accent-deep);
        }

        .status-badge.pending {
            background: #fff2d9;
            color: #a46a1f;
        }

        .status-badge.cancelled {
            background: #f3e4e4;
            color: #944444;
        }

        .summary-box {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: var(--shadow);
            max-width: 360px;
            margin-left: auto;
            margin-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            color: var(--ink-soft);
        }

        .summary-row strong {
            color: var(--ink);
        }

        .summary-total {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid var(--line);
            font-weight: 700;
            color: var(--accent-deep);
            display: flex;
            justify-content: space-between;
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
                min-width: 980px;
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
                        <h1>Laporan Transaksi</h1>
                        <p>Kelola dan pantau semua transaksi properti Anda.</p>
                    </div>
                </div>

                <section class="summary-grid">
                    <div class="summary-card">
                        <div class="summary-top">
                            <div class="summary-icon"><i class="bi bi-cash-stack"></i></div>
                        </div>
                        <span>Total Pendapatan</span>
                        <strong>—</strong>
                    </div>
                    <div class="summary-card">
                        <div class="summary-top">
                            <div class="summary-icon"><i class="bi bi-receipt"></i></div>
                        </div>
                        <span>Total Transaksi</span>
                        <strong>—</strong>
                    </div>
                    <div class="summary-card">
                        <div class="summary-top">
                            <div class="summary-icon"><i class="bi bi-check2-circle"></i></div>
                        </div>
                        <span>Transaksi Lunas</span>
                        <strong>—</strong>
                    </div>
                    <div class="summary-card">
                        <div class="summary-top">
                            <div class="summary-icon"><i class="bi bi-hourglass-split"></i></div>
                        </div>
                        <span>Transaksi Pending</span>
                        <strong>—</strong>
                    </div>
                </section>

                <section class="filter-panel">
                    <div class="filter-grid">
                        <div class="field">
                            <label for="start">Tanggal Mulai</label>
                            <input id="start" type="date">
                        </div>
                        <div class="field">
                            <label for="end">Tanggal Akhir</label>
                            <input id="end" type="date">
                        </div>
                        <div class="action-group">
                            <button class="btn-primary" type="button"><i class="bi bi-printer"></i> Print</button>
                            <button class="btn-outline" type="button"><i class="bi bi-download"></i> Export</button>
                        </div>
                    </div>
                </section>

                <section class="table-card">
                    <div class="table-head">
                        <h3>Daftar Transaksi</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Nama Properti</th>
                                <th>Pelanggan</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Metode Bayar</th>
                                <th>Status</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="8" style="text-align:center; color: var(--muted); padding: 28px;">
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="summary-box">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <strong>—</strong>
                        </div>
                        <div class="summary-row">
                            <span>Transaksi Pending</span>
                            <strong>—</strong>
                        </div>
                        <div class="summary-total">
                            <span>Total Pendapatan</span>
                            <span>—</span>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
