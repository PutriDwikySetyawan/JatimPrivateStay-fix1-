@extends('layouts.admin')

@section('title', 'Dashboard Admin - JatimPrivateStay')

@push('styles')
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

    .admin-dashboard-page {
        background: transparent;
    }

    .page {
        max-width: 1280px;
        margin: 0 auto;
        padding: 8px 20px 72px;
        width: 100%;
    }

    .header {
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin: 8px 0 24px;
        padding: 24px 26px;
        border-radius: 24px;
        border: 1px solid var(--line);
        background:
            radial-gradient(circle at top right, rgba(142, 215, 168, 0.22), transparent 34%),
            radial-gradient(circle at left center, rgba(60, 155, 111, 0.10), transparent 28%),
            linear-gradient(145deg, #ffffff 0%, #f7fcf8 52%, #edf8f1 100%);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .header::after {
        content: "";
        position: absolute;
        right: -70px;
        bottom: -80px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(142, 215, 168, 0.22) 0%, rgba(142, 215, 168, 0) 70%);
    }

    .title-group,
    .header-tools {
        position: relative;
        z-index: 1;
    }

    .title-group h1 {
        font-family: 'Plus Jakarta Sans', 'Manrope', sans-serif;
        font-size: clamp(30px, 3.5vw, 42px);
        margin: 0 0 8px;
        letter-spacing: -0.04em;
    }

    .title-group p {
        margin: 0;
        color: var(--ink-soft);
        max-width: 720px;
        line-height: 1.6;
        font-size: 15px;
    }

    .header-tools {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .dashboard-wib-card {
        min-width: 210px;
        border: 1px solid var(--line);
        border-radius: 16px;
        background: linear-gradient(135deg, #ffffff 0%, #f2fbf6 100%);
        box-shadow: 0 10px 20px rgba(34, 79, 58, 0.08);
        padding: 12px 14px;
        display: grid;
        gap: 2px;
    }

    .dashboard-wib-label {
        margin: 0;
        font-size: 11px;
        font-weight: 700;
        color: #4a6c60;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .dashboard-wib-time {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        color: #124436;
        line-height: 1.2;
    }

    .dashboard-wib-date {
        margin: 0;
        font-size: 12px;
        font-weight: 600;
        color: #365f53;
    }

    .notif-link {
        position: relative;
        width: 44px;
        height: 44px;
        border-radius: 14px;
        border: 1px solid var(--line);
        background: var(--card);
        color: var(--accent-deep);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-shadow: 0 10px 20px rgba(34, 79, 58, 0.08);
        font-size: 20px;
    }

    .notif-link:hover {
        background: var(--bg-soft);
        color: var(--accent-deep);
    }

    .notif-dot {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 20px;
        height: 20px;
        border-radius: 999px;
        background: #13ba6b;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 6px;
        border: 2px solid #f4faf6;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
        width: 100%;
    }

    .stat-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 18px 20px;
        box-shadow: var(--shadow);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 10px;
        width: 100%;
        min-height: 118px;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 5px;
        background: linear-gradient(180deg, #8ed7a8, #3c9b6f);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #8ed7a8, #3c9b6f);
        color: #fff;
        font-size: 15px;
        box-shadow: 0 12px 20px rgba(60, 155, 111, 0.2);
    }

    .stat-label {
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.09em;
        font-size: 11px;
        font-weight: 800;
    }

    .stat-value {
        font-size: clamp(28px, 3vw, 38px);
        font-weight: 800;
        color: var(--ink);
        line-height: 1.1;
        letter-spacing: -0.04em;
    }

    .panel-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 18px;
    }

    .analytics-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 18px;
    }

    .chart-card,
    .detail-card,
    .top-property-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 20px;
        box-shadow: var(--shadow);
    }

    .chart-head,
    .detail-head,
    .top-property-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .chart-head h3,
    .detail-head h3,
    .top-property-head h3 {
        margin: 0 0 4px;
        font-size: 19px;
    }

    .chart-head p,
    .detail-head p,
    .top-property-head p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .mini-pill {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 999px;
        background: var(--bg-soft);
        color: var(--accent-deep);
        font-weight: 700;
        font-size: 11px;
        white-space: nowrap;
    }

    .chart-canvas-wrap {
        position: relative;
        width: 100%;
        min-height: 280px;
        padding: 8px 0 8px;
        overflow: hidden;
    }

    .chart-canvas {
        width: 100%;
        height: 300px;
        display: block;
    }

    .chart-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 12px;
        color: var(--ink-soft);
        font-size: 13px;
    }

    .chart-legend span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .legend-swatch {
        width: 12px;
        height: 12px;
        border-radius: 999px;
        display: inline-block;
    }

    .legend-swatch.green {
        background: #38a169;
    }

    .legend-swatch.blue {
        background: #4f8fc4;
    }

    .legend-swatch.amber {
        background: #f0b34a;
    }

    .detail-stack {
        display: grid;
        gap: 14px;
    }

    .detail-block {
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 16px;
        background: #fbfefc;
    }

    .detail-block h4 {
        margin: 0 0 12px;
        font-size: 15px;
    }

    .detail-list {
        display: grid;
        gap: 10px;
    }

    .detail-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 13px;
        color: var(--ink-soft);
    }

    .detail-item strong {
        color: var(--ink);
        font-size: 14px;
    }

    .detail-item span:first-child {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .top-property-list {
        display: grid;
        gap: 14px;
    }

    .top-property-item {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        gap: 14px;
        align-items: center;
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 16px;
        background: #fbfefc;
    }

    .top-rank {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: linear-gradient(135deg, #dff4e7, #f0faf4);
        color: var(--accent-deep);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 15px;
    }

    .top-property-body {
        display: grid;
        gap: 6px;
    }

    .top-property-name {
        font-size: 16px;
        font-weight: 800;
        color: var(--ink);
    }

    .top-property-meta {
        font-size: 13px;
        color: var(--muted);
    }

    .top-property-stats {
        display: grid;
        gap: 4px;
        text-align: right;
        color: var(--ink-soft);
        font-size: 13px;
    }

    .top-property-stats strong {
        color: var(--ink);
    }

    .dot {
        width: 10px;
        height: 10px;
        border-radius: 999px;
        display: inline-block;
    }

    .dot.green { background: #34b57a; }
    .dot.amber { background: #f0b34a; }
    .dot.red { background: #eb6b6b; }
    .dot.blue { background: #5b9bd5; }

    .panel-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 20px;
        box-shadow: var(--shadow);
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .pending-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .pending-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid var(--line);
        background: #fbfefc;
    }

    .pending-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .pending-name {
        font-weight: 700;
        color: var(--ink);
    }

    .pending-meta {
        font-size: 13px;
        color: var(--muted);
    }

    .pending-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 999px;
        border: 1px solid var(--line);
        color: var(--accent-deep);
        font-weight: 600;
        font-size: 12px;
        background: var(--bg-soft);
        text-decoration: none;
    }

    .pending-action:hover {
        background: var(--accent-soft);
        color: #2f8f60;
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

        .header-tools {
            width: 100%;
            justify-content: space-between;
        }

        .dashboard-wib-card {
            min-width: 0;
            width: 100%;
        }
    }

    @media (max-width: 1200px) {
        .analytics-grid,
        .panel-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 1100px) {
        .stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .stats {
            grid-template-columns: 1fr;
        }

        .chart-canvas {
            height: 260px;
        }
    }
</style>
@endpush

@section('content')
    @php
        $adminNowWibTime = now('Asia/Jakarta')->format('H:i:s');
        $adminNowWibDate = now('Asia/Jakarta')->translatedFormat('d F Y');
    @endphp
    <div class="page admin-page-shell admin-dashboard-page">
        <div class="header">
            <div class="title-group">
                <h1>Dashboard Admin</h1>
                <p>Ringkasan performa terbaru untuk memantau pertumbuhan platform dan aktivitas pengguna.</p>
            </div>
            <div class="header-tools">
                <div class="dashboard-wib-card">
                    <p class="dashboard-wib-label">WIB</p>
                    <p class="dashboard-wib-time"><span id="adminWibClock">{{ $adminNowWibTime }}</span></p>
                    <p class="dashboard-wib-date"><span id="adminWibDate">{{ $adminNowWibDate }}</span></p>
                </div>
                <a href="{{ route('admin.notifications') }}" class="notif-link" title="Notifikasi">
                    <i class="bi bi-bell"></i>
                    @if (($pendingOwners ?? 0) > 0)
                        <span class="notif-dot">{{ $pendingOwners > 99 ? '99+' : $pendingOwners }}</span>
                    @endif
                </a>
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
                <div class="stat-label">Total Komisi Admin</div>
                <div class="stat-value">Rp {{ number_format((float) ($stats['revenue'] ?? 0), 0, ',', '.') }}</div>
            </article>
        </section>

        <section class="analytics-grid">
            <article class="chart-card">
                <div class="chart-head">
                    <div>
                        <h3>Grafik Booking Properti</h3>
                        <p>Jumlah booking properti yang masuk selama 6 bulan terakhir.</p>
                    </div>
                    <span class="mini-pill">6 bulan</span>
                </div>
                <div class="chart-canvas-wrap">
                    <canvas id="bookingTrendChart" class="chart-canvas" aria-label="Grafik booking properti"></canvas>
                </div>
                <div class="chart-legend">
                    <span><i class="legend-swatch green"></i> Jumlah booking properti</span>
                </div>
            </article>

            <article class="chart-card">
                <div class="chart-head">
                    <div>
                        <h3>Grafik Pendapatan</h3>
                        <p>Perbandingan pendapatan booking dan komisi admin berdasarkan data laporan transaksi selama 6 bulan terakhir.</p>
                    </div>
                    <span class="mini-pill">6 bulan</span>
                </div>
                <div class="chart-canvas-wrap">
                    <canvas id="revenueSplitChart" class="chart-canvas" aria-label="Grafik pendapatan dan komisi admin"></canvas>
                </div>
                <div class="chart-legend">
                    <span><i class="legend-swatch blue"></i> Harga properti</span>
                    <span><i class="legend-swatch amber"></i> Komisi admin</span>
                </div>
            </article>
        </section>

        <section class="analytics-grid">
            <article class="detail-card">
                <div class="detail-head">
                    <div>
                        <h3>Rincian Dashboard</h3>
                        <p>Penjelasan angka utama booking, properti, dan pendapatan platform.</p>
                    </div>
                    <span class="mini-pill">live</span>
                </div>

                <div class="detail-stack">
                    <section class="detail-block">
                        <h4>Rincian Booking</h4>
                        <div class="detail-list">
                            <div class="detail-item">
                                <span><i class="dot green"></i> Disetujui</span>
                                <strong>{{ data_get($breakdowns ?? [], 'bookings.approved', 0) }}</strong>
                            </div>
                            <div class="detail-item">
                                <span><i class="dot amber"></i> Pending</span>
                                <strong>{{ data_get($breakdowns ?? [], 'bookings.pending', 0) }}</strong>
                            </div>
                            <div class="detail-item">
                                <span><i class="dot red"></i> Ditolak / batal</span>
                                <strong>{{ data_get($breakdowns ?? [], 'bookings.rejected', 0) }}</strong>
                            </div>
                        </div>
                    </section>

                    <section class="detail-block">
                        <h4>Rincian Properti</h4>
                        <div class="detail-list">
                            <div class="detail-item">
                                <span><i class="dot green"></i> Aktif</span>
                                <strong>{{ data_get($breakdowns ?? [], 'properties.approved', 0) }}</strong>
                            </div>
                            <div class="detail-item">
                                <span><i class="dot amber"></i> Menunggu review</span>
                                <strong>{{ data_get($breakdowns ?? [], 'properties.pending', 0) }}</strong>
                            </div>
                            <div class="detail-item">
                                <span><i class="dot red"></i> Ditolak</span>
                                <strong>{{ data_get($breakdowns ?? [], 'properties.rejected', 0) }}</strong>
                            </div>
                        </div>
                    </section>

                    <section class="detail-block">
                        <h4>Rincian Keuangan</h4>
                        <div class="detail-list">
                            <div class="detail-item">
                                <span><i class="dot blue"></i> Pendapatan booking</span>
                                <strong>Rp {{ number_format((float) data_get($breakdowns ?? [], 'finance.booking_revenue', 0), 0, ',', '.') }}</strong>
                            </div>
                            <div class="detail-item">
                                <span><i class="dot green"></i> Komisi admin</span>
                                <strong>Rp {{ number_format((float) data_get($breakdowns ?? [], 'finance.admin_commission', 0), 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </section>
                </div>
            </article>

            <article class="top-property-card">
                <div class="top-property-head">
                    <div>
                        <h3>Properti Terlaris</h3>
                        <p>Properti paling laris di web berdasarkan transaksi yang sudah masuk laporan.</p>
                    </div>
                    <span class="mini-pill">top 5</span>
                </div>

                @if (($topProperties ?? collect())->isEmpty())
                    <div class="empty-state">Belum ada data properti terlaris.</div>
                @else
                    <div class="top-property-list">
                        @foreach ($topProperties as $index => $property)
                            <div class="top-property-item">
                                <div class="top-rank">#{{ $index + 1 }}</div>
                                <div class="top-property-body">
                                    <div class="top-property-name">{{ $property['property_name'] ?? 'Properti' }}</div>
                                    <div class="top-property-meta">{{ $property['city'] ?? '-' }}</div>
                                </div>
                                <div class="top-property-stats">
                                    <span><strong>{{ $property['booking_count'] ?? 0 }}</strong> booking</span>
                                    <span>Rp {{ number_format((float) ($property['property_revenue'] ?? 0), 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>
        </section>

        <section class="panel-grid">
            <article class="panel-card">
                <div class="panel-head">
                    <h3>Properti Menunggu Approval</h3>
                    <span class="pill">{{ $pendingPropertiesCount ?? 0 }} pending</span>
                </div>
                @if (($pendingProperties ?? collect())->isEmpty())
                    <div class="empty-state">Belum ada data.</div>
                @else
                    <div class="pending-list">
                        @foreach ($pendingProperties as $property)
                            <div class="pending-item">
                                <div class="pending-info">
                                    <div class="pending-name">{{ $property->name }}</div>
                                    <div class="pending-meta">
                                        {{ $property->owner?->name ?? 'Owner' }} · {{ $property->city ?? '—' }}
                                    </div>
                                </div>
                                <a class="pending-action" href="{{ route('admin.property.show', $property) }}">
                                    Review
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>

            <article class="panel-card">
                <div class="panel-head">
                    <h3>Owner Pending</h3>
                    <span class="pill">{{ $pendingOwners ?? 0 }} pending</span>
                </div>
                @if (($pendingOwnerRegistrations ?? collect())->isEmpty())
                    <div class="empty-state">Belum ada data.</div>
                @else
                    <div class="pending-list">
                        @foreach ($pendingOwnerRegistrations as $owner)
                            <div class="pending-item">
                                <div class="pending-info">
                                    <div class="pending-name">{{ $owner->name }}</div>
                                    <div class="pending-meta">
                                        {{ $owner->email }} · {{ $owner->created_at?->format('d M Y H:i') }}
                                    </div>
                                </div>
                                <a class="pending-action" href="{{ route('admin.owner.pending') }}#owner-{{ $owner->id }}">
                                    Review
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>

            <article class="panel-card">
                <div class="panel-head">
                    <h3>Booking Terbaru</h3>
                    <span class="pill">{{ $pendingBookingsCount ?? 0 }} transaksi</span>
                </div>
                @if (($latestPendingBookings ?? collect())->isEmpty())
                    <div class="empty-state">Belum ada data.</div>
                @else
                    <div class="pending-list">
                        @foreach ($latestPendingBookings as $booking)
                            @php
                                $nights = ($booking->check_in && $booking->check_out)
                                    ? $booking->check_in->diffInDays($booking->check_out)
                                    : 0;
                            @endphp
                            <div class="pending-item">
                                <div class="pending-info">
                                    <div class="pending-name">{{ $booking->property->name ?? 'Properti' }}</div>
                                    <div class="pending-meta">
                                        {{ $booking->user->name ?? 'Customer' }} · {{ $nights }} malam · {{ $booking->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }} WIB
                                    </div>
                                </div>
                                <a class="pending-action" href="{{ route('admin.booking', ['status' => 'pending']) }}">
                                    Review
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>
        </section>

        <section class="analytics-grid" style="margin-top: 22px;">
            <article class="detail-card">
                <div class="detail-head">
                    <div>
                        <h3>Review Platform</h3>
                        <p>Rata-rata rating website dan seluruh review terbaru dari customer.</p>
                    </div>
                    <span class="mini-pill">Avg {{ number_format((float) ($platformRatingAverage ?? 0), 1) }}/5</span>
                </div>

                @if (($platformReviews ?? collect())->isEmpty())
                    <div class="empty-state">Belum ada review platform.</div>
                @else
                    <div class="pending-list">
                        @foreach ($platformReviews as $review)
                            <div class="pending-item">
                                <div class="pending-info">
                                    <div class="pending-name">{{ $review->user?->name ?? 'Customer' }} • {{ $review->rating }}/5</div>
                                    <div class="pending-meta">{{ $review->comment ?: 'Tidak ada komentar.' }}</div>
                                </div>
                                <span class="pill">{{ $review->created_at?->format('d M Y') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>

            <article class="detail-card">
                <div class="detail-head">
                    <div>
                        <h3>Review Buruk</h3>
                        <p>Review platform dengan rating 1 dan 2 bintang untuk tindak lanjut cepat.</p>
                    </div>
                    <span class="mini-pill">{{ ($lowPlatformReviews ?? collect())->count() }} item</span>
                </div>

                @if (($lowPlatformReviews ?? collect())->isEmpty())
                    <div class="empty-state">Belum ada review buruk.</div>
                @else
                    <div class="pending-list">
                        @foreach ($lowPlatformReviews as $review)
                            <div class="pending-item">
                                <div class="pending-info">
                                    <div class="pending-name">{{ $review->user?->name ?? 'Customer' }} • {{ $review->rating }}/5</div>
                                    <div class="pending-meta">{{ $review->comment ?: 'Tidak ada komentar.' }}</div>
                                </div>
                                <span class="pill">{{ $review->booking?->property?->name ?? 'Platform' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>
        </section>

        <section class="panel-grid" style="margin-top: 22px;">
            <article class="panel-card">
                <div class="panel-head">
                    <h3>Review Properti Terbaru</h3>
                    <span class="pill">{{ ($latestPropertyReviews ?? collect())->count() }} review</span>
                </div>
                @if (($latestPropertyReviews ?? collect())->isEmpty())
                    <div class="empty-state">Belum ada review properti.</div>
                @else
                    <div class="pending-list">
                        @foreach ($latestPropertyReviews as $review)
                            <div class="pending-item">
                                <div class="pending-info">
                                    <div class="pending-name">{{ $review->property?->name ?? 'Properti' }} • {{ $review->rating }}/5</div>
                                    <div class="pending-meta">{{ $review->user?->name ?? 'Customer' }} • {{ $review->comment ?: 'Tidak ada komentar.' }}</div>
                                </div>
                                <span class="pill">{{ $review->created_at?->format('d M Y') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const clockEl = document.getElementById('adminWibClock');
        const dateEl = document.getElementById('adminWibDate');
        const chartSeries = @json(data_get($chartData ?? [], 'monthly_trends', []));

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

        function formatRupiah(value) {
            return `Rp ${Number(value || 0).toLocaleString('id-ID')}`;
        }

        function setupCanvas(canvas) {
            if (!canvas) return null;
            const ratio = window.devicePixelRatio || 1;
            const rect = canvas.getBoundingClientRect();
            canvas.width = rect.width * ratio;
            canvas.height = rect.height * ratio;
            const ctx = canvas.getContext('2d');
            ctx.scale(ratio, ratio);
            return {
                ctx,
                width: rect.width,
                height: rect.height,
            };
        }

        function drawAxes(ctx, width, height, padding, labels, maxValue, formatter, isCompact = false) {
            const chartWidth = width - padding.left - padding.right;
            const chartHeight = height - padding.top - padding.bottom;

            ctx.strokeStyle = '#dfeee5';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(padding.left, padding.top);
            ctx.lineTo(padding.left, height - padding.bottom);
            ctx.lineTo(width - padding.right, height - padding.bottom);
            ctx.stroke();

            ctx.fillStyle = '#7a988a';
            ctx.font = '12px Manrope, sans-serif';

            for (let i = 0; i <= 4; i += 1) {
                const value = maxValue * (1 - i / 4);
                const y = padding.top + (chartHeight * i) / 4;
                ctx.strokeStyle = '#edf6f0';
                ctx.beginPath();
                ctx.moveTo(padding.left, y);
                ctx.lineTo(width - padding.right, y);
                ctx.stroke();
                ctx.fillText(formatter(value), 8, y + 4);
            }

            ctx.font = `${isCompact ? '11px' : '12px'} Manrope, sans-serif`;

            labels.forEach((label, index) => {
                const x = padding.left + (chartWidth * (index + 0.5)) / labels.length;
                ctx.fillStyle = '#4b6658';
                ctx.textAlign = 'center';

                if (isCompact) {
                    const [month, year] = String(label).split(' ');
                    ctx.fillText(month || '', x, height - 24);
                    ctx.fillText(year || '', x, height - 10);
                } else {
                    ctx.fillText(label, x, height - 12);
                }
            });

            ctx.textAlign = 'left';

            return { chartWidth, chartHeight };
        }

        function drawBookingChart(canvas, series) {
            const prepared = setupCanvas(canvas);
            if (!prepared) return;
            const { ctx, width, height } = prepared;
            const labels = series.map((item) => item.label);
            const values = series.map((item) => Number(item.bookings || 0));
            const isCompact = width < 560;
            const padding = { top: 20, right: 16, bottom: isCompact ? 48 : 34, left: 52 };
            const maxValue = Math.max(1, ...values);
            const { chartWidth, chartHeight } = drawAxes(ctx, width, height, padding, labels, maxValue, (value) => Math.round(value).toString(), isCompact);
            const barWidth = Math.max(18, chartWidth / Math.max(1, values.length * 2.2));

            values.forEach((value, index) => {
                const x = padding.left + (chartWidth * (index + 0.5)) / values.length - barWidth / 2;
                const barHeight = maxValue === 0 ? 0 : (value / maxValue) * (chartHeight - 10);
                const y = height - padding.bottom - barHeight;

                ctx.fillStyle = '#43b07a';
                ctx.beginPath();
                ctx.roundRect(x, y, barWidth, Math.max(barHeight, 4), 10);
                ctx.fill();

                ctx.fillStyle = '#1a2d24';
                ctx.font = '700 12px Manrope, sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(String(value), x + barWidth / 2, y - 8);
            });
        }

        function drawRevenueChart(canvas, series) {
            const prepared = setupCanvas(canvas);
            if (!prepared) return;
            const { ctx, width, height } = prepared;
            const labels = series.map((item) => item.label);
            const propertyValues = series.map((item) => Number(item.property_revenue || 0));
            const commissionValues = series.map((item) => Number(item.commission || 0));
            const isCompact = width < 560;
            const padding = { top: 20, right: 16, bottom: isCompact ? 48 : 34, left: 74 };
            const maxValue = Math.max(1, ...propertyValues, ...commissionValues);
            const { chartWidth, chartHeight } = drawAxes(ctx, width, height, padding, labels, maxValue, (value) => {
                if (value >= 1000000) return `${Math.round(value / 1000000)} jt`;
                if (value >= 1000) return `${Math.round(value / 1000)} rb`;
                return Math.round(value).toString();
            }, isCompact);

            const groupWidth = chartWidth / Math.max(1, labels.length);
            const barWidth = Math.max(12, groupWidth / 4);

            labels.forEach((label, index) => {
                const baseX = padding.left + groupWidth * index + groupWidth / 2;
                const propertyHeight = maxValue === 0 ? 0 : (propertyValues[index] / maxValue) * (chartHeight - 10);
                const commissionHeight = maxValue === 0 ? 0 : (commissionValues[index] / maxValue) * (chartHeight - 10);
                const propertyX = baseX - barWidth - 4;
                const commissionX = baseX + 4;

                ctx.fillStyle = '#4f8fc4';
                ctx.beginPath();
                ctx.roundRect(propertyX, height - padding.bottom - propertyHeight, barWidth, Math.max(propertyHeight, 4), 8);
                ctx.fill();

                ctx.fillStyle = '#f0b34a';
                ctx.beginPath();
                ctx.roundRect(commissionX, height - padding.bottom - commissionHeight, barWidth, Math.max(commissionHeight, 4), 8);
                ctx.fill();
            });
        }

        drawBookingChart(document.getElementById('bookingTrendChart'), chartSeries);
        drawRevenueChart(document.getElementById('revenueSplitChart'), chartSeries);
        window.addEventListener('resize', () => {
            drawBookingChart(document.getElementById('bookingTrendChart'), chartSeries);
            drawRevenueChart(document.getElementById('revenueSplitChart'), chartSeries);
        });
    });
</script>
@endpush

