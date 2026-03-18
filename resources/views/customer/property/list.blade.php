<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Properti - JatimPrivateStay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .customer-search-box .customer-search-value {
            width: 100%;
            background: transparent;
            border: 0;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0;
            color: inherit;
        }

        .customer-search-box .customer-search-value span {
            font-weight: 600;
        }

        .customer-search-box input[type="date"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .customer-search-popovers {
            margin-top: 16px;
        }

        .customer-popover {
            background: #ffffff;
            border: 1px solid #dfe7e2;
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 18px 35px rgba(19, 59, 37, 0.08);
        }

        .customer-popover.is-hidden {
            display: none;
        }

        .guest-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px dashed #e3efe7;
        }

        .guest-row:last-child {
            border-bottom: none;
        }

        .guest-counter {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .guest-counter button {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid #cfe3d7;
            background: #f5fbf7;
            color: #2f6b4b;
            font-weight: 700;
        }

        .guest-counter span {
            min-width: 24px;
            text-align: center;
            font-weight: 700;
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
            <header class="customer-search-hero">
                <div>
                    <p class="customer-hero-kicker">Cari Villa &amp; Homestay</p>
                    <h1>Temukan stay terbaik di Jawa Timur</h1>
                    <p class="customer-hero-subtitle">Pilih lokasi, tanggal, dan kebutuhan kamar Anda dalam beberapa klik.</p>
                </div>
                <button type="button" class="customer-upgrade-btn">
                    <i class="bi bi-arrow-up-right"></i> Upgrade ke Owner
                </button>
            </header>

            <section class="customer-search-panel">
                <div class="customer-search-location">
                    <label>Lokasi / Kota / Nama Properti</label>
                    <div class="customer-search-input">
                        <i class="bi bi-search"></i>
                        <input type="text" placeholder="Enter city, villa, atau homestay..." disabled>
                    </div>
                </div>

                <div class="customer-search-grid">
                    <div class="customer-search-box">
                        <label>Check In</label>
                        <button type="button" class="customer-search-value" id="checkinTrigger">
                            <i class="bi bi-calendar3"></i>
                            <span id="checkinText">Pilih tanggal</span>
                        </button>
                        <input type="date" id="checkinInput">
                    </div>
                    <div class="customer-search-box">
                        <label>Check Out</label>
                        <button type="button" class="customer-search-value" id="checkoutTrigger">
                            <i class="bi bi-calendar3"></i>
                            <span id="checkoutText">Pilih tanggal</span>
                        </button>
                        <input type="date" id="checkoutInput">
                    </div>
                    <div class="customer-search-box">
                        <label>Rooms &amp; Guests</label>
                        <button type="button" class="customer-search-value" id="guestsTrigger">
                            <i class="bi bi-people"></i>
                            <span id="guestsText">0 Dewasa, 0 Anak, 0 Bayi</span>
                        </button>
                    </div>
                    <button type="button" class="customer-search-btn">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </section>

            <section class="customer-search-popovers">
                <div class="customer-popover is-hidden" id="guestsPopover">
                    <div class="guest-row">
                        <div>
                            <strong>Dewasa</strong>
                            <div class="customer-muted">Usia 13+ tahun</div>
                        </div>
                        <div class="guest-counter">
                            <button type="button" data-guest="adult" data-action="minus">-</button>
                            <span id="adultCount">0</span>
                            <button type="button" data-guest="adult" data-action="plus">+</button>
                        </div>
                    </div>
                    <div class="guest-row">
                        <div>
                            <strong>Anak</strong>
                            <div class="customer-muted">Usia 2-12 tahun</div>
                        </div>
                        <div class="guest-counter">
                            <button type="button" data-guest="child" data-action="minus">-</button>
                            <span id="childCount">0</span>
                            <button type="button" data-guest="child" data-action="plus">+</button>
                        </div>
                    </div>
                    <div class="guest-row">
                        <div>
                            <strong>Bayi</strong>
                            <div class="customer-muted">Di bawah 2 tahun</div>
                        </div>
                        <div class="guest-counter">
                            <button type="button" data-guest="baby" data-action="minus">-</button>
                            <span id="babyCount">0</span>
                            <button type="button" data-guest="baby" data-action="plus">+</button>
                        </div>
                    </div>
                </div>
            </section>

            <h2 class="customer-section-title">Rekomendasi Properti</h2>
            <section class="customer-recommend-grid">
                <div class="customer-empty">Belum ada rekomendasi properti.</div>
            </section>

            <h2 class="customer-section-title">Hasil Pencarian Properti</h2>
            <section class="customer-result-list">
                <div class="customer-empty">Belum ada hasil pencarian.</div>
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const checkinInput = document.getElementById('checkinInput');
            const checkoutInput = document.getElementById('checkoutInput');
            const checkinText = document.getElementById('checkinText');
            const checkoutText = document.getElementById('checkoutText');
            const checkinTrigger = document.getElementById('checkinTrigger');
            const checkoutTrigger = document.getElementById('checkoutTrigger');

            const guestsTrigger = document.getElementById('guestsTrigger');
            const guestsPopover = document.getElementById('guestsPopover');
            const guestsText = document.getElementById('guestsText');

            const counters = {
                adult: document.getElementById('adultCount'),
                child: document.getElementById('childCount'),
                baby: document.getElementById('babyCount'),
            };

            const formatDate = (value) => {
                if (!value) return 'Pilih tanggal';
                const date = new Date(`${value}T00:00:00`);
                return date.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                });
            };

            const openPicker = (input) => {
                if (!input) return;
                if (typeof input.showPicker === 'function') {
                    input.showPicker();
                } else {
                    input.focus();
                }
            };

            checkinTrigger?.addEventListener('click', () => openPicker(checkinInput));
            checkoutTrigger?.addEventListener('click', () => openPicker(checkoutInput));

            checkinInput?.addEventListener('change', () => {
                checkinText.textContent = formatDate(checkinInput.value);
                if (checkinInput.value) {
                    checkoutInput.min = checkinInput.value;
                }
                if (checkoutInput.value && checkoutInput.value < checkinInput.value) {
                    checkoutInput.value = '';
                    checkoutText.textContent = 'Pilih tanggal';
                }
            });

            checkoutInput?.addEventListener('change', () => {
                checkoutText.textContent = formatDate(checkoutInput.value);
            });

            const updateGuestsText = () => {
                const adult = Number(counters.adult.textContent) || 0;
                const child = Number(counters.child.textContent) || 0;
                const baby = Number(counters.baby.textContent) || 0;
                guestsText.textContent = `${adult} Dewasa, ${child} Anak, ${baby} Bayi`;
            };

            guestsTrigger?.addEventListener('click', () => {
                guestsPopover.classList.toggle('is-hidden');
            });

            guestsPopover?.addEventListener('click', (event) => {
                const target = event.target;
                if (!(target instanceof HTMLElement)) return;
                const button = target.closest('button');
                if (!button) return;

                const type = button.getAttribute('data-guest');
                const action = button.getAttribute('data-action');
                if (!type || !action) return;

                const countEl = counters[type];
                if (!countEl) return;
                let value = Number(countEl.textContent) || 0;
                value = action === 'plus' ? value + 1 : Math.max(0, value - 1);
                countEl.textContent = value.toString();
                updateGuestsText();
            });

            document.addEventListener('click', (event) => {
                if (!guestsPopover || guestsPopover.classList.contains('is-hidden')) return;
                const target = event.target;
                if (!(target instanceof HTMLElement)) return;
                if (guestsPopover.contains(target) || guestsTrigger.contains(target)) return;
                guestsPopover.classList.add('is-hidden');
            });
        });
    </script>
</body>
</html>




