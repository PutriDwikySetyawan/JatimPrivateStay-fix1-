@extends('layouts.admin')

@push('styles')
<style>
    .admin-owner-detail-page {
        max-width: 1280px;
        margin: 0 auto;
        display: grid;
        gap: 20px;
    }

    .admin-owner-detail-hero {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        padding: 28px 30px;
        background:
            radial-gradient(circle at top right, rgba(255, 191, 31, 0.14), transparent 30%),
            linear-gradient(145deg, #ffffff 0%, #fbfdfb 56%, #eef8f2 100%);
        border: 1px solid #deebe2;
        box-shadow: 0 20px 44px rgba(40, 52, 67, 0.08);
    }

    .admin-owner-detail-hero-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
    }

    .admin-owner-detail-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 9px 14px;
        border-radius: 999px;
        border: 1px solid #d7e8df;
        background: #ffffff;
        color: #20364e;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .admin-owner-detail-title {
        margin: 0 0 8px;
        font-size: clamp(30px, 3.4vw, 44px);
        line-height: 1;
        color: #102a43;
        letter-spacing: -0.04em;
    }

    .admin-owner-detail-subtitle {
        margin: 0;
        color: #60758c;
        font-size: 17px;
    }

    .admin-owner-detail-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .admin-owner-detail-status::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .admin-owner-detail-status.active {
        background: #e8f7ef;
        color: #0a9a59;
    }

    .admin-owner-detail-status.inactive {
        background: #fff0f0;
        color: #dd3f4f;
    }

    .admin-owner-detail-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .admin-owner-detail-stat {
        border: 1px solid #dbe9e2;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 14px 30px rgba(19, 41, 71, 0.07);
        min-height: 148px;
    }

    .admin-owner-detail-stat .card-body {
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }

    .admin-owner-detail-stat small {
        display: block;
        margin-bottom: 14px;
        color: #607085;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .admin-owner-detail-stat strong {
        font-size: 40px;
        line-height: 1;
        font-weight: 900;
        color: #132947;
        letter-spacing: -0.04em;
    }

    .admin-owner-detail-grid > [class*="col-"] {
        display: flex;
    }

    .admin-owner-detail-panel {
        border: 1px solid #dbe9e2;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 16px 38px rgba(19, 41, 71, 0.07);
        overflow: hidden;
        width: 100%;
    }

    .admin-owner-detail-panel .card-body {
        padding: 24px;
    }

    .admin-owner-detail-panel h2 {
        margin: 0 0 6px;
        font-size: 22px;
        font-weight: 800;
        color: #102a43;
    }

    .admin-owner-detail-muted {
        margin: 0 0 20px;
        color: #6d7f94;
        font-size: 14px;
        line-height: 1.6;
    }

    .admin-owner-info {
        display: grid;
        gap: 14px;
    }

    .admin-owner-info-item {
        border-radius: 18px;
        border: 1px solid #e5efea;
        background: #f9fcfa;
        padding: 16px 18px;
    }

    .admin-owner-info-item span {
        display: block;
        margin-bottom: 6px;
        color: #708197;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .admin-owner-info-item strong {
        color: #17314d;
        font-size: 16px;
        font-weight: 800;
        word-break: break-word;
    }

    .admin-owner-property-table-wrap {
        border-radius: 18px;
        border: 1px solid #e3eee8;
        overflow: hidden;
        background: #fff;
    }

    .admin-owner-property-table {
        margin-bottom: 0;
        --bs-table-bg: transparent;
    }

    .admin-owner-property-table thead th {
        padding: 16px 18px;
        background: linear-gradient(180deg, #f8fbfd 0%, #eef5f2 100%);
        border-bottom: 1px solid #dcebe4;
        color: #425a74;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .admin-owner-property-table tbody td {
        padding: 16px 18px;
        border-color: #e6efea;
        vertical-align: middle;
    }

    .admin-owner-property-name {
        color: #132947;
        font-size: 15px;
        font-weight: 800;
    }

    .admin-owner-property-city {
        color: #20364e;
        font-size: 14px;
        font-weight: 700;
    }

    .admin-owner-property-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .admin-owner-property-status::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .admin-owner-property-status.active {
        background: #e8f7ef;
        color: #0a9a59;
    }

    .admin-owner-property-status.pending {
        background: #fff5df;
        color: #d98a00;
    }

    .admin-owner-property-status.inactive {
        background: #fff0f0;
        color: #dd3f4f;
    }

    .admin-owner-detail-empty {
        padding: 42px 18px !important;
        text-align: center;
        color: #708197;
        font-size: 14px;
    }

    @media (max-width: 991.98px) {
        .admin-owner-detail-page {
            gap: 16px;
        }

        .admin-owner-detail-hero {
            padding: 22px 20px;
            border-radius: 22px;
        }

        .admin-owner-detail-hero-top {
            flex-direction: column;
        }

        .admin-owner-detail-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .admin-owner-property-table {
            min-width: 700px;
        }
    }

    @media (max-width: 575.98px) {
        .admin-owner-detail-stats {
            grid-template-columns: 1fr;
        }

        .admin-owner-detail-panel .card-body {
            padding: 20px;
        }

        .admin-owner-detail-title {
            font-size: 34px;
        }
    }
</style>
@endpush

@section('title', 'Admin - Detail Owner | JatimPrivateStay')

@section('content')
<div class="admin-owner-detail-page">
    <section class="admin-owner-detail-hero">
        <div class="admin-owner-detail-hero-top">
            <div>
                <a href="{{ route('admin.owner') }}" class="admin-owner-detail-back">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Data Owner
                </a>
                <h1 class="admin-owner-detail-title">{{ $owner->name }}</h1>
                <p class="admin-owner-detail-subtitle">{{ $owner->email }}</p>
            </div>
            <span class="admin-owner-detail-status {{ $owner->status === 'active' ? 'active' : 'inactive' }}">
                {{ $owner->status === 'active' ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
    </section>

    <section class="admin-owner-detail-stats">
        <div class="card admin-owner-detail-stat border-0">
            <div class="card-body">
                <small>Total Properti</small>
                <strong>{{ $propertyStats['total'] }}</strong>
            </div>
        </div>
        <div class="card admin-owner-detail-stat border-0">
            <div class="card-body">
                <small>Aktif</small>
                <strong class="text-success">{{ $propertyStats['active'] }}</strong>
            </div>
        </div>
        <div class="card admin-owner-detail-stat border-0">
            <div class="card-body">
                <small>Pending</small>
                <strong class="text-warning">{{ $propertyStats['pending'] }}</strong>
            </div>
        </div>
        <div class="card admin-owner-detail-stat border-0">
            <div class="card-body">
                <small>Nonaktif</small>
                <strong class="text-danger">{{ $propertyStats['inactive'] }}</strong>
            </div>
        </div>
    </section>

    <div class="row g-4 admin-owner-detail-grid">
        <div class="col-lg-5">
            <section class="card admin-owner-detail-panel border-0 h-100">
                <div class="card-body">
                    <h2>Informasi Owner</h2>
                    <p class="admin-owner-detail-muted">Ringkasan akun owner yang sedang Anda tinjau.</p>

                    <div class="admin-owner-info">
                        <div class="admin-owner-info-item">
                            <span>Nama</span>
                            <strong>{{ $owner->name }}</strong>
                        </div>
                        <div class="admin-owner-info-item">
                            <span>Email</span>
                            <strong>{{ $owner->email }}</strong>
                        </div>
                        <div class="admin-owner-info-item">
                            <span>Status</span>
                            <strong>{{ $owner->status === 'active' ? 'Aktif' : 'Nonaktif' }}</strong>
                        </div>
                        <div class="admin-owner-info-item">
                            <span>Bergabung</span>
                            <strong>{{ optional($owner->created_at)->format('d M Y H:i') }} WIB</strong>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="card admin-owner-detail-panel border-0">
                <div class="card-body">
                    <h2>Daftar Properti Owner</h2>
                    <p class="admin-owner-detail-muted">Semua properti milik owner ini beserta status tampilnya di platform.</p>

                    <div class="admin-owner-property-table-wrap">
                        <div class="table-responsive">
                            <table class="table admin-owner-property-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Nama Properti</th>
                                        <th>Kota</th>
                                        <th>Status</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($owner->properties as $property)
                                        <tr>
                                            <td><div class="admin-owner-property-name">{{ $property->name }}</div></td>
                                            <td><div class="admin-owner-property-city">{{ $property->city }}</div></td>
                                            <td>
                                                <span class="admin-owner-property-status {{ $property->status === 'active' ? 'active' : ($property->status === 'pending' ? 'pending' : 'inactive') }}">
                                                    {{ ucfirst($property->status) }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.property.show', $property) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="admin-owner-detail-empty">Owner ini belum memiliki properti.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
