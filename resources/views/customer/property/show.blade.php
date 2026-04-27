@extends('customer.layouts.app')

@section('title', 'Detail Properti | JatimPrivateStay')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        .customer-detail-hero {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            padding: 18px 20px;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #d6e8df;
            box-shadow: 0 10px 18px rgba(13, 44, 32, 0.05);
            margin-bottom: 18px;
        }

        .customer-detail-hero h1 {
            margin: 0 0 6px;
            font-size: 30px;
            font-weight: 800;
            color: #132947;
        }

        .customer-detail-hero p {
            margin: 0;
            color: #607085;
        }

        .customer-detail-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: flex-start;
            width: 100%;
        }

        .customer-detail-left-stack {
            flex: 1 1 0;
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 0;
            width: 100%;
        }

        .customer-detail-gallery {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
            align-content: start;
            width: 100%;
            min-width: 0;
            justify-items: stretch;
        }

        .gallery-slider {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
            align-content: start;
            width: 100%;
            justify-items: stretch;
        }

        .gallery-stage {
            position: relative;
            overflow: hidden;
            width: 100%;
            border-radius: 16px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: #f3f7f5;
            cursor: pointer;
            touch-action: pan-y;
            justify-self: stretch;
        }

        .gallery-track {
            display: flex;
            width: 100%;
            transition: transform 0.4s ease;
        }

        .gallery-slide {
            min-width: 100%;
            width: 100%;
        }

        .photo {
            width: 100%;
            min-height: 360px;
            height: 360px;
            border-radius: 14px;
            background-size: cover;
            background-position: center;
        }

        .gallery-nav {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 12px;
            pointer-events: none;
        }

        .gallery-btn {
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            color: #132947;
            font-size: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.14);
            pointer-events: auto;
        }

        .gallery-thumbs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(84px, 1fr));
            gap: 10px;
            align-items: start;
        }

        .gallery-thumb {
            border: 0;
            padding: 0;
            border-radius: 12px;
            overflow: hidden;
            background: transparent;
            border: 2px solid transparent;
            align-self: start;
        }

        .gallery-thumb.is-active {
            border-color: #0bb96a;
        }

        .gallery-thumb-image {
            width: 100%;
            height: 72px;
            display: block;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
        }

        .gallery-lightbox {
            position: fixed;
            inset: 0;
            z-index: 1200;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(8, 14, 24, 0.88);
        }

        .gallery-lightbox.is-open {
            display: flex;
        }

        .gallery-lightbox-dialog {
            position: relative;
            width: min(1100px, 100%);
            max-height: calc(100vh - 48px);
            display: grid;
            gap: 14px;
        }

        .gallery-lightbox-stage {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            min-height: min(72vh, 760px);
            touch-action: pan-y;
        }

        .gallery-lightbox-track {
            display: flex;
            height: 100%;
            transition: transform 0.4s ease;
        }

        .gallery-lightbox-slide {
            min-width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .gallery-lightbox-image {
            width: 100%;
            height: min(68vh, 720px);
            object-fit: contain;
            border-radius: 14px;
            display: block;
        }

        .gallery-lightbox-nav {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            pointer-events: none;
        }

        .gallery-lightbox-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-size: 18px;
            z-index: 2;
        }

        .gallery-lightbox-thumbs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(88px, 1fr));
            gap: 10px;
        }

        .gallery-lightbox-thumb {
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 0;
            overflow: hidden;
            background: transparent;
        }

        .gallery-lightbox-thumb.is-active {
            border-color: #7ce0ba;
        }

        .gallery-lightbox-thumb-image {
            width: 100%;
            height: 72px;
            display: block;
            object-fit: cover;
        }

        .customer-detail-empty {
            display: grid;
            place-items: center;
            min-height: 220px;
            border-radius: 18px;
            border: 1px solid #d6e8df;
            background: #ffffff;
            color: #607085;
        }

        .customer-detail-card {
            background: #ffffff;
            border: 1px solid #d6e8df;
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 10px 18px rgba(13, 44, 32, 0.05);
        }

        .customer-detail-card h2 {
            margin: 0 0 10px;
            font-size: 20px;
            font-weight: 800;
            color: #132947;
        }

        .customer-detail-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .customer-detail-tags span {
            padding: 6px 10px;
            border-radius: 999px;
            background: #e8f6ef;
            color: #0aa15a;
            font-size: 12px;
            font-weight: 700;
        }

        .customer-detail-actions {
            display: flex;
            flex-wrap: nowrap;
            gap: 10px;
            align-items: center;
        }

        .customer-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid #d6e8df;
            background: #fff;
            color: #132947;
            white-space: nowrap;
        }

        .customer-action-btn.primary {
            background: #0bb96a;
            color: #ffffff;
            border-color: #0bb96a;
        }

        .customer-action-btn.outline {
            background: #f3fbf7;
            color: #0aa15a;
            border-color: #cfe4db;
        }

        .customer-action-btn.outline .bi-heart {
            color: #e11919;
        }

        .customer-action-btn.outline.is-active {
            background: #0bb96a;
            color: #ffffff;
            border-color: #0bb96a;
        }

        .customer-action-btn.outline.is-active .bi-heart,
        .customer-action-btn.outline.is-active .bi-heart-fill {
            color: #e11919;
        }

        #propertyMap {
            width: 100%;
            height: 300px;
            border-radius: 16px;
            border: 1px solid #d6e8df;
        }

        .customer-detail-card.map-card {
            width: 100%;
        }

        .customer-detail-info-card {
            flex: 0 0 340px;
            align-self: start;
            width: 340px;
            max-width: 100%;
        }

        .customer-detail-location-card {
            width: 100%;
        }

        .customer-detail-rules-card {
            flex: 0 0 100%;
            width: 100%;
        }

        .customer-detail-reviews-card {
            flex: 0 0 100%;
            width: 100%;
        }

        .customer-review-summary {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .customer-review-score {
            font-size: 32px;
            font-weight: 800;
            color: #132947;
        }

        .customer-review-stars {
            color: #f59e0b;
            letter-spacing: 2px;
        }

        .customer-review-list {
            display: grid;
            gap: 12px;
        }

        .customer-review-item {
            border: 1px solid #d6e8df;
            border-radius: 14px;
            padding: 14px;
            background: #fbfefc;
        }

        .customer-map-rules {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #d6e8df;
        }

        .customer-map-rules p {
            margin: 0;
            white-space: pre-line;
        }

        .leaflet-container {
            font-family: inherit;
        }

        @media (max-width: 900px) {
            .customer-detail-grid {
                flex-direction: column;
            }

            .customer-detail-gallery {
                width: 100%;
            }

            .customer-detail-left-stack,
            .customer-detail-info-card,
            .customer-detail-location-card,
            .customer-detail-rules-card,
            .customer-detail-reviews-card {
                flex: 0 0 auto;
                width: 100%;
                max-width: 100%;
            }

            .customer-detail-card.map-card {
                width: 100%;
            }

            .photo {
                min-height: 280px;
                height: 280px;
            }

            .gallery-lightbox {
                padding: 16px;
            }

            .gallery-lightbox-slide {
                padding: 14px;
            }

            .gallery-lightbox-image {
                height: min(62vh, 520px);
            }
        }

        @media (min-width: 992px) {
            .gallery-lightbox {
                left: 260px;
            }

            .gallery-lightbox-dialog {
                width: min(1100px, calc(100vw - 260px - 48px));
            }
        }
    </style>
@endpush

@section('content')
    <div class="customer-detail-hero">
        <div>
            <h1>{{ $property->name }}</h1>
            <p><i class="bi bi-geo-alt"></i> {{ $property->city }}, {{ $property->province }} · {{ $property->property_type }}</p>
        </div>
        <a href="{{ route('customer.search') }}" class="owner-form-back"><i class="bi bi-arrow-left"></i>Kembali</a>
    </div>

    <section class="customer-detail-grid">
        <div class="customer-detail-left-stack">
            <div class="customer-detail-gallery">
                @if ($property->images->isNotEmpty())
                    <div class="gallery-slider">
                        <div class="gallery-stage" id="galleryStage" aria-label="Buka galeri foto properti">
                            <div class="gallery-track" id="galleryTrack">
                                @foreach ($property->images as $image)
                                    <div class="gallery-slide">
                                        <div class="photo" style="background-image: url('{{ storage_asset($image->path) }}');"></div>
                                    </div>
                                @endforeach
                            </div>
                            @if ($property->images->count() > 1)
                                <div class="gallery-nav">
                                    <button type="button" class="gallery-btn" id="galleryPrev" aria-label="Foto sebelumnya">
                                        <i class="bi bi-chevron-left"></i>
                                    </button>
                                    <button type="button" class="gallery-btn" id="galleryNext" aria-label="Foto berikutnya">
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>
                            @endif
                        </div>

                        @if ($property->images->count() > 1)
                            <div class="gallery-thumbs" id="galleryThumbs">
                                @foreach ($property->images as $image)
                                    <button
                                        type="button"
                                        class="gallery-thumb{{ $loop->first ? ' is-active' : '' }}"
                                        data-slide-index="{{ $loop->index }}"
                                        aria-label="Lihat foto {{ $loop->iteration }}"
                                    >
                                        <span class="gallery-thumb-image" style="background-image: url('{{ storage_asset($image->path) }}');"></span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="customer-detail-empty">Belum ada foto.</div>
                @endif
            </div>

            <div class="customer-detail-card map-card map-card-left customer-detail-location-card">
                <h2>Lokasi</h2>
                <div id="propertyMap"
                     data-maps-link="{{ $property->maps_link }}"
                     data-map-lat="{{ $mapPoint['lat'] ?? '' }}"
                     data-map-lng="{{ $mapPoint['lng'] ?? '' }}"
                     data-address="{{ trim($property->address . ", " . $property->city . ", " . $property->province) }}"
                     data-city="{{ $property->city }}"></div>
                <div id="propertyMapFallback" style="display:none; margin-top: 10px; color: #607085; font-size: 13px;">
                    Lokasi belum tersedia. Pastikan link Google Maps berisi koordinat atau alamat yang valid.
                </div>
            </div>
        </div>

        <div class="customer-detail-card customer-detail-info-card">
            <h2>Informasi Properti</h2>
            <div class="customer-review-summary">
                <div class="customer-review-score">⭐ {{ number_format((float) ($property->rating_avg ?? 0), 1) }}</div>
                <div>
                    <div style="font-weight: 700; color: #132947;">{{ (int) ($property->rating_count ?? 0) }} ulasan</div>
                    <div class="customer-muted">Lihat semua review tamu yang sudah selesai menginap.</div>
                </div>
            </div>
            <p><strong>Harga/Malam:</strong> Rp {{ number_format($property->price_per_night ?? 0, 0, ',', '.') }}</p>
            <p><strong>Alamat:</strong> {{ $property->address }}</p>
            <p><strong>Kapasitas:</strong> {{ $property->guest_capacity }}</p>
            <p><strong>Kamar:</strong> {{ $property->room_count }} | <strong>Tempat Tidur:</strong> {{ $property->bed_count }} | <strong>Kamar Mandi:</strong> {{ $property->bath_count }}</p>
            <h2>Deskripsi</h2>
            <p>{{ $property->description ?: '-' }}</p>

            <h2>Fasilitas</h2>
            <div class="customer-detail-tags">
                @forelse ($property->facilities ?? [] as $facility)
                    <span>{{ $facility }}</span>
                @empty
                    <span>Tidak ada fasilitas.</span>
                @endforelse
            </div>

            <div class="customer-detail-actions" style="margin-top: 18px;">
                <button
                    type="button"
                    class="customer-action-btn outline {{ $isWishlisted ? 'is-active' : '' }}"
                    id="wishlistToggleBtn"
                    data-url="{{ route('customer.wishlist.toggle', $property) }}"
                >
                    <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                    <span>{{ $isWishlisted ? 'Tersimpan' : 'Favorit' }}</span>
                </button>
                <a href="{{ route('customer.transaction.show', $property) }}" class="customer-action-btn primary">
                    <i class="bi bi-calendar-check"></i> Booking Sekarang
                </a>
            </div>
        </div>

        <div class="customer-detail-card map-card map-card-left customer-detail-rules-card">
            <div class="customer-map-rules">
                <h2>Aturan Menginap</h2>
                @if (filled($property->rules))
                    <p>{{ $property->rules }}</p>
                @else
                    <p>-</p>
                @endif
            </div>
        </div>

        <div class="customer-detail-card map-card customer-detail-reviews-card">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:14px;">
                <h2 style="margin: 0;">Ulasan Tamu</h2>
                <span class="customer-muted">{{ (int) ($property->rating_count ?? 0) }} review</span>
            </div>

            <div class="customer-review-list">
                @forelse ($reviews as $review)
                    <article class="customer-review-item">
                        <div style="display:flex; justify-content:space-between; gap:10px; align-items:start;">
                            <div>
                                <div style="font-weight: 700; color:#132947;">{{ $review->user?->name ?? 'Pengguna' }}</div>
                                <div class="customer-review-stars">
                                    {{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}
                                </div>
                            </div>
                            <div class="customer-muted" style="font-size: 13px;">{{ $review->created_at?->format('d M Y') }}</div>
                        </div>
                        <p style="margin: 10px 0 0; color:#475569;">{{ $review->comment ?: 'Tamu tidak menambahkan komentar.' }}</p>
                    </article>
                @empty
                    <div class="customer-empty">Belum ada review untuk properti ini.</div>
                @endforelse
            </div>
        </div>
    </section>

    @if ($property->images->isNotEmpty())
        <div class="gallery-lightbox" id="galleryLightbox" aria-hidden="true">
            <div class="gallery-lightbox-dialog" role="dialog" aria-modal="true" aria-label="Galeri foto properti">
                <div class="gallery-lightbox-stage">
                    <button type="button" class="gallery-lightbox-close" id="galleryLightboxClose" aria-label="Tutup galeri">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <div class="gallery-lightbox-track" id="galleryLightboxTrack">
                        @foreach ($property->images as $image)
                            <div class="gallery-lightbox-slide">
                                <img
                                    src="{{ storage_asset($image->path) }}"
                                    alt="Foto properti {{ $loop->iteration }}"
                                    class="gallery-lightbox-image"
                                >
                            </div>
                        @endforeach
                    </div>
                    @if ($property->images->count() > 1)
                        <div class="gallery-lightbox-nav">
                            <button type="button" class="gallery-btn" id="galleryLightboxPrev" aria-label="Foto sebelumnya">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <button type="button" class="gallery-btn" id="galleryLightboxNext" aria-label="Foto berikutnya">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    @endif
                </div>

                @if ($property->images->count() > 1)
                    <div class="gallery-lightbox-thumbs" id="galleryLightboxThumbs">
                        @foreach ($property->images as $image)
                            <button
                                type="button"
                                class="gallery-lightbox-thumb{{ $loop->first ? ' is-active' : '' }}"
                                data-slide-index="{{ $loop->index }}"
                                aria-label="Pilih foto {{ $loop->iteration }}"
                            >
                                <img
                                    src="{{ storage_asset($image->path) }}"
                                    alt="Thumbnail foto properti {{ $loop->iteration }}"
                                    class="gallery-lightbox-thumb-image"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        (() => {
            const track = document.getElementById("galleryTrack");
            const stage = document.getElementById("galleryStage");
            const prevBtn = document.getElementById("galleryPrev");
            const nextBtn = document.getElementById("galleryNext");
            const thumbs = Array.from(document.querySelectorAll("#galleryThumbs .gallery-thumb"));
            const lightbox = document.getElementById("galleryLightbox");
            const lightboxTrack = document.getElementById("galleryLightboxTrack");
            const lightboxPrevBtn = document.getElementById("galleryLightboxPrev");
            const lightboxNextBtn = document.getElementById("galleryLightboxNext");
            const lightboxCloseBtn = document.getElementById("galleryLightboxClose");
            const lightboxThumbs = Array.from(document.querySelectorAll("#galleryLightboxThumbs .gallery-lightbox-thumb"));

            if (!track) {
                return;
            }

            const slides = Array.from(track.children);
            let currentIndex = 0;

            const renderLightboxSlide = (index) => {
                if (!lightboxTrack) {
                    return;
                }

                lightboxTrack.style.transform = `translateX(-${index * 100}%)`;
                lightboxThumbs.forEach((thumb, thumbIndex) => {
                    thumb.classList.toggle("is-active", thumbIndex === index);
                });
            };

            const renderSlide = (index) => {
                currentIndex = (index + slides.length) % slides.length;
                track.style.transform = `translateX(-${currentIndex * 100}%)`;

                thumbs.forEach((thumb, thumbIndex) => {
                    thumb.classList.toggle("is-active", thumbIndex === currentIndex);
                });

                renderLightboxSlide(currentIndex);
            };

            const openLightbox = () => {
                if (!lightbox) {
                    return;
                }

                renderLightboxSlide(currentIndex);
                lightbox.classList.add("is-open");
                lightbox.setAttribute("aria-hidden", "false");
                document.body.style.overflow = "hidden";
            };

            const closeLightbox = () => {
                if (!lightbox) {
                    return;
                }

                lightbox.classList.remove("is-open");
                lightbox.setAttribute("aria-hidden", "true");
                document.body.style.overflow = "";
            };

            prevBtn?.addEventListener("click", () => renderSlide(currentIndex - 1));
            nextBtn?.addEventListener("click", () => renderSlide(currentIndex + 1));
            lightboxPrevBtn?.addEventListener("click", () => renderSlide(currentIndex - 1));
            lightboxNextBtn?.addEventListener("click", () => renderSlide(currentIndex + 1));
            lightboxCloseBtn?.addEventListener("click", closeLightbox);

            const bindSwipe = (element, onPrev, onNext) => {
                if (!element) {
                    return;
                }

                let startX = 0;
                let startY = 0;
                let pointerMoved = false;

                element.addEventListener("pointerdown", (event) => {
                    startX = event.clientX;
                    startY = event.clientY;
                    pointerMoved = false;
                });

                element.addEventListener("pointermove", (event) => {
                    if (!startX && !startY) {
                        return;
                    }

                    const diffX = event.clientX - startX;
                    const diffY = event.clientY - startY;

                    if (Math.abs(diffX) > 12 && Math.abs(diffX) > Math.abs(diffY)) {
                        pointerMoved = true;
                    }
                });

                element.addEventListener("pointerup", (event) => {
                    if (!startX && !startY) {
                        return;
                    }

                    const diffX = event.clientX - startX;
                    const diffY = event.clientY - startY;

                    if (Math.abs(diffX) > 50 && Math.abs(diffX) > Math.abs(diffY)) {
                        if (diffX < 0) {
                            onNext();
                        } else {
                            onPrev();
                        }
                    }

                    startX = 0;
                    startY = 0;
                    setTimeout(() => {
                        pointerMoved = false;
                    }, 0);
                });

                element.addEventListener("pointercancel", () => {
                    startX = 0;
                    startY = 0;
                    pointerMoved = false;
                });

                element.addEventListener("dragstart", (event) => {
                    event.preventDefault();
                });

                return () => pointerMoved;
            };

            const stageSwipeMoved = bindSwipe(
                stage,
                () => renderSlide(currentIndex - 1),
                () => renderSlide(currentIndex + 1)
            );

            bindSwipe(
                document.querySelector(".gallery-lightbox-stage"),
                () => renderSlide(currentIndex - 1),
                () => renderSlide(currentIndex + 1)
            );

            stage?.addEventListener("click", (event) => {
                if (stageSwipeMoved?.() || event.target.closest(".gallery-btn")) {
                    return;
                }

                openLightbox();
            });

            thumbs.forEach((thumb) => {
                thumb.addEventListener("click", () => {
                    renderSlide(Number(thumb.dataset.slideIndex || 0));
                });
            });

            lightbox?.addEventListener("click", (event) => {
                if (event.target === lightbox) {
                    closeLightbox();
                }
            });

            lightboxThumbs.forEach((thumb) => {
                thumb.addEventListener("click", () => {
                    renderSlide(Number(thumb.dataset.slideIndex || 0));
                });
            });

            document.addEventListener("keydown", (event) => {
                if (!lightbox?.classList.contains("is-open")) {
                    return;
                }

                if (event.key === "Escape") {
                    closeLightbox();
                } else if (event.key === "ArrowLeft") {
                    renderSlide(currentIndex - 1);
                } else if (event.key === "ArrowRight") {
                    renderSlide(currentIndex + 1);
                }
            });

            renderSlide(0);
        })();

        const mapEl = document.getElementById('propertyMap');
        if (mapEl && window.L) {
            const link = mapEl.dataset.mapsLink || '';
            const serverLat = parseFloat(mapEl.dataset.mapLat || '');
            const serverLng = parseFloat(mapEl.dataset.mapLng || '');
            const serverCoords = Number.isFinite(serverLat) && Number.isFinite(serverLng)
                ? [serverLat, serverLng]
                : null;
            const decodeMapValue = (value) => {
                if (!value) return '';
                try {
                    return decodeURIComponent(value.replace(/\+/g, ' ')).trim();
                } catch (_) {
                    return value.replace(/\+/g, ' ').trim();
                }
            };
            const parseCoordsText = (text) => {
                if (!text) return null;
                const coordMatch = text.match(/(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)/);
                if (!coordMatch) return null;
                return [parseFloat(coordMatch[1]), parseFloat(coordMatch[2])];
            };
            const extractQueryParam = (urlValue, key) => {
                const escaped = key.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                const matcher = new RegExp(`[?&]${escaped}=([^&#]+)`, 'i');
                const match = urlValue.match(matcher);
                return match ? decodeMapValue(match[1]) : '';
            };
            const placeNameFromPath = (urlValue) => {
                const match = urlValue.match(/\/place\/([^/]+)/i);
                return match ? decodeMapValue(match[1]) : '';
            };
            const coordFromLink = () => {
                const parsers = [
                    { regex: /!3d(-?\d+\.?\d*)!4d(-?\d+\.?\d*)/i, type: 'place' },
                    { regex: /!4d(-?\d+\.?\d*)!3d(-?\d+\.?\d*)/i, type: 'place' },
                    { regex: /[?&]q=\s*(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i, type: 'query' },
                    { regex: /[?&]query=\s*(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i, type: 'query' },
                    { regex: /[?&]ll=\s*(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i, type: 'query' },
                    { regex: /[?&]center=\s*(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i, type: 'query' },
                    { regex: /@(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i, type: 'viewport' }
                ];
                for (const parser of parsers) {
                    const match = link.match(parser.regex);
                    if (!match) continue;
                    return {
                        center: [parseFloat(match[1]), parseFloat(match[2])],
                        type: parser.type
                    };
                }
                return null;
            };

            const coordsData = coordFromLink();
            const coords = coordsData ? coordsData.center : null;
            const qParam = extractQueryParam(link, 'q');
            const queryParam = extractQueryParam(link, 'query');
            const mapQueryText = qParam || queryParam || placeNameFromPath(link);
            const mapQueryCoords = parseCoordsText(mapQueryText);
            const mapQueryHasText = mapQueryText && !mapQueryCoords;
            const fallbackEl = document.getElementById('propertyMapFallback');
            const address = mapEl.dataset.address || '';
            const city = (mapEl.dataset.city || '').toLowerCase();
            const mapsLink = mapEl.dataset.mapsLink || '';
            const cityCenters = {
                'malang': [-7.9666, 112.6326],
                'kota malang': [-7.9666, 112.6326],
                'surabaya': [-7.2575, 112.7521],
                'sidoarjo': [-7.4478, 112.7183],
                'batu': [-7.8710, 112.5264],
            };

            const openMaps = () => {
                if (mapsLink) {
                    window.open(mapsLink, '_blank', 'noopener,noreferrer');
                    return;
                }
                if (address) {
                    window.open(`https://www.google.com/maps?q=${encodeURIComponent(address)}`, '_blank', 'noopener,noreferrer');
                    return;
                }
                if (Array.isArray(centerForLink)) {
                    const [lat, lon] = centerForLink;
                    window.open(`https://www.google.com/maps?q=${lat},${lon}`, '_blank', 'noopener,noreferrer');
                }
            };

            let centerForLink = null;

            const initMap = (center) => {
                centerForLink = center;
                const map = L.map(mapEl, { zoomControl: true, scrollWheelZoom: false }).setView(center, 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);
                const marker = L.marker(center).addTo(map);
                marker.on('click', openMaps);
                map.on('click', openMaps);
            };

            const geocodeAndInit = (query) => {
                if (!query) return Promise.resolve(false);
                return fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
                    .then((response) => response.json())
                    .then((data) => {
                        if (Array.isArray(data) && data.length > 0) {
                            const lat = parseFloat(data[0].lat);
                            const lon = parseFloat(data[0].lon);
                            initMap([lat, lon]);
                            return true;
                        }
                        return false;
                    })
                    .catch(() => false);
            };

            if (serverCoords) {
                initMap(serverCoords);
            } else if (coordsData && coordsData.type !== 'viewport') {
                initMap(coords);
            } else if (mapQueryCoords) {
                initMap(mapQueryCoords);
            } else if (coordsData && coordsData.type === 'viewport') {
                initMap(coords);
            } else if (mapQueryHasText) {
                geocodeAndInit(mapQueryText).then((success) => {
                    if (success) return;
                    if (address) {
                        geocodeAndInit(address).then((addressSuccess) => {
                            if (addressSuccess) return;
                            if (cityCenters[city]) {
                                initMap(cityCenters[city]);
                            } else if (fallbackEl) {
                                fallbackEl.style.display = 'block';
                            }
                        });
                    } else if (cityCenters[city]) {
                        initMap(cityCenters[city]);
                    } else if (fallbackEl) {
                        fallbackEl.style.display = 'block';
                    }
                });
            } else if (address) {
                geocodeAndInit(address).then((success) => {
                    if (!success) {
                        if (cityCenters[city]) {
                            initMap(cityCenters[city]);
                        } else if (fallbackEl) {
                            fallbackEl.style.display = 'block';
                        }
                    }
                });
            } else if (cityCenters[city]) {
                initMap(cityCenters[city]);
            } else if (fallbackEl) {
                fallbackEl.style.display = 'block';
            }
        }
    </script>
    <script>
        const wishlistBtn = document.getElementById('wishlistToggleBtn');
        if (wishlistBtn) {
            wishlistBtn.addEventListener('click', async () => {
                const url = wishlistBtn.dataset.url;
                if (!url) return;

                wishlistBtn.disabled = true;
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        throw new Error('Request failed');
                    }

                    const data = await response.json();
                    const label = wishlistBtn.querySelector('span');
                    const icon = wishlistBtn.querySelector('i');
                    const isAdded = Boolean(data && data.added);
                    wishlistBtn.classList.toggle('is-active', isAdded);
                    if (label) {
                        label.textContent = isAdded ? 'Tersimpan' : 'Favorit';
                    }
                    if (icon) {
                        icon.classList.toggle('bi-heart-fill', isAdded);
                        icon.classList.toggle('bi-heart', !isAdded);
                    }
                } catch (error) {
                    alert('Gagal menyimpan wishlist. Coba lagi.');
                } finally {
                    wishlistBtn.disabled = false;
                }
            });
        }
    </script>
@endpush
