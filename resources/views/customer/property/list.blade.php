@extends('customer.layouts.app')

@section('title', 'Cari Properti - JatimPrivateStay')

@push('styles')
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

        .customer-search-input select {
            width: 100%;
            border: 0;
            outline: none;
            background: transparent;
            color: #183153;
        }

        .customer-search-input select {
            appearance: none;
            cursor: pointer;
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
@endpush

@section('content')
    <header class="customer-search-hero">
        <div>
            <p class="customer-hero-kicker">Cari Villa &amp; Homestay</p>
            <h1>Temukan stay terbaik di Jawa Timur</h1>
            <p class="customer-hero-subtitle">Pilih lokasi, tanggal, dan kebutuhan kamar Anda dalam beberapa klik.</p>
        </div>
    </header>

    <form class="customer-search-panel" method="GET" action="{{ route('customer.search') }}">
        <div class="customer-search-location">
            <label>Kota</label>
            <div class="customer-search-input">
                <i class="bi bi-geo-alt"></i>
                <select name="city" aria-label="Pilih kota">
                    <option value="">Semua kota</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}" {{ $selectedCity === $city ? 'selected' : '' }}>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="customer-search-grid">
            <div class="customer-search-box">
                <label>Check In</label>
                <button type="button" class="customer-search-value" id="checkinTrigger">
                    <i class="bi bi-calendar3"></i>
                    <span id="checkinText">Pilih tanggal</span>
                </button>
                <input type="date" id="checkinInput" name="checkin" value="{{ $selectedCheckIn }}">
            </div>
            <div class="customer-search-box">
                <label>Check Out</label>
                <button type="button" class="customer-search-value" id="checkoutTrigger">
                    <i class="bi bi-calendar3"></i>
                    <span id="checkoutText">Pilih tanggal</span>
                </button>
                <input type="date" id="checkoutInput" name="checkout" value="{{ $selectedCheckOut }}">
            </div>
            <div class="customer-search-box">
                <label>Rooms &amp; Guests</label>
                <button type="button" class="customer-search-value" id="guestsTrigger">
                    <i class="bi bi-people"></i>
                    <span id="guestsText">0 Dewasa, 0 Anak, 0 Bayi</span>
                </button>
                <input type="hidden" name="guests" id="guestsValue" value="{{ $selectedGuests }}">
            </div>
            <button type="submit" class="customer-search-btn">
                <i class="bi bi-search"></i> Cari
            </button>
        </div>
    </form>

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

    <h2 class="customer-section-title">Hasil Pencarian Properti</h2>
    <section class="customer-result-list">
        @forelse ($properties as $property)
            @php
                $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
                $coverUrl = $coverImage ? storage_asset($coverImage->path) : 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1600&q=80';
            @endphp
            <article class="customer-result-card">
                <div class="customer-result-thumb" style="background-image: url('{{ $coverUrl }}');"></div>
                <div class="customer-result-body">
                    <div>
                        <h3>{{ $property->name }}</h3>
                        <p class="customer-muted"><i class="bi bi-geo-alt"></i> {{ $property->city }}, {{ $property->province }}</p>
                        <p class="customer-muted"><i class="bi bi-house"></i> {{ $property->property_type }}</p>
                    </div>
                    <div class="customer-result-actions">
                        <div class="customer-price">Rp {{ number_format($property->price_per_night ?? 0, 0, ',', '.') }} / malam</div>
                        <a href="{{ route('customer.property.show', $property) }}" class="customer-detail-btn">Lihat Detail</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="customer-empty">Belum ada hasil pencarian.</div>
        @endforelse
    </section>

    <div class="customer-pagination">
        <span class="customer-muted">Belum ada halaman.</span>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const today = new Date().toISOString().split('T')[0];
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

            if (checkinInput) {
                checkinInput.min = today;
            }

            if (checkoutInput) {
                checkoutInput.min = checkinInput?.value || today;
            }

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
                const guestsValue = document.getElementById('guestsValue');
                if (guestsValue) {
                    guestsValue.value = `${adult},${child},${baby}`;
                }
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

            const initialGuests = (document.getElementById('guestsValue')?.value || '0,0,0').split(',');
            counters.adult.textContent = String(Number(initialGuests[0] || 0));
            counters.child.textContent = String(Number(initialGuests[1] || 0));
            counters.baby.textContent = String(Number(initialGuests[2] || 0));
            checkinText.textContent = formatDate(checkinInput?.value || '');
            checkoutText.textContent = formatDate(checkoutInput?.value || '');
            updateGuestsText();
        });
    </script>
@endpush
