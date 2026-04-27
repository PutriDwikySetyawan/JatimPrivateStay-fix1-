@extends('owner.layouts.app')

@section('title', 'Owner - Booking Masuk | JatimPrivateStay')
@section('main_class', 'booking-page')

@push('styles')
<style>
    .booking-page {
        background: radial-gradient(900px 420px at 5% -10%, #e2f6e9 0%, transparent 65%),
                    radial-gradient(900px 520px at 110% 0%, #dff4ea 0%, transparent 55%),
                    #f4faf6;
        min-height: 100vh;
    }

    .booking-page .owner-page-shell {
        padding: 16px 28px 80px;
        position: relative;
        z-index: 1;
    }

    .booking-hero {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
        margin-top: 0;
    }

    .booking-hero h1 {
        margin: 0 0 8px;
        font-size: 32px;
        font-weight: 800;
        color: #132947;
    }

    .booking-hero p {
        margin: 0;
        color: #4b5f77;
        max-width: 640px;
    }

    .booking-quick {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .booking-quick a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #dbe7f3;
        background: #fff;
        color: #23364d;
    }

    .booking-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .booking-stat-card {
        background: #ffffff;
        border: 1px solid #dde6f2;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 18px 45px rgba(29, 60, 99, 0.10);
    }

    .booking-stat-card span {
        display: block;
        color: #6f819a;
        font-size: 12px;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
    }

    .booking-stat-card strong {
        font-size: 26px;
        color: #1c2b3b;
        font-weight: 800;
    }

    .booking-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .booking-toolbar input,
    .booking-toolbar select {
        border-radius: 10px;
        border: 1px solid #d6e1ef;
        padding: 10px 12px;
        background: #fff;
        font-size: 13px;
    }

    .booking-table-card {
        background: #ffffff;
        border: 1px solid #dde6f2;
        border-radius: 18px;
        box-shadow: 0 18px 45px rgba(29, 60, 99, 0.10);
        overflow: hidden;
    }

    .booking-table-card table {
        width: 100%;
        border-collapse: collapse;
    }

    .booking-table-card thead th {
        text-align: left;
        font-size: 12px;
        color: #3b4b63;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 16px 18px;
        background: #eef3f9;
        border-bottom: 1px solid #dde6f2;
    }

    .booking-table-card tbody td {
        padding: 18px;
        border-bottom: 1px solid #dde6f2;
        font-size: 14px;
        color: #1b2a3a;
        vertical-align: middle;
    }

    .booking-table-card tbody tr:last-child td {
        border-bottom: none;
    }

    .booking-guest {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .booking-guest-avatar {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #d5e7ff 0%, #b7d2ff 100%);
        display: grid;
        place-items: center;
        font-weight: 700;
        color: #28518c;
    }

    .booking-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: #e6f3ff;
        color: #1c5e9b;
    }

    .booking-badge.pending {
        background: #fff0d6;
        color: #a4651c;
    }

    .booking-badge.cancelled {
        background: #f4e2e2;
        color: #8b3e3e;
    }

    .booking-badge.completed {
        background: #e0f4ea;
        color: #2b7a52;
    }

    .booking-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .booking-btn {
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #d6e1ef;
        background: #fff;
        font-size: 12px;
        font-weight: 700;
        color: #1c2b3b;
        text-decoration: none;
    }

    .booking-btn.primary {
        background: #e8f4ff;
        color: #1c5e9b;
        border-color: #c9def6;
    }

    .booking-btn.danger {
        background: #ffe9e9;
        color: #8f2f2f;
        border-color: #f4caca;
    }

    .booking-detail-modal {
        position: fixed;
        inset: 0;
        z-index: 1100;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .booking-detail-modal[hidden] {
        display: none;
    }

    .booking-detail-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(16, 25, 38, 0.66);
    }

    .booking-detail-dialog {
        position: relative;
        width: min(760px, 100%);
        background: #ffffff;
        border: 1px solid #dbe7f3;
        border-radius: 18px;
        box-shadow: 0 24px 48px rgba(16, 40, 70, 0.28);
        padding: 20px;
        max-height: calc(100vh - 40px);
        overflow: auto;
    }

    .booking-detail-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .booking-detail-head h3 {
        margin: 0;
        font-size: 22px;
        color: #132947;
    }

    .booking-detail-sub {
        margin: 4px 0 0;
        color: #637995;
        font-size: 13px;
    }

    .booking-detail-close {
        width: 36px;
        height: 36px;
        border-radius: 999px;
        border: 1px solid #dbe7f3;
        background: #f4f8fc;
        color: #23364d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .booking-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 12px;
    }

    .booking-detail-item {
        border: 1px solid #e2ebf5;
        border-radius: 12px;
        background: #fbfdff;
        padding: 10px 12px;
    }

    .booking-detail-item span {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6f819a;
        margin-bottom: 4px;
    }

    .booking-detail-item strong {
        color: #1b2a3a;
        font-size: 14px;
    }

    .booking-detail-proof {
        margin-top: 10px;
        border-top: 1px dashed #dbe7f3;
        padding-top: 12px;
    }

    .booking-proof-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #cfe0f3;
        background: #f3f9ff;
        color: #1c5e9b;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    @media (max-width: 900px) {
        .booking-hero {
            flex-direction: column;
            align-items: flex-start;
        }

        .booking-table-card {
            overflow-x: auto;
        }

        .booking-table-card table {
            min-width: 980px;
        }

        .booking-detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="owner-page-shell">
    <div class="booking-hero">
        <div>
            <h1>Booking Masuk</h1>
            <p>Pantau reservasi terbaru, konfirmasi tamu, dan kelola status booking di satu layar.</p>
        </div>
        <div class="booking-quick">
            <a href="{{ route('owner.booking.export-pdf') }}"><i class="bi bi-download"></i>Ekspor</a>
        </div>
    </div>

    @php
        $bookings = collect($bookings ?? []);
        $stats = [
            'total' => $bookings->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'approved' => $bookings->where('status', 'approved')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
        ];
    @endphp

    <section class="booking-stats">
        <div class="booking-stat-card">
            <span>Total Booking</span>
            <strong>{{ $stats['total'] }}</strong>
        </div>
        <div class="booking-stat-card">
            <span>Menunggu Konfirmasi</span>
            <strong>{{ $stats['pending'] }}</strong>
        </div>
        <div class="booking-stat-card">
            <span>Sudah Di-approve</span>
            <strong>{{ $stats['approved'] }}</strong>
        </div>
        <div class="booking-stat-card">
            <span>Selesai</span>
            <strong>{{ $stats['completed'] }}</strong>
        </div>
    </section>

    <div class="booking-toolbar">
        <div class="d-flex gap-2 flex-wrap">
            <input type="text" placeholder="Cari tamu / properti">
            <select>
                <option>Semua Status</option>
                <option>Pending</option>
                <option>Approved</option>
                <option>Completed</option>
                <option>Cancelled</option>
            </select>
        </div>
        <small class="text-muted">Terakhir diperbarui: {{ \Illuminate\Support\Carbon::now('Asia/Jakarta')->format('d M Y, H:i') }} WIB</small>
    </div>

    <section class="booking-table-card">
        <table>
            <thead>
                <tr>
                    <th>Tamu</th>
                    <th>Properti</th>
                    <th>Tanggal</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    @php
                        $guestName = data_get($booking, 'guest_name', 'Tamu');
                        $propertyName = data_get($booking, 'property_name', '-');
                        $checkIn = data_get($booking, 'check_in');
                        $checkOut = data_get($booking, 'check_out');
                        $total = data_get($booking, 'total', 0);
                        $status = data_get($booking, 'status', 'pending');
                        $badgeClass = match ($status) {
                            'pending' => 'pending',
                            'approved' => 'completed',
                            'confirmed' => 'completed',
                            'completed' => 'completed',
                            'cancelled' => 'cancelled',
                            default => '',
                        };
                        $statusLabel = match ($status) {
                            'pending' => 'Pending',
                            'approved' => 'Approved',
                            'confirmed' => 'Approved',
                            'completed' => 'Selesai',
                            'cancelled' => 'Batal',
                            default => ucfirst($status),
                        };
                    @endphp
                    <tr>
                        <td>
                            <div class="booking-guest">
                                <div class="booking-guest-avatar">{{ strtoupper(substr($guestName, 0, 1)) }}</div>
                                <div>
                                    <strong>{{ $guestName }}</strong><br>
                                    <small class="text-muted">{{ data_get($booking, 'code', '-') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $propertyName }}</td>
                        <td>
                            {{ $checkIn ? \Illuminate\Support\Carbon::parse($checkIn)->format('d M Y') : '-' }}
                            <br>
                            <small class="text-muted">s/d {{ $checkOut ? \Illuminate\Support\Carbon::parse($checkOut)->format('d M Y') : '-' }}</small>
                        </td>
                        <td>{{ data_get($booking, 'nights', '-') }} malam</td>
                        <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                        <td><span class="booking-badge {{ $badgeClass }}">{{ $statusLabel }}</span></td>
                        <td>
                            <div class="booking-actions">
                                <button
                                    type="button"
                                    class="booking-btn js-booking-detail"
                                    data-booking-code="{{ data_get($booking, 'code', '-') }}"
                                    data-guest-name="{{ $guestName }}"
                                    data-guest-email="{{ data_get($booking, 'guest_email', '-') }}"
                                    data-property-name="{{ $propertyName }}"
                                    data-check-in="{{ data_get($booking, 'check_in_label', '-') }}"
                                    data-check-out="{{ data_get($booking, 'check_out_label', '-') }}"
                                    data-nights="{{ data_get($booking, 'nights', '-') }}"
                                    data-total="{{ data_get($booking, 'total_formatted', number_format($total, 0, ',', '.')) }}"
                                    data-service-fee="{{ data_get($booking, 'service_fee_formatted', '0') }}"
                                    data-owner-income="{{ data_get($booking, 'owner_income_formatted', '0') }}"
                                    data-payment-method="{{ data_get($booking, 'payment_method_label', '-') }}"
                                    data-booked-at="{{ data_get($booking, 'booked_at_label', '-') }}"
                                    data-status="{{ $statusLabel }}"
                                    data-proof-url="{{ data_get($booking, 'payment_proof_url', '') }}"
                                >
                                    Detail
                                </button>
                                @if ($status === 'pending')
                                    <a href="javascript:void(0)" class="booking-btn primary">Konfirmasi</a>
                                    <a href="javascript:void(0)" class="booking-btn danger">Tolak</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color: #6f819a; padding: 28px;">
                            Belum ada booking masuk. Booking terbaru akan tampil di sini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>

<div class="booking-detail-modal" id="bookingDetailModal" hidden aria-hidden="true">
    <div class="booking-detail-backdrop" data-booking-modal-close></div>
    <div class="booking-detail-dialog" role="dialog" aria-modal="true" aria-labelledby="bookingDetailTitle">
        <div class="booking-detail-head">
            <div>
                <h3 id="bookingDetailTitle">Rincian Booking</h3>
                <p class="booking-detail-sub" id="bookingDetailCode">-</p>
            </div>
            <button type="button" class="booking-detail-close" data-booking-modal-close aria-label="Tutup rincian">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="booking-detail-grid">
            <div class="booking-detail-item"><span>Tamu</span><strong id="detailGuestName">-</strong></div>
            <div class="booking-detail-item"><span>Email Tamu</span><strong id="detailGuestEmail">-</strong></div>
            <div class="booking-detail-item"><span>Properti</span><strong id="detailPropertyName">-</strong></div>
            <div class="booking-detail-item"><span>Status</span><strong id="detailStatus">-</strong></div>
            <div class="booking-detail-item"><span>Check-in</span><strong id="detailCheckIn">-</strong></div>
            <div class="booking-detail-item"><span>Check-out</span><strong id="detailCheckOut">-</strong></div>
            <div class="booking-detail-item"><span>Durasi</span><strong id="detailNights">-</strong></div>
            <div class="booking-detail-item"><span>Dibooking Pada</span><strong id="detailBookedAt">-</strong></div>
            <div class="booking-detail-item"><span>Total Pembayaran</span><strong id="detailTotal">-</strong></div>
            <div class="booking-detail-item"><span>Service Fee</span><strong id="detailServiceFee">-</strong></div>
            <div class="booking-detail-item"><span>Pendapatan Owner</span><strong id="detailOwnerIncome">-</strong></div>
            <div class="booking-detail-item"><span>Metode Pembayaran</span><strong id="detailPaymentMethod">-</strong></div>
        </div>

        <div class="booking-detail-proof">
            <span style="display:block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:#6f819a; margin-bottom:6px;">
                Bukti Pembayaran
            </span>
            <a href="javascript:void(0)" class="booking-proof-link" id="detailProofLink" hidden>
                <i class="bi bi-image"></i> Lihat bukti pembayaran
            </a>
            <p id="detailProofEmpty" style="margin:0; color:#6f819a; font-size:13px;">Bukti pembayaran tidak tersedia.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('bookingDetailModal');
        if (!modal) return;

        const codeEl = document.getElementById('bookingDetailCode');
        const guestNameEl = document.getElementById('detailGuestName');
        const guestEmailEl = document.getElementById('detailGuestEmail');
        const propertyNameEl = document.getElementById('detailPropertyName');
        const statusEl = document.getElementById('detailStatus');
        const checkInEl = document.getElementById('detailCheckIn');
        const checkOutEl = document.getElementById('detailCheckOut');
        const nightsEl = document.getElementById('detailNights');
        const bookedAtEl = document.getElementById('detailBookedAt');
        const totalEl = document.getElementById('detailTotal');
        const serviceFeeEl = document.getElementById('detailServiceFee');
        const ownerIncomeEl = document.getElementById('detailOwnerIncome');
        const paymentMethodEl = document.getElementById('detailPaymentMethod');
        const proofLinkEl = document.getElementById('detailProofLink');
        const proofEmptyEl = document.getElementById('detailProofEmpty');

        const openModal = () => {
            modal.hidden = false;
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        };

        const closeModal = () => {
            modal.hidden = true;
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        };

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('.js-booking-detail');
            if (trigger) {
                codeEl.textContent = trigger.dataset.bookingCode || '-';
                guestNameEl.textContent = trigger.dataset.guestName || '-';
                guestEmailEl.textContent = trigger.dataset.guestEmail || '-';
                propertyNameEl.textContent = trigger.dataset.propertyName || '-';
                statusEl.textContent = trigger.dataset.status || '-';
                checkInEl.textContent = trigger.dataset.checkIn || '-';
                checkOutEl.textContent = trigger.dataset.checkOut || '-';
                nightsEl.textContent = `${trigger.dataset.nights || '-'} malam`;
                bookedAtEl.textContent = trigger.dataset.bookedAt || '-';
                totalEl.textContent = `Rp ${trigger.dataset.total || '0'}`;
                serviceFeeEl.textContent = `Rp ${trigger.dataset.serviceFee || '0'}`;
                ownerIncomeEl.textContent = `Rp ${trigger.dataset.ownerIncome || '0'}`;
                paymentMethodEl.textContent = trigger.dataset.paymentMethod || '-';

                const proofUrl = trigger.dataset.proofUrl || '';
                if (proofUrl) {
                    proofLinkEl.href = proofUrl;
                    proofLinkEl.hidden = false;
                    proofEmptyEl.hidden = true;
                } else {
                    proofLinkEl.href = 'javascript:void(0)';
                    proofLinkEl.hidden = true;
                    proofEmptyEl.hidden = false;
                }

                openModal();
                return;
            }

            if (event.target.closest('[data-booking-modal-close]')) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.hidden) {
                closeModal();
            }
        });
    });
</script>
@endpush
