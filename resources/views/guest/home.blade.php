<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JatimPrivateStay | Villa & Homestay di Jawa Timur</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f172a;
            --muted: #52606d;
            --accent: #0f9d74;
            --accent-dark: #0b6b52;
            --sand: #f7f3e8;
            --sea: #0d9488;
            --glass: rgba(255, 255, 255, 0.8);
            --shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Sora", sans-serif;
            color: var(--ink);
            background: radial-gradient(circle at top, #e2f4ef 0%, #f8fafc 50%, #f5f0e8 100%);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 6vw;
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            z-index: 10;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            background: linear-gradient(130deg, #0ea371, #0d9488);
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .brand-title {
            font-weight: 700;
            font-size: 1.1rem;
        }

        .brand-sub {
            font-size: 0.82rem;
            color: var(--muted);
        }

        .nav-links {
            display: flex;
            gap: 24px;
            font-weight: 600;
            color: var(--muted);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .lang-select {
            border: 1px solid rgba(15, 23, 42, 0.2);
            border-radius: 999px;
            padding: 8px 14px;
            background: #fff;
            font-weight: 600;
            color: var(--ink);
        }

        .btn {
            padding: 10px 22px;
            border-radius: 999px;
            font-weight: 600;
            border: 1px solid transparent;
            transition: 0.2s ease;
        }

        .btn-ghost {
            border-color: rgba(15, 23, 42, 0.2);
            color: var(--ink);
            background: #fff;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 12px 24px rgba(15, 157, 116, 0.25);
        }

        .btn-primary:hover {
            background: var(--accent-dark);
        }

        .hero {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
            padding: 70px 6vw 40px;
            align-items: center;
        }

        .hero-content {
            grid-column: span 7;
        }

        .hero-title {
            font-family: "Fraunces", serif;
            font-size: clamp(2.6rem, 4vw, 3.8rem);
            line-height: 1.1;
            margin-bottom: 18px;
        }

        .hero-subtitle {
            font-size: 1.05rem;
            color: var(--muted);
            max-width: 480px;
            margin-bottom: 30px;
        }

        .hero-search {
            background: var(--glass);
            border-radius: 24px;
            padding: 22px;
            box-shadow: var(--shadow);
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 16px;
        }

        .search-field {
            grid-column: span 4;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .search-field label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--muted);
            font-weight: 600;
        }

        .search-field select,
        .search-field input {
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            padding: 12px 14px;
            font-weight: 500;
            font-family: inherit;
        }

        .guest-trigger {
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            padding: 12px 14px;
            font-weight: 500;
            font-family: inherit;
            background: #fff;
            text-align: left;
            cursor: pointer;
        }

        .guest-popover {
            margin-top: 10px;
            background: #fff;
            border-radius: 16px;
            padding: 14px;
            border: 1px solid rgba(15, 23, 42, 0.1);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
        }

        .guest-popover.is-hidden {
            display: none;
        }

        .guest-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }

        .guest-row:last-child {
            border-bottom: none;
        }

        .guest-counter {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .guest-counter button {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid rgba(15, 23, 42, 0.2);
            background: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        .guest-counter span {
            min-width: 24px;
            text-align: center;
            font-weight: 600;
        }

        .search-action {
            grid-column: span 12;
        }

        .search-action .btn {
            width: 100%;
            padding: 14px;
        }

        .hero-visual {
            grid-column: span 5;
            position: relative;
        }

        .hero-card {
            background: linear-gradient(150deg, #0d9488, #0f766e);
            color: #fff;
            border-radius: 32px;
            padding: 32px;
            box-shadow: var(--shadow);
        }

        .hero-card h3 {
            font-family: "Fraunces", serif;
            font-size: 1.6rem;
            margin-bottom: 10px;
        }

        .hero-card p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 18px;
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .badge {
            background: rgba(255, 255, 255, 0.18);
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
        }

        .section {
            padding: 60px 6vw;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .section-subtitle {
            color: var(--muted);
            max-width: 560px;
            margin-bottom: 32px;
        }

        .feature-grid,
        .property-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .feature-card,
        .property-card {
            background: #fff;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(15, 23, 42, 0.05);
        }

        .feature-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: rgba(15, 157, 116, 0.12);
            display: grid;
            place-items: center;
            color: var(--accent-dark);
            font-weight: 700;
            margin-bottom: 14px;
        }

        .property-thumb {
            height: 160px;
            border-radius: 16px;
            background: linear-gradient(120deg, #d1fae5, #a7f3d0);
            margin-bottom: 16px;
            position: relative;
            overflow: hidden;
        }

        .property-thumb::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.7), transparent 55%);
        }

        .property-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.9rem;
            color: var(--muted);
            margin-top: 6px;
        }

        .price {
            font-weight: 700;
            color: var(--accent-dark);
        }

        .area-wrap {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .area-card {
            background: var(--sand);
            border-radius: 20px;
            padding: 24px;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .area-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .chip {
            background: #fff;
            border: 1px solid rgba(15, 23, 42, 0.1);
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 0.9rem;
        }

        .cta {
            background: linear-gradient(120deg, #0f9d74, #0d9488);
            color: #fff;
            border-radius: 28px;
            padding: 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            box-shadow: var(--shadow);
        }

        .cta h3 {
            font-family: "Fraunces", serif;
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .footer {
            background: #0f172a;
            color: #cbd5f5;
            padding: 40px 6vw;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 24px;
        }

        .footer h4 {
            color: #fff;
            margin-bottom: 12px;
        }

        .footer small {
            color: #94a3b8;
        }

        @media (max-width: 960px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .hero-content,
            .hero-visual {
                grid-column: span 12;
            }

            .topbar {
                flex-direction: column;
                gap: 16px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        @media (max-width: 720px) {
            .hero-search {
                grid-template-columns: 1fr;
            }

            .search-field,
            .search-action {
                grid-column: span 1;
            }

            .cta {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
<div class="page">
    <header class="topbar">
        <div class="brand">
            <div class="brand-icon">JP</div>
            <div>
                <div class="brand-title">JatimPrivateStay</div>
                <div class="brand-sub" data-i18n="brand_sub">Villa & Homestay Jawa Timur</div>
            </div>
        </div>
        <nav class="nav-links">
            <a href="#home" data-i18n="nav_home">Beranda</a>
            <a href="#why" data-i18n="nav_why">Kenapa Kami</a>
            <a href="#properties" data-i18n="nav_properties">Properti Unggulan</a>
            <a href="#areas" data-i18n="nav_areas">Area Layanan</a>
        </nav>
        <div class="nav-actions">
            <select class="lang-select" id="langSelect" aria-label="Pilih bahasa">
                <option value="id">ID</option>
                <option value="en">EN</option>
            </select>
            <a class="btn btn-ghost" href="{{ route('login') }}" data-i18n="nav_login">Masuk</a>
            <a class="btn btn-primary" href="{{ route('register.customer') }}" data-i18n="nav_register">Daftar</a>
        </div>
    </header>

    <section class="hero" id="home">
        <div class="hero-content">
            <h1 class="hero-title" data-i18n="hero_title">Temukan Villa Impian di Jawa Timur</h1>
            <p class="hero-subtitle" data-i18n="hero_subtitle">Platform kurasi villa dan homestay terbaik untuk perjalanan santai, family trip, atau workation.</p>

            <div class="hero-search" aria-label="Pencarian properti">
                <div class="search-field">
                    <label data-i18n="search_destination">Destinasi</label>
                    <select>
                        <option data-i18n="select_city">Pilih kota</option>
                        <optgroup label="Area Utama" data-i18n-label="area_main">
                            <option>Batu</option>
                            <option>Malang</option>
                            <option>Bromo (Probolinggo/Pasuruan)</option>
                            <option>Trawas</option>
                            <option>Tretes (Prigen)</option>
                            <option>Banyuwangi</option>
                        </optgroup>
                        <optgroup label="Area Ekspansi" data-i18n-label="area_expand">
                            <option>Lumajang</option>
                            <option>Pacitan</option>
                            <option>Situbondo</option>
                            <option>Bondowoso (Ijen area)</option>
                            <option>Kediri</option>
                        </optgroup>
                    </select>
                </div>
                <div class="search-field">
                    <label data-i18n="search_type">Tipe Properti</label>
                    <select>
                        <option data-i18n="type_all">Semua tipe</option>
                        <option data-i18n="type_villa">Villa</option>
                        <option data-i18n="type_homestay">Homestay</option>
                    </select>
                </div>
                <div class="search-field">
                    <label data-i18n="search_guests">Tamu</label>
                    <button type="button" class="guest-trigger" id="guestTrigger">
                        <span id="guestText" data-i18n="guests_default">2 Dewasa, 0 Anak, 0 Bayi</span>
                    </button>
                    <div class="guest-popover is-hidden" id="guestPopover">
                        <div class="guest-row">
                            <div data-i18n="guest_adult">Dewasa</div>
                            <div class="guest-counter">
                                <button type="button" data-guest="adult" data-action="minus">-</button>
                                <span id="adultCount">2</span>
                                <button type="button" data-guest="adult" data-action="plus">+</button>
                            </div>
                        </div>
                        <div class="guest-row">
                            <div data-i18n="guest_child">Anak</div>
                            <div class="guest-counter">
                                <button type="button" data-guest="child" data-action="minus">-</button>
                                <span id="childCount">0</span>
                                <button type="button" data-guest="child" data-action="plus">+</button>
                            </div>
                        </div>
                        <div class="guest-row">
                            <div data-i18n="guest_baby">Bayi</div>
                            <div class="guest-counter">
                                <button type="button" data-guest="baby" data-action="minus">-</button>
                                <span id="babyCount">0</span>
                                <button type="button" data-guest="baby" data-action="plus">+</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="search-action">
                    <button class="btn btn-primary" type="button" data-i18n="search_button">Cari Properti</button>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-card">
                <h3 data-i18n="hero_card_title">Kurasi Properti Terbaik</h3>
                <p data-i18n="hero_card_sub">Semua villa diverifikasi, foto asli, dan lokasi strategis dekat wisata utama.</p>
                <div class="hero-badges">
                    <span class="badge" data-i18n="badge_verified">100% Terverifikasi</span>
                    <span class="badge" data-i18n="badge_support">Dukungan 24/7</span>
                    <span class="badge" data-i18n="badge_best">Harga Terbaik</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="why">
        <h2 class="section-title" data-i18n="why_title">Kenapa Pilih JatimPrivateStay?</h2>
        <p class="section-subtitle" data-i18n="why_subtitle">Partner tepercaya untuk memesan villa dan homestay dengan proses mudah, cepat, dan transparan.</p>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">01</div>
                <h3 data-i18n="why_card1_title">Properti Terverifikasi</h3>
                <p data-i18n="why_card1_desc">Setiap listing dicek oleh tim kami agar sesuai dengan standar kenyamanan.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">02</div>
                <h3 data-i18n="why_card2_title">Booking Instan</h3>
                <p data-i18n="why_card2_desc">Cek ketersediaan real-time dan langsung amankan tanggal favorit Anda.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">03</div>
                <h3 data-i18n="why_card3_title">Kurasi Lokasi Favorit</h3>
                <p data-i18n="why_card3_desc">Pilihan destinasi dari Batu hingga Banyuwangi yang selalu diperbarui.</p>
            </div>
        </div>
    </section>

    <section class="section" id="properties">
        <h2 class="section-title" data-i18n="property_title">Properti Unggulan</h2>
        <p class="section-subtitle" data-i18n="property_subtitle">Beberapa rekomendasi terbaik untuk memulai perjalanan Anda.</p>
        <div class="property-grid">
            <div class="property-card">
                <div class="property-thumb"></div>
                <h3>Villa Paradise Batu</h3>
                <div class="property-meta">
                    <span>Batu • 8 tamu</span>
                    <span class="price">Rp 1.500.000/malam</span>
                </div>
            </div>
            <div class="property-card">
                <div class="property-thumb"></div>
                <h3>Cozy Homestay Malang</h3>
                <div class="property-meta">
                    <span>Malang • 4 tamu</span>
                    <span class="price">Rp 500.000/malam</span>
                </div>
            </div>
            <div class="property-card">
                <div class="property-thumb"></div>
                <h3>Mountain View Villa</h3>
                <div class="property-meta">
                    <span>Bromo • 10 tamu</span>
                    <span class="price">Rp 2.000.000/malam</span>
                </div>
            </div>
            <div class="property-card">
                <div class="property-thumb"></div>
                <h3>Beachfront Villa Banyuwangi</h3>
                <div class="property-meta">
                    <span>Banyuwangi • 6 tamu</span>
                    <span class="price">Rp 1.800.000/malam</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="areas">
        <h2 class="section-title" data-i18n="area_title">Area Layanan</h2>
        <p class="section-subtitle" data-i18n="area_subtitle">Fokus utama kami di destinasi unggulan, sambil terus berekspansi ke area baru.</p>
        <div class="area-wrap">
            <div class="area-card">
                <h3 data-i18n="area_main">Area Utama</h3>
                <div class="area-list">
                    <span class="chip">Batu</span>
                    <span class="chip">Malang</span>
                    <span class="chip">Bromo (Probolinggo/Pasuruan)</span>
                    <span class="chip">Trawas</span>
                    <span class="chip">Tretes (Prigen)</span>
                    <span class="chip">Banyuwangi</span>
                </div>
            </div>
            <div class="area-card">
                <h3 data-i18n="area_expand">Area Ekspansi</h3>
                <div class="area-list">
                    <span class="chip">Lumajang</span>
                    <span class="chip">Pacitan</span>
                    <span class="chip">Situbondo</span>
                    <span class="chip">Bondowoso (Ijen area)</span>
                    <span class="chip">Kediri</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="cta">
            <div>
                <h3 data-i18n="cta_title">Punya Villa atau Homestay?</h3>
                <p data-i18n="cta_subtitle">Daftarkan properti Anda dan jangkau tamu yang lebih luas di Jawa Timur.</p>
            </div>
            <a class="btn btn-ghost" href="{{ route('register.owner') }}" data-i18n="cta_button">Jadi Mitra Host</a>
        </div>
    </section>

    <footer class="footer">
        <div>
            <h4>JatimPrivateStay</h4>
            <p data-i18n="footer_tagline">Platform terpercaya untuk villa dan homestay di Jawa Timur.</p>
        </div>
        <div>
            <h4 data-i18n="footer_company">Perusahaan</h4>
            <p data-i18n="footer_about">Tentang Kami</p>
            <p data-i18n="footer_contact">Kontak</p>
            <p data-i18n="footer_host">Jadi Mitra Host</p>
        </div>
        <div>
            <h4 data-i18n="footer_support">Bantuan</h4>
            <p data-i18n="footer_help">Pusat Bantuan</p>
            <p data-i18n="footer_terms">Syarat & Ketentuan</p>
            <p data-i18n="footer_privacy">Kebijakan Privasi</p>
        </div>
        <small data-i18n="footer_copy">© 2026 JatimPrivateStay. Semua hak dilindungi.</small>
    </footer>
</div>

<script>
    const translations = {
        id: {
            brand_sub: "Villa & Homestay Jawa Timur",
            nav_home: "Beranda",
            nav_why: "Kenapa Kami",
            nav_properties: "Properti Unggulan",
            nav_areas: "Area Layanan",
            nav_login: "Masuk",
            nav_register: "Daftar",
            hero_title: "Temukan Villa Impian di Jawa Timur",
            hero_subtitle: "Platform kurasi villa dan homestay terbaik untuk perjalanan santai, family trip, atau workation.",
            search_destination: "Destinasi",
            select_city: "Pilih kota",
            search_type: "Tipe Properti",
            type_all: "Semua tipe",
            type_villa: "Villa",
            type_homestay: "Homestay",
            search_guests: "Tamu",
            guests_default: "2 Dewasa, 0 Anak, 0 Bayi",
            guest_adult: "Dewasa",
            guest_child: "Anak",
            guest_baby: "Bayi",
            search_button: "Cari Properti",
            hero_card_title: "Kurasi Properti Terbaik",
            hero_card_sub: "Semua villa diverifikasi, foto asli, dan lokasi strategis dekat wisata utama.",
            badge_verified: "100% Terverifikasi",
            badge_support: "Dukungan 24/7",
            badge_best: "Harga Terbaik",
            why_title: "Kenapa Pilih JatimPrivateStay?",
            why_subtitle: "Partner tepercaya untuk memesan villa dan homestay dengan proses mudah, cepat, dan transparan.",
            why_card1_title: "Properti Terverifikasi",
            why_card1_desc: "Setiap listing dicek oleh tim kami agar sesuai dengan standar kenyamanan.",
            why_card2_title: "Booking Instan",
            why_card2_desc: "Cek ketersediaan real-time dan langsung amankan tanggal favorit Anda.",
            why_card3_title: "Kurasi Lokasi Favorit",
            why_card3_desc: "Pilihan destinasi dari Batu hingga Banyuwangi yang selalu diperbarui.",
            property_title: "Properti Unggulan",
            property_subtitle: "Beberapa rekomendasi terbaik untuk memulai perjalanan Anda.",
            area_title: "Area Layanan",
            area_subtitle: "Fokus utama kami di destinasi unggulan, sambil terus berekspansi ke area baru.",
            area_main: "Area Utama",
            area_expand: "Area Ekspansi",
            cta_title: "Punya Villa atau Homestay?",
            cta_subtitle: "Daftarkan properti Anda dan jangkau tamu yang lebih luas di Jawa Timur.",
            cta_button: "Jadi Mitra Host",
            footer_tagline: "Platform terpercaya untuk villa dan homestay di Jawa Timur.",
            footer_company: "Perusahaan",
            footer_about: "Tentang Kami",
            footer_contact: "Kontak",
            footer_host: "Jadi Mitra Host",
            footer_support: "Bantuan",
            footer_help: "Pusat Bantuan",
            footer_terms: "Syarat & Ketentuan",
            footer_privacy: "Kebijakan Privasi",
            footer_copy: "© 2026 JatimPrivateStay. Semua hak dilindungi."
        },
        en: {
            brand_sub: "East Java Villas & Homestays",
            nav_home: "Home",
            nav_why: "Why Us",
            nav_properties: "Featured",
            nav_areas: "Service Areas",
            nav_login: "Login",
            nav_register: "Sign Up",
            hero_title: "Find Your Perfect Stay in East Java",
            hero_subtitle: "Curated villas and homestays for relaxed getaways, family trips, or workations.",
            search_destination: "Destination",
            select_city: "Select city",
            search_type: "Property Type",
            type_all: "All types",
            type_villa: "Villa",
            type_homestay: "Homestay",
            search_guests: "Guests",
            guests_default: "2 Adults, 0 Children, 0 Infants",
            guest_adult: "Adults",
            guest_child: "Children",
            guest_baby: "Infants",
            search_button: "Search Properties",
            hero_card_title: "Top Curated Properties",
            hero_card_sub: "Verified villas, authentic photos, and strategic locations near top attractions.",
            badge_verified: "100% Verified",
            badge_support: "24/7 Support",
            badge_best: "Best Value",
            why_title: "Why Choose JatimPrivateStay?",
            why_subtitle: "A trusted partner for seamless villa and homestay bookings with transparent service.",
            why_card1_title: "Verified Listings",
            why_card1_desc: "Each property is reviewed by our team to meet comfort standards.",
            why_card2_title: "Instant Booking",
            why_card2_desc: "Check real-time availability and lock in your favorite dates.",
            why_card3_title: "Curated Destinations",
            why_card3_desc: "Handpicked locations from Batu to Banyuwangi, always updated.",
            property_title: "Featured Properties",
            property_subtitle: "Top recommendations to start planning your stay.",
            area_title: "Service Areas",
            area_subtitle: "We focus on prime destinations while expanding to new regions.",
            area_main: "Core Areas",
            area_expand: "Expansion Areas",
            cta_title: "Own a Villa or Homestay?",
            cta_subtitle: "List your property and reach more guests across East Java.",
            cta_button: "Become a Host",
            footer_tagline: "A trusted platform for East Java villas and homestays.",
            footer_company: "Company",
            footer_about: "About Us",
            footer_contact: "Contact",
            footer_host: "Become a Host",
            footer_support: "Support",
            footer_help: "Help Center",
            footer_terms: "Terms of Service",
            footer_privacy: "Privacy Policy",
            footer_copy: "© 2026 JatimPrivateStay. All rights reserved."
        }
    };

    let currentLang = "id";
    const guestState = { adult: 2, child: 0, baby: 0 };

    const formatGuestText = (dict) => {
        return `${guestState.adult} ${dict.guest_adult}, ${guestState.child} ${dict.guest_child}, ${guestState.baby} ${dict.guest_baby}`;
    };

    const applyLanguage = (lang) => {
        const dict = translations[lang] || translations.id;
        currentLang = lang;
        document.documentElement.lang = lang;
        document.title = lang === "en"
            ? "JatimPrivateStay | Villas & Homestays in East Java"
            : "JatimPrivateStay | Villa & Homestay di Jawa Timur";

        document.querySelectorAll("[data-i18n]").forEach((el) => {
            const key = el.getAttribute("data-i18n");
            if (dict[key]) {
                el.textContent = dict[key];
            }
        });

        document.querySelectorAll("[data-i18n-placeholder]").forEach((el) => {
            const key = el.getAttribute("data-i18n-placeholder");
            if (dict[key]) {
                el.setAttribute("placeholder", dict[key]);
            }
        });

        document.querySelectorAll("[data-i18n-label]").forEach((el) => {
            const key = el.getAttribute("data-i18n-label");
            if (dict[key]) {
                el.setAttribute("label", dict[key]);
            }
        });

        const guestTextEl = document.getElementById("guestText");
        if (guestTextEl) {
            guestTextEl.textContent = formatGuestText(dict);
        }
    };

    const langSelect = document.getElementById("langSelect");
    const savedLang = localStorage.getItem("jp_lang") || "id";
    langSelect.value = savedLang;
    applyLanguage(savedLang);

    langSelect.addEventListener("change", (event) => {
        const lang = event.target.value;
        localStorage.setItem("jp_lang", lang);
        applyLanguage(lang);
    });

    const guestTrigger = document.getElementById("guestTrigger");
    const guestPopover = document.getElementById("guestPopover");
    const adultCount = document.getElementById("adultCount");
    const childCount = document.getElementById("childCount");
    const babyCount = document.getElementById("babyCount");

    const updateGuestCounts = () => {
        adultCount.textContent = guestState.adult;
        childCount.textContent = guestState.child;
        babyCount.textContent = guestState.baby;
        const dict = translations[currentLang] || translations.id;
        const guestTextEl = document.getElementById("guestText");
        if (guestTextEl) {
            guestTextEl.textContent = formatGuestText(dict);
        }
    };

    guestTrigger?.addEventListener("click", () => {
        guestPopover.classList.toggle("is-hidden");
    });

    guestPopover?.addEventListener("click", (event) => {
        const button = event.target.closest("button[data-guest]");
        if (!button) return;
        const type = button.getAttribute("data-guest");
        const action = button.getAttribute("data-action");
        const min = type === "adult" ? 1 : 0;
        if (action === "plus") guestState[type] += 1;
        if (action === "minus") guestState[type] = Math.max(min, guestState[type] - 1);
        updateGuestCounts();
    });

    document.addEventListener("click", (event) => {
        if (!guestPopover || guestPopover.classList.contains("is-hidden")) return;
        if (guestPopover.contains(event.target) || guestTrigger.contains(event.target)) return;
        guestPopover.classList.add("is-hidden");
    });

    updateGuestCounts();
</script>
</body>
</html>


