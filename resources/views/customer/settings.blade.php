<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - JatimPrivateStay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="admin-page">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-brand-wrap">
                <div class="admin-brand-icon"><i class="bi bi-building"></i></div>
                <div>
                    <div class="admin-brand-title">JatimPrivateStay</div>
                    <div class="admin-brand-sub">Customer Panel</div>
                </div>
            </div>
            <div class="admin-profile">
                <div class="admin-profile-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'User', 0, 1)) }}</div>
                <div>
                    <p class="admin-profile-name">{{ Auth::user()->name ?? 'Customer' }}</p>
                    <span class="admin-profile-role">{{ Auth::user()->role ?? 'customer' }}</span>
                </div>
            </div>

            <nav class="admin-menu">
                <a href="{{ route('customer.dashboard') }}" class="admin-menu-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}"><i class="bi bi-house-door"></i>Dashboard</a>
                <a href="{{ route('customer.search') }}" class="admin-menu-item {{ request()->routeIs('customer.search') ? 'active' : '' }}"><i class="bi bi-buildings"></i>Cari Properti</a>
                <a href="{{ route('customer.booking.history') }}" class="admin-menu-item {{ request()->routeIs('customer.booking.history') ? 'active' : '' }}"><i class="bi bi-journal-text"></i>Booking Saya</a>
                <a href="{{ route('customer.settings') }}" class="admin-menu-item {{ request()->routeIs('customer.settings') ? 'active' : '' }}"><i class="bi bi-gear"></i>Pengaturan</a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="admin-logout-wrap">
                @csrf
                <button type="submit" class="admin-logout-btn"><i class="bi bi-box-arrow-left"></i>Logout</button>
            </form>
        </aside>

        <main class="admin-content">
            <header class="customer-settings-hero">
                <div>
                    <p class="customer-settings-kicker">Customer / Pengaturan</p>
                    <h1>Pengaturan</h1>
                    <p class="customer-settings-subtitle">Kelola profil, keamanan akun, notifikasi, dan metode pembayaran Anda.</p>
                </div>
                <div class="customer-settings-status">
                    <span class="customer-settings-chip"><i class="bi bi-shield-check"></i>Akun Terverifikasi</span>
                    <span class="customer-settings-note">Data Anda terlindungi dengan standar keamanan tinggi.</span>
                </div>
            </header>

            <section class="customer-settings-grid">
                <article class="customer-settings-card">
                    <div class="customer-settings-head">
                        <div>
                            <h2>Profile Information</h2>
                            <p>Perbarui data utama yang tampil pada akun Anda.</p>
                        </div>
                        <span class="customer-settings-pill"><i class="bi bi-person-check"></i>Profil</span>
                    </div>

                    <div class="customer-settings-profile">
                        <div class="customer-settings-avatar"><i class="bi bi-person"></i></div>
                        <div>
                            <div class="customer-settings-label">Photo Profile</div>
                            <button type="button" class="customer-settings-upload-btn">Upload</button>
                            <p class="customer-settings-help">Format .jpg atau .png, maksimal 2MB.</p>
                        </div>
                    </div>

                    <form class="customer-settings-form">
                        <div class="customer-settings-field">
                            <label for="customer-full-name">Full Name</label>
                            <input id="customer-full-name" type="text" value="">
                        </div>
                        <div class="customer-settings-field">
                            <label for="customer-phone">Phone</label>
                            <input id="customer-phone" type="tel" value="">
                        </div>
                        <div class="customer-settings-field full">
                            <label for="customer-email">Email</label>
                            <input id="customer-email" type="email" value="">
                        </div>
                        <div class="customer-settings-field full customer-settings-actions">
                            <button type="button" class="customer-settings-primary">Save Changes</button>
                        </div>
                    </form>
                </article>

                <article class="customer-settings-card">
                    <div class="customer-settings-head">
                        <div>
                            <h2>Change Password</h2>
                            <p>Perbarui password secara berkala untuk menjaga keamanan akun.</p>
                        </div>
                        <span class="customer-settings-pill"><i class="bi bi-lock"></i>Keamanan</span>
                    </div>

                    <form class="customer-settings-form">
                        <div class="customer-settings-field full">
                            <label for="current-password">Current Password</label>
                            <input id="current-password" type="password" placeholder="********">
                        </div>
                        <div class="customer-settings-field">
                            <label for="new-password">New Password</label>
                            <input id="new-password" type="password" placeholder="********">
                        </div>
                        <div class="customer-settings-field">
                            <label for="confirm-password">Confirm Password</label>
                            <input id="confirm-password" type="password" placeholder="********">
                        </div>
                        <div class="customer-settings-field full customer-settings-actions">
                            <button type="button" class="customer-settings-primary">Update Password</button>
                        </div>
                    </form>
                </article>

                <article class="customer-settings-card">
                    <div class="customer-settings-head">
                        <div>
                            <h2>Notifications</h2>
                            <p>Pilih informasi yang ingin Anda terima melalui email atau WhatsApp.</p>
                        </div>
                        <span class="customer-settings-pill"><i class="bi bi-bell"></i>Notifikasi</span>
                    </div>

                    <form class="customer-settings-checklist">
                        <label class="customer-settings-check">
                            <input type="checkbox">
                            <span>Booking confirmation</span>
                        </label>
                        <label class="customer-settings-check">
                            <input type="checkbox">
                            <span>Payment updates</span>
                        </label>
                        <label class="customer-settings-check">
                            <input type="checkbox">
                            <span>Promo notification</span>
                        </label>
                        <div class="customer-settings-actions">
                            <button type="button" class="customer-settings-primary">Save Preferences</button>
                        </div>
                    </form>
                </article>

                <article class="customer-settings-card">
                    <div class="customer-settings-head">
                        <div>
                            <h2>Payment Method</h2>
                            <p>Kelola metode pembayaran tersimpan untuk transaksi yang lebih cepat.</p>
                        </div>
                        <span class="customer-settings-pill"><i class="bi bi-wallet2"></i>Pembayaran</span>
                    </div>

                    <div class="customer-settings-payment">
                        <div class="customer-settings-label">Saved Payment:</div>
                        <ul class="customer-settings-payment-list">
                            <li>Belum ada metode pembayaran tersimpan.</li>
                        </ul>
                        <button type="button" class="customer-settings-outline"><i class="bi bi-plus-circle"></i>Add Payment Method</button>
                    </div>
                </article>
            </section>
        </main>
    </div>
</body>
</html>




