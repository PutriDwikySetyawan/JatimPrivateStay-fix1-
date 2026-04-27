@extends('layouts.admin')

@section('title', 'Admin - Laporan | Jatim Private Stay')

@push('styles')
<style>
    .admin-report-page {
        --bg: #f5fbf6;
        --bg-soft: #eff8f2;
        --bg-tint: #f8fcf8;
        --card: #ffffff;
        --ink: #1a2d24;
        --ink-soft: #3f5b4f;
        --muted: #7a988a;
        --accent: #9dddb1;
        --accent-deep: #3f9a6b;
        --accent-strong: #2f7a55;
        --accent-soft: #dff4e6;
        --line: #dfeee5;
        --shadow: 0 20px 48px rgba(35, 90, 62, 0.10);
        background: transparent;
    }

    .admin-report-page .page-shell {
        max-width: 1280px;
        margin: 0 auto;
        padding: 10px 20px 72px;
    }

    .admin-report-page .header {
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 28px;
        padding: 26px 28px;
        border-radius: 28px;
        border: 1px solid var(--line);
        background:
            radial-gradient(circle at top right, rgba(157, 221, 177, 0.26), transparent 34%),
            radial-gradient(circle at left center, rgba(63, 154, 107, 0.10), transparent 26%),
            linear-gradient(140deg, #ffffff 0%, #f8fcf9 52%, #eef8f0 100%);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .admin-report-page .header::after {
        content: "";
        position: absolute;
        right: -70px;
        bottom: -90px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(157, 221, 177, 0.28) 0%, rgba(157, 221, 177, 0) 72%);
    }

    .admin-report-page .title-group,
    .admin-report-page .header-side {
        position: relative;
        z-index: 1;
    }

    .admin-report-page .header-side {
        display: grid;
        gap: 10px;
        justify-items: end;
    }

    .admin-report-page .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(223, 244, 230, 0.92);
        color: var(--accent-strong);
        border: 1px solid rgba(63, 154, 107, 0.10);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        width: fit-content;
        margin-bottom: 14px;
    }

    .admin-report-page .header-badge {
        min-width: 220px;
        padding: 14px 16px;
        border-radius: 18px;
        border: 1px solid var(--line);
        background: linear-gradient(135deg, #ffffff 0%, #f3fbf5 100%);
        box-shadow: 0 14px 30px rgba(35, 90, 62, 0.08);
    }

    .admin-report-page .header-badge span {
        display: block;
        color: #547064;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 6px;
    }

    .admin-report-page .header-badge strong {
        display: block;
        color: var(--ink);
        font-size: 24px;
        line-height: 1.15;
        letter-spacing: -0.03em;
    }

    .admin-report-page .header-badge small {
        display: block;
        margin-top: 6px;
        color: var(--ink-soft);
        font-size: 12px;
    }

    .admin-report-page .title-group h1 {
        font-size: clamp(30px, 3.4vw, 42px);
        margin: 0 0 8px;
        letter-spacing: -0.04em;
    }

    .admin-report-page .title-group p {
        margin: 0;
        color: var(--ink-soft);
        max-width: 680px;
        line-height: 1.6;
        font-size: 15px;
    }

    .admin-report-page .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .admin-report-page .summary-card,
    .admin-report-page .filter-panel,
    .admin-report-page .table-card,
    .admin-report-page .summary-box {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 18px;
        box-shadow: var(--shadow);
    }

    .admin-report-page .summary-card {
        position: relative;
        padding: 18px 20px 20px;
        overflow: hidden;
        background: linear-gradient(180deg, #ffffff 0%, #fbfefc 100%);
    }

    .admin-report-page .summary-card::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 5px;
        background: linear-gradient(180deg, var(--accent) 0%, var(--accent-deep) 100%);
    }

    .admin-report-page .summary-card::after {
        content: "";
        position: absolute;
        right: -28px;
        top: -28px;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(157, 221, 177, 0.16) 0%, rgba(157, 221, 177, 0) 72%);
    }

    .admin-report-page .summary-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .admin-report-page .summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        font-size: 18px;
        color: #ffffff;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-deep) 100%);
        box-shadow: 0 12px 24px rgba(63, 154, 107, 0.20);
    }

    .admin-report-page .summary-card span {
        display: block;
        color: var(--muted);
        font-size: 13px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .admin-report-page .summary-card strong {
        display: block;
        margin-top: 8px;
        font-size: 24px;
        color: var(--ink);
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .admin-report-page .filter-panel {
        padding: 22px;
        margin-bottom: 24px;
        background: linear-gradient(180deg, #ffffff 0%, #f9fdfa 100%);
    }

    .admin-report-page .filter-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .admin-report-page .filter-head h3,
    .admin-report-page .table-head h3 {
        margin: 0 0 4px;
        font-size: 20px;
        color: var(--ink);
    }

    .admin-report-page .filter-head p,
    .admin-report-page .table-head p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .admin-report-page .mini-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        background: var(--bg-soft);
        color: var(--accent-strong);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-report-page .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        align-items: end;
    }

    .admin-report-page .field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .admin-report-page .field label {
        font-size: 13px;
        color: var(--ink-soft);
        font-weight: 700;
    }

    .admin-report-page .field input {
        padding: 13px 14px;
        border-radius: 14px;
        border: 1px solid var(--line);
        background: var(--bg-tint);
        font-size: 14px;
        color: var(--ink);
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .admin-report-page .field input:focus {
        border-color: var(--accent-deep);
        box-shadow: 0 0 0 3px rgba(60, 155, 111, 0.18);
        background: #ffffff;
    }

    .admin-report-page .action-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
    }

    .admin-report-page .report-btn-primary {
        padding: 12px 18px;
        border-radius: 14px;
        border: none;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-deep) 100%);
        color: #fff;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(60, 155, 111, 0.25);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .admin-report-page .report-btn-outline {
        padding: 12px 18px;
        border-radius: 14px;
        border: 1px solid var(--line);
        background: #fff;
        color: var(--accent-deep);
        font-weight: 700;
        transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
    }

    .admin-report-page .report-btn-primary:hover,
    .admin-report-page .report-btn-outline:hover,
    .admin-report-page .proof-btn:hover {
        transform: translateY(-1px);
    }

    .admin-report-page .report-btn-primary:hover {
        box-shadow: 0 14px 24px rgba(60, 155, 111, 0.28);
    }

    .admin-report-page .report-btn-outline:hover {
        border-color: rgba(63, 154, 107, 0.24);
        background: var(--bg-soft);
    }

    .admin-report-page .table-card {
        overflow: hidden;
        background: linear-gradient(180deg, #ffffff 0%, #fcfffd 100%);
    }

    .admin-report-page .table-wrap {
        overflow-x: auto;
    }

    .admin-report-page .table-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 22px;
        border-bottom: 1px solid var(--line);
    }

    .admin-report-page table {
        width: 100%;
        border-collapse: collapse;
    }

    .admin-report-page thead th {
        text-align: left;
        font-size: 13px;
        color: var(--ink-soft);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 16px 18px;
        background: linear-gradient(180deg, #f3faf5 0%, #eef7f1 100%);
        border-bottom: 1px solid var(--line);
        white-space: nowrap;
    }

    .admin-report-page tbody td {
        padding: 18px;
        border-bottom: 1px solid var(--line);
        font-size: 14px;
        color: var(--ink);
        vertical-align: middle;
    }

    .admin-report-page tbody tr {
        transition: background 0.18s ease;
    }

    .admin-report-page tbody tr:hover {
        background: rgba(239, 248, 242, 0.55);
    }

    .admin-report-page .transaction-code {
        font-weight: 800;
        color: var(--accent-strong);
        letter-spacing: 0.04em;
    }

    .admin-report-page .property-name,
    .admin-report-page .amount-value {
        font-weight: 700;
        color: var(--ink);
    }

    .admin-report-page .customer-name {
        color: var(--ink-soft);
        font-weight: 600;
    }

    .admin-report-page .date-text,
    .admin-report-page .payment-method {
        color: #567063;
    }

    .admin-report-page .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid rgba(63, 154, 107, 0.10);
        background: #e7f7ed;
        color: #2b7a52;
    }

    .admin-report-page .proof-btn {
        border: 1px solid var(--accent-deep);
        color: var(--accent-deep);
        background: #fff;
        border-radius: 12px;
        padding: 8px 12px;
        font-size: 12px;
        font-weight: 700;
        transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    }

    .admin-report-page .proof-btn:hover {
        background: var(--bg-soft);
        border-color: var(--accent-strong);
    }

    .admin-report-page .summary-box {
        width: min(100%, 480px);
        padding: 18px 20px;
        margin: 0 0 0 auto;
        background: linear-gradient(180deg, #ffffff 0%, #f7fcf8 100%);
    }

    .admin-report-page .table-summary {
        display: flex;
        justify-content: flex-end;
        padding: 20px;
        border-top: 1px solid var(--line);
        background: linear-gradient(180deg, rgba(239, 248, 242, 0.38) 0%, rgba(255, 255, 255, 0.96) 100%);
    }

    .admin-report-page .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 12px;
        color: var(--ink-soft);
    }

    .admin-report-page .summary-row strong {
        color: var(--ink);
    }

    .admin-report-page .summary-total {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--line);
        font-weight: 700;
        color: var(--accent-deep);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
    }

    .admin-report-page .summary-total:last-child {
        color: var(--accent-strong);
        font-size: 15px;
    }

    .admin-report-page .empty-row {
        text-align: center;
        color: var(--muted);
        padding: 36px 28px;
    }

    .payment-proof-modal {
        position: fixed;
        inset: 0;
        z-index: 1080;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .payment-proof-modal[hidden] {
        display: none;
    }

    .payment-proof-modal__backdrop {
        position: absolute;
        inset: 0;
        background: rgba(8, 12, 18, 0.78);
    }

    .payment-proof-modal__dialog {
        position: relative;
        width: fit-content;
        max-width: min(92vw, 560px);
        max-height: calc(100vh - 48px);
        margin: auto;
        transform: translateX(56px);
        background: #ffffff;
        border: 1px solid #d9e8df;
        border-radius: 18px;
        padding: 18px 18px 12px;
        box-shadow: 0 18px 44px rgba(0, 0, 0, 0.34);
        overflow: visible;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .payment-proof-modal__close {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 40px;
        height: 40px;
        border-radius: 999px;
        border: 1px solid #d4e1d8;
        background: #ffffff;
        color: var(--accent-strong);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .payment-proof-modal__close:hover {
        background: #f2faf4;
    }

    .payment-proof-modal__image {
        display: block;
        width: auto;
        max-width: 100%;
        height: auto;
        max-height: calc(100vh - 190px);
        object-fit: contain;
        border-radius: 12px;
        background: #f2f8f4;
        margin: 0 auto;
    }

    .payment-proof-modal__caption {
        margin: 14px 4px 2px;
        color: var(--ink);
        font-size: 0.95rem;
        font-weight: 600;
        text-align: center;
        width: 100%;
    }

    @media (max-width: 900px) {
        .payment-proof-modal__dialog {
            transform: translateX(18px);
        }

        .admin-report-page .page-shell {
            padding-inline: 16px;
        }

        .admin-report-page .header {
            flex-direction: column;
            align-items: flex-start;
            padding: 22px 20px;
        }

        .admin-report-page .header-side {
            width: 100%;
            justify-items: start;
        }

        .admin-report-page .header-badge {
            width: 100%;
        }

        .admin-report-page table {
            min-width: 980px;
        }

        .admin-report-page .filter-head,
        .admin-report-page .table-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .admin-report-page .table-summary {
            padding: 16px;
        }

        .admin-report-page .summary-box {
            width: 100%;
        }
    }

    @media (max-width: 640px) {
        .admin-report-page .summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="admin-page-shell admin-report-page">
        <div class="page-shell">
        <div class="header">
            <div class="title-group">
                <span class="eyebrow"><i class="bi bi-bar-chart-line"></i> Laporan Admin</span>
                <h1>Laporan Transaksi</h1>
                <p>Pantau seluruh transaksi, komisi admin, dan performa pendapatan dengan tampilan yang lebih rapi dan nyaman dibaca.</p>
            </div>
            <div class="header-side">
                <div class="header-badge">
                    <span>Total Seluruh Transaksi</span>
                    <strong>Rp {{ number_format((float) data_get($stats, 'filtered_grand_total', 0), 0, ',', '.') }}</strong>
                    <small>Berdasarkan filter laporan yang sedang aktif.</small>
                </div>
            </div>
        </div>

        <section class="summary-grid">
            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon"><i class="bi bi-cash-stack"></i></div>
                </div>
                <span>Total Pendapatan Booking</span>
                <strong>Rp {{ number_format((float) data_get($stats, 'total_revenue', 0), 0, ',', '.') }}</strong>
            </div>
            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon"><i class="bi bi-wallet2"></i></div>
                </div>
                <span>Komisi Admin</span>
                <strong>Rp {{ number_format((float) data_get($stats, 'total_admin_commission', 0), 0, ',', '.') }}</strong>
            </div>
            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon"><i class="bi bi-receipt"></i></div>
                </div>
                <span>Total Transaksi</span>
                <strong>{{ number_format((int) data_get($stats, 'total_transactions', 0), 0, ',', '.') }}</strong>
            </div>
            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon"><i class="bi bi-check2-circle"></i></div>
                </div>
                <span>Transaksi Lunas</span>
                <strong>{{ number_format((int) data_get($stats, 'paid_transactions', 0), 0, ',', '.') }}</strong>
            </div>
            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon"><i class="bi bi-hourglass-split"></i></div>
                </div>
                <span>Transaksi Pending</span>
                <strong>{{ number_format((int) data_get($stats, 'pending_transactions', 0), 0, ',', '.') }}</strong>
            </div>
        </section>

        <section class="filter-panel">
            <div class="filter-head">
                <div>
                    <h3>Filter Laporan</h3>
                    <p>Tentukan rentang tanggal untuk meninjau transaksi pada periode tertentu.</p>
                </div>
                <span class="mini-pill"><i class="bi bi-calendar3"></i> Filter tanggal</span>
            </div>
            <form method="GET" action="{{ route('admin.report') }}">
                <div class="filter-grid">
                    <div class="field">
                        <label for="start">Tanggal Mulai</label>
                        <input id="start" name="start" type="date" value="{{ data_get($filters, 'start') }}">
                    </div>
                    <div class="field">
                        <label for="end">Tanggal Akhir</label>
                        <input id="end" name="end" type="date" value="{{ data_get($filters, 'end') }}">
                    </div>
                    <div class="action-group">
                        <button class="report-btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
                        <a class="report-btn-outline" href="{{ route('admin.report') }}"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                    </div>
                </div>
            </form>
        </section>

        <section class="table-card">
            <div class="table-head">
                <div>
                    <h3>Daftar Transaksi</h3>
                    <p>Daftar transaksi yang sudah masuk laporan pembayaran dan bisa ditinjau per pelanggan maupun properti.</p>
                </div>
                <span class="mini-pill"><i class="bi bi-receipt-cutoff"></i> {{ number_format((int) $transactions->total(), 0, ',', '.') }} data</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Nama Properti</th>
                            <th>Pelanggan</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Metode Bayar</th>
                            <th>Status</th>
                            <th>Bukti Pembayaran</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            @php
                                $paymentMethodLabel = match ((string) $transaction->payment_method) {
                                    'ewallet_ovo' => 'E-Wallet OVO',
                                    'ewallet_gopay' => 'E-Wallet GoPay',
                                    'ewallet_dana' => 'E-Wallet DANA',
                                    'bank_bca' => 'Transfer Bank BCA',
                                    'bank_mandiri' => 'Transfer Bank Mandiri',
                                    'bank_bni' => 'Transfer Bank BNI',
                                    'bank_bri' => 'Transfer Bank BRI',
                                    default => '-',
                                };
                            @endphp
                            <tr>
                                <td><span class="transaction-code">TRX-{{ str_pad((string) $transaction->id, 6, '0', STR_PAD_LEFT) }}</span></td>
                                <td><span class="property-name">{{ $transaction->property->name ?? '-' }}</span></td>
                                <td><span class="customer-name">{{ $transaction->user->name ?? '-' }}</span></td>
                                <td><span class="date-text">{{ optional($transaction->check_in)->format('d M Y') }}</span></td>
                                <td><span class="date-text">{{ optional($transaction->check_out)->format('d M Y') }}</span></td>
                                <td><span class="payment-method">{{ $paymentMethodLabel }}</span></td>
                                @php
                                    $statusLabel = match ((string) $transaction->status) {
                                        'completed' => 'Selesai',
                                        'ongoing' => 'Berjalan',
                                        'approved', 'confirmed' => 'Lunas',
                                        default => ucfirst((string) $transaction->status),
                                    };
                                @endphp
                                <td><span class="status-badge">{{ $statusLabel }}</span></td>
                                <td>
                                    @if ($transaction->payment_proof)
                                        <button
                                            type="button"
                                            class="proof-btn js-proof-trigger"
                                            data-proof-url="{{ storage_asset($transaction->payment_proof) }}"
                                            data-proof-label="Bukti pembayaran TRX-{{ str_pad((string) $transaction->id, 6, '0', STR_PAD_LEFT) }}"
                                        >
                                            Preview
                                        </button>
                                    @else
                                        <span style="color: var(--muted);">-</span>
                                    @endif
                                </td>
                                <td><span class="amount-value">Rp {{ number_format((float) $transaction->total_payment_amount, 0, ',', '.') }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty-row">
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-summary">
                <div class="summary-box">
                    <div class="summary-total">
                        <span>Total Semua Booking</span>
                        <span>Rp {{ number_format((float) data_get($stats, 'filtered_subtotal', 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-total">
                        <span>Total Komisi Admin</span>
                        <span>Rp {{ number_format((float) data_get($stats, 'filtered_commission', 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-total">
                        <span>Total Seluruh</span>
                        <span>Rp {{ number_format((float) data_get($stats, 'filtered_grand_total', 0), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="mt-3">
            {{ $transactions->links() }}
        </div>
        </div>
    </div>

    <div class="payment-proof-modal" id="paymentProofModal" hidden aria-hidden="true">
        <div class="payment-proof-modal__backdrop" data-proof-close></div>
        <div class="payment-proof-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="paymentProofModalCaption">
            <button type="button" class="payment-proof-modal__close" data-proof-close aria-label="Tutup preview">
                <i class="bi bi-x-lg"></i>
            </button>

            <img src="" alt="Bukti pembayaran" class="payment-proof-modal__image" id="paymentProofModalImage">
            <p class="payment-proof-modal__caption" id="paymentProofModalCaption">Bukti pembayaran</p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('paymentProofModal');
            const modalImage = document.getElementById('paymentProofModalImage');
            const modalCaption = document.getElementById('paymentProofModalCaption');

            if (!modal || !modalImage || !modalCaption) {
                return;
            }

            const openModal = (imageUrl, label) => {
                modalImage.src = imageUrl;
                modalCaption.textContent = label || 'Bukti pembayaran';
                modal.hidden = false;
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            };

            const closeModal = () => {
                modal.hidden = true;
                modal.setAttribute('aria-hidden', 'true');
                modalImage.src = '';
                document.body.style.overflow = '';
            };

            document.addEventListener('click', (event) => {
                const trigger = event.target.closest('.js-proof-trigger');
                if (trigger) {
                    event.preventDefault();
                    openModal(trigger.dataset.proofUrl, trigger.dataset.proofLabel);
                    return;
                }

                if (event.target.closest('[data-proof-close]')) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.hidden) {
                    closeModal();
                }
            });
        })();
    </script>
@endpush
