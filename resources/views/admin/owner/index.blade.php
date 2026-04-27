@extends('layouts.admin')

@section('title', 'Admin - Data Owner | JatimPrivateStay')

@push('styles')
<style>
    .admin-owner-page {
        max-width: 1280px;
        margin: 0 auto;
        display: grid;
        gap: 18px;
    }

    .admin-owner-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 24px 26px;
        background:
            radial-gradient(circle at top right, rgba(142, 215, 168, 0.22), transparent 34%),
            radial-gradient(circle at left center, rgba(60, 155, 111, 0.10), transparent 28%),
            linear-gradient(145deg, #ffffff 0%, #f7fcf8 52%, #edf8f1 100%);
        border: 1px solid #dcecdf;
        box-shadow: 0 18px 42px rgba(34, 79, 58, 0.08);
    }

    .admin-owner-hero::after {
        content: "";
        position: absolute;
        right: -70px;
        bottom: -80px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(142, 215, 168, 0.22) 0%, rgba(142, 215, 168, 0) 70%);
    }

    .admin-owner-kicker {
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

    .admin-owner-hero-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
    }

    .admin-owner-title {
        margin: 0 0 8px;
        font-size: clamp(30px, 3.5vw, 42px);
        line-height: 1.04;
        color: #102a43;
        letter-spacing: -0.04em;
    }

    .admin-owner-subtitle {
        margin: 0;
        max-width: 760px;
        color: #4f6a5d;
        font-size: 15px;
        line-height: 1.65;
    }

    .admin-owner-pending-link {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 16px;
        background: #ffffff;
        border: 1px solid #cfe4d8;
        color: #2f8f60;
        text-decoration: none;
        font-size: 14px;
        font-weight: 800;
        box-shadow: 0 12px 22px rgba(60, 155, 111, 0.10);
    }

    .admin-owner-pending-link .badge {
        font-size: 11px;
        padding: 6px 8px;
    }

    .admin-owner-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .admin-owner-stat {
        position: relative;
        overflow: hidden;
        border: 1px solid #d8e9de;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 14px 30px rgba(34, 79, 58, 0.07);
    }

    .admin-owner-stat::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 5px;
        background: linear-gradient(180deg, #8ed7a8, #3c9b6f);
    }

    .admin-owner-stat.is-success::before {
        background: linear-gradient(180deg, #11c876, #089a59);
    }

    .admin-owner-stat.is-danger::before {
        background: linear-gradient(180deg, #ff7b7b, #e03131);
    }

    .admin-owner-stat.is-warning::before {
        background: linear-gradient(180deg, #ffbf1f, #ee9600);
    }

    .admin-owner-stat .card-body {
        padding: 18px 18px 16px;
    }

    .admin-owner-stat-label {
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

    .admin-owner-stat-icon {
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

    .admin-owner-stat.is-success .admin-owner-stat-icon {
        background: linear-gradient(135deg, #11c876, #089a59);
        box-shadow: 0 12px 20px rgba(11, 185, 106, 0.2);
    }

    .admin-owner-stat.is-danger .admin-owner-stat-icon {
        background: linear-gradient(135deg, #ff7b7b, #e03131);
        box-shadow: 0 12px 20px rgba(224, 49, 49, 0.18);
    }

    .admin-owner-stat.is-warning .admin-owner-stat-icon {
        background: linear-gradient(135deg, #ffc83d, #f59f00);
        box-shadow: 0 12px 20px rgba(245, 159, 0, 0.18);
    }

    .admin-owner-stat-value {
        margin: 0;
        font-size: clamp(28px, 3vw, 38px);
        line-height: 1;
        color: #132947;
        font-weight: 900;
        letter-spacing: -0.05em;
    }

    .admin-owner-stat-note {
        margin: 6px 0 0;
        color: #728a7c;
        font-size: 12px;
    }

    .admin-owner-panel {
        border: 1px solid #dcecdf;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 16px 38px rgba(34, 79, 58, 0.07);
        overflow: hidden;
    }

    .admin-owner-panel .card-body {
        padding: 20px;
    }

    .admin-owner-panel-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .admin-owner-panel-head h2 {
        margin: 0 0 4px;
        font-size: 21px;
        font-weight: 800;
        color: #102a43;
    }

    .admin-owner-panel-head p {
        margin: 0;
        color: #667d70;
        font-size: 13px;
    }

    .admin-owner-filter {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(220px, 0.7fr) 180px;
        gap: 12px;
        align-items: end;
    }

    .admin-owner-field label {
        display: block;
        margin-bottom: 8px;
        color: #456555;
        font-size: 12px;
        font-weight: 700;
    }

    .admin-owner-field .form-control,
    .admin-owner-field .form-select {
        border-radius: 12px;
        border: 1px solid #d7e9de;
        background: #f7fcf8;
        min-height: 48px;
        padding: 11px 14px;
        font-size: 14px;
        color: #132947;
        box-shadow: none;
    }

    .admin-owner-field .form-control:focus,
    .admin-owner-field .form-select:focus {
        border-color: #0bb96a;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(11, 185, 106, 0.14);
    }

    .admin-owner-filter-btn {
        min-height: 48px;
        border: 0;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 800;
        background: linear-gradient(135deg, #8ed7a8, #3c9b6f);
        color: #fff;
        box-shadow: 0 14px 22px rgba(60, 155, 111, 0.22);
    }

    .admin-owner-table-wrap {
        border-radius: 18px;
        border: 1px solid #e1eee5;
        overflow: hidden;
    }

    .admin-owner-table {
        margin-bottom: 0;
        --bs-table-bg: transparent;
    }

    .admin-owner-table thead th {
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

    .admin-owner-table tbody td {
        padding: 16px 14px;
        border-color: #e3eee7;
        vertical-align: middle;
    }

    .admin-owner-table tbody tr:hover {
        background: #f7fcf8;
    }

    .admin-owner-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 240px;
    }

    .admin-owner-avatar {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #dff5e8, #c6ead5);
        color: #0f8f57;
        font-size: 16px;
        font-weight: 800;
        border: 1px solid #ddebdc;
        flex-shrink: 0;
    }

    .admin-owner-name {
        margin: 0 0 3px;
        font-size: 16px;
        font-weight: 800;
        color: #132947;
        line-height: 1.3;
    }

    .admin-owner-email {
        color: #70877a;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-owner-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .admin-owner-status::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .admin-owner-status.active {
        background: #e8f7ef;
        color: #0a9a59;
    }

    .admin-owner-status.inactive {
        background: #fff0f0;
        color: #dd3f4f;
    }

    .admin-owner-count {
        color: #20364e;
        font-size: 15px;
        font-weight: 800;
    }

    .admin-owner-date {
        color: #304861;
        font-size: 14px;
        font-weight: 700;
    }

    .admin-owner-date small {
        display: block;
        margin-top: 3px;
        color: #7a8f84;
        font-size: 11px;
        font-weight: 600;
    }

    .admin-owner-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .admin-owner-btn {
        min-width: 108px;
        border-radius: 11px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 700;
    }

    .admin-owner-empty {
        padding: 38px 18px !important;
        text-align: center;
        color: #70877a;
        font-size: 14px;
    }

    .admin-owner-modal .modal-content {
        border: 1px solid #dcebe4;
        border-radius: 22px;
        overflow: hidden;
    }

    .admin-owner-modal .modal-header,
    .admin-owner-modal .modal-footer {
        border-color: #ebf2ee;
        padding-left: 24px;
        padding-right: 24px;
    }

    .admin-owner-modal .modal-body {
        padding: 20px 24px 24px;
    }

    .admin-owner-alert {
        border: 1px solid transparent;
        border-radius: 16px;
        box-shadow: 0 12px 24px rgba(34, 79, 58, 0.08);
        margin-bottom: 0;
    }

    @media (max-width: 1199.98px) {
        .admin-owner-filter {
            grid-template-columns: 1fr 1fr;
        }

        .admin-owner-filter .admin-owner-filter-action {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 991.98px) {
        .admin-owner-hero-top {
            flex-direction: column;
        }

        .admin-owner-stats {
            grid-template-columns: 1fr;
        }

        .admin-owner-panel .card-body {
            padding: 16px;
        }

        .admin-owner-filter {
            grid-template-columns: 1fr;
        }

        .admin-owner-actions {
            justify-content: flex-start;
        }

        .admin-owner-table {
            min-width: 860px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-owner-page">
    <section class="admin-owner-hero">
        <div class="admin-owner-hero-top">
            <div>
                <span class="admin-owner-kicker">
                    <i class="bi bi-person-badge"></i>
                    Manajemen Owner
                </span>
                <h1 class="admin-owner-title">Data Owner</h1>
                <p class="admin-owner-subtitle">Pantau akun owner, kelola status aktif dan nonaktif, serta awasi listing properti yang mereka kelola dengan tampilan yang lebih rapi dan profesional.</p>
            </div>
            <a href="{{ route('admin.owner.pending') }}" class="admin-owner-pending-link">
                <i class="bi bi-hourglass-split"></i>
                Pending Approval
                <span class="badge text-bg-dark">{{ $stats['pending_requests'] }}</span>
            </a>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-success admin-owner-alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger admin-owner-alert">{{ session('error') }}</div>
    @endif

    <section class="admin-owner-stats">
        <div class="card admin-owner-stat border-0">
            <div class="card-body">
                <div class="admin-owner-stat-label">
                    <span>Total Owner</span>
                    <span class="admin-owner-stat-icon"><i class="bi bi-people"></i></span>
                </div>
                <p class="admin-owner-stat-value">{{ $stats['total'] }}</p>
                <p class="admin-owner-stat-note">Seluruh akun owner yang sudah terdaftar.</p>
            </div>
        </div>
        <div class="card admin-owner-stat is-success border-0">
            <div class="card-body">
                <div class="admin-owner-stat-label">
                    <span>Aktif</span>
                    <span class="admin-owner-stat-icon"><i class="bi bi-person-check"></i></span>
                </div>
                <p class="admin-owner-stat-value text-success">{{ $stats['active'] }}</p>
                <p class="admin-owner-stat-note">Bisa login dan mengelola properti.</p>
            </div>
        </div>
        <div class="card admin-owner-stat is-danger border-0">
            <div class="card-body">
                <div class="admin-owner-stat-label">
                    <span>Nonaktif</span>
                    <span class="admin-owner-stat-icon"><i class="bi bi-person-x"></i></span>
                </div>
                <p class="admin-owner-stat-value text-danger">{{ $stats['inactive'] }}</p>
                <p class="admin-owner-stat-note">Login diblokir dan properti ikut nonaktif.</p>
            </div>
        </div>
        <div class="card admin-owner-stat is-warning border-0">
            <div class="card-body">
                <div class="admin-owner-stat-label">
                    <span>Pending Approval</span>
                    <span class="admin-owner-stat-icon"><i class="bi bi-hourglass-top"></i></span>
                </div>
                <p class="admin-owner-stat-value text-warning">{{ $stats['pending_requests'] }}</p>
                <p class="admin-owner-stat-note">Menunggu persetujuan admin.</p>
            </div>
        </div>
    </section>

    <section class="card admin-owner-panel border-0">
        <div class="card-body">
            <div class="admin-owner-panel-head">
                <div>
                    <h2>Filter Owner</h2>
                    <p>Cari owner berdasarkan nama, email, atau status untuk mempercepat peninjauan.</p>
                </div>
            </div>

            <form class="admin-owner-filter" method="GET" action="{{ route('admin.owner') }}">
                <div class="admin-owner-field">
                    <label for="search">Cari Owner</label>
                    <input id="search" type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama atau email owner">
                </div>
                <div class="admin-owner-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                    </select>
                </div>
                <div class="admin-owner-filter-action">
                    <button type="submit" class="btn btn-dark w-100 admin-owner-filter-btn">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card admin-owner-panel border-0">
        <div class="card-body">
            <div class="admin-owner-panel-head">
                <div>
                    <h2>Daftar Owner</h2>
                    <p>Lihat ringkasan akun owner, jumlah properti, dan ubah status akun dengan aman.</p>
                </div>
            </div>

            <div class="admin-owner-table-wrap">
                <div class="table-responsive">
                    <table class="table admin-owner-table align-middle">
                        <thead>
                            <tr>
                                <th>Owner</th>
                                <th>Status</th>
                                <th>Properti</th>
                                <th>Bergabung</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($owners as $owner)
                                <tr>
                                    <td>
                                        <div class="admin-owner-profile">
                                            <div class="admin-owner-avatar">{{ strtoupper(substr($owner->name, 0, 1)) }}</div>
                                            <div>
                                                <p class="admin-owner-name">{{ $owner->name }}</p>
                                                <div class="admin-owner-email">{{ $owner->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="admin-owner-status {{ $owner->status === 'active' ? 'active' : 'inactive' }}">
                                            {{ $owner->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td><div class="admin-owner-count">{{ $owner->properties_count }} Properti</div></td>
                                    <td>
                                        <div class="admin-owner-date">
                                            {{ optional($owner->created_at)->format('d M Y') }}
                                            <small>{{ optional($owner->created_at)->format('H:i') }} WIB</small>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="admin-owner-actions">
                                            <a href="{{ route('admin.owner.show', $owner) }}" class="btn btn-outline-secondary admin-owner-btn">Detail</a>
                                            <button
                                                type="button"
                                                class="btn admin-owner-btn {{ $owner->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ownerStatusModal{{ $owner->id }}"
                                                data-bs-backdrop="false"
                                            >
                                                {{ $owner->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </div>

                                        <div class="modal fade admin-owner-modal" id="ownerStatusModal{{ $owner->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="false">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{ $owner->status === 'active' ? 'Nonaktifkan Owner' : 'Aktifkan Owner' }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        <p class="mb-2 fw-semibold">{{ $owner->name }}</p>
                                                        <p class="text-muted mb-0">
                                                            {{ $owner->status === 'active'
                                                                ? 'Owner tidak bisa login dan semua properti miliknya akan otomatis menjadi nonaktif.'
                                                                : 'Owner akan bisa login kembali, tetapi properti tetap harus diaktifkan manual oleh admin.' }}
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                        <form method="POST" action="{{ route('admin.owner.status', $owner) }}">
                                                            @csrf
                                                            <input type="hidden" name="action" value="{{ $owner->status === 'active' ? 'deactivate' : 'activate' }}">
                                                            <button type="submit" class="btn {{ $owner->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                                                                {{ $owner->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="admin-owner-empty">Belum ada data owner yang bisa ditampilkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @if ($owners->hasPages())
            <div class="card-footer bg-white border-0 pt-0 px-4 pb-4">
                {{ $owners->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
