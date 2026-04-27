@extends('customer.layouts.app')

@section('title', 'Transaksi - JatimPrivateStay')

@push('styles')
    <style>
        .booking-form-shell {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .booking-panel {
            background: #fff;
            border: 1px solid #d8e8df;
            border-radius: 24px;
            box-shadow: 0 14px 30px rgba(13, 44, 32, 0.08);
            padding: 22px;
        }

        .booking-panel h2,
        .booking-panel h3 {
            color: #12314b;
            font-weight: 800;
        }

        .booking-panel + .booking-panel {
            margin-top: 16px;
        }

        .booking-property-cover {
            width: 100%;
            height: 260px;
            border-radius: 18px;
            background: #eef5f1 center/cover no-repeat;
            margin-bottom: 18px;
        }

        .booking-property-head {
            display: grid;
            gap: 8px;
        }

        .booking-property-head h2 {
            margin: 0;
            font-size: clamp(28px, 3vw, 38px);
            line-height: 1.05;
        }

        .booking-section-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .booking-section-head h3 {
            margin: 0 0 4px;
            font-size: 20px;
        }

        .booking-section-head p {
            margin: 0;
            color: #607085;
            font-size: 13px;
            line-height: 1.6;
        }

        .booking-note-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #eef8f3;
            color: #0a9a59;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .booking-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .booking-aside {
            display: grid;
            gap: 16px;
            position: sticky;
            top: 24px;
        }

        .booking-slots {
            display: grid;
            gap: 8px;
            margin-top: 14px;
            max-height: 220px;
            overflow: auto;
        }

        .booking-slot-item {
            border: 1px solid #dce7e1;
            border-radius: 14px;
            padding: 10px 12px;
            background: #f8fcfa;
            font-size: 13px;
            color: #33554a;
        }

        .booking-slot-item strong {
            color: #12314b;
        }

        .booking-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px dashed #dbe5df;
        }

        .booking-summary-row:last-child {
            border-bottom: 0;
        }

        .booking-price-total {
            margin-top: 6px;
            padding-top: 12px;
            border-top: 1px solid #dbe5df;
        }

        .booking-price-total strong:last-child {
            color: #0a9a59;
            font-size: 22px;
        }

        .booking-empty-state {
            padding: 14px 16px;
            border-radius: 16px;
            background: #f8fcfa;
            border: 1px dashed #d9e8df;
            color: #607085;
            font-size: 14px;
            line-height: 1.6;
        }

        .payment-method-groups {
            display: grid;
            gap: 18px;
        }

        .payment-group {
            padding: 18px;
            border: 1px solid #cfe0d7;
            border-radius: 24px;
            background: linear-gradient(180deg, #f4f8f6 0%, #eef5f2 100%);
        }

        .payment-group-toggle {
            width: 100%;
            padding: 0;
            background: transparent;
            border: 0;
            text-align: left;
            cursor: default;
        }

        .payment-group-title {
            margin: 0;
            color: #12314b;
            font-size: 18px;
            font-weight: 800;
            line-height: 1.3;
        }

        .payment-group-sub {
            margin-top: 4px;
            color: #607085;
            font-size: 13px;
            line-height: 1.5;
        }

        .payment-group-icon {
            display: none;
        }

        .payment-provider-list {
            display: grid;
            gap: 14px;
            margin-top: 16px;
        }

        .payment-provider-item {
            position: relative;
            display: block;
            margin: 0;
            cursor: pointer;
        }

        .payment-provider-item input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .payment-provider-content {
            display: block;
            padding: 18px 20px;
            border: 1px solid #cfe0d7;
            border-radius: 18px;
            background: #ffffff;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .payment-provider-item:hover .payment-provider-content {
            border-color: #a7c8ba;
            box-shadow: 0 10px 22px rgba(18, 49, 75, 0.08);
            transform: translateY(-1px);
        }

        .payment-provider-item input:checked + .payment-provider-content {
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.12);
        }

        .payment-provider-name {
            display: block;
            margin-bottom: 8px;
            color: #0f2e4f;
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .payment-provider-detail {
            display: block;
            color: #365170;
            font-size: 14px;
            line-height: 1.9;
        }

        .payment-provider-value {
            color: #48688d;
        }

        .payment-instruction-card {
            margin-top: 16px;
            padding: 18px 20px;
            border: 1px solid #cfe0d7;
            border-radius: 18px;
            background: linear-gradient(180deg, #f8fbfa 0%, #f1f6f3 100%);
        }

        .payment-instruction-card h4 {
            margin: 0 0 8px;
            color: #12314b;
            font-size: 17px;
            font-weight: 800;
        }

        .payment-instruction-card p {
            margin: 0 0 12px;
            color: #607085;
            font-size: 13px;
            line-height: 1.7;
        }

        .payment-instruction-list {
            margin: 0;
            padding-left: 18px;
            color: #365170;
            font-size: 14px;
            line-height: 1.8;
        }

        .payment-instruction-list li + li {
            margin-top: 4px;
        }

        @media (max-width: 900px) {
            .booking-form-shell {
                grid-template-columns: 1fr;
            }

            .booking-aside {
                position: static;
            }

            .booking-section-head {
                flex-direction: column;
            }

            .booking-fields {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $paymentInstruction = $paymentSettings['payment_instruction'] ?? null;
        $accountOwner = 'Jatim Private Stay';
        $bankAccounts = [
            'bank_bca' => [
                'label' => 'BANK BCA',
                'number' => '1234567890',
            ],
            'bank_bri' => [
                'label' => 'BANK BRI',
                'number' => '0987654321',
            ],
            'bank_mandiri' => [
                'label' => 'BANK MANDIRI',
                'number' => '1122334455',
            ],
            'bank_bni' => [
                'label' => 'BANK BNI',
                'number' => '5566778899',
            ],
        ];
        $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
        $coverUrl = $coverImage ? storage_asset($coverImage->path) : '';
    @endphp

    <div class="customer-transaction-wrap">
        <header class="customer-transaction-hero">
            <div>
                <p class="customer-hero-kicker">Halaman Booking</p>
                <h1>Atur check-in fleksibel sesuai jam tamu</h1>
                <p class="customer-hero-subtitle">Pilih tanggal, jam check-in, dan metode pembayaran dengan tampilan yang lebih ringkas dan nyaman dipakai.</p>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('customer.booking.store', $property) }}" enctype="multipart/form-data" id="bookingForm">
            @csrf
            <input type="hidden" name="payment_method" id="paymentMethodValue" value="{{ old('payment_method', 'ewallet_ovo') }}">

            <div class="booking-form-shell">
                <div>
                    <section class="booking-panel">
                        <div class="booking-property-cover" style="background-image:url('{{ $coverUrl }}')"></div>
                        <div class="booking-property-head">
                            <h2>{{ $property->name }}</h2>
                        <p class="customer-muted">{{ $property->city }}, {{ $property->province }} • {{ $property->property_type }}</p>
                            <p>{{ $property->description ?: 'Deskripsi properti belum tersedia.' }}</p>
                        </div>
                    </section>

                    <section class="booking-panel">
                        <div class="booking-section-head">
                            <div>
                                <h3>Detail Booking</h3>
                                <p>Tentukan waktu check-in dan lama menginap. Checkout akan diperbarui otomatis sesuai pilihan Anda.</p>
                            </div>
                            <span class="booking-note-pill">
                                <i class="bi bi-calendar2-check"></i>
                                Fleksibel
                            </span>
                        </div>
                        <div class="booking-fields">
                            <div class="customer-transaction-field">
                                <label for="check_in_date">Tanggal Check-in</label>
                                <input type="date" class="form-control" name="check_in_date" id="check_in_date" value="{{ old('check_in_date') }}" min="{{ now('Asia/Jakarta')->toDateString() }}" required>
                            </div>
                            <div class="customer-transaction-field">
                                <label for="check_in_time">Jam Check-in</label>
                                <input type="time" class="form-control" name="check_in_time" id="check_in_time" value="{{ old('check_in_time', '14:00') }}" required>
                            </div>
                            <div class="customer-transaction-field">
                                <label for="night_count">Jumlah Malam</label>
                                <input type="number" class="form-control" name="night_count" id="night_count" min="1" max="30" value="{{ old('night_count', 1) }}" required>
                            </div>
                            <div class="customer-transaction-field">
                                <label>Checkout Otomatis</label>
                                <input type="text" class="form-control" id="checkout_preview" value="-" readonly>
                            </div>
                        </div>

                    </section>

                    <section class="booking-panel">
                        <div class="booking-section-head">
                            <div>
                                <h3>Metode Pembayaran</h3>
                                <p>Pilih metode yang paling nyaman untuk Anda, lalu unggah bukti pembayaran saat menyelesaikan booking.</p>
                            </div>
                        </div>
                        <div class="payment-method-groups" id="paymentMethodGroups">
                            <div class="payment-group is-open" data-group="wallet">
                                <button type="button" class="payment-group-toggle">
                                    <div>
                                        <div class="payment-group-title">Daftar Pembayaran E-Wallet</div>
                                        <div class="payment-group-sub">Pilih dompet digital yang ingin Anda pakai.</div>
                                    </div>
                                    <i class="bi bi-chevron-down payment-group-icon"></i>
                                </button>
                                <div class="payment-provider-list">
                                    @foreach ([
                                        'ewallet_ovo' => 'OVO',
                                        'ewallet_gopay' => 'GoPay',
                                        'ewallet_dana' => 'DANA',
                                    ] as $value => $label)
                                        <label class="payment-provider-item">
                                            <input type="radio" name="payment_method_choice" value="{{ $value }}">
                                            <span class="payment-provider-content">
                                                <span class="payment-provider-name">{{ $label }}</span>
                                                <span class="payment-provider-detail">No. E-Wallet: <span class="payment-provider-value">0812-3456-7890</span></span>
                                                <span class="payment-provider-detail">Atas Nama: <span class="payment-provider-value">{{ $accountOwner }}</span></span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <div class="payment-group is-open" data-group="bank">
                                <button type="button" class="payment-group-toggle">
                                    <div>
                                        <div class="payment-group-title">Daftar Rekening Transfer Bank</div>
                                        <div class="payment-group-sub">Pilih bank tujuan transfer yang tersedia.</div>
                                    </div>
                                    <i class="bi bi-chevron-down payment-group-icon"></i>
                                </button>
                                <div class="payment-provider-list">
                                    @foreach ($bankAccounts as $value => $bank)
                                        <label class="payment-provider-item">
                                            <input type="radio" name="payment_method_choice" value="{{ $value }}">
                                            <span class="payment-provider-content">
                                                <span class="payment-provider-name">{{ $bank['label'] }}</span>
                                                <span class="payment-provider-detail">No. Rekening: <span class="payment-provider-value">{{ $bank['number'] }}</span></span>
                                                <span class="payment-provider-detail">Atas Nama: <span class="payment-provider-value">{{ $accountOwner }}</span></span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>

                </div>

                <aside class="booking-aside">
                    <section class="booking-panel">
                        <div class="booking-section-head">
                            <div>
                                <h3>Ringkasan Harga</h3>
                                <p>Total akan menyesuaikan jumlah malam yang Anda pilih.</p>
                            </div>
                        </div>
                        <div class="booking-summary-row">
                            <span>Harga per malam</span>
                            <strong>Rp {{ number_format($property->price_per_night ?? 0, 0, ',', '.') }}</strong>
                        </div>
                        <div class="booking-summary-row">
                            <span>Jumlah malam</span>
                            <strong id="summary_nights">1 malam</strong>
                        </div>
                        <div class="booking-summary-row">
                            <span>Subtotal</span>
                            <strong id="summary_subtotal">Rp 0</strong>
                        </div>
                        <div class="booking-summary-row">
                            <span>Biaya layanan</span>
                            <strong id="summary_fee">Rp 0</strong>
                        </div>
                        <div class="booking-summary-row booking-price-total">
                            <span>Total pembayaran</span>
                            <strong id="summary_total">Rp 0</strong>
                        </div>

                        <div class="mt-3">
                            <label for="paymentProof" class="form-label">Bukti Pembayaran (jpg/png)</label>
                            <input type="file" name="payment_proof" id="paymentProof" class="form-control" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                        </div>

                        <button type="submit" class="customer-summary-btn mt-3">Booking Sekarang</button>
                        <a href="{{ route('customer.property.show', $property) }}" class="customer-summary-back">Kembali</a>

                        <div class="payment-instruction-card">
                            <h4>Instruksi Langkah Pembayaran</h4>
                            <ol class="payment-instruction-list">
                                <li>Pilih salah satu metode pembayaran di daftar e-wallet atau transfer bank.</li>
                                <li>Lakukan pembayaran sesuai nomor tujuan yang tampil pada metode tersebut.</li>
                                <li>Upload bukti pembayaran pada form di atas sebelum menekan tombol booking.</li>
                                <li>Tunggu verifikasi admin untuk memproses booking Anda.</li>
                            </ol>
                        </div>
                    </section>

                    <section class="booking-panel">
                        <div class="booking-section-head">
                            <div>
                                <h3>Jadwal yang Sudah Terisi</h3>
                                <p>Gunakan daftar ini untuk menghindari bentrok dengan booking aktif lain.</p>
                            </div>
                        </div>
                        @if (count($bookedSlots ?? []))
                            <div class="booking-slots">
                                @foreach ($bookedSlots as $slot)
                                    <div class="booking-slot-item">
                                        <strong>Terisi</strong><br>
                                        {{ $slot['label'] ?? '-' }}
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="booking-empty-state">Belum ada booking aktif di properti ini, jadi Anda bisa memilih tanggal dengan lebih leluasa.</div>
                        @endif
                    </section>
                </aside>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const checkInDateInput = document.getElementById('check_in_date');
            const checkInTimeInput = document.getElementById('check_in_time');
            const nightCountInput = document.getElementById('night_count');
            const checkoutPreview = document.getElementById('checkout_preview');
            const summaryNights = document.getElementById('summary_nights');
            const summarySubtotal = document.getElementById('summary_subtotal');
            const summaryFee = document.getElementById('summary_fee');
            const summaryTotal = document.getElementById('summary_total');
            const paymentMethodValue = document.getElementById('paymentMethodValue');
            const bookingForm = document.getElementById('bookingForm');

            const pricePerNight = Number(@json($property->price_per_night ?? 0)) || 0;
            const serviceFeePerNight = Number(@json($serviceFeePerNight ?? 50000)) || 0;
            const bookedSlots = @json($bookedSlots ?? []);

            const formatCurrency = (value) => `Rp ${Number(value || 0).toLocaleString('id-ID')}`;
            const formatDateTime = (value) => {
                if (!(value instanceof Date) || Number.isNaN(value.getTime())) {
                    return '-';
                }

                return value.toLocaleString('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                }).replace(/\./g, ':') + ' WIB';
            };

            const buildCheckinDateTime = () => {
                if (!checkInDateInput.value || !checkInTimeInput.value) {
                    return null;
                }

                return new Date(`${checkInDateInput.value}T${checkInTimeInput.value}:00+07:00`);
            };

            const updateSummary = () => {
                const nights = Math.max(1, Number(nightCountInput.value || 1));
                const checkin = buildCheckinDateTime();
                const subtotal = nights * pricePerNight;
                const fee = nights * serviceFeePerNight;
                const total = subtotal + fee;

                summaryNights.textContent = `${nights} malam`;
                summarySubtotal.textContent = formatCurrency(subtotal);
                summaryFee.textContent = formatCurrency(fee);
                summaryTotal.textContent = formatCurrency(total);

                if (!checkin) {
                    checkoutPreview.value = '-';
                    return;
                }

                const checkout = new Date(checkin.getTime());
                checkout.setDate(checkout.getDate() + nights);
                checkoutPreview.value = formatDateTime(checkout);
            };

            const isOverlapping = () => {
                const checkin = buildCheckinDateTime();
                const nights = Math.max(1, Number(nightCountInput.value || 1));

                if (!checkin) {
                    return false;
                }

                const checkout = new Date(checkin.getTime());
                checkout.setDate(checkout.getDate() + nights);

                return bookedSlots.some((slot) => {
                    const slotStart = slot.checkin_datetime ? new Date(slot.checkin_datetime.replace(' ', 'T') + '+07:00') : null;
                    const slotEnd = slot.checkout_datetime ? new Date(slot.checkout_datetime.replace(' ', 'T') + '+07:00') : null;

                    if (!slotStart || !slotEnd || Number.isNaN(slotStart.getTime()) || Number.isNaN(slotEnd.getTime())) {
                        return false;
                    }

                    return checkin < slotEnd && checkout > slotStart;
                });
            };

            document.querySelectorAll('input[name="payment_method_choice"]').forEach((radio) => {
                radio.addEventListener('change', () => {
                    paymentMethodValue.value = radio.value;
                });
            });

            const initialMethod = paymentMethodValue.value || 'ewallet_ovo';
            const initialRadio = document.querySelector(`input[name="payment_method_choice"][value="${initialMethod}"]`);
            if (initialRadio) {
                initialRadio.checked = true;
            }

            [checkInDateInput, checkInTimeInput, nightCountInput].forEach((input) => {
                input?.addEventListener('input', updateSummary);
            });

            bookingForm.addEventListener('submit', (event) => {
                if (isOverlapping()) {
                    event.preventDefault();
                    alert('Jadwal yang Anda pilih bertabrakan dengan booking lain. Silakan ubah tanggal, jam, atau jumlah malam.');
                }
            });

            updateSummary();
        });
    </script>
@endpush
