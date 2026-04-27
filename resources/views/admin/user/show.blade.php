@extends('layouts.admin')

@section('title', 'Admin - Detail User | JatimPrivateStay')

@push('styles')
<style>
    .admin-user-detail-page {
        min-height: 100%;
        padding: 28px;
        background:
            radial-gradient(circle at top left, rgba(168, 214, 186, 0.22), transparent 28%),
            radial-gradient(circle at right top, rgba(205, 234, 214, 0.38), transparent 24%),
            linear-gradient(180deg, #f5fbf7 0%, #eef8f2 100%);
        border-radius: 28px;
    }

    .admin-user-detail-shell {
        max-width: 1320px;
        margin: 0 auto;
        display: grid;
        gap: 22px;
    }

    .admin-user-detail-hero {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 30px;
        border: 1px solid #d6eadc;
        background:
            linear-gradient(135deg, rgba(255, 255, 255, 0.96), rgba(242, 251, 245, 0.94)),
            #ffffff;
        box-shadow: 0 20px 45px rgba(52, 103, 73, 0.10);
    }

    .admin-user-detail-hero::after {
        content: "";
        position: absolute;
        right: -50px;
        top: -70px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(166, 217, 183, 0.28) 0%, rgba(166, 217, 183, 0) 68%);
        pointer-events: none;
    }

    .admin-user-detail-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
    }

    .admin-user-detail-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        margin-bottom: 20px;
        border-radius: 999px;
        border: 1px solid #cfe3d6;
        background: #ffffff;
        color: #395f49;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: 0.2s ease;
    }

    .admin-user-detail-back:hover {
        background: #f3fbf6;
        color: #1f4d33;
        border-color: #bcd8c7;
    }

    .admin-user-detail-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        margin-bottom: 14px;
        border-radius: 999px;
        background: #ebf8ef;
        color: #2f8b59;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .admin-user-detail-title {
        margin: 0;
        color: #17324d;
        font-size: clamp(32px, 3.5vw, 46px);
        line-height: 1.02;
        letter-spacing: -0.04em;
        font-weight: 900;
    }

    .admin-user-detail-email {
        margin: 12px 0 0;
        color: #597366;
        font-size: 19px;
    }

    .admin-user-detail-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    .admin-user-detail-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 999px;
        background: #f3fbf6;
        border: 1px solid #dceee2;
        color: #426351;
        font-size: 13px;
        font-weight: 700;
    }

    .admin-user-detail-actions {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .admin-user-detail-status {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 18px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.5);
    }

    .admin-user-detail-status::before {
        content: "";
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: currentColor;
    }

    .admin-user-detail-status.active {
        background: linear-gradient(135deg, #28c76f, #1b8f51);
        color: #ffffff;
    }

    .admin-user-detail-status.inactive {
        background: linear-gradient(135deg, #ffc9cf, #ef6f7c);
        color: #8a2230;
    }

    .admin-user-detail-delete {
        border: 0;
        border-radius: 14px;
        padding: 11px 18px;
        background: linear-gradient(135deg, #ff6b78, #db3344);
        color: #fff;
        font-size: 14px;
        font-weight: 800;
        box-shadow: 0 16px 28px rgba(219, 51, 68, 0.20);
    }

    .admin-user-detail-grid {
        display: grid;
        grid-template-columns: minmax(320px, 0.95fr) minmax(0, 1.75fr);
        gap: 22px;
    }

    .admin-user-detail-card {
        border: 1px solid #d8ebdf;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 18px 40px rgba(43, 89, 61, 0.08);
        overflow: hidden;
    }

    .admin-user-detail-card-body {
        padding: 24px;
    }

    .admin-user-detail-heading {
        margin: 0;
        color: #17324d;
        font-size: 19px;
        font-weight: 800;
    }

    .admin-user-detail-subheading {
        margin: 6px 0 0;
        color: #6b8476;
        font-size: 13px;
    }

    .admin-user-detail-summary {
        display: grid;
        gap: 12px;
        margin-top: 22px;
    }

    .admin-user-detail-summary-item {
        display: grid;
        grid-template-columns: 136px minmax(0, 1fr);
        gap: 12px;
        padding: 14px 16px;
        border-radius: 18px;
        background: linear-gradient(180deg, #fbfefb 0%, #f2faf4 100%);
        border: 1px solid #e3f0e7;
    }

    .admin-user-detail-summary-item dt {
        margin: 0;
        color: #4b6658;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
    }

    .admin-user-detail-summary-item dd {
        margin: 0;
        color: #17324d;
        font-size: 15px;
        font-weight: 700;
        word-break: break-word;
    }

    .admin-user-detail-panel-stack {
        display: grid;
        gap: 22px;
    }

    .admin-user-detail-table-wrap {
        margin-top: 18px;
        border: 1px solid #e0eee5;
        border-radius: 20px;
        overflow: hidden;
        background: #ffffff;
    }

    .admin-user-detail-table {
        margin-bottom: 0;
        --bs-table-bg: transparent;
    }

    .admin-user-detail-table thead th {
        padding: 16px 18px;
        border-bottom: 1px solid #dcece2;
        background: linear-gradient(180deg, #f7fcf8 0%, #eef8f2 100%);
        color: #456555;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .admin-user-detail-table tbody td {
        padding: 18px;
        border-color: #e7f0ea;
        color: #1e3651;
        font-size: 14px;
        font-weight: 600;
        vertical-align: middle;
    }

    .admin-user-detail-table tbody tr:hover {
        background: #f7fcf8;
    }

    .admin-user-detail-table-empty {
        padding: 34px 18px !important;
        color: #73897c !important;
        font-weight: 600;
    }

    .admin-user-booking-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 999px;
        background: #edf7f0;
        color: #2d7f4d;
        font-size: 12px;
        font-weight: 800;
    }

    .admin-user-booking-status::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .admin-user-detail-review-rating {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 999px;
        background: #fff7df;
        color: #c58400;
        font-size: 12px;
        font-weight: 800;
    }

    .admin-user-delete-modal .modal-content {
        border: 1px solid #dcebe4;
        border-radius: 24px;
        overflow: hidden;
    }

    .admin-user-delete-modal .modal-header,
    .admin-user-delete-modal .modal-footer {
        border-color: #ebf3ee;
        padding-left: 24px;
        padding-right: 24px;
    }

    .admin-user-delete-modal .modal-body {
        padding: 22px 24px 24px;
    }

    @media (max-width: 991.98px) {
        .admin-user-detail-page {
            padding: 18px;
            border-radius: 22px;
        }

        .admin-user-detail-hero {
            padding: 22px;
            border-radius: 24px;
        }

        .admin-user-detail-top,
        .admin-user-detail-actions {
            flex-direction: column;
            align-items: flex-start;
        }

        .admin-user-detail-grid {
            grid-template-columns: 1fr;
        }

        .admin-user-detail-table {
            min-width: 620px;
        }
    }

    @media (max-width: 575.98px) {
        .admin-user-detail-page {
            padding: 14px;
        }

        .admin-user-detail-title {
            font-size: 30px;
        }

        .admin-user-detail-summary-item {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .admin-user-detail-card-body {
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-user-detail-page">
    <div class="admin-user-detail-shell">
        <section class="admin-user-detail-hero">
            <div class="admin-user-detail-top">
                <div>
                    <a href="{{ route('admin.user') }}" class="admin-user-detail-back">
                        <i class="bi bi-arrow-left"></i>
                        Kembali ke Data User
                    </a>
                    <span class="admin-user-detail-kicker">
                        <i class="bi bi-person-vcard"></i>
                        Detail Customer
                    </span>
                    <h1 class="admin-user-detail-title">{{ $user->name }}</h1>
                    <p class="admin-user-detail-email">{{ $user->email }}</p>

                    <div class="admin-user-detail-meta">
                        <span class="admin-user-detail-chip">
                            <i class="bi bi-calendar3"></i>
                            Bergabung {{ optional($user->created_at)->format('d M Y') }}
                        </span>
                        <span class="admin-user-detail-chip">
                            <i class="bi bi-journal-check"></i>
                            {{ $user->bookings->count() }} Booking
                        </span>
                        <span class="admin-user-detail-chip">
                            <i class="bi bi-star"></i>
                            {{ $user->propertyReviews->count() }} Review
                        </span>
                    </div>
                </div>

                <div class="admin-user-detail-actions">
                    <span class="admin-user-detail-status {{ $user->status === 'active' ? 'active' : 'inactive' }}">
                        {{ $user->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    <button type="button" class="admin-user-detail-delete" data-bs-toggle="modal" data-bs-target="#deleteUserModal">
                        Hapus Akun
                    </button>
                </div>
            </div>
        </section>

        <section class="admin-user-detail-grid">
            <article class="admin-user-detail-card">
                <div class="admin-user-detail-card-body">
                    <h2 class="admin-user-detail-heading">Informasi Akun</h2>
                    <p class="admin-user-detail-subheading">Ringkasan data customer dengan tampilan yang lebih mudah dibaca.</p>

                    <dl class="admin-user-detail-summary">
                        <div class="admin-user-detail-summary-item">
                            <dt>Nama</dt>
                            <dd>{{ $user->name }}</dd>
                        </div>
                        <div class="admin-user-detail-summary-item">
                            <dt>Email</dt>
                            <dd>{{ $user->email }}</dd>
                        </div>
                        <div class="admin-user-detail-summary-item">
                            <dt>Telepon</dt>
                            <dd>{{ $user->phone ?: '-' }}</dd>
                        </div>
                        <div class="admin-user-detail-summary-item">
                            <dt>Bergabung</dt>
                            <dd>{{ optional($user->created_at)->format('d M Y H:i') }} WIB</dd>
                        </div>
                        <div class="admin-user-detail-summary-item">
                            <dt>Total Booking</dt>
                            <dd>{{ $user->bookings->count() }}</dd>
                        </div>
                        <div class="admin-user-detail-summary-item">
                            <dt>Total Review</dt>
                            <dd>{{ $user->propertyReviews->count() }}</dd>
                        </div>
                    </dl>
                </div>
            </article>

            <div class="admin-user-detail-panel-stack">
                <article class="admin-user-detail-card">
                    <div class="admin-user-detail-card-body">
                        <h2 class="admin-user-detail-heading">Riwayat Booking</h2>
                        <p class="admin-user-detail-subheading">Pantau histori transaksi customer secara ringkas dan bersih.</p>

                        <div class="admin-user-detail-table-wrap">
                            <div class="table-responsive">
                                <table class="table admin-user-detail-table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Properti</th>
                                            <th>Check-in</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($user->bookings as $booking)
                                            <tr>
                                                <td>{{ $booking->property?->name ?? '-' }}</td>
                                                <td>{{ optional($booking->checkin_datetime)->format('d M Y H:i') ?? '-' }}</td>
                                                <td>
                                                    <span class="admin-user-booking-status">
                                                        {{ ucfirst($booking->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center admin-user-detail-table-empty">Belum ada booking.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="admin-user-detail-card">
                    <div class="admin-user-detail-card-body">
                        <h2 class="admin-user-detail-heading">Review Properti</h2>
                        <p class="admin-user-detail-subheading">Daftar review yang pernah ditinggalkan customer pada properti.</p>

                        <div class="admin-user-detail-table-wrap">
                            <div class="table-responsive">
                                <table class="table admin-user-detail-table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Properti</th>
                                            <th>Rating</th>
                                            <th>Komentar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($user->propertyReviews as $review)
                                            <tr>
                                                <td>{{ $review->property?->name ?? '-' }}</td>
                                                <td>
                                                    <span class="admin-user-detail-review-rating">
                                                        <i class="bi bi-star-fill"></i>
                                                        {{ $review->rating }}/5
                                                    </span>
                                                </td>
                                                <td>{{ $review->comment ?: '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center admin-user-detail-table-empty">Belum ada review.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </div>
</div>

<div class="modal fade admin-user-delete-modal" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Akun User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="fw-semibold mb-2">{{ $user->name }}</p>
                <p class="text-muted mb-0">
                    Tindakan ini menghapus akun customer secara permanen beserta data terkait yang terhubung lewat relasi database.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('admin.user.destroy', $user) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
