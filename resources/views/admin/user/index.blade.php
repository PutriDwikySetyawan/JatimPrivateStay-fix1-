@extends('layouts.admin')

@section('title', 'Admin - Data User | JatimPrivateStay')

@push('styles')
<style>
    .admin-user-page {
        max-width: 1280px;
        margin: 0 auto;
        display: grid;
        gap: 16px;
    }

    .admin-user-hero {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 22px 24px;
        background:
            radial-gradient(circle at top right, rgba(142, 215, 168, 0.24), transparent 34%),
            radial-gradient(circle at left center, rgba(60, 155, 111, 0.10), transparent 28%),
            linear-gradient(145deg, #ffffff 0%, #f7fcf8 54%, #edf8f1 100%);
        border: 1px solid #dcecdf;
        box-shadow: 0 22px 50px rgba(34, 79, 58, 0.10);
    }

    .admin-user-hero::after {
        content: "";
        position: absolute;
        right: -70px;
        bottom: -80px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(142, 215, 168, 0.22) 0%, rgba(142, 215, 168, 0) 68%);
    }

    .admin-user-kicker {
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

    .admin-user-title {
        margin: 0 0 8px;
        font-size: clamp(28px, 3.2vw, 38px);
        line-height: 1.02;
        color: #102a43;
        letter-spacing: -0.04em;
    }

    .admin-user-subtitle {
        margin: 0;
        max-width: 720px;
        color: #4f6a5d;
        font-size: 15px;
        line-height: 1.6;
    }

    .admin-user-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .admin-user-stat {
        position: relative;
        overflow: hidden;
        border: 1px solid #d8e9de;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 16px 36px rgba(34, 79, 58, 0.08);
    }

    .admin-user-stat .card-body {
        padding: 18px 18px 16px;
    }

    .admin-user-stat::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 6px;
        background: linear-gradient(180deg, #8ed7a8, #3c9b6f);
    }

    .admin-user-stat.is-neutral::before {
        background: linear-gradient(180deg, #8ed7a8, #3c9b6f);
    }

    .admin-user-stat.is-danger::before {
        background: linear-gradient(180deg, #ff6b6b, #e03131);
    }

    .admin-user-stat-label {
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

    .admin-user-stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: #fff;
        box-shadow: 0 14px 24px rgba(60, 155, 111, 0.24);
        background: linear-gradient(135deg, #8ed7a8, #3c9b6f);
    }

    .admin-user-stat.is-success .admin-user-stat-icon {
        background: linear-gradient(135deg, #11c876, #089a59);
        box-shadow: 0 14px 24px rgba(11, 185, 106, 0.22);
    }

    .admin-user-stat.is-danger .admin-user-stat-icon {
        background: linear-gradient(135deg, #ff7b7b, #e03131);
        box-shadow: 0 14px 24px rgba(224, 49, 49, 0.18);
    }

    .admin-user-stat-value {
        margin: 0;
        font-size: clamp(30px, 3vw, 40px);
        line-height: 1;
        color: #132947;
        font-weight: 900;
        letter-spacing: -0.05em;
    }

    .admin-user-stat-note {
        margin: 6px 0 0;
        color: #728a7c;
        font-size: 12px;
    }

    .admin-user-panel {
        border: 1px solid #dcecdf;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 18px 42px rgba(34, 79, 58, 0.08);
        overflow: hidden;
    }

    .admin-user-panel .card-body {
        padding: 18px;
    }

    .admin-user-panel-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
    }

    .admin-user-panel-head h2 {
        margin: 0 0 4px;
        font-size: 20px;
        font-weight: 800;
        color: #102a43;
    }

    .admin-user-panel-head p {
        margin: 0;
        color: #667d70;
        font-size: 13px;
    }

    .admin-user-filter {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(220px, 0.7fr) 180px;
        gap: 12px;
        align-items: end;
    }

    .admin-user-field label {
        display: block;
        margin-bottom: 8px;
        color: #456555;
        font-size: 12px;
        font-weight: 700;
    }

    .admin-user-field .form-control,
    .admin-user-field .form-select {
        border-radius: 12px;
        border: 1px solid #d7e9de;
        background: #f7fcf8;
        min-height: 48px;
        padding: 11px 14px;
        font-size: 14px;
        color: #132947;
        box-shadow: none;
    }

    .admin-user-field .form-control:focus,
    .admin-user-field .form-select:focus {
        border-color: #0bb96a;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(11, 185, 106, 0.14);
    }

    .admin-user-filter-btn {
        min-height: 48px;
        border: 0;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 800;
        background: linear-gradient(135deg, #8ed7a8, #3c9b6f);
        color: #fff;
        box-shadow: 0 16px 26px rgba(60, 155, 111, 0.22);
    }

    .admin-user-table-wrap {
        border-radius: 16px;
        border: 1px solid #e1eee5;
        overflow: hidden;
    }

    .admin-user-table {
        margin-bottom: 0;
        --bs-table-bg: transparent;
    }

    .admin-user-table thead th {
        padding: 14px 14px;
        background: linear-gradient(180deg, #f7fbf8 0%, #eef8f2 100%);
        border-bottom: 1px solid #dcebe2;
        color: #476556;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        vertical-align: middle;
    }

    .admin-user-table tbody td {
        padding: 14px 14px;
        border-color: #e3eee7;
        vertical-align: middle;
    }

    .admin-user-table tbody tr {
        transition: transform 0.18s ease, background-color 0.18s ease;
    }

    .admin-user-table tbody tr:hover {
        background: #f7fcf8;
    }

    .admin-user-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 220px;
    }

    .admin-user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #dff5e8, #c6ead5);
        color: #168a58;
        font-size: 15px;
        font-weight: 800;
        border: 1px solid #cfe7d9;
        flex-shrink: 0;
    }

    .admin-user-name {
        margin: 0 0 2px;
        font-size: 16px;
        font-weight: 800;
        color: #132947;
        line-height: 1.2;
    }

    .admin-user-role {
        color: #70877a;
        font-size: 12px;
        font-weight: 600;
    }

    .admin-user-email {
        color: #21364f;
        font-size: 14px;
        font-weight: 600;
    }

    .admin-user-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.01em;
    }

    .admin-user-status::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        box-shadow: 0 0 0 4px rgba(0, 0, 0, 0.04);
    }

    .admin-user-status.active {
        background: #e8f7ef;
        color: #0a9a59;
    }

    .admin-user-status.inactive {
        background: #fff0f0;
        color: #dd3f4f;
    }

    .admin-user-date {
        color: #304861;
        font-size: 14px;
        font-weight: 700;
    }

    .admin-user-date small {
        display: block;
        margin-top: 3px;
        color: #7a8f84;
        font-size: 11px;
        font-weight: 600;
    }

    .admin-user-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .admin-user-btn {
        min-width: 108px;
        border-radius: 11px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 700;
    }

    .admin-user-btn.btn-outline-secondary {
        border-color: #cfdde7;
        color: #21364f;
        background: #ffffff;
    }

    .admin-user-btn.btn-outline-secondary:hover {
        border-color: #21364f;
        background: #f7fbff;
        color: #132947;
    }

    .admin-user-btn.btn-outline-danger {
        border-color: #ffb7bf;
        color: #df4251;
        background: #fffafa;
    }

    .admin-user-btn.btn-outline-success {
        border-color: #98dfba;
        color: #0a9a59;
        background: #f7fffa;
    }

    .admin-user-btn.btn-danger-soft {
        border-color: #f4c2c7;
        color: #c92a3a;
        background: #fff5f5;
    }

    .admin-user-btn.btn-danger-soft:hover {
        border-color: #e03131;
        background: #ffe3e3;
        color: #a51122;
    }

    .admin-user-empty {
        padding: 34px 18px !important;
        text-align: center;
        color: #70877a;
        font-size: 14px;
    }

    .admin-user-modal .modal-content {
        border: 1px solid #dcebe4;
        border-radius: 24px;
        overflow: hidden;
    }

    .admin-user-modal .modal-header,
    .admin-user-modal .modal-footer {
        border-color: #ebf2ee;
        padding-left: 24px;
        padding-right: 24px;
    }

    .admin-user-modal .modal-body {
        padding: 20px 24px 24px;
    }

    .admin-user-modal .modal-title {
        font-weight: 800;
        color: #132947;
    }

    .admin-user-modal-name {
        margin-bottom: 10px;
        font-size: 18px;
        font-weight: 800;
        color: #132947;
    }

    .admin-user-alert {
        border: 1px solid transparent;
        border-radius: 16px;
        box-shadow: 0 12px 24px rgba(34, 79, 58, 0.08);
    }

    @media (max-width: 1199.98px) {
        .admin-user-filter {
            grid-template-columns: 1fr 1fr;
        }

        .admin-user-filter .admin-user-filter-action {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 991.98px) {
        .admin-user-page {
            gap: 18px;
        }

        .admin-user-hero {
            padding: 18px 18px;
            border-radius: 18px;
        }

        .admin-user-stats {
            grid-template-columns: 1fr;
        }

        .admin-user-panel .card-body {
            padding: 16px;
        }

        .admin-user-filter {
            grid-template-columns: 1fr;
        }

        .admin-user-actions {
            justify-content: flex-start;
        }

        .admin-user-btn {
            min-width: 0;
        }

        .admin-user-table {
            min-width: 860px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-user-page">
    <section class="admin-user-hero">
        <span class="admin-user-kicker">
            <i class="bi bi-people-fill"></i>
            Manajemen Customer
        </span>
        <h1 class="admin-user-title">Data User</h1>
        <p class="admin-user-subtitle">Kelola akun customer dengan tampilan yang lebih terstruktur, aman, dan nyaman dipantau. Status akun tetap menggunakan soft-disable agar histori booking maupun review tetap terjaga.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success admin-user-alert mb-0">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger admin-user-alert mb-0">{{ session('error') }}</div>
    @endif

    <section class="admin-user-stats">
        <div class="card admin-user-stat is-neutral border-0">
            <div class="card-body">
                <div class="admin-user-stat-label">
                    <span>Total User</span>
                    <span class="admin-user-stat-icon"><i class="bi bi-people"></i></span>
                </div>
                <p class="admin-user-stat-value">{{ $stats['total'] }}</p>
                <p class="admin-user-stat-note">Seluruh customer yang terdaftar di sistem.</p>
            </div>
        </div>

        <div class="card admin-user-stat is-success border-0">
            <div class="card-body">
                <div class="admin-user-stat-label">
                    <span>Aktif</span>
                    <span class="admin-user-stat-icon"><i class="bi bi-person-check"></i></span>
                </div>
                <p class="admin-user-stat-value text-success">{{ $stats['active'] }}</p>
                <p class="admin-user-stat-note">Dapat login, booking, dan memberi review.</p>
            </div>
        </div>

        <div class="card admin-user-stat is-danger border-0">
            <div class="card-body">
                <div class="admin-user-stat-label">
                    <span>Nonaktif</span>
                    <span class="admin-user-stat-icon"><i class="bi bi-person-x"></i></span>
                </div>
                <p class="admin-user-stat-value text-danger">{{ $stats['inactive'] }}</p>
                <p class="admin-user-stat-note">Akses login dan transaksi dibatasi sementara.</p>
            </div>
        </div>
    </section>

    <section class="card admin-user-panel border-0">
        <div class="card-body">
            <div class="admin-user-panel-head">
                <div>
                    <h2>Filter Data User</h2>
                    <p>Cari customer berdasarkan nama, email, atau status akun untuk mempercepat monitoring.</p>
                </div>
            </div>

            <form class="admin-user-filter" method="GET" action="{{ route('admin.user') }}">
                <div class="admin-user-field">
                    <label for="search">Cari User</label>
                    <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama atau email customer">
                </div>
                <div class="admin-user-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                    </select>
                </div>
                <div class="admin-user-filter-action">
                    <button type="submit" class="btn btn-dark w-100 admin-user-filter-btn">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card admin-user-panel border-0">
        <div class="card-body">
            <div class="admin-user-panel-head">
                <div>
                    <h2>Daftar Customer</h2>
                    <p>Lihat detail akun, cek status aktif, dan hapus akun customer bila memang sudah tidak diperlukan.</p>
                </div>
            </div>

            <div class="admin-user-table-wrap">
                <div class="table-responsive">
                    <table class="table admin-user-table align-middle">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Bergabung</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="admin-user-profile">
                                            <div class="admin-user-avatar">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="admin-user-name">{{ $user->name }}</p>
                                                <div class="admin-user-role">Customer</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="admin-user-email">{{ $user->email }}</div>
                                    </td>
                                    <td>
                                        <span class="admin-user-status {{ $user->status === 'active' ? 'active' : 'inactive' }}">
                                            {{ $user->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="admin-user-date">
                                            {{ optional($user->created_at)->format('d M Y') }}
                                            <small>{{ optional($user->created_at)->format('H:i') }} WIB</small>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="admin-user-actions">
                                            <a href="{{ route('admin.user.show', $user) }}" class="btn btn-outline-secondary admin-user-btn">Detail</a>
                                            <button
                                                type="button"
                                                class="btn admin-user-btn btn-danger-soft"
                                                data-bs-toggle="modal"
                                                data-bs-target="#userDeleteModal{{ $user->id }}"
                                                data-bs-backdrop="false"
                                            >
                                                Hapus
                                            </button>
                                        </div>

                                        <div class="modal fade admin-user-modal" id="userDeleteModal{{ $user->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="false">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Hapus Akun User</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        <div class="admin-user-modal-name">{{ $user->name }}</div>
                                                        <p class="text-muted mb-0">
                                                            Akun ini akan dihapus permanen. Data terkait seperti wishlist, booking, dan review customer juga ikut terhapus sesuai relasi sistem.
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                        <form method="POST" action="{{ route('admin.user.destroy', $user) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                Ya, Hapus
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
                                    <td colspan="5" class="admin-user-empty">Belum ada data customer yang bisa ditampilkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @if ($users->hasPages())
            <div class="card-footer bg-white border-0 pt-0 px-4 pb-4">
                {{ $users->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
