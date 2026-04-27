@extends('layouts.admin')

@section('title', 'Admin - Booking | Jatim Private Stay')

@push('styles')
<style>
    .admin-booking-page {
        max-width: 1320px;
        margin: 0 auto;
        display: grid;
        gap: 18px;
    }

    .admin-booking-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 24px 26px;
        background:
            radial-gradient(circle at top right, rgba(142, 215, 168, 0.24), transparent 32%),
            radial-gradient(circle at left center, rgba(60, 155, 111, 0.10), transparent 26%),
            linear-gradient(145deg, #ffffff 0%, #f7fcf8 52%, #edf8f1 100%);
        border: 1px solid #dcecdf;
        box-shadow: 0 18px 42px rgba(34, 79, 58, 0.08);
    }

    .admin-booking-hero::after {
        content: "";
        position: absolute;
        right: -80px;
        bottom: -90px;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(142, 215, 168, 0.22) 0%, rgba(142, 215, 168, 0) 70%);
    }

    .admin-booking-kicker {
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

    .admin-booking-title {
        margin: 0 0 8px;
        font-size: clamp(30px, 3.5vw, 42px);
        line-height: 1.04;
        color: #102a43;
        letter-spacing: -0.04em;
    }

    .admin-booking-subtitle {
        margin: 0;
        max-width: 760px;
        color: #4f6a5d;
        font-size: 15px;
        line-height: 1.65;
    }

    .admin-booking-alert {
        margin-bottom: 0;
        border-radius: 16px;
        border: 1px solid transparent;
        box-shadow: 0 12px 24px rgba(34, 79, 58, 0.08);
    }

    .admin-booking-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
    }

    .admin-booking-stat {
        position: relative;
        overflow: hidden;
        border: 1px solid #d8e9de;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 14px 30px rgba(34, 79, 58, 0.07);
    }

    .admin-booking-stat::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 5px;
        background: linear-gradient(180deg, #8ed7a8, #3c9b6f);
    }

    .admin-booking-stat.is-warning::before {
        background: linear-gradient(180deg, #ffbf1f, #ee9600);
    }

    .admin-booking-stat.is-success::before {
        background: linear-gradient(180deg, #11c876, #089a59);
    }

    .admin-booking-stat.is-primary::before {
        background: linear-gradient(180deg, #4c6fff, #3150d4);
    }

    .admin-booking-stat.is-secondary::before {
        background: linear-gradient(180deg, #9aa5b1, #6b7785);
    }

    .admin-booking-stat .card-body {
        padding: 18px 18px 16px;
    }

    .admin-booking-stat-label {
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

    .admin-booking-stat-icon {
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

    .admin-booking-stat.is-warning .admin-booking-stat-icon {
        background: linear-gradient(135deg, #ffc83d, #f59f00);
        box-shadow: 0 12px 20px rgba(245, 159, 0, 0.18);
    }

    .admin-booking-stat.is-success .admin-booking-stat-icon {
        background: linear-gradient(135deg, #11c876, #089a59);
        box-shadow: 0 12px 20px rgba(11, 185, 106, 0.2);
    }

    .admin-booking-stat.is-primary .admin-booking-stat-icon {
        background: linear-gradient(135deg, #4c6fff, #3150d4);
        box-shadow: 0 12px 20px rgba(49, 80, 212, 0.18);
    }

    .admin-booking-stat.is-secondary .admin-booking-stat-icon {
        background: linear-gradient(135deg, #9aa5b1, #6b7785);
        box-shadow: 0 12px 20px rgba(107, 119, 133, 0.18);
    }

    .admin-booking-stat-value {
        margin: 0;
        font-size: clamp(28px, 3vw, 38px);
        line-height: 1;
        color: #132947;
        font-weight: 900;
        letter-spacing: -0.05em;
    }

    .admin-booking-stat-note {
        margin: 6px 0 0;
        color: #728a7c;
        font-size: 12px;
    }

    .admin-booking-panel {
        border: 1px solid #dcecdf;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 16px 38px rgba(34, 79, 58, 0.07);
        overflow: hidden;
    }

    .admin-booking-panel .card-body {
        padding: 20px;
    }

    .admin-booking-panel-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .admin-booking-panel-head h2 {
        margin: 0 0 4px;
        font-size: 21px;
        font-weight: 800;
        color: #102a43;
    }

    .admin-booking-panel-head p {
        margin: 0;
        color: #667d70;
        font-size: 13px;
    }

    .admin-booking-filter {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(210px, 0.8fr) 150px 150px;
        gap: 12px;
        align-items: end;
    }

    .admin-booking-field label {
        display: block;
        margin-bottom: 8px;
        color: #456555;
        font-size: 12px;
        font-weight: 700;
    }

    .admin-booking-field .form-control,
    .admin-booking-field .form-select {
        border-radius: 12px;
        border: 1px solid #d7e9de;
        background: #f7fcf8;
        min-height: 48px;
        padding: 11px 14px;
        font-size: 14px;
        color: #132947;
        box-shadow: none;
    }

    .admin-booking-field .form-control:focus,
    .admin-booking-field .form-select:focus {
        border-color: #0bb96a;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(11, 185, 106, 0.14);
    }

    .admin-booking-filter-btn,
    .admin-booking-reset-btn {
        min-height: 48px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 800;
    }

    .admin-booking-filter-btn {
        border: 0;
        background: linear-gradient(135deg, #8ed7a8, #3c9b6f);
        color: #fff;
        box-shadow: 0 14px 22px rgba(60, 155, 111, 0.22);
    }

    .admin-booking-reset-btn {
        border-color: #cfe4d8;
        color: #2f8f60;
        background: #fff;
    }

    .admin-booking-table-wrap {
        border-radius: 18px;
        border: 1px solid #e1eee5;
        overflow: hidden;
    }

    .admin-booking-table {
        margin-bottom: 0;
        --bs-table-bg: transparent;
    }

    .admin-booking-table thead th {
        padding: 14px;
        background: linear-gradient(180deg, #f7fbf8 0%, #eef8f2 100%);
        border-bottom: 1px solid #dcebe2;
        color: #476556;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        vertical-align: middle;
        white-space: nowrap;
    }

    .admin-booking-table tbody td {
        padding: 16px 14px;
        border-color: #e3eee7;
        vertical-align: middle;
    }

    .admin-booking-table tbody tr:hover {
        background: #f7fcf8;
    }

    .admin-booking-id {
        color: #132947;
        font-size: 14px;
        font-weight: 800;
    }

    .admin-booking-person {
        min-width: 170px;
    }

    .admin-booking-person-name {
        margin: 0 0 3px;
        color: #132947;
        font-size: 15px;
        font-weight: 800;
    }

    .admin-booking-person-sub {
        color: #70877a;
        font-size: 12px;
        font-weight: 600;
    }

    .admin-booking-property {
        min-width: 190px;
    }

    .admin-booking-date {
        color: #20364e;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.35;
    }

    .admin-booking-date small {
        display: block;
        margin-top: 3px;
        color: #7a8f84;
        font-size: 11px;
        font-weight: 600;
    }

    .admin-booking-night,
    .admin-booking-booked-at {
        color: #20364e;
        font-size: 14px;
        font-weight: 700;
    }

    .admin-booking-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .admin-booking-status::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .admin-booking-status.pending {
        background: #fff5df;
        color: #d98a00;
    }

    .admin-booking-status.success {
        background: #e8f7ef;
        color: #0a9a59;
    }

    .admin-booking-status.completed {
        background: #eef2ff;
        color: #3d5af1;
    }

    .admin-booking-status.danger {
        background: #fff0f0;
        color: #dd3f4f;
    }

    .admin-booking-status.secondary {
        background: #f1f4f7;
        color: #6b7785;
    }

    .admin-booking-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .admin-booking-btn {
        min-width: 94px;
        border-radius: 11px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 700;
    }

    .admin-booking-empty {
        padding: 38px 18px !important;
        text-align: center;
        color: #708197;
        font-size: 14px;
    }

    @media (max-width: 1399.98px) {
        .admin-booking-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 1199.98px) {
        .admin-booking-filter {
            grid-template-columns: 1fr 1fr;
        }

        .admin-booking-filter .admin-booking-filter-action,
        .admin-booking-filter .admin-booking-reset-action {
            grid-column: span 1;
        }
    }

    @media (max-width: 991.98px) {
        .admin-booking-stats {
            grid-template-columns: 1fr;
        }

        .admin-booking-panel .card-body {
            padding: 16px;
        }

        .admin-booking-filter {
            grid-template-columns: 1fr;
        }

        .admin-booking-table {
            min-width: 1180px;
        }
    }
</style>
@endpush

@section('content')
    <div class="admin-page-shell admin-booking-page">
        <section class="admin-booking-hero">
            <span class="admin-booking-kicker">
                <i class="bi bi-journal-check"></i>
                Monitoring Transaksi
            </span>
            <h1 class="admin-booking-title">Kelola Booking</h1>
            <p class="admin-booking-subtitle">Pantau seluruh booking yang masuk, lakukan approve atau reject dengan lebih rapi, dan baca status perjalanan booking secara cepat dari satu dashboard.</p>
        </section>

        @if (session('success'))
            <div class="alert alert-success admin-booking-alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger admin-booking-alert">{{ session('error') }}</div>
        @endif

        <section class="admin-booking-stats">
            <div class="card admin-booking-stat border-0">
                <div class="card-body">
                    <div class="admin-booking-stat-label">
                        <span>Total Booking</span>
                        <span class="admin-booking-stat-icon"><i class="bi bi-journals"></i></span>
                    </div>
                    <p class="admin-booking-stat-value">{{ $stats['total'] ?? 0 }}</p>
                    <p class="admin-booking-stat-note">Total transaksi booking yang tercatat.</p>
                </div>
            </div>
            <div class="card admin-booking-stat is-warning border-0">
                <div class="card-body">
                    <div class="admin-booking-stat-label">
                        <span>Pending</span>
                        <span class="admin-booking-stat-icon"><i class="bi bi-hourglass-split"></i></span>
                    </div>
                    <p class="admin-booking-stat-value text-warning">{{ $stats['pending'] ?? 0 }}</p>
                    <p class="admin-booking-stat-note">Menunggu verifikasi admin.</p>
                </div>
            </div>
            <div class="card admin-booking-stat is-success border-0">
                <div class="card-body">
                    <div class="admin-booking-stat-label">
                        <span>Approved</span>
                        <span class="admin-booking-stat-icon"><i class="bi bi-patch-check"></i></span>
                    </div>
                    <p class="admin-booking-stat-value text-success">{{ $stats['approved'] ?? 0 }}</p>
                    <p class="admin-booking-stat-note">Booking aktif dan diproses lebih lanjut.</p>
                </div>
            </div>
            <div class="card admin-booking-stat is-primary border-0">
                <div class="card-body">
                    <div class="admin-booking-stat-label">
                        <span>Completed</span>
                        <span class="admin-booking-stat-icon"><i class="bi bi-check2-circle"></i></span>
                    </div>
                    <p class="admin-booking-stat-value text-primary">{{ $stats['completed'] ?? 0 }}</p>
                    <p class="admin-booking-stat-note">Sudah selesai checkout.</p>
                </div>
            </div>
            <div class="card admin-booking-stat is-secondary border-0">
                <div class="card-body">
                    <div class="admin-booking-stat-label">
                        <span>Cancelled</span>
                        <span class="admin-booking-stat-icon"><i class="bi bi-x-circle"></i></span>
                    </div>
                    <p class="admin-booking-stat-value text-secondary">{{ $stats['cancelled'] ?? 0 }}</p>
                    <p class="admin-booking-stat-note">Dibatalkan atau sudah tidak berjalan.</p>
                </div>
            </div>
        </section>

        <section class="card admin-booking-panel border-0">
            <div class="card-body">
                <div class="admin-booking-panel-head">
                    <div>
                        <h2>Filter Booking</h2>
                        <p>Cari booking berdasarkan nama customer, properti, atau status untuk mempercepat pengecekan.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.booking') }}" class="admin-booking-filter">
                    <div class="admin-booking-field">
                        <label for="search">Cari Customer / Properti</label>
                        <input type="text" id="search" name="search" value="{{ $search }}" class="form-control" placeholder="Masukkan nama customer atau properti">
                    </div>
                    <div class="admin-booking-field">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach (['pending', 'approved', 'completed', 'rejected', 'cancelled'] as $item)
                                <option value="{{ $item }}" {{ $status === $item ? 'selected' : '' }}>{{ ucfirst($item) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="admin-booking-filter-action">
                        <button class="btn btn-dark w-100 admin-booking-filter-btn" type="submit">Terapkan</button>
                    </div>
                    <div class="admin-booking-reset-action">
                        <a class="btn btn-outline-secondary w-100 admin-booking-reset-btn" href="{{ route('admin.booking') }}">Reset</a>
                    </div>
                </form>
            </div>
        </section>

        <section class="card admin-booking-panel border-0">
            <div class="card-body">
                <div class="admin-booking-panel-head">
                    <div>
                        <h2>Daftar Booking</h2>
                        <p>Lihat detail jadwal, status booking, dan lakukan keputusan admin untuk transaksi yang masih pending.</p>
                    </div>
                </div>

                <div class="admin-booking-table-wrap">
                    <div class="table-responsive">
                        <table class="table admin-booking-table align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Properti</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Dibooking</th>
                                    <th>Malam</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($bookings as $booking)
                                    @php
                                        $statusClass = match ($booking->status) {
                                            'approved', 'confirmed', 'ongoing' => 'success',
                                            'completed' => 'completed',
                                            'rejected' => 'danger',
                                            'cancelled' => 'secondary',
                                            default => 'pending',
                                        };
                                    @endphp
                                    <tr>
                                        <td><div class="admin-booking-id">#{{ $booking->id }}</div></td>
                                        <td>
                                            <div class="admin-booking-person">
                                                <p class="admin-booking-person-name">{{ $booking->user->name ?? '-' }}</p>
                                                <div class="admin-booking-person-sub">Customer</div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="admin-booking-person admin-booking-property">
                                                <p class="admin-booking-person-name">{{ $booking->property->name ?? '-' }}</p>
                                                <div class="admin-booking-person-sub">{{ $booking->property->owner->name ?? 'Owner tidak tersedia' }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="admin-booking-date">
                                                {{ $booking->checkin_date_label }}
                                                <small>{{ $booking->checkin_time_label }} WIB</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="admin-booking-date">
                                                {{ $booking->checkout_date_label }}
                                                <small>{{ $booking->checkout_time_label }} WIB</small>
                                            </div>
                                        </td>
                                        <td><div class="admin-booking-booked-at">{{ $booking->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }} WIB</div></td>
                                        <td><div class="admin-booking-night">{{ $booking->night_count ?? 0 }} malam</div></td>
                                        <td>
                                            <span class="admin-booking-status {{ $statusClass }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($booking->status === 'pending')
                                                <div class="admin-booking-actions">
                                                    <form method="POST" action="{{ route('admin.booking.approve', $booking) }}">
                                                        @csrf
                                                        <button class="btn btn-success admin-booking-btn" type="submit">Approve</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.booking.reject', $booking) }}">
                                                        @csrf
                                                        <button class="btn btn-outline-danger admin-booking-btn" type="submit">Reject</button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-muted small">Tidak ada aksi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="admin-booking-empty">Belum ada data booking yang bisa ditampilkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <div class="mt-1">
            {{ $bookings->links() }}
        </div>
    </div>
@endsection
