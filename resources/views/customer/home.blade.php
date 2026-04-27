@extends('customer.layouts.app')

@section('title', 'Dashboard Customer - JatimPrivateStay')

@push('styles')
    <style>
        .customer-dashboard-hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 280px;
            gap: 18px;
            align-items: center;
            padding: 4px 0 2px;
        }

        .customer-dashboard-hero-left {
            min-width: 0;
            padding: 22px 0 10px;
        }

        .customer-dashboard-hero-left h1 {
            margin: 0;
            max-width: 540px;
            font-size: clamp(26px, 3.4vw, 40px);
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -0.04em;
            color: #183153;
        }

        .customer-dashboard-hero-left p {
            margin: 10px 0 0;
            max-width: 600px;
            font-size: clamp(15px, 1.5vw, 17px);
            line-height: 1.45;
            color: #3f627e;
        }

        .customer-dashboard-wib-card {
            position: relative;
            min-width: 0;
            border: 1px solid rgba(198, 225, 214, 0.95);
            border-radius: 22px;
            background:
                radial-gradient(circle at top right, rgba(23, 182, 117, 0.14), transparent 38%),
                linear-gradient(145deg, #ffffff 0%, #f5fcf8 100%);
            box-shadow: 0 22px 44px rgba(18, 56, 43, 0.1);
            padding: 16px 16px 14px;
            display: grid;
            align-content: space-between;
            gap: 8px;
            overflow: hidden;
        }

        .customer-dashboard-wib-card::after {
            content: "";
            position: absolute;
            inset: auto -26px -36px auto;
            width: 96px;
            height: 96px;
            border-radius: 999px;
            background: rgba(27, 174, 113, 0.08);
        }

        .customer-dashboard-wib-label {
            margin: 0;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            width: fit-content;
            padding: 7px 11px;
            border-radius: 999px;
            background: rgba(21, 167, 108, 0.1);
            font-size: 11px;
            font-weight: 800;
            color: #22684f;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .customer-dashboard-wib-time {
            margin: 0;
            font-size: clamp(18px, 1.8vw, 24px);
            font-weight: 850;
            color: #173b56;
            line-height: 1;
            letter-spacing: -0.03em;
        }

        .customer-dashboard-wib-date {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            color: #4e6d84;
            line-height: 1.4;
        }

        .customer-dashboard-wib-meta {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            gap: 8px 12px;
        }

        @media (max-width: 900px) {
            .customer-dashboard-hero {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .customer-dashboard-wib-card {
                width: 100%;
                border-radius: 20px;
                padding: 16px;
            }

            .customer-dashboard-hero-left {
                padding: 8px 0 0;
            }

            .customer-dashboard-hero-left h1 {
                font-size: clamp(24px, 8vw, 32px);
            }

            .customer-dashboard-hero-left p {
                font-size: 14px;
            }

            .customer-dashboard-wib-meta {
                gap: 6px 10px;
            }
        }

        .customer-dashboard-recommend-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 14px;
        }

        .customer-dashboard-recommend-card {
            overflow: hidden;
            border-radius: 22px;
            background: #fff;
            border: 1px solid #dcebe2;
            box-shadow: 0 16px 34px rgba(18, 56, 43, 0.08);
        }

        .customer-dashboard-recommend-thumb {
            min-height: 240px;
            background-size: cover;
            background-position: center;
        }

        .customer-dashboard-recommend-body {
            padding: 18px 22px 24px;
        }

        .customer-dashboard-recommend-body h3 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            color: #183153;
        }

        .customer-dashboard-recommend-meta {
            margin: 0;
            font-size: 15px;
            color: #4f6b82;
        }

        .customer-dashboard-recommend-footer {
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .customer-dashboard-type {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 999px;
            background: #eef8f2;
            color: #12a565;
            font-weight: 800;
            font-size: 16px;
        }

        @media (max-width: 1100px) {
            .customer-dashboard-recommend-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $nowWibTime = now('Asia/Jakarta')->format('H:i:s');
        $nowWibDate = now('Asia/Jakarta')->translatedFormat('d F Y');
    @endphp
    <div class="customer-dashboard-wrap">
        <div class="customer-topbar customer-dashboard-hero">
            <div class="customer-dashboard-hero-left">
                <h1>Halo, selamat datang!</h1>
                <p>Kelola rencana liburan Anda dan temukan stay terbaik di Jawa Timur.</p>
            </div>
            <div class="customer-dashboard-wib-card">
                <p class="customer-dashboard-wib-label"><i class="bi bi-clock-history"></i> WIB</p>
                <div class="customer-dashboard-wib-meta">
                    <p class="customer-dashboard-wib-time"><span id="dashboardWibClock">{{ $nowWibTime }}</span></p>
                    <p class="customer-dashboard-wib-date"><span id="dashboardWibDate">{{ $nowWibDate }}</span></p>
                </div>
            </div>
        </div>

        <section class="customer-dashboard-cards">
            <article class="customer-dashboard-card">
                <div class="customer-dashboard-icon"><i class="bi bi-search"></i></div>
                <div>
                    <h3>Pencarian Terbaru</h3>
                    <p>Belum ada pencarian terbaru.</p>
                </div>
            </article>
            <article class="customer-dashboard-card">
                <div class="customer-dashboard-icon"><i class="bi bi-journal-check"></i></div>
                <div>
                    <h3>Booking Berjalan</h3>
                    <p>Belum ada booking aktif</p>
                </div>
            </article>
            <article class="customer-dashboard-card">
                <div class="customer-dashboard-icon"><i class="bi bi-heart"></i></div>
                <div>
                    <h3>Wishlist</h3>
                    <p>{{ $wishlistCount ? $wishlistCount . ' properti disimpan' : 'Belum ada properti disimpan' }}</p>
                </div>
            </article>
        </section>

        <h2 class="customer-section-title">Rekomendasi Untuk Anda</h2>

        <section class="customer-dashboard-recommend-grid">
            @forelse ($recommendations as $property)
                @php
                    $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
                    $coverUrl = $coverImage ? storage_asset($coverImage->path) : 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1600&q=80';
                @endphp
                <article class="customer-dashboard-recommend-card">
                    <div class="customer-dashboard-recommend-thumb" style="background-image: url('{{ $coverUrl }}');"></div>
                    <div class="customer-dashboard-recommend-body">
                        <h3>{{ $property->name }}</h3>
                        <p class="customer-dashboard-recommend-meta"><i class="bi bi-geo-alt"></i> {{ $property->city }}, {{ $property->province }}</p>
                        <div class="customer-dashboard-recommend-footer">
                            <span class="customer-dashboard-type"><i class="bi bi-house-heart"></i>{{ $property->property_type }}</span>
                            <a href="{{ route('customer.property.show', $property) }}" class="customer-recommend-btn">Lihat</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="customer-empty">Belum ada rekomendasi properti.</div>
            @endforelse
        </section>

        <section class="customer-dashboard-bottom">
            <article class="customer-dashboard-panel">
                <div class="customer-dashboard-head">
                    <h3>Wishlist Anda</h3>
                    <span class="customer-dashboard-pill">&mdash;</span>
                </div>
                @if ($wishlistProperties->isEmpty())
                    <div class="customer-empty">Simpan properti favorit agar mudah ditemukan kembali.</div>
                @else
                    <div class="customer-wishlist-list">
                        @foreach ($wishlistProperties as $property)
                            @php
                                $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
                                $coverUrl = $coverImage ? storage_asset($coverImage->path) : 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1600&q=80';
                            @endphp
                            <article class="customer-wishlist-item">
                                <div class="customer-wishlist-thumb" style="background-image: url('{{ $coverUrl }}');"></div>
                                <div class="customer-wishlist-body">
                                    <h4>{{ $property->name }}</h4>
                                    <p class="customer-muted"><i class="bi bi-geo-alt"></i> {{ $property->city }}, {{ $property->province }}</p>
                                    <div class="customer-wishlist-footer">
                                        <span class="customer-rating"><i class="bi bi-house-heart"></i>{{ $property->property_type }}</span>
                                        <a href="{{ route('customer.property.show', $property) }}" class="customer-recommend-btn">Lihat</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </article>

            <article class="customer-dashboard-panel">
                <div class="customer-dashboard-head">
                    <h3>Riwayat Booking</h3>
                    <span class="customer-dashboard-pill">&mdash;</span>
                </div>
                <div class="customer-empty">Belum ada riwayat booking. Mulai jelajahi properti terbaik!</div>
            </article>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const clockEl = document.getElementById('dashboardWibClock');
            const dateEl = document.getElementById('dashboardWibDate');
            if (!clockEl || !dateEl) return;

            const formatWibTime = () => new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(new Date()).replace(/\./g, ':');

            const formatWibDate = () => new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                day: '2-digit',
                month: 'long',
                year: 'numeric',
            }).format(new Date());

            const renderClock = () => {
                clockEl.textContent = formatWibTime();
                dateEl.textContent = formatWibDate();
            };

            renderClock();
            setInterval(renderClock, 1000);
        });
    </script>
@endpush
