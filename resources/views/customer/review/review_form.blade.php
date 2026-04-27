@extends('customer.layouts.app')

@section('title', 'Kirim Review - JatimPrivateStay')

@push('styles')
    <style>
        .review-shell {
            max-width: 980px;
            margin: 0 auto;
        }

        .review-hero,
        .review-card {
            background: #fff;
            border: 1px solid #d7e8df;
            border-radius: 24px;
            box-shadow: 0 18px 34px rgba(13, 44, 32, 0.08);
        }

        .review-hero {
            padding: 24px;
            margin-bottom: 18px;
        }

        .review-hero h1 {
            margin: 0 0 8px;
            font-size: clamp(1.8rem, 3vw, 2.4rem);
        }

        .review-grid {
            display: grid;
            grid-template-columns: 1.1fr 1.7fr;
            gap: 18px;
        }

        .review-card {
            padding: 22px;
        }

        .review-property-cover {
            width: 100%;
            height: 220px;
            border-radius: 18px;
            background: #eef5f1 center/cover no-repeat;
            margin-bottom: 16px;
        }

        .rating-stars {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .rating-star {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            border: 1px solid #d2dde7;
            background: #fff;
            color: #c6cfda;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .rating-star.is-active {
            color: #f59e0b;
            background: #fff7df;
            border-color: #f2cc7a;
        }

        .review-card textarea.form-control {
            min-height: 130px;
            border-radius: 16px;
        }

        .review-section-title {
            margin: 0 0 10px;
            font-size: 1.15rem;
            font-weight: 800;
            color: #18344d;
        }

        @media (max-width: 900px) {
            .review-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $coverImage = $booking->property?->images?->firstWhere('is_cover', true) ?? $booking->property?->images?->first();
        $coverUrl = $coverImage ? storage_asset($coverImage->path) : '';
    @endphp

    <div class="review-shell">
        <div class="review-hero">
            <p class="customer-hero-kicker">Review Setelah Checkout</p>
            <h1>Bagikan pengalaman Anda</h1>
            <p class="customer-hero-subtitle">Review ini hanya tersedia untuk booking selesai milik Anda. Kirim ulasan properti sekaligus penilaian platform dalam satu langkah.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="review-grid">
            <aside class="review-card">
                <div class="review-property-cover" style="background-image:url('{{ $coverUrl }}')"></div>
                <h3 style="margin:0 0 8px;">{{ $booking->property?->name ?? 'Properti' }}</h3>
                <p class="customer-muted" style="margin-bottom:14px;">{{ $booking->property?->city }} • {{ $booking->property?->province }}</p>
                <div class="customer-muted">Check-in: {{ $booking->checkin_date_label }} {{ $booking->checkin_time_label }} WIB</div>
                <div class="customer-muted">Checkout: {{ $booking->checkout_date_label }} {{ $booking->checkout_time_label }} WIB</div>
                <div class="customer-muted">Durasi: {{ $booking->night_count }} malam</div>
                <div class="customer-muted">Booking ID: #{{ $booking->id }}</div>
            </aside>

            <section class="review-card">
                <form method="POST" action="{{ route('review.store') }}">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ old('booking_id', $booking->id) }}">

                    <div style="margin-bottom:24px;">
                        <h2 class="review-section-title">Review Properti</h2>
                        <p class="customer-muted">Nilai kenyamanan, kebersihan, fasilitas, dan pengalaman menginap Anda.</p>
                        <div class="rating-stars" data-rating-group="property">
                            @for ($star = 1; $star <= 5; $star++)
                                <button type="button" class="rating-star" data-target="property_rating" data-value="{{ $star }}" aria-label="Rating properti {{ $star }}">
                                    <i class="bi bi-star-fill"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="property_rating" id="property_rating" value="{{ old('property_rating') }}">
                        <div class="mt-3">
                            <textarea name="property_comment" class="form-control" placeholder="Tulis pengalaman menginap Anda...">{{ old('property_comment') }}</textarea>
                        </div>
                    </div>

                    <div style="margin-bottom:24px;">
                        <h2 class="review-section-title">Review Website / Platform</h2>
                        <p class="customer-muted">Nilai kemudahan pemesanan, desain website, pembayaran, dan pengalaman menggunakan platform.</p>
                        <div class="rating-stars" data-rating-group="platform">
                            @for ($star = 1; $star <= 5; $star++)
                                <button type="button" class="rating-star" data-target="platform_rating" data-value="{{ $star }}" aria-label="Rating platform {{ $star }}">
                                    <i class="bi bi-star-fill"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="platform_rating" id="platform_rating" value="{{ old('platform_rating') }}">
                        <div class="mt-3">
                            <textarea name="platform_comment" class="form-control" placeholder="Tulis masukan Anda untuk website...">{{ old('platform_comment') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                        <a href="{{ route('customer.booking.history') }}" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Kirim Review</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const starButtons = Array.from(document.querySelectorAll('.rating-star'));

            const paintGroup = (target, value) => {
                const numericValue = Number(value || 0);
                starButtons
                    .filter((button) => button.dataset.target === target)
                    .forEach((button) => {
                        button.classList.toggle('is-active', Number(button.dataset.value || 0) <= numericValue);
                    });
            };

            starButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    const target = button.dataset.target;
                    const value = button.dataset.value;
                    const input = document.getElementById(target);

                    if (!input) {
                        return;
                    }

                    input.value = value;
                    paintGroup(target, value);
                });
            });

            paintGroup('property_rating', document.getElementById('property_rating')?.value);
            paintGroup('platform_rating', document.getElementById('platform_rating')?.value);
        })();
    </script>
@endpush
