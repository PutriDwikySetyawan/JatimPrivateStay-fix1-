<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $property->name }} | JatimPrivateStay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        :root {
            --ink: #0f172a;
            --muted: #52606d;
            --accent: #0f9d74;
            --bg: #f6fbf9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Sora", sans-serif;
            color: var(--ink);
            background: radial-gradient(circle at top, #e2f4ef 0%, #f8fafc 55%, #f5f0e8 100%);
        }

        .wrap {
            width: min(1150px, 92vw);
            margin: 34px auto 50px;
        }

        .hero {
            background: #fff;
            border-radius: 24px;
            padding: 22px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-family: "Fraunces", serif;
            font-size: clamp(1.7rem, 2.8vw, 2.4rem);
            margin-bottom: 8px;
        }

        .hero p {
            color: var(--muted);
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            border: 1px solid rgba(15, 23, 42, 0.15);
            background: #fff;
            color: var(--ink);
            font-weight: 600;
            font-size: 0.84rem;
            text-decoration: none;
            padding: 8px 12px;
            white-space: nowrap;
        }

        .promo {
            margin-top: 12px;
            border-left: 4px solid var(--accent);
            border-radius: 10px;
            background: #ebf8f3;
            color: #0b6b52;
            padding: 11px 13px;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 16px;
            align-items: start;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            padding: 18px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.07);
        }

        .card h2 {
            font-size: 1.2rem;
            margin-bottom: 12px;
        }

        .gallery-card {
            grid-column: 1;
        }

        .right-stack {
            grid-column: 2;
            display: grid;
            gap: 12px;
            align-content: start;
        }

        .features-card {
            grid-column: 1 / -1;
        }

        .gallery-slider {
            display: grid;
            gap: 12px;
        }

        .gallery-stage {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: #f3f7f5;
            cursor: pointer;
            touch-action: pan-y;
        }

        .gallery-track {
            display: flex;
            transition: transform 0.4s ease;
        }

        .gallery-slide {
            min-width: 100%;
        }

        .photo {
            min-height: 360px;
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
            color: var(--ink);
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
        }

        .gallery-thumb {
            border: 0;
            padding: 0;
            border-radius: 12px;
            overflow: hidden;
            background: transparent;
            border: 2px solid transparent;
        }

        .gallery-thumb.is-active {
            border-color: var(--accent);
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

        .detail-list {
            display: grid;
            gap: 8px;
            color: #1e293b;
            font-size: 0.95rem;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tags span {
            background: #e6f6ef;
            color: #0b6b52;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .facility-icon {
            font-size: 0.9rem;
            line-height: 1;
        }

        .rules-list {
            margin-left: 18px;
            color: #1e293b;
            display: grid;
            gap: 8px;
            line-height: 1.5;
        }

        #detailMap {
            width: 100%;
            height: 190px;
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .map-fallback {
            color: var(--muted);
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .maps-link {
            display: inline-block;
            margin-top: 10px;
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }

        .review-summary {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .review-summary strong {
            font-size: 1.8rem;
        }

        .review-list {
            display: grid;
            gap: 12px;
        }

        .review-item {
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 14px;
            padding: 14px;
            background: #fcfffe;
        }

        @media (max-width: 900px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .gallery-card,
            .right-stack,
            .features-card {
                grid-column: 1;
            }

            .photo {
                min-height: 240px;
            }

            .gallery-lightbox {
                padding: 14px;
            }

            .gallery-lightbox-slide {
                padding: 18px;
            }

            .gallery-lightbox-image {
                height: min(58vh, 520px);
            }
        }
    </style>
</head>
<body>
    <main class="wrap">
        <section class="hero">
            <div>
                <h1>{{ $property->name }}</h1>
                <p><i class="bi bi-geo-alt"></i> {{ $property->city }}, {{ $property->province }} · {{ $property->property_type }}</p>
                <div class="promo">Jika tertarik dengan properti ini, silahkan daftar dan booking secepatnya.</div>
            </div>
            <a href="{{ route('home') }}" class="back-btn"><i class="bi bi-arrow-left"></i>Kembali ke Landing Page</a>
        </section>

        <section class="grid">
            <article class="card gallery-card">
                <h2>Foto Properti</h2>
                <div class="gallery-slider">
                    @forelse ($property->images as $image)
                        @if ($loop->first)
                            <div class="gallery-stage" id="galleryStage" aria-label="Buka galeri foto properti">
                                <div class="gallery-track" id="galleryTrack">
                        @endif
                        <div class="gallery-slide">
                            <div class="photo" style="background-image: url('{{ storage_asset($image->path) }}');"></div>
                        </div>
                        @if ($loop->last)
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
                                    @foreach ($property->images as $thumb)
                                        <button
                                            type="button"
                                            class="gallery-thumb{{ $loop->first ? ' is-active' : '' }}"
                                            data-slide-index="{{ $loop->index }}"
                                            aria-label="Lihat foto {{ $loop->iteration }}"
                                        >
                                            <span class="gallery-thumb-image" style="background-image: url('{{ storage_asset($thumb->path) }}');"></span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                    @empty
                        <div class="map-fallback">Belum ada foto properti.</div>
                    @endforelse
                </div>
            </article>

            <div class="right-stack">
                <article class="card info-card">
                    <h2>Informasi Properti</h2>
                    <div class="review-summary">
                        <strong>⭐ {{ number_format((float) ($property->rating_avg ?? 0), 1) }}</strong>
                        <div>{{ (int) ($property->rating_count ?? 0) }} ulasan tamu</div>
                    </div>
                    <div class="detail-list">
                        <div><strong>Harga / Malam:</strong> Rp {{ number_format($property->price_per_night ?? 0, 0, ',', '.') }}</div>
                        <div><strong>Kapasitas Tamu:</strong> {{ $property->guest_capacity ?? '-' }}</div>
                        <div><strong>Kamar:</strong> {{ $property->room_count ?? '-' }}</div>
                        <div><strong>Tempat Tidur:</strong> {{ $property->bed_count ?? '-' }}</div>
                        <div><strong>Kamar Mandi:</strong> {{ $property->bath_count ?? '-' }}</div>
                        <div><strong>Alamat:</strong> {{ $property->address }}</div>
                    </div>
                    <h2 style="margin-top: 16px;">Deskripsi</h2>
                    <p>{{ $property->description ?: '-' }}</p>
                </article>

                <article class="card map-card">
                    <h2>Lokasi</h2>
                    <div id="detailMap"
                        data-map-lat="{{ $mapPoint['lat'] ?? '' }}"
                        data-map-lng="{{ $mapPoint['lng'] ?? '' }}"
                        data-maps-link="{{ $property->maps_link }}"
                        data-city="{{ $property->city }}"
                    ></div>
                    <div id="detailMapFallback" class="map-fallback" style="display:none;">Lokasi koordinat belum tersedia.</div>
            </article>
            </div>

            <article class="card features-card">
                <h2>Fasilitas</h2>
                <div class="tags">
                    @forelse ($property->facilities ?? [] as $facility)
                        @php
                            $facilityKey = strtolower(trim((string) $facility));
                            $iconClass = match (true) {
                                str_contains($facilityKey, 'wifi') => 'bi-wifi',
                                str_contains($facilityKey, 'ac') => 'bi-snow',
                                str_contains($facilityKey, 'kolam') => 'bi-water',
                                str_contains($facilityKey, 'parkir') => 'bi-p-circle',
                                str_contains($facilityKey, 'tv') => 'bi-tv',
                                str_contains($facilityKey, 'dapur') => 'bi-cup-hot',
                                str_contains($facilityKey, 'bbq') => 'bi-fire',
                                str_contains($facilityKey, 'kamar mandi') => 'bi-droplet',
                                default => 'bi-house-check',
                            };
                        @endphp
                        <span><i class="bi {{ $iconClass }} facility-icon"></i>{{ $facility }}</span>
                    @empty
                        <span>Tidak ada fasilitas.</span>
                    @endforelse
                </div>

                <h2 style="margin-top: 16px;">Aturan</h2>
                @php
                    $rulesText = trim($property->rules ?? '');
                    $ruleItems = [];
                    if ($rulesText !== '') {
                        $parts = preg_split('/\\s*\\d+\\.\\s*/', $rulesText, -1, PREG_SPLIT_NO_EMPTY);
                        if ($parts && count($parts) > 1) {
                            $ruleItems = $parts;
                        } else {
                            $ruleItems = preg_split('/\\r\\n|\\r|\\n/', $rulesText);
                        }
                        $ruleItems = array_values(array_filter(array_map('trim', $ruleItems)));
                    }
                @endphp
                @if (count($ruleItems))
                    <ol class="rules-list">
                        @foreach ($ruleItems as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ol>
                @else
                    <p>-</p>
                @endif
            </article>

            <article class="card features-card">
                <h2>Ulasan Tamu</h2>
                <div class="review-list">
                    @forelse ($reviews as $review)
                        <div class="review-item">
                            <div style="display:flex; justify-content:space-between; gap:10px;">
                                <div>
                                    <strong>{{ $review->user?->name ?? 'Pengguna' }}</strong>
                                    <div style="color:#f59e0b;">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</div>
                                </div>
                                <span class="map-fallback">{{ $review->created_at?->format('d M Y') }}</span>
                            </div>
                            <p style="margin-top: 10px;">{{ $review->comment ?: 'Tamu tidak menambahkan komentar.' }}</p>
                        </div>
                    @empty
                        <div class="map-fallback">Belum ada review untuk properti ini.</div>
                    @endforelse
                </div>
            </article>
        </section>
    </main>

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
                                aria-label="Lihat foto {{ $loop->iteration }}"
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

        const mapEl = document.getElementById("detailMap");
        if (mapEl && window.L) {
            const lat = Number(mapEl.dataset.mapLat);
            const lng = Number(mapEl.dataset.mapLng);
            const mapsLink = mapEl.dataset.mapsLink || "";
            const fallback = document.getElementById("detailMapFallback");
            const cityKey = String(mapEl.dataset.city || "").toLowerCase();
            const fallbackCenter = {
                batu: [-7.8710, 112.5264],
                malang: [-7.9666, 112.6326],
                kediri: [-7.8169, 112.0114],
                banyuwangi: [-8.2192, 114.3691],
            };

            const center = Number.isFinite(lat) && Number.isFinite(lng)
                ? [lat, lng]
                : (fallbackCenter[cityKey] || null);

            if (!center) {
                if (fallback) fallback.style.display = "block";
            } else {
                const openMaps = () => {
                    if (mapsLink) {
                        window.open(mapsLink, "_blank", "noopener,noreferrer");
                        return;
                    }
                    window.open(`https://www.google.com/maps?q=${center[0]},${center[1]}`, "_blank", "noopener,noreferrer");
                };

                const map = L.map(mapEl, { zoomControl: true, scrollWheelZoom: false }).setView(center, 13);
                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                    maxZoom: 18,
                    attribution: "&copy; OpenStreetMap"
                }).addTo(map);
                const marker = L.marker(center).addTo(map);
                marker.on("click", openMaps);
                map.on("click", openMaps);
            }
        }
    </script>
</body>
</html>
