@extends('owner.layouts.app')

@section('title', 'Dashboard Owner - JatimPrivateStay')
@section('main_class', 'owner-dashboard-page')

@push('styles')
<style>
    .owner-dashboard-page {
        background:
            radial-gradient(900px 380px at -5% -10%, rgba(200, 235, 214, 0.75) 0%, transparent 60%),
            radial-gradient(720px 420px at 105% 5%, rgba(217, 244, 226, 0.85) 0%, transparent 58%),
            linear-gradient(180deg, #f6fcf8 0%, #edf7f0 100%);
        min-height: 100vh;
    }

    .owner-dashboard-page .owner-page-shell {
        padding: 22px 28px 80px;
        position: relative;
        z-index: 1;
    }

    .owner-dashboard-page .owner-topbar {
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 24px;
        padding: 26px;
        border-radius: 28px;
        border: 1px solid rgba(170, 206, 182, 0.95);
        background:
            linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(237, 249, 241, 0.98) 100%);
        box-shadow: 0 24px 50px rgba(42, 95, 68, 0.10);
    }

    .owner-dashboard-hero-copy {
        display: grid;
        gap: 16px;
        max-width: 720px;
    }

    .owner-dashboard-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: fit-content;
        padding: 8px 14px;
        border-radius: 999px;
        background: #e5f5e9;
        color: #356853;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .owner-dashboard-page .owner-topbar h1 {
        font-size: clamp(2rem, 4vw, 3.35rem);
        color: #163626;
        margin: 0;
    }

    .owner-dashboard-page .owner-topbar p {
        margin: 0;
        max-width: 620px;
        font-size: 16px;
        line-height: 1.7;
        color: #527162;
    }

    .owner-dashboard-pill-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .owner-dashboard-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 999px;
        background: rgba(250, 255, 251, 0.92);
        border: 1px solid #d8eadc;
        color: #436857;
        font-size: 13px;
        font-weight: 700;
    }

    .owner-topbar-actions {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        justify-content: flex-start;
        align-self: flex-start;
        margin-top: 44px;
        gap: 12px;
    }

    .owner-dashboard-wib-card {
        min-width: 0;
        width: 100%;
        border: 1px solid #d8e8db;
        border-radius: 16px;
        background: linear-gradient(145deg, #fcfffd 0%, #eef8f1 100%);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85), 0 10px 22px rgba(49, 93, 67, 0.06);
        padding: 10px 12px;
        display: grid;
        gap: 2px;
    }

    .owner-dashboard-wib-card .owner-dashboard-wib-label {
        margin: 0;
        font-size: 12px;
        font-weight: 700;
        color: #5c7a6c;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        line-height: 1.2;
    }

    .owner-dashboard-wib-card .owner-dashboard-wib-time {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: #173928;
        line-height: 1.1;
    }

    .owner-dashboard-wib-card .owner-dashboard-wib-date {
        margin: 0;
        font-size: 12px;
        font-weight: 700;
        color: #49695a;
        line-height: 1.25;
    }

    .owner-dashboard-page .owner-add-btn {
        border-radius: 16px;
        padding: 10px 14px;
        background: linear-gradient(135deg, #76c596 0%, #4fa874 100%);
        border: 1px solid rgba(79, 168, 116, 0.9);
        box-shadow: 0 12px 24px rgba(71, 149, 104, 0.16);
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
        min-height: 40px;
    }

    .owner-dashboard-page .owner-add-btn:hover {
        transform: translateY(-1px);
        color: #fff;
    }

    .owner-dashboard-page .owner-stats-grid {
        margin-top: 0;
        margin-bottom: 22px;
        gap: 18px;
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .owner-dashboard-page .admin-stat-card {
        padding: 18px 18px 20px;
        border-radius: 24px;
        border: 1px solid #dbe9de;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, rgba(242, 250, 245, 0.96) 100%);
        box-shadow: 0 18px 35px rgba(46, 92, 65, 0.08);
    }

    .owner-dashboard-page .admin-stat-top {
        margin-bottom: 14px;
        color: #63816f;
    }

    .owner-dashboard-page .admin-stat-card h2 {
        margin: 0 0 8px;
        font-size: 15px;
        font-weight: 800;
        color: #476759;
    }

    .owner-dashboard-page .admin-stat-card p {
        font-size: 34px;
        color: #183828;
        line-height: 1.05;
    }

    .owner-dashboard-page .admin-stat-growth {
        padding: 7px 11px;
        border-radius: 999px;
        background: #edf7f0;
        color: #4f7763;
        font-size: 12px;
        font-weight: 800;
    }

    .owner-dashboard-page .admin-stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        font-size: 22px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
    }

    .owner-dashboard-page .admin-stat-icon.green {
        background: linear-gradient(135deg, #dff4e5 0%, #c6ebd3 100%);
        color: #2e7550;
    }

    .owner-dashboard-page .admin-stat-icon.blue {
        background: linear-gradient(135deg, #e3f3ea 0%, #d2eadc 100%);
        color: #2f7152;
    }

    .owner-dashboard-page .admin-stat-icon.purple {
        background: linear-gradient(135deg, #eef7ef 0%, #ddeee1 100%);
        color: #4f7a60;
    }

    .owner-dashboard-page .admin-stat-icon.orange {
        background: linear-gradient(135deg, #f7f6ea 0%, #eef0d8 100%);
        color: #7b7a43;
    }

    .owner-dashboard-section-head {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 12px;
    }

    .owner-dashboard-page .owner-section-title {
        margin: 0;
        font-size: 30px;
        color: #183828;
    }

    .owner-dashboard-section-head p {
        margin: 4px 0 0;
        color: #607b6b;
        font-size: 15px;
    }

    .owner-dashboard-property-note {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 999px;
        border: 1px solid #d7e8db;
        background: rgba(255, 255, 255, 0.88);
        color: #537362;
        font-size: 13px;
        font-weight: 700;
    }

    .owner-dashboard-page .owner-property-grid {
        gap: 18px;
        margin-top: 0;
        align-items: stretch;
    }

    .owner-dashboard-page .owner-property-card {
        overflow: hidden;
        height: 100%;
        border-radius: 24px;
        border: 1px solid #d8e8dc;
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 20px 36px rgba(45, 88, 63, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
    }

    .owner-dashboard-page .owner-property-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 26px 44px rgba(45, 88, 63, 0.12);
    }

    .owner-dashboard-page .owner-property-media {
        height: 260px;
        position: relative;
        background:
            linear-gradient(180deg, rgba(24, 56, 40, 0.02) 0%, rgba(24, 56, 40, 0.28) 100%),
            linear-gradient(135deg, #dcefe2 0%, #bedfca 100%);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-color: #dcefe2;
    }

    .owner-dashboard-page .owner-property-media::after {
        content: "";
        position: absolute;
        inset: auto 0 0;
        height: 72px;
        background: linear-gradient(180deg, rgba(17, 46, 30, 0) 0%, rgba(17, 46, 30, 0.35) 100%);
        pointer-events: none;
    }

    .owner-dashboard-page .owner-status-badge {
        position: absolute;
        top: 16px;
        left: 16px;
        z-index: 1;
        border-radius: 999px;
        padding: 6px 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: auto;
        max-width: max-content;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .owner-dashboard-page .owner-status-badge.active {
        background: rgba(236, 251, 241, 0.96);
        color: #2e7550;
    }

    .owner-dashboard-page .owner-status-badge.pending {
        background: rgba(255, 248, 227, 0.96);
        color: #946721;
    }

    .owner-dashboard-page .owner-property-body {
        padding: 18px 18px 20px;
        flex: 1 1 auto;
    }

    .owner-dashboard-page .owner-property-title {
        margin: 0 0 10px;
        font-size: 20px;
        font-weight: 800;
        color: #1a3828;
    }

    .owner-dashboard-page .owner-property-meta {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #658070;
        font-weight: 600;
        line-height: 1.5;
    }

    .owner-dashboard-page .owner-empty {
        padding: 36px 24px;
        border-radius: 24px;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.9) 0%, rgba(242, 249, 244, 0.95) 100%);
        border: 1px dashed #d2e4d7;
        color: #607767;
    }

    @media (max-width: 900px) {
        .owner-dashboard-page .owner-page-shell {
            padding: 18px 16px 60px;
        }

        .owner-dashboard-page .owner-topbar {
            padding: 22px 18px;
            border-radius: 24px;
        }

        .owner-topbar-actions {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: start;
            margin-top: 0;
        }

        .owner-dashboard-wib-card {
            min-width: 0;
            width: 100%;
        }

        .owner-dashboard-page .owner-add-btn {
            width: 100%;
            white-space: nowrap;
        }
    }

    @media (max-width: 1200px) {
        .owner-dashboard-page .owner-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 991.98px) {
        .owner-dashboard-section-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .owner-dashboard-page .owner-add-btn {
            justify-content: center;
        }
    }

    @media (max-width: 640px) {
        .owner-topbar-actions {
            gap: 12px;
        }

        .owner-dashboard-wib-card {
            padding: 9px 11px;
        }

        .owner-dashboard-page .owner-add-btn {
            padding: 9px 13px;
            font-size: 13px;
        }

        .owner-dashboard-page .owner-property-media {
            height: 220px;
        }
    }
</style>
@endpush

@section('content')
@php
    $ownerNowWibTime = now('Asia/Jakarta')->format('H:i:s');
    $ownerNowWibDate = now('Asia/Jakarta')->translatedFormat('d F Y');
    $totalProperties = (int) ($stats['total'] ?? 0);
    $activeProperties = (int) ($stats['approved'] ?? 0);
    $pendingProperties = (int) ($stats['pending'] ?? 0);
    $inactiveProperties = (int) ($stats['rejected'] ?? 0);
@endphp
<div class="owner-page-shell">
    <div class="owner-topbar">
        <div class="owner-dashboard-hero-copy">
            <span class="owner-dashboard-kicker"><i class="bi bi-flower1"></i> Owner Workspace</span>
            <h1>Dashboard Owner</h1>
            <p>Kelola properti, pantau kesiapan listing, dan lihat ringkasan bisnis Anda dalam tampilan yang lebih nyaman, rapi, dan tenang.</p>
            <div class="owner-dashboard-pill-row">
                <span class="owner-dashboard-pill"><i class="bi bi-buildings"></i>{{ $totalProperties }} properti terdaftar</span>
                <span class="owner-dashboard-pill"><i class="bi bi-patch-check"></i>{{ $activeProperties }} properti aktif</span>
                <span class="owner-dashboard-pill"><i class="bi bi-hourglass-split"></i>{{ $pendingProperties }} menunggu review</span>
            </div>
        </div>
        <div class="owner-topbar-actions">
            <div class="owner-dashboard-wib-card">
                <p class="owner-dashboard-wib-label">WIB</p>
                <p class="owner-dashboard-wib-time"><span id="ownerWibClock">{{ $ownerNowWibTime }}</span></p>
                <p class="owner-dashboard-wib-date"><span id="ownerWibDate">{{ $ownerNowWibDate }}</span></p>
            </div>
            <a href="{{ route('owner.properties.create') }}" class="owner-add-btn">
                <i class="bi bi-plus-lg"></i> Tambah Properti
            </a>
        </div>
    </div>

    <section class="admin-stats-grid owner-stats-grid">
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon green"><i class="bi bi-buildings"></i></div>
                <span class="admin-stat-growth">{{ $stats['total'] ?? 0 }} total</span>
            </div>
            <h2>Total Properti</h2>
            <p>{{ $stats['total'] ?? 0 }}</p>
        </article>

        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon blue"><i class="bi bi-patch-check"></i></div>
                <span class="admin-stat-growth">{{ $stats['approved'] ?? 0 }} aktif</span>
            </div>
            <h2>Properti Aktif</h2>
            <p>{{ $stats['approved'] ?? 0 }}</p>
        </article>

        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon purple"><i class="bi bi-hourglass-split"></i></div>
                <span class="admin-stat-growth">{{ $stats['pending'] ?? 0 }} pending</span>
            </div>
            <h2>Properti Pending</h2>
            <p>{{ $stats['pending'] ?? 0 }}</p>
        </article>

        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon orange"><i class="bi bi-x-circle"></i></div>
                <span class="admin-stat-growth">{{ $stats['rejected'] ?? 0 }} nonaktif</span>
            </div>
            <h2>Properti Nonaktif</h2>
            <p>{{ $stats['rejected'] ?? 0 }}</p>
        </article>
    </section>

    <div class="owner-dashboard-section-head">
        <div>
            <h2 class="owner-section-title">Properti Saya</h2>
            <p>Semua listing Anda ditampilkan di sini dengan tampilan yang lebih bersih dan mudah dipantau.</p>
        </div>
        <span class="owner-dashboard-property-note"><i class="bi bi-grid-1x2"></i>{{ $totalProperties }} properti</span>
    </div>

    <section class="owner-property-grid">
        @forelse ($properties as $property)
            @php
                $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
                $coverUrl = $coverImage ? storage_asset($coverImage->path) : null;
                $statusLabel = $property->status === 'pending' ? 'Pending' : ($property->status === 'active' ? 'Aktif' : 'Nonaktif');
            @endphp
            @include('components.property_card', [
                'title' => $property->name,
                'location' => $property->city . ', ' . $property->province,
                'status' => $statusLabel,
                'image' => $coverUrl,
            ])
        @empty
            <div class="owner-empty">
                <p>Belum ada properti. Klik "Tambah Properti" untuk mulai.</p>
            </div>
        @endforelse
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const clockEl = document.getElementById('ownerWibClock');
        const dateEl = document.getElementById('ownerWibDate');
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
