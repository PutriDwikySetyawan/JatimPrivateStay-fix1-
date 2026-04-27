@extends('customer.layouts.app')

@section('title', 'Booking Saya - JatimPrivateStay')

@section('content')
    <div class="customer-booking-wrap">
        <header class="customer-booking-hero">
            <div>
                <p class="customer-hero-kicker">Booking Saya</p>
                <h1>Riwayat stay &amp; rencana menginap</h1>
                <p class="customer-hero-subtitle">Pantau status booking, waktu checkout otomatis, dan akses review setelah masa inap selesai.</p>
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

        <section class="customer-booking-summary">
            <article class="customer-booking-stat">
                <div class="customer-booking-icon"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <h3>Booking Aktif</h3>
                    <p>{{ $stats['active'] ?? 0 }} booking</p>
                </div>
            </article>
            <article class="customer-booking-stat">
                <div class="customer-booking-icon"><i class="bi bi-clock-history"></i></div>
                <div>
                    <h3>Riwayat</h3>
                    <p>{{ $stats['history'] ?? 0 }} booking</p>
                </div>
            </article>
            <article class="customer-booking-stat">
                <div class="customer-booking-icon"><i class="bi bi-x-circle"></i></div>
                <div>
                    <h3>Dibatalkan</h3>
                    <p>{{ $stats['cancelled'] ?? 0 }} booking</p>
                </div>
            </article>
        </section>

        <section class="customer-booking-list" style="display:grid; gap:14px;">
            @forelse ($bookings as $booking)
                @php
                    $coverImage = $booking->property?->images?->firstWhere('is_cover', true) ?? $booking->property?->images?->first();
                    $coverUrl = $coverImage ? storage_asset($coverImage->path) : null;
                    $bookedAtWib = $booking->created_at?->timezone('Asia/Jakarta');
                    $canReview = $booking->canBeReviewedBy(auth()->user());
                    $isReviewed = $booking->propertyReview || $booking->platformReview;
                    $statusClass = match($booking->status) {
                        'approved', 'confirmed', 'ongoing' => 'success',
                        'completed' => 'primary',
                        'rejected' => 'danger',
                        'cancelled' => 'secondary',
                        default => 'warning',
                    };
                @endphp
                <article class="customer-booking-item">
                    <div class="customer-booking-card">
                        <div class="customer-booking-cover">
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}" alt="{{ $booking->property->name ?? 'Cover properti' }}" class="customer-booking-cover-image">
                            @else
                                <div class="customer-booking-cover-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </div>
                        <div class="customer-booking-content">
                            <div class="customer-booking-top">
                                <div>
                                    <h4 class="customer-booking-title">{{ $booking->property->name ?? '-' }}</h4>
                                    <div class="customer-muted">
                                        Check-in {{ $booking->checkin_date_label }} {{ $booking->checkin_time_label }} WIB
                                    </div>
                                    <div class="customer-muted">
                                        Checkout {{ $booking->checkout_date_label }} {{ $booking->checkout_time_label }} WIB
                                    </div>
                                    <div class="customer-booking-meta">
                                        Dibooking: {{ $bookedAtWib ? $bookedAtWib->format('d M Y H:i') . ' WIB' : '-' }}
                                    </div>
                                </div>
                                <span class="badge bg-{{ $statusClass }}">{{ ucfirst($booking->status) }}</span>
                            </div>

                            <div class="customer-booking-facts">
                                <div><strong>Durasi</strong><br>{{ $booking->night_count ?? 0 }} malam</div>
                                <div><strong>Total</strong><br>Rp {{ number_format((float) $booking->total_payment_amount, 0, ',', '.') }}</div>
                                <div><strong>Service Fee</strong><br>Rp {{ number_format((float) $booking->service_fee_amount, 0, ',', '.') }}</div>
                                <div><strong>Subtotal</strong><br>Rp {{ number_format((float) $booking->subtotal_amount, 0, ',', '.') }}</div>
                            </div>

                            <div class="customer-booking-actions">
                                @if ($booking->payment_proof)
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-success js-proof-trigger"
                                        data-proof-url="{{ storage_asset($booking->payment_proof) }}"
                                        data-proof-label="Bukti pembayaran"
                                    >
                                        Lihat Bukti
                                    </button>
                                @endif

                                @if ($canReview)
                                    <a href="{{ route('review.create', $booking) }}" class="btn btn-sm btn-primary">
                                        Review Properti &amp; Platform
                                    </a>
                                @elseif ($isReviewed)
                                    <span class="badge text-bg-success">Review sudah dikirim</span>
                                @elseif ($booking->status === \App\Models\Booking::STATUS_COMPLETED)
                                    <span class="badge text-bg-light">Review akan aktif setelah checkout terlewati</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="customer-empty">Belum ada riwayat booking.</div>
            @endforelse
        </section>

        <div class="customer-pagination" style="margin-top:16px;">
            {{ $bookings->links() }}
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

@push('styles')
    <style>
        .customer-booking-item {
            border: 1px solid #dcebe2;
            border-radius: 16px;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(24, 65, 46, 0.06);
        }

        .customer-booking-card {
            display: grid;
            grid-template-columns: 240px minmax(0, 1fr);
            gap: 0;
            min-height: 220px;
        }

        .customer-booking-cover {
            display: block;
            background: linear-gradient(180deg, #f4fbf7 0%, #eaf5ef 100%);
            border-right: 1px solid #e0ece5;
            overflow: hidden;
        }

        .customer-booking-cover-image {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 220px;
            object-fit: cover;
            object-position: center;
            background: #edf5f0;
        }

        .customer-booking-cover-placeholder {
            width: 100%;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #ecf6f0, #dcecdf);
            color: #7fa28e;
            font-size: 32px;
        }

        .customer-booking-content {
            padding: 18px 22px 20px;
        }

        .customer-booking-top {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: flex-start;
        }

        .customer-booking-title {
            margin: 0 0 6px;
            font-size: clamp(22px, 2.2vw, 28px);
            line-height: 1.15;
            color: #13314d;
            font-weight: 800;
        }

        .customer-booking-meta {
            margin-top: 4px;
            font-size: 12px;
            color: #64748b;
        }

        .customer-booking-facts {
            margin-top: 14px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            font-size: 13px;
            padding-top: 14px;
            border-top: 1px solid #e8f1eb;
        }

        .customer-booking-facts strong {
            color: #0f2c47;
            font-size: 14px;
        }

        .customer-booking-actions {
            margin-top: 16px;
            display: inline-flex;
            gap: 10px;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center;
            justify-content: flex-start;
            width: fit-content;
            max-width: 100%;
        }

        .customer-booking-actions .btn,
        .customer-booking-actions .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            width: auto !important;
            flex: 0 0 auto;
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
            background: #ffffff;
            border: 1px solid #dbe4ec;
            border-radius: 14px;
            padding: 10px;
            box-shadow: 0 18px 44px rgba(0, 0, 0, 0.34);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .payment-proof-modal__close {
            position: absolute;
            top: -14px;
            right: -14px;
            width: 40px;
            height: 40px;
            border-radius: 999px;
            border: 1px solid #d3dbe3;
            background: #ffffff;
            color: #1f2937;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .payment-proof-modal__image {
            display: block;
            width: auto;
            max-width: 100%;
            height: auto;
            max-height: calc(100vh - 160px);
            object-fit: contain;
            border-radius: 10px;
            background: #f2f6fb;
        }

        .payment-proof-modal__caption {
            margin: 8px 4px 2px;
            color: #0f172a;
            font-size: 0.95rem;
            font-weight: 600;
            text-align: center;
        }

        @media (max-width: 768px) {
            .customer-booking-card {
                grid-template-columns: 1fr;
            }

            .customer-booking-cover {
                border-right: 0;
                border-bottom: 1px solid #e0ece5;
            }

            .customer-booking-cover-image {
                min-height: 240px;
            }

            .customer-booking-content {
                padding: 16px;
            }

            .customer-booking-top {
                flex-direction: column;
            }

            .customer-booking-facts {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .customer-booking-actions {
                flex-wrap: wrap;
            }
        }
    </style>
@endpush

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
