@extends('layouts.admin')

@section('title', 'Admin - Data Properti | JatimPrivateStay')

@push('styles')
<style>
    .admin-property-page {
        max-width: 1280px;
        margin: 0 auto;
        display: grid;
        gap: 18px;
    }

    .admin-property-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 24px 26px;
        background:
            radial-gradient(circle at top right, rgba(142, 215, 168, 0.24), transparent 36%),
            radial-gradient(circle at left center, rgba(60, 155, 111, 0.10), transparent 28%),
            linear-gradient(145deg, #ffffff 0%, #f7fcf8 58%, #edf8f1 100%);
        border: 1px solid #dcecdf;
        box-shadow: 0 18px 42px rgba(23, 66, 47, 0.08);
    }

    .admin-property-hero::after {
        content: "";
        position: absolute;
        right: -70px;
        bottom: -85px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(142, 215, 168, 0.22) 0%, rgba(142, 215, 168, 0) 70%);
    }

    .admin-property-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #e8f6ee;
        color: #2f8f60;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .admin-property-title {
        margin: 0 0 8px;
        font-size: clamp(30px, 3.5vw, 42px);
        line-height: 1.04;
        color: #102a43;
        letter-spacing: -0.04em;
    }

    .admin-property-subtitle {
        margin: 0;
        max-width: 820px;
        color: #4f6a5d;
        font-size: 15px;
        line-height: 1.65;
    }

    .admin-property-stats {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
    }

    .admin-property-stat {
        position: relative;
        overflow: hidden;
        border: 1px solid #d8e9de;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 14px 30px rgba(34, 79, 58, 0.07);
    }

    .admin-property-stat::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 5px;
        background: linear-gradient(180deg, #8ed7a8, #3c9b6f);
    }

    .admin-property-stat.is-success::before {
        background: linear-gradient(180deg, #11c876, #089a59);
    }

    .admin-property-stat.is-warning::before {
        background: linear-gradient(180deg, #ffbf1f, #ee9600);
    }

    .admin-property-stat.is-danger::before {
        background: linear-gradient(180deg, #ff7b7b, #e03131);
    }

    .admin-property-stat .card-body {
        padding: 18px 18px 16px;
    }

    .admin-property-stat-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
        color: #607b6c;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .admin-property-stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 15px;
        background: linear-gradient(135deg, #8ed7a8, #3c9b6f);
        box-shadow: 0 12px 20px rgba(60, 155, 111, 0.2);
    }

    .admin-property-stat.is-success .admin-property-stat-icon {
        background: linear-gradient(135deg, #11c876, #089a59);
        box-shadow: 0 12px 20px rgba(11, 185, 106, 0.2);
    }

    .admin-property-stat.is-warning .admin-property-stat-icon {
        background: linear-gradient(135deg, #ffc83d, #f59f00);
        box-shadow: 0 12px 20px rgba(245, 159, 0, 0.18);
    }

    .admin-property-stat.is-danger .admin-property-stat-icon {
        background: linear-gradient(135deg, #ff7b7b, #e03131);
        box-shadow: 0 12px 20px rgba(224, 49, 49, 0.18);
    }

    .admin-property-stat-value {
        margin: 0;
        font-size: clamp(28px, 3vw, 38px);
        line-height: 1;
        color: #132947;
        font-weight: 900;
        letter-spacing: -0.05em;
    }

    .admin-property-stat-note {
        margin: 6px 0 0;
        color: #728a7c;
        font-size: 12px;
    }

    .admin-property-panel {
        border: 1px solid #dcecdf;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 16px 38px rgba(34, 79, 58, 0.07);
        overflow: hidden;
    }

    .admin-property-panel .card-body {
        padding: 20px;
    }

    .admin-property-panel-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .admin-property-panel-head h2 {
        margin: 0 0 4px;
        font-size: 21px;
        font-weight: 800;
        color: #102a43;
    }

    .admin-property-panel-head p {
        margin: 0;
        color: #667d70;
        font-size: 13px;
    }

    .admin-property-filter {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(220px, 0.7fr) 180px;
        gap: 12px;
        align-items: end;
    }

    .admin-property-field label {
        display: block;
        margin-bottom: 8px;
        color: #456555;
        font-size: 12px;
        font-weight: 700;
    }

    .admin-property-field .form-control,
    .admin-property-field .form-select {
        border-radius: 12px;
        border: 1px solid #d7e9de;
        background: #f7fcf8;
        min-height: 48px;
        padding: 11px 14px;
        font-size: 14px;
        color: #132947;
        box-shadow: none;
    }

    .admin-property-field .form-control:focus,
    .admin-property-field .form-select:focus {
        border-color: #0bb96a;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(11, 185, 106, 0.14);
    }

    .admin-property-filter-btn {
        min-height: 48px;
        border: 0;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 800;
        background: linear-gradient(135deg, #8ed7a8, #3c9b6f);
        color: #fff;
        box-shadow: 0 14px 22px rgba(60, 155, 111, 0.22);
    }

    .admin-property-table-wrap {
        border-radius: 18px;
        border: 1px solid #e1eee5;
        overflow: hidden;
    }

    .admin-property-table {
        margin-bottom: 0;
        --bs-table-bg: transparent;
    }

    .admin-property-table thead th {
        padding: 14px;
        background: linear-gradient(180deg, #f7fbf8 0%, #eef8f2 100%);
        border-bottom: 1px solid #dcebe2;
        color: #476556;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        vertical-align: middle;
    }

    .admin-property-table tbody td {
        padding: 16px 14px;
        border-color: #e3eee7;
        vertical-align: middle;
    }

    .admin-property-table tbody tr:hover {
        background: #f7fcf8;
    }

    .admin-property-main {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 260px;
    }

    .admin-property-cover {
        width: 82px;
        height: 62px;
        border-radius: 14px;
        border: 1px solid #dcebe2;
        background: linear-gradient(135deg, #eef8f2, #dfeee7);
        overflow: hidden;
        flex-shrink: 0;
    }

    .admin-property-cover-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        color: #779085;
        font-weight: 700;
    }

    .admin-property-name {
        margin: 0 0 3px;
        font-size: 16px;
        font-weight: 800;
        color: #132947;
        line-height: 1.3;
    }

    .admin-property-type {
        color: #70877a;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-property-owner {
        margin: 0 0 2px;
        font-size: 15px;
        font-weight: 800;
        color: #20364e;
    }

    .admin-property-owner-email {
        color: #70877a;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-property-city,
    .admin-property-price {
        color: #20364e;
        font-size: 15px;
        font-weight: 700;
    }

    .admin-property-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .admin-property-status::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .admin-property-status.active {
        background: #e8f7ef;
        color: #0a9a59;
    }

    .admin-property-status.pending {
        background: #fff5df;
        color: #d98a00;
    }

    .admin-property-status.inactive {
        background: #fff0f0;
        color: #dd3f4f;
    }

    .admin-property-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .admin-property-btn {
        min-width: 106px;
        border-radius: 11px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 700;
    }

    .admin-property-empty {
        padding: 38px 18px !important;
        text-align: center;
        color: #70877a;
        font-size: 14px;
    }

    .admin-property-alert {
        border: 1px solid transparent;
        border-radius: 16px;
        box-shadow: 0 12px 24px rgba(34, 79, 58, 0.08);
        margin-bottom: 0;
    }

    .admin-property-confirm {
        position: fixed;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 1080;
        pointer-events: none;
    }

    .admin-property-confirm.is-open {
        display: flex;
    }

    .admin-property-confirm-card {
        width: min(520px, calc(100vw - 32px));
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid #dcebe4;
        border-radius: 22px;
        box-shadow: 0 24px 48px rgba(18, 45, 34, 0.18);
        overflow: hidden;
        pointer-events: auto;
    }

    .admin-property-confirm-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 22px 14px;
        border-bottom: 1px solid #ebf2ee;
    }

    .admin-property-confirm-head h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: #132947;
    }

    .admin-property-confirm-close {
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 12px;
        background: #f4f7f5;
        color: #5c7366;
        font-size: 18px;
    }

    .admin-property-confirm-body {
        padding: 18px 22px 22px;
    }

    .admin-property-confirm-name {
        margin: 0 0 10px;
        font-size: 16px;
        font-weight: 800;
        color: #132947;
    }

    .admin-property-confirm-text {
        margin: 0;
        color: #6a8074;
        font-size: 14px;
        line-height: 1.7;
    }

    .admin-property-confirm-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 0 22px 22px;
    }

    .admin-property-confirm-actions .btn {
        min-width: 120px;
        border-radius: 12px;
        font-weight: 700;
    }

    @media (max-width: 1399.98px) {
        .admin-property-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 1199.98px) {
        .admin-property-filter {
            grid-template-columns: 1fr 1fr;
        }

        .admin-property-filter .admin-property-filter-action {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 991.98px) {
        .admin-property-page {
            gap: 16px;
        }

        .admin-property-hero {
            padding: 20px 18px;
            border-radius: 20px;
        }

        .admin-property-stats {
            grid-template-columns: 1fr;
        }

        .admin-property-panel .card-body {
            padding: 16px;
        }

        .admin-property-filter {
            grid-template-columns: 1fr;
        }

        .admin-property-actions {
            justify-content: flex-start;
        }

        .admin-property-table {
            min-width: 980px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-property-page">
    <section class="admin-property-hero">
        <span class="admin-property-kicker">
            <i class="bi bi-buildings"></i>
            Manajemen Listing
        </span>
        <h1 class="admin-property-title">Data Properti</h1>
        <p class="admin-property-subtitle">Kelola listing villa dan homestay dengan tampilan yang lebih rapi, mudah dipindai, dan aman untuk operasional. Status pending hanya dipakai untuk properti baru yang sedang diajukan owner.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success admin-property-alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger admin-property-alert">{{ session('error') }}</div>
    @endif

    <section class="admin-property-stats">
        <div class="card admin-property-stat border-0">
            <div class="card-body">
                <div class="admin-property-stat-label">
                    <span>Total</span>
                    <span class="admin-property-stat-icon"><i class="bi bi-buildings"></i></span>
                </div>
                <p class="admin-property-stat-value">{{ $stats['total'] }}</p>
                <p class="admin-property-stat-note">Seluruh properti yang tercatat di sistem.</p>
            </div>
        </div>
        <div class="card admin-property-stat border-0">
            <div class="card-body">
                <div class="admin-property-stat-label">
                    <span>Villa</span>
                    <span class="admin-property-stat-icon"><i class="bi bi-house-door"></i></span>
                </div>
                <p class="admin-property-stat-value">{{ $stats['villa'] }}</p>
                <p class="admin-property-stat-note">Kategori villa yang aktif maupun nonaktif.</p>
            </div>
        </div>
        <div class="card admin-property-stat border-0">
            <div class="card-body">
                <div class="admin-property-stat-label">
                    <span>Homestay</span>
                    <span class="admin-property-stat-icon"><i class="bi bi-house-heart"></i></span>
                </div>
                <p class="admin-property-stat-value">{{ $stats['homestay'] }}</p>
                <p class="admin-property-stat-note">Listing homestay yang tersimpan saat ini.</p>
            </div>
        </div>
        <div class="card admin-property-stat is-success border-0">
            <div class="card-body">
                <div class="admin-property-stat-label">
                    <span>Aktif</span>
                    <span class="admin-property-stat-icon"><i class="bi bi-patch-check"></i></span>
                </div>
                <p class="admin-property-stat-value text-success">{{ $stats['active'] }}</p>
                <p class="admin-property-stat-note">Tampil di user dan bisa dibooking.</p>
            </div>
        </div>
        <div class="card admin-property-stat is-warning border-0">
            <div class="card-body">
                <div class="admin-property-stat-label">
                    <span>Pending</span>
                    <span class="admin-property-stat-icon"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <p class="admin-property-stat-value text-warning">{{ $stats['pending'] }}</p>
                <p class="admin-property-stat-note">Menunggu review admin dari pengajuan owner.</p>
            </div>
        </div>
        <div class="card admin-property-stat is-danger border-0">
            <div class="card-body">
                <div class="admin-property-stat-label">
                    <span>Nonaktif</span>
                    <span class="admin-property-stat-icon"><i class="bi bi-slash-circle"></i></span>
                </div>
                <p class="admin-property-stat-value text-danger">{{ $stats['inactive'] }}</p>
                <p class="admin-property-stat-note">Disembunyikan dari landing dan pencarian.</p>
            </div>
        </div>
    </section>

    <section class="card admin-property-panel border-0">
        <div class="card-body">
            <div class="admin-property-panel-head">
                <div>
                    <h2>Filter Properti</h2>
                    <p>Cari listing berdasarkan nama properti, owner, atau status untuk mempercepat monitoring.</p>
                </div>
            </div>

            <form class="admin-property-filter" method="GET" action="{{ route('admin.property') }}">
                <div class="admin-property-field">
                    <label for="search">Cari Properti / Owner</label>
                    <input id="search" type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama properti atau owner">
                </div>
                <div class="admin-property-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                    </select>
                </div>
                <div class="admin-property-filter-action">
                    <button type="submit" class="btn btn-dark w-100 admin-property-filter-btn">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card admin-property-panel border-0">
        <div class="card-body">
            <div class="admin-property-panel-head">
                <div>
                    <h2>Daftar Properti</h2>
                    <p>Atur status listing, lihat detail owner, dan jaga agar hanya properti valid yang tampil ke user.</p>
                </div>
            </div>

            <div class="admin-property-table-wrap">
                <div class="table-responsive">
                    <table class="table admin-property-table align-middle">
                        <thead>
                            <tr>
                                <th>Properti</th>
                                <th>Owner</th>
                                <th>Kota</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($properties as $property)
                                @php
                                    $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
                                    $coverUrl = $coverImage ? storage_asset($coverImage->path) : null;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="admin-property-main">
                                            <div class="admin-property-cover" @if($coverUrl) style="background: url('{{ $coverUrl }}') center/cover no-repeat;" @endif>
                                                @if (! $coverUrl)
                                                    <div class="admin-property-cover-placeholder">Foto</div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="admin-property-name">{{ $property->name }}</p>
                                                <div class="admin-property-type">{{ $property->property_type }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="admin-property-owner">{{ $property->owner?->name ?? '-' }}</p>
                                        <div class="admin-property-owner-email">{{ $property->owner?->email ?? '-' }}</div>
                                    </td>
                                    <td><div class="admin-property-city">{{ $property->city }}</div></td>
                                    <td><div class="admin-property-price">Rp {{ number_format($property->price_per_night ?? 0, 0, ',', '.') }}</div></td>
                                    <td>
                                        <span class="admin-property-status {{ $property->status === 'active' ? 'active' : ($property->status === 'pending' ? 'pending' : 'inactive') }}">
                                            {{ $property->status === 'active' ? 'Aktif' : ($property->status === 'pending' ? 'Pending' : 'Nonaktif') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="admin-property-actions">
                                            <a href="{{ route('admin.property.show', $property) }}" class="btn btn-outline-secondary admin-property-btn">Detail</a>
                                            @if ($property->status === 'pending')
                                                <form method="POST" action="{{ route('admin.property.status', $property) }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="active">
                                                    <button type="submit" class="btn btn-outline-success admin-property-btn">Setujui</button>
                                                </form>
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-danger admin-property-btn js-property-confirm-trigger"
                                                    data-property-name="{{ $property->name }}"
                                                    data-property-message="Pengajuan properti ini akan ditolak sementara dan tidak tampil ke user sampai diaktifkan kembali."
                                                    data-action="{{ route('admin.property.status', $property) }}"
                                                >
                                                    Nonaktifkan
                                                </button>
                                            @elseif ($property->status === 'active')
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-danger admin-property-btn js-property-confirm-trigger"
                                                    data-property-name="{{ $property->name }}"
                                                    data-property-message="Properti akan disembunyikan dari landing page, pencarian, dan booking baru. Riwayat booking lama tetap aman."
                                                    data-action="{{ route('admin.property.status', $property) }}"
                                                >
                                                    Nonaktifkan
                                                </button>
                                            @else
                                                <form method="POST" action="{{ route('admin.property.status', $property) }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="active">
                                                    <button type="submit" class="btn btn-outline-success admin-property-btn">Aktifkan</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="admin-property-empty">Belum ada data properti yang bisa ditampilkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @if ($properties->hasPages())
            <div class="card-footer bg-white border-0 pt-0 px-4 pb-4">
                {{ $properties->links() }}
            </div>
        @endif
    </section>
</div>

<div class="admin-property-confirm" id="propertyConfirmCard" aria-hidden="true">
    <div class="admin-property-confirm-card" role="dialog" aria-modal="false" aria-labelledby="propertyConfirmTitle">
        <div class="admin-property-confirm-head">
            <h5 id="propertyConfirmTitle">Nonaktifkan Properti</h5>
            <button type="button" class="admin-property-confirm-close" id="propertyConfirmClose" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="admin-property-confirm-body">
            <p class="admin-property-confirm-name" id="propertyConfirmName">Properti</p>
            <p class="admin-property-confirm-text" id="propertyConfirmMessage">Properti akan disembunyikan dari landing page, pencarian, dan booking baru.</p>
        </div>
        <div class="admin-property-confirm-actions">
            <button type="button" class="btn btn-light" id="propertyConfirmCancel">Batal</button>
            <form method="POST" id="propertyConfirmForm">
                @csrf
                <input type="hidden" name="status" value="inactive">
                <button type="submit" class="btn btn-danger">Nonaktifkan</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const confirmCard = document.getElementById('propertyConfirmCard');
        const confirmName = document.getElementById('propertyConfirmName');
        const confirmMessage = document.getElementById('propertyConfirmMessage');
        const confirmForm = document.getElementById('propertyConfirmForm');
        const closeBtn = document.getElementById('propertyConfirmClose');
        const cancelBtn = document.getElementById('propertyConfirmCancel');

        if (!confirmCard || !confirmName || !confirmMessage || !confirmForm) {
            return;
        }

        const closeCard = () => {
            confirmCard.classList.remove('is-open');
            confirmCard.setAttribute('aria-hidden', 'true');
        };

        const openCard = (trigger) => {
            confirmName.textContent = trigger.dataset.propertyName || 'Properti';
            confirmMessage.textContent = trigger.dataset.propertyMessage || 'Properti akan dinonaktifkan.';
            confirmForm.action = trigger.dataset.action || '';
            confirmCard.classList.add('is-open');
            confirmCard.setAttribute('aria-hidden', 'false');
        };

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('.js-property-confirm-trigger');
            if (trigger) {
                openCard(trigger);
                return;
            }
        });

        closeBtn?.addEventListener('click', closeCard);
        cancelBtn?.addEventListener('click', closeCard);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && confirmCard.classList.contains('is-open')) {
                closeCard();
            }
        });
    });
</script>
@endpush
