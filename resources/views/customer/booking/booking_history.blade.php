<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Saya - JatimPrivateStay</title>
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
            <header class="customer-booking-hero">
                <div>
                    <p class="customer-hero-kicker">Booking Saya</p>
                    <h1>Riwayat stay &amp; rencana menginap</h1>
                    <p class="customer-hero-subtitle">Pantau status booking Anda, lihat detail properti, dan jadwal check-in.</p>
                </div>
                <button type="button" class="customer-upgrade-btn">
                    <i class="bi bi-arrow-up-right"></i> Upgrade ke Owner
                </button>
            </header>

            <section class="customer-booking-summary">
                <article class="customer-booking-stat">
                    <div class="customer-booking-icon"><i class="bi bi-calendar-check"></i></div>
                    <div>
                        <h3>Booking Aktif</h3>
                        <p>Belum ada data.</p>
                    </div>
                </article>
                <article class="customer-booking-stat">
                    <div class="customer-booking-icon"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <h3>Riwayat</h3>
                        <p>Belum ada data.</p>
                    </div>
                </article>
                <article class="customer-booking-stat">
                    <div class="customer-booking-icon"><i class="bi bi-x-circle"></i></div>
                    <div>
                        <h3>Dibatalkan</h3>
                        <p>Belum ada data.</p>
                    </div>
                </article>
            </section>

            <section class="customer-booking-toolbar">
                <div class="customer-search-input">
                    <i class="bi bi-search"></i>
                    <input type="text" placeholder="Cari nama properti atau kota..." disabled>
                </div>
                <div class="customer-filter-group">
                    <button type="button" class="customer-filter-btn active" disabled>Semua</button>
                    <button type="button" class="customer-filter-btn" disabled>Aktif</button>
                    <button type="button" class="customer-filter-btn" disabled>Selesai</button>
                    <button type="button" class="customer-filter-btn" disabled>Dibatalkan</button>
                </div>
            </section>

            <section class="customer-booking-list">
                <div class="customer-empty">Belum ada riwayat booking.</div>
            </section>

            <div class="customer-pagination">
                <span class="customer-muted">Belum ada halaman.</span>
            </div>

            <div class="owner-upgrade-modal" id="ownerUpgradeModal" aria-hidden="true">
                <div class="owner-upgrade-backdrop" data-owner-upgrade-close></div>
                <div class="owner-upgrade-card" role="dialog" aria-modal="true" aria-labelledby="ownerUpgradeTitle">
                    <button type="button" class="owner-upgrade-close" aria-label="Tutup" data-owner-upgrade-close>
                        <i class="bi bi-x"></i>
                    </button>
                    <div class="owner-upgrade-badge">
                        <i class="bi bi-house-heart"></i>
                    </div>
                    <div class="owner-upgrade-content">
                        <h2 id="ownerUpgradeTitle">Jadi Pemilik Properti</h2>
                        <p>Daftarkan villa atau homestay milikmu dan mulai mendapatkan penghasilan dari wisatawan yang berkunjung ke Jawa Timur.</p>
                        <ul class="owner-upgrade-list">
                            <li><i class="bi bi-check2-circle"></i> Kelola properti sendiri</li>
                            <li><i class="bi bi-check2-circle"></i> Terima pesanan booking</li>
                            <li><i class="bi bi-check2-circle"></i> Tingkatkan penghasilan</li>
                        </ul>
                        <a href="/owner/register" class="owner-upgrade-action">
                            <i class="bi bi-arrow-up-right"></i> Upgrade ke Owner
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('ownerUpgradeModal');
            if (!modal) return;

            const openButtons = document.querySelectorAll('.customer-upgrade-btn');
            const closeButtons = modal.querySelectorAll('[data-owner-upgrade-close]');

            const openModal = () => {
                modal.classList.add('is-active');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            };

            const closeModal = () => {
                modal.classList.remove('is-active');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            };

            openButtons.forEach((btn) => btn.addEventListener('click', openModal));
            closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal.classList.contains('is-active')) {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>




