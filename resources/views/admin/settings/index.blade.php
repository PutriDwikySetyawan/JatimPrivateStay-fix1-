<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Pengaturan | Jatim Private Stay</title>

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
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 28px 80px;
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin: 0 0 8px;
            letter-spacing: 0.4px;
        }

        .header p {
            margin: 0;
            color: var(--ink-soft);
            max-width: 640px;
            line-height: 1.6;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 22px;
        }

        .settings-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 22px;
            box-shadow: var(--shadow);
        }

        .settings-card h2 {
            font-size: 18px;
            margin: 0 0 6px;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .settings-card p {
            margin: 0 0 18px;
            color: var(--muted);
        }

        .profile-row {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        .profile-avatar {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: var(--accent-soft);
            display: grid;
            place-items: center;
            color: var(--accent-deep);
            font-size: 24px;
            font-weight: 700;
        }

        .btn-upload {
            padding: 10px 16px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: #fff;
            font-weight: 600;
            color: var(--accent-deep);
            cursor: pointer;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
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

        .btn-primary {
            padding: 12px 18px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-deep) 100%);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(60, 155, 111, 0.25);
            margin-top: 10px;
        }

        .note {
            margin-top: 10px;
            color: var(--muted);
            font-size: 12px;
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
                    <h1>Pengaturan Akun</h1>
                    <p>Kelola informasi profil dan keamanan akun Anda.</p>
                </div>

                <section class="settings-grid">
                    <article class="settings-card">
                        <h2><i class="bi bi-person-circle"></i> Informasi Profil</h2>
                        <p>Perbarui data profil utama yang tampil pada akun admin.</p>

                        <div class="profile-row">
                            <div class="profile-avatar">A</div>
                            <button type="button" class="btn-upload">Upload Foto</button>
                        </div>

                        <div class="form-grid">
                            <div class="field">
                                <label for="name">Nama Lengkap</label>
                                <input id="name" type="text" placeholder="Masukkan nama lengkap">
                            </div>
                            <div class="field">
                                <label for="email">Email</label>
                                <input id="email" type="email" placeholder="Masukkan email">
                            </div>
                            <div class="field">
                                <label for="phone">Nomor Telepon</label>
                                <input id="phone" type="text" placeholder="Masukkan nomor telepon">
                            </div>
                        </div>

                        <button type="button" class="btn-primary">Simpan Perubahan</button>
                        <div class="note">Pastikan data sesuai agar admin mudah dihubungi.</div>
                    </article>

                    <article class="settings-card">
                        <h2><i class="bi bi-shield-lock"></i> Ubah Password</h2>
                        <p>Gunakan password yang kuat untuk menjaga keamanan akun.</p>

                        <div class="form-grid">
                            <div class="field">
                                <label for="current">Password Lama</label>
                                <input id="current" type="password" placeholder="Masukkan password lama">
                            </div>
                            <div class="field">
                                <label for="new">Password Baru</label>
                                <input id="new" type="password" placeholder="Masukkan password baru">
                            </div>
                            <div class="field">
                                <label for="confirm">Konfirmasi Password Baru</label>
                                <input id="confirm" type="password" placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <button type="button" class="btn-primary">Update Password</button>
                        <div class="note">Gunakan kombinasi huruf besar, kecil, angka, dan simbol.</div>
                    </article>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
