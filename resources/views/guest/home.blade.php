<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JatimPrivateStay | Villa & Homestay di Jawa Timur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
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
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: clip;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 5vw;
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            z-index: 50;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            gap: 24px;
        }

        .topbar-menu {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex: 1 1 auto;
            min-width: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .brand-logo {
            width: 68px;
            height: 68px;
            border-radius: 18px;
            object-fit: cover;
            background: transparent;
            box-shadow: none;
        }
        .brand-title {
            font-weight: 700;
            font-size: 1.1rem;
            word-break: break-word;
        }

        .brand-sub {
            font-size: 0.82rem;
            color: var(--muted);
            line-height: 1.2;
        }

        .nav-links {
            display: flex;
            gap: 18px;
            font-weight: 600;
            color: var(--muted);
            font-size: 0.95rem;
            min-width: 0;
            flex: 1 1 auto;
            justify-content: center;
            flex-wrap: nowrap;
        }

        .nav-links a {
            white-space: nowrap;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: nowrap;
            justify-content: flex-end;
            flex: 0 0 auto;
            white-space: nowrap;
        }

        .nav-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            background: #fff;
            color: var(--ink);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        }

        .nav-toggle i {
            font-size: 1.25rem;
        }


        .lang-select {
            border: 1px solid rgba(15, 23, 42, 0.2);
            border-radius: 999px;
            padding: 8px 14px;
            background: #fff;
            font-weight: 600;
            color: var(--ink);
            height: 40px;
            flex: 0 0 auto;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 999px;
            font-weight: 600;
            border: 1px solid transparent;
            transition: 0.2s ease;
            flex: 0 0 auto;
            white-space: nowrap;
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
            min-width: 0;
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
            word-break: break-word;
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
            min-width: 0;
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
            line-height: 1.7;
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
        .property-grid,
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
        }

        .feature-card,
        .property-card,
        .testimonial-card {
            background: #fff;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(15, 23, 42, 0.05);
        }

        .trust-band {
            padding: 0 6vw;
            margin-top: -10px;
        }

        .trust-shell {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.92), rgba(231, 247, 238, 0.88));
            border: 1px solid rgba(15, 157, 116, 0.10);
            border-radius: 28px;
            padding: 24px 28px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: center;
        }

        .testimonial-intro h2 {
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .testimonial-intro p {
            color: var(--muted);
            line-height: 1.7;
            max-width: 620px;
        }

        .trust-stats {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .trust-stat {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(15, 157, 116, 0.10);
            border-radius: 22px;
            padding: 18px 18px 16px;
            min-height: 170px;
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.06);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .trust-stat strong {
            display: block;
            font-size: clamp(1.6rem, 3vw, 2rem);
            color: var(--accent-dark);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .trust-stat span {
            display: block;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.55;
        }

        .trust-stars {
            display: flex;
            justify-content: center;
            gap: 4px;
            margin-bottom: 10px;
            color: #f4b740;
            font-size: 0.88rem;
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
            height: 190px;
            border-radius: 18px;
            background: linear-gradient(120deg, #d1fae5, #a7f3d0);
            margin-bottom: 16px;
            position: relative;
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }

        .property-thumb::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.7), transparent 55%);
        }

        .property-badges {
            position: absolute;
            inset: 14px 14px auto 14px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            z-index: 1;
        }

        .property-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #fff;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(8px);
        }

        .property-badge.verified {
            background: rgba(15, 157, 116, 0.88);
        }

        .property-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .property-caption {
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 14px;
            min-height: 48px;
        }

        .property-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.95rem;
            color: var(--muted);
            margin-top: 8px;
            gap: 10px;
        }

        .property-meta span:first-child {
            max-width: 55%;
            line-height: 1.4;
        }

        .price {
            font-weight: 700;
            color: var(--accent-dark);
            white-space: nowrap;
        }

        .property-proof {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
        }

        .property-proof-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .property-proof-label {
            font-size: 0.76rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .property-proof-value {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--ink);
        }

        .property-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 18px;
            font-weight: 700;
            color: var(--accent-dark);
        }

        .property-link:hover {
            color: var(--accent);
        }

        .testimonial-intro {
            margin-bottom: 28px;
        }

        .testimonial-card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fcfa 100%);
            padding: 18px 20px;
        }

        .testimonial-stars {
            color: #f4b740;
            letter-spacing: 0.1em;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }

        .testimonial-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .testimonial-quote {
            color: var(--ink);
            line-height: 1.7;
            margin-bottom: 0;
            min-height: 0;
            font-size: 0.98rem;
        }

        .testimonial-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
            color: var(--muted);
            font-size: 0.88rem;
        }

        .testimonial-name {
            font-weight: 700;
            color: var(--ink);
        }

        .testimonial-role {
            color: var(--muted);
            font-size: 0.84rem;
        }

        .testimonial-intro h2 {
            margin-bottom: 12px;
        }

        .area-wrap {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
        }

        .map-section {
            padding: 40px 6vw 20px;
        }

        .map-shell {
            background: #fff;
            border-radius: 28px;
            padding: 26px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(15, 23, 42, 0.06);
        }

        .map-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 22px;
        }

        .map-header h2 {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .map-header p {
            color: var(--muted);
            max-width: 520px;
            line-height: 1.7;
        }

        .map-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 0.9fr);
            gap: 22px;
        }

        .map-canvas {
            height: 420px;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid rgba(15, 23, 42, 0.08);
            position: relative;
            z-index: 1;
        }

        .leaflet-container {
            width: 100%;
            height: 100%;
        }

        .map-panel {
            background: var(--sand);
            border-radius: 22px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .map-panel .search-field {
            grid-column: span 1;
        }

        .panel-title {
            font-weight: 700;
            font-size: 1.05rem;
        }

        .panel-sub {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .recommend-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .recommend-card {
            background: #fff;
            border-radius: 16px;
            padding: 14px 16px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
            gap: 6px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .recommend-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.1);
        }

        .recommend-title {
            font-weight: 600;
        }

        .recommend-meta {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .recommend-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .recommend-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            border: 1px solid rgba(15, 157, 116, 0.28);
            background: rgba(15, 157, 116, 0.12);
            color: var(--accent-dark);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .map-loading,
        .map-empty {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 14px;
            padding: 10px 12px;
        }

        .is-hidden {
            display: none;
        }

        .map-legend {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 0.85rem;
            color: var(--muted);
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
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

        .cta > div {
            min-width: 0;
        }

        .cta h3 {
            font-family: "Fraunces", serif;
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .cta p {
            line-height: 1.7;
            margin: 0;
        }

        .footer {
            background: #0f172a;
            color: #cbd5f5;
            padding: 40px 6vw;
            display: grid;
            grid-template-columns: minmax(300px, 1.4fr) minmax(240px, 1fr) minmax(240px, 1fr);
            column-gap: clamp(32px, 6vw, 110px);
            row-gap: 24px;
            width: 100%;
            margin: 0;
            border-radius: 0;
            align-items: start;
        }

        .footer h4 {
            color: #fff;
            margin-bottom: 12px;
        }

        .footer small {
            color: #94a3b8;
            display: block;
            grid-column: 1 / -1;
            margin-top: 18px;
        }

        .owner-floating-widget {
            right: 20px;
            bottom: 20px;
            z-index: 1200;
        }

        .owner-floating-card {
            width: min(240px, calc(100vw - 40px));
            background: linear-gradient(145deg, #1b8f7e 0%, #178a56 100%);
            border: 1px solid rgba(207, 244, 234, 0.28) !important;
            box-shadow: 0 14px 32px rgba(15, 123, 95, 0.34) !important;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .owner-floating-card.owner-hide {
            opacity: 0;
            transform: scale(0.96);
            pointer-events: none;
        }

        .owner-floating-card .card-body {
            padding: 14px;
        }

        .owner-close-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 22px;
            height: 22px;
            border: 0;
            border-radius: 999px;
            background: rgba(214, 248, 235, 0.26);
            color: #ffffff;
            font-size: 14px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .owner-floating-card .btn {
            background: #f5fffb;
            border-color: #f5fffb;
            color: #157a5b !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .owner-floating-card .btn:hover {
            transform: translateY(-1px);
            background: #e6f8f2;
            border-color: #e6f8f2;
            box-shadow: 0 8px 16px rgba(8, 56, 41, 0.2);
        }

        .owner-floating-icon {
            width: 45px;
            height: 45px;
            border: 0;
            border-radius: 50%;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            background: linear-gradient(145deg, #1a8f79 0%, #188151 100%) !important;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .owner-floating-icon.owner-hide {
            opacity: 0;
            transform: scale(0.9);
            pointer-events: none;
        }

        @media (max-width: 960px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 18px;
                padding-top: 36px;
            }

            .hero-content,
            .hero-visual {
                grid-column: span 12;
            }

            .topbar {
                align-items: center;
                flex-wrap: wrap;
                gap: 16px;
                padding: 14px 4vw;
            }

            .topbar-menu {
                order: 3;
                width: 100%;
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
                padding: 16px;
                border-radius: 24px;
                background: rgba(255, 255, 255, 0.94);
                box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
                border: 1px solid rgba(15, 23, 42, 0.06);
            }

            .topbar.is-open .topbar-menu {
                display: flex;
            }

            .nav-toggle {
                display: inline-flex;
                margin-left: auto;
            }

            .nav-links,
            .nav-actions {
                width: 100%;
            }

            .nav-links {
                flex-direction: column;
                gap: 12px;
            }

            .nav-actions {
                justify-content: flex-start;
                display: flex;
                flex-wrap: nowrap;
                align-items: center;
                gap: 10px;
                width: 100%;
                overflow-x: auto;
                padding-bottom: 2px;
            }

            .nav-actions > * {
                width: auto;
            }

            .lang-select,
            .nav-actions .btn {
                text-align: center;
            }

            .nav-actions .btn,
            .lang-select {
                min-width: 0;
                flex: 0 0 auto;
            }

            .nav-actions .btn-ghost,
            .nav-actions .btn-primary,
            .nav-actions .lang-select {
                width: auto;
                white-space: nowrap;
                flex: 0 0 auto;
            }

            .nav-actions .btn-ghost,
            .nav-actions .btn-primary {
                min-width: 128px;
            }

            .nav-actions .lang-select {
                min-width: 82px;
            }

            .map-grid {
                grid-template-columns: 1fr;
            }

            .map-header,
            .carousel-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .trust-shell {
                padding-inline: 20px;
            }

            .trust-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                max-width: 560px;
            }

            .map-canvas {
                height: 360px;
            }
        }

        @media (min-width: 961px) and (max-width: 1199px) {
            .topbar {
                gap: 18px;
                padding-left: 3vw;
                padding-right: 3vw;
            }

            .topbar-menu {
                gap: 18px;
            }

            .nav-links {
                gap: 14px;
                font-size: 0.88rem;
            }

            .nav-actions {
                gap: 8px;
            }

            .btn {
                padding: 10px 16px;
            }

            .lang-select {
                padding-left: 12px;
                padding-right: 12px;
            }
        }

        @media (max-width: 720px) {
            .section,
            .map-section {
                padding-left: 4vw;
                padding-right: 4vw;
            }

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

            .trust-stats,
            .property-proof {
                grid-template-columns: 1fr;
            }

            .hero {
                padding-left: 4vw;
                padding-right: 4vw;
            }

            .hero-card,
            .map-shell,
            .carousel-shell,
            .cta {
                padding: 20px;
                border-radius: 22px;
            }

            .map-canvas {
                height: 300px;
            }

            .property-meta {
                flex-direction: column;
                align-items: flex-start;
            }

            .property-meta span:first-child {
                max-width: 100%;
            }

            .recommend-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .recommend-action {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .topbar {
                padding-inline: 12px;
            }

            .brand {
                gap: 10px;
            }

            .brand-logo {
                width: 56px;
                height: 56px;
                border-radius: 14px;
            }

            .hero-title,
            .section-title,
            .testimonial-intro h2,
            .map-header h2,
            .cta h3,
            .carousel-head h2 {
                line-height: 1.15;
            }

            .hero-subtitle,
            .section-subtitle,
            .testimonial-quote,
            .footer p,
            .footer small {
                font-size: 0.95rem;
            }

            .nav-actions {
                align-items: stretch;
                justify-content: flex-start;
                width: 100%;
            }

            .nav-actions .btn,
            .lang-select {
                padding-left: 10px;
                padding-right: 10px;
                font-size: 0.95rem;
            }

            .nav-actions .btn-ghost,
            .nav-actions .btn-primary {
                min-width: 120px;
            }

            .nav-actions .lang-select {
                min-width: 82px;
            }

            .footer {
                grid-template-columns: 1fr;
                column-gap: 0;
            }

            .feature-card,
            .property-card,
            .testimonial-card,
            .area-card,
            .trust-stat {
                padding: 18px;
            }

            .carousel-slide {
                height: 220px;
            }

            .owner-floating-widget {
                right: 12px;
                bottom: 12px;
            }

            .owner-floating-card {
                width: min(210px, calc(100vw - 24px));
            }

            .owner-floating-card .card-body {
                padding: 12px;
            }
        }
            .carousel-section {
            padding: 20px 6vw 0;
        }

        .carousel-shell {
            background: #ffffff;
            border-radius: 28px;
            padding: 18px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.1);
            border: 1px solid rgba(15, 23, 42, 0.06);
        }

        .carousel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }

        .carousel-head h2 {
            margin: 0;
            font-size: 1.8rem;
        }

        .carousel-head p {
            margin: 6px 0 0;
            color: var(--muted);
            max-width: 520px;
        }

        .carousel-view {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
        }

        .carousel-track {
            display: flex;
            transition: transform 0.5s ease;
        }

        .carousel-slide {
            min-width: 100%;
            height: 360px;
            background-size: cover;
            background-position: center;
        }

        .carousel-nav {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            pointer-events: none;
            padding: 0 14px;
        }

        .carousel-btn {
            pointer-events: auto;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 0;
            background: rgba(255, 255, 255, 0.8);
            color: #0f172a;
            font-size: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.2);
        }

        .carousel-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 14px;
        }

        .carousel-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            border: 0;
            background: rgba(15, 23, 42, 0.2);
        }

        .carousel-dot.active {
            width: 28px;
            background: var(--accent);
        }

        @media (max-width: 720px) {
            .carousel-slide {
                height: 240px;
            }
        }

</style>
</head>
<body>
<div class="page">
    <header class="topbar">
        <div class="brand">
            <img class="brand-logo" src="{{ asset('images/logo-jatimprivatestay.png') }}" alt="JatimPrivateStay logo">
            <div>
                <div class="brand-title">JatimPrivateStay</div>
                <div class="brand-sub" data-i18n="brand_sub">Villa & Homestay Jawa Timur</div>
            </div>
        </div>
        <button class="nav-toggle" type="button" id="navToggle" aria-expanded="false" aria-controls="homeNavMenu" aria-label="Buka menu navigasi">
            <i class="bi bi-list"></i>
        </button>
        <div class="topbar-menu" id="homeNavMenu">
            <nav class="nav-links">
                <a href="#home" data-i18n="nav_home">Beranda</a>
                <a href="#explore" data-i18n="nav_explore">Destinasi</a>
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
        </div>
    </header>

    <section class="hero" id="home">
        <div class="hero-content">
            <h1 class="hero-title" data-i18n="hero_title">Temukan Villa Impian di Jawa Timur</h1>
            <p class="hero-subtitle" data-i18n="hero_subtitle">Platform kurasi villa dan homestay terbaik untuk perjalanan santai, family trip, atau workation.</p>

            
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

    <section class="trust-band">
        <div class="trust-shell">
            <div class="trust-stats">
                <div class="trust-stat">
                    <strong>{{ number_format((int) data_get($trustStats, 'active_properties', 0), 0, ',', '.') }}+</strong>
                    <span data-i18n="trust_stat_properties">Properti aktif</span>
                </div>
                <div class="trust-stat">
                    <strong>{{ number_format((int) data_get($trustStats, 'verified_owners', 0), 0, ',', '.') }}+</strong>
                    <span data-i18n="trust_stat_owners">Owner terverifikasi</span>
                </div>
                <div class="trust-stat">
                    <strong>{{ number_format((int) data_get($trustStats, 'property_reviews', 0), 0, ',', '.') }}+</strong>
                    <span data-i18n="trust_stat_reviews">Ulasan pelanggan</span>
                </div>
                <div class="trust-stat">
                    <div class="trust-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <strong>{{ number_format((float) data_get($trustStats, 'platform_review_average', 0), 1) }}/5</strong>
                    <span data-i18n="trust_stat_platform">Rating platform</span>
                </div>
            </div>
        </div>
    </section>

    <section class="map-section" id="explore">
        <div class="map-shell">
            <div class="map-header">
                <div>
                    <h2 data-i18n="map_title">Eksplorasi Destinasi Jawa Timur</h2>
                    <p data-i18n="map_subtitle">Pilih daerah, tipe properti, dan jumlah tamu untuk melihat rekomendasi wisata terbaik serta batas kota di peta.</p>
                </div>
                <div class="map-legend">
                    <span data-i18n="map_legend_reco"><span class="legend-dot" style="background:#0f9d74;"></span>Marker properti</span>
                    <span data-i18n="map_legend_boundary"><span class="legend-dot" style="background:#16a34a;"></span>Batas area terpilih</span>
                </div>
            </div>
            <div class="map-grid">
                <div id="destinationMap" class="map-canvas" aria-label="Peta destinasi"></div>
                <form class="map-panel" id="propertyFilterForm">
                    <div>
                        <div class="panel-title" data-i18n="map_panel_title">Pemilihan Destinasi</div>
                        <div class="panel-sub" data-i18n="map_panel_sub">Peta akan meng-highlight area yang Anda pilih.</div>
                    </div>
                    <div class="search-field">
                        <label data-i18n="map_label_region">Daerah</label>
                        <select id="citySelect" name="daerah" required>
                            <option value="" data-i18n="map_region_placeholder">Pilih daerah</option>
                            <optgroup label="Area Utama" data-i18n-label="map_region_group_main">
                                <option value="batu">Batu</option>
                                <option value="malang">Malang</option>
                                <option value="bromo">Bromo (Probolinggo/Pasuruan)</option>
                                <option value="trawas">Trawas</option>
                                <option value="tretes">Tretes (Prigen)</option>
                                <option value="banyuwangi">Banyuwangi</option>
                            </optgroup>
                            <optgroup label="Area Ekspansi" data-i18n-label="map_region_group_expand">
                                <option value="lumajang">Lumajang</option>
                                <option value="pacitan">Pacitan</option>
                                <option value="situbondo">Situbondo</option>
                                <option value="bondowoso">Bondowoso (Ijen area)</option>
                                <option value="kediri">Kediri</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="search-field">
                        <label data-i18n="map_label_type">Tipe Properti</label>
                        <select id="propertyTypeSelect" name="tipe">
                            <option value="semua" data-i18n="type_all">Semua tipe</option>
                            <option value="villa" data-i18n="type_villa">Villa</option>
                            <option value="homestay" data-i18n="type_homestay">Homestay</option>
                        </select>
                    </div>
                    <div class="search-field">
                        <label data-i18n="map_label_guest">Tamu</label>
                        <input id="guestInput" name="tamu" type="number" min="1" value="2" placeholder="Jumlah tamu" data-i18n-placeholder="guest_placeholder" required>
                    </div>
                    <button id="searchPropertyButton" class="btn btn-primary" type="submit" data-i18n="map_search_button">Cari Properti</button>
                    <div>
                        <div class="panel-title" data-i18n="map_recommend_title">Rekomendasi Properti</div>
                        <div class="panel-sub" id="recommendCity" data-i18n="map_recommend_placeholder">Pilih daerah untuk melihat properti.</div>
                    </div>
                    <div class="panel-sub map-loading is-hidden" id="mapLoading" data-i18n="map_loading">Memuat properti...</div>
                    <div class="panel-sub map-empty is-hidden" id="mapEmpty" data-i18n="map_empty">Tidak ada properti yang cocok dengan filter ini.</div>
                    <div class="recommend-list" id="recommendList"></div>
                </form>
            </div>
        </div>
    </section>

    <section class="carousel-section" id="scenery">
        <div class="carousel-shell">
            <div class="carousel-head">
                <div>
                    <h2 data-i18n="scenery_title">Panorama Jawa Timur</h2>
                    <p data-i18n="scenery_subtitle">Nikmati pemandangan terbaik di sekitar destinasi favorit Anda.</p>
                </div>
            </div>
            <div class="carousel-view" aria-label="Carousel pemandangan">
                <div class="carousel-track" id="sceneryTrack">
                    <div class="carousel-slide" style="background-image: url('/images/scenery/bromo.jpg');"></div>
                    <div class="carousel-slide" style="background-image: url('/images/scenery/ijen.jpg');"></div>
                    <div class="carousel-slide" style="background-image: url('/images/scenery/tumpaksewu.jpg');"></div>
                    <div class="carousel-slide" style="background-image: url('/images/scenery/madakaripura.jpg');"></div>
                    <div class="carousel-slide" style="background-image: url('/images/scenery/baluran.jpg');"></div>
                </div>
                <div class="carousel-nav">
                    <button class="carousel-btn" type="button" id="sceneryPrev" aria-label="Sebelumnya">&#8249;</button>
                    <button class="carousel-btn" type="button" id="sceneryNext" aria-label="Berikutnya">&#8250;</button>
                </div>
            </div>
            <div class="carousel-dots" id="sceneryDots"></div>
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
            @forelse ($featuredProperties as $property)
                @php
                    $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
                    $coverImageUrl = $coverImage ? storage_asset($coverImage->path) : null;
                    $propertyRating = (float) ($property->rating_avg ?? 0);
                    $propertyRatingCount = (int) ($property->rating_count ?? 0);
                @endphp
                <div class="property-card">
                    <div class="property-thumb" @if ($coverImageUrl) style="background-image: url('{{ $coverImageUrl }}');" @endif>
                        <div class="property-badges">
                            <span class="property-badge verified"><i class="bi bi-patch-check-fill"></i> <span data-i18n="property_badge_verified">Terverifikasi</span></span>
                            <span class="property-badge"><i class="bi bi-person-check-fill"></i> <span data-i18n="property_badge_owner">Owner aktif</span></span>
                        </div>
                    </div>
                    <h3>{{ $property->name }}</h3>
                    <p class="property-caption" data-i18n="property_caption">Listing pilihan dengan standar tayang yang sudah dikurasi untuk tamu JatimPrivateStay.</p>
                    <div class="property-meta">
                        <span>{{ $property->city ?: 'Jawa Timur' }} &bull; {{ (int) ($property->guest_capacity ?? 0) }} tamu</span>
                        <span class="price">Rp {{ number_format((int) ($property->price_per_night ?? 0), 0, ',', '.') }}/malam</span>
                    </div>
                    <div class="property-proof">
                        <div class="property-proof-item">
                            <span class="property-proof-label" data-i18n="property_proof_status">Status</span>
                            <span class="property-proof-value" data-i18n="property_proof_status_value">Aktif</span>
                        </div>
                        <div class="property-proof-item">
                            <span class="property-proof-label" data-i18n="property_proof_rating">Rating</span>
                            <span class="property-proof-value">
                                {{ $propertyRating > 0 ? number_format($propertyRating, 1) . '/5' : '-' }}
                            </span>
                        </div>
                        <div class="property-proof-item">
                            <span class="property-proof-label" data-i18n="property_proof_reviews">Ulasan</span>
                            <span class="property-proof-value">{{ number_format($propertyRatingCount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <a href="{{ route('guest.property.show', $property) }}" class="property-link">
                        <span data-i18n="property_cta">Lihat detail properti</span> <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @empty
                <div class="property-card">
                    <h3>Belum ada properti unggulan</h3>
                    <div class="property-meta">
                        <span>Data properti belum tersedia.</span>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="section">
        <div class="testimonial-intro">
            <h2 data-i18n="review_title">Testimoni Pelanggan</h2>
            <p data-i18n="review_subtitle">Beberapa review dari pengguna tentang pengalaman memakai JatimPrivateStay.</p>
        </div>
        <div class="testimonial-grid">
            @forelse ($platformReviews as $review)
                <div class="testimonial-card">
                    <div class="testimonial-head">
                        <div class="testimonial-meta">
                            <div class="testimonial-name">{{ $review->user?->name ?? 'Customer' }}</div>
                            <div class="testimonial-role" data-i18n="review_role">Pengguna JatimPrivateStay</div>
                        </div>
                        <span>{{ $review->created_at?->format('d M Y') }}</span>
                    </div>
                    <div class="testimonial-stars">{!! str_repeat('&#9733;', max(1, (int) $review->rating)) !!}</div>
                    <p class="testimonial-quote">"{{ $review->comment ?: 'Webnya enak dipakai, tampilannya jelas, dan proses booking terasa lebih mudah.' }}"</p>
                </div>
            @empty
                <div class="testimonial-card">
                    <div class="testimonial-head">
                        <div class="testimonial-meta">
                            <div class="testimonial-name">JatimPrivateStay</div>
                            <div class="testimonial-role" data-i18n="review_role">Pengguna JatimPrivateStay</div>
                        </div>
                    </div>
                    <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="testimonial-quote" data-i18n="review_empty">Webnya mudah dipahami, tampilannya rapi, dan bikin pengunjung lebih yakin untuk lanjut booking.</p>
                </div>
            @endforelse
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
            <a class="btn btn-ghost" href="{{ route('register.owner') }}" data-i18n="cta_button">Daftar Owner Properti</a>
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
            <p data-i18n="footer_host">Daftar Owner Properti</p>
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

<div class="position-fixed owner-floating-widget">
    <div id="ownerFloatingCard" class="card owner-floating-card bg-success text-white border-0 rounded-4 shadow position-relative">
        <button type="button" class="owner-close-btn" id="ownerCardCloseBtn" aria-label="Minimize owner card">&times;</button>
        <div class="card-body">
            <h6 class="card-title fw-bold mb-2">Punya Properti?</h6>
            <p class="card-text small mb-3">Mulai sewakan sekarang</p>
            <a href="{{ route('register.owner') }}" class="btn btn-light text-success fw-semibold w-100">
                Daftar Owner
            </a>
        </div>
    </div>
    <button type="button" id="ownerFloatingIcon" class="owner-floating-icon bg-success shadow-sm d-none" aria-label="Buka owner card">
        <i class="bi bi-house-door-fill"></i>
    </button>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    (() => {
        const topbar = document.querySelector('.topbar');
        const toggle = document.getElementById('navToggle');
        const menu = document.getElementById('homeNavMenu');

        if (!topbar || !toggle || !menu) {
            return;
        }

        const closeMenu = () => {
            topbar.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.innerHTML = '<i class="bi bi-list"></i>';
        };

        const openMenu = () => {
            topbar.classList.add('is-open');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.innerHTML = '<i class="bi bi-x-lg"></i>';
        };

        toggle.addEventListener('click', () => {
            if (topbar.classList.contains('is-open')) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 960) {
                    closeMenu();
                }
            });
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 960) {
                closeMenu();
            }
        });
    })();

    const translations = {
        id: {
            brand_sub: "Villa & Homestay Jawa Timur",
            nav_home: "Beranda",
            nav_explore: "Destinasi",
            nav_why: "Kenapa Kami",
            nav_properties: "Properti Unggulan",
            nav_areas: "Area Layanan",
            nav_login: "Masuk",
            nav_register: "Daftar",
            hero_title: "Temukan Villa Impian di Jawa Timur",
            hero_subtitle: "Platform kurasi villa dan homestay terbaik untuk perjalanan santai, family trip, atau workation.",
            map_title: "Eksplorasi Destinasi Jawa Timur",
            map_subtitle: "Pilih daerah, tipe properti, dan jumlah tamu untuk melihat properti di peta beserta batas area terpilih.",
            map_legend_reco: "Marker properti",
            map_legend_boundary: "Batas area terpilih",
            map_panel_title: "Pemilihan Destinasi",
            map_panel_sub: "Peta akan meng-highlight area yang Anda pilih.",
            map_label_region: "Daerah",
            map_region_placeholder: "Pilih daerah",
            map_region_group_main: "Area Utama",
            map_region_group_expand: "Area Ekspansi",
            map_label_type: "Tipe Properti",
            map_label_guest: "Tamu",
            map_search_button: "Cari Properti",
            map_recommend_title: "Rekomendasi Properti",
            map_recommend_placeholder: "Pilih daerah untuk melihat properti.",
            map_recommend_best: "3 properti rekomendasi di {city}",
            map_loading: "Memuat properti...",
            map_empty: "Tidak ada properti yang cocok dengan filter ini.",
            map_detail_button: "Lihat Detail",
            map_fallback_location: "Jawa Timur",
            search_destination: "Destinasi",
            select_city: "Pilih kota",
            search_type: "Tipe Properti",
            search_guest: "Tamu",
            guest_placeholder: "Jumlah tamu",
            type_all: "Semua tipe",
            type_villa: "Villa",
            type_homestay: "Homestay",
            search_button: "Cari Properti",
            hero_card_title: "Kurasi Properti Terbaik",
            hero_card_sub: "Semua villa diverifikasi, foto asli, dan lokasi strategis dekat wisata utama.",
            badge_verified: "100% Terverifikasi",
            badge_support: "Dukungan 24/7",
            badge_best: "Harga Terbaik",
            trust_stat_properties: "Properti aktif",
            trust_stat_owners: "Owner terverifikasi",
            trust_stat_reviews: "Ulasan pelanggan",
            trust_stat_platform: "Rating platform",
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
            property_badge_verified: "Terverifikasi",
            property_badge_owner: "Owner aktif",
            property_caption: "Listing pilihan dengan standar tayang yang sudah dikurasi untuk tamu JatimPrivateStay.",
            property_proof_status: "Status",
            property_proof_status_value: "Aktif",
            property_proof_rating: "Rating",
            property_proof_reviews: "Ulasan",
            property_cta: "Lihat detail properti",
            review_title: "Testimoni Pelanggan",
            review_subtitle: "Beberapa review dari pengguna tentang pengalaman memakai JatimPrivateStay.",
            review_role: "Pengguna JatimPrivateStay",
            review_empty: "Webnya mudah dipahami, tampilannya rapi, dan bikin pengunjung lebih yakin untuk lanjut booking.",
            scenery_title: "Panorama Jawa Timur",
            scenery_subtitle: "Nikmati pemandangan terbaik di sekitar destinasi favorit Anda.",
            area_title: "Area Layanan",
            area_subtitle: "Fokus utama kami di destinasi unggulan, sambil terus berekspansi ke area baru.",
            area_main: "Area Utama",
            area_expand: "Area Ekspansi",
            cta_title: "Punya Villa atau Homestay?",
            cta_subtitle: "Daftarkan properti Anda dan jangkau tamu yang lebih luas di Jawa Timur.",
            cta_button: "Daftar Owner Properti",
            footer_tagline: "Platform terpercaya untuk villa dan homestay di Jawa Timur.",
            footer_company: "Perusahaan",
            footer_about: "Tentang Kami",
            footer_contact: "Kontak",
            footer_host: "Daftar Owner Properti",
            footer_support: "Bantuan",
            footer_help: "Pusat Bantuan",
            footer_terms: "Syarat & Ketentuan",
            footer_privacy: "Kebijakan Privasi",
            footer_copy: "© 2026 JatimPrivateStay. Semua hak dilindungi."
        },
        en: {
            brand_sub: "East Java Villas & Homestays",
            nav_home: "Home",
            nav_explore: "Destinations",
            nav_why: "Why Us",
            nav_properties: "Featured",
            nav_areas: "Service Areas",
            nav_login: "Login",
            nav_register: "Sign Up",
            hero_title: "Find Your Perfect Stay in East Java",
            hero_subtitle: "Curated villas and homestays for relaxed getaways, family trips, or workations.",
            map_title: "Explore East Java Destinations",
            map_subtitle: "Choose a region, property type, and guest count to explore property results and selected area boundaries on the map.",
            map_legend_reco: "Property markers",
            map_legend_boundary: "Selected area boundary",
            map_panel_title: "Destination Selection",
            map_panel_sub: "The map will highlight your selected area.",
            map_label_region: "Region",
            map_region_placeholder: "Select a region",
            map_region_group_main: "Core Areas",
            map_region_group_expand: "Expansion Areas",
            map_label_type: "Property Type",
            map_label_guest: "Guests",
            map_search_button: "Search Properties",
            map_recommend_title: "Property Recommendations",
            map_recommend_placeholder: "Select a region to see properties.",
            map_recommend_best: "Top 3 properties in {city}",
            map_loading: "Loading properties...",
            map_empty: "No properties match this filter.",
            map_detail_button: "View Detail",
            map_fallback_location: "East Java",
            search_destination: "Destination",
            select_city: "Select city",
            search_type: "Property Type",
            search_guest: "Guests",
            guest_placeholder: "Guest count",
            type_all: "All types",
            type_villa: "Villa",
            type_homestay: "Homestay",
            search_button: "Search Properties",
            hero_card_title: "Top Curated Properties",
            hero_card_sub: "Verified villas, authentic photos, and strategic locations near top attractions.",
            badge_verified: "100% Verified",
            badge_support: "24/7 Support",
            badge_best: "Best Value",
            trust_stat_properties: "Active properties",
            trust_stat_owners: "Verified hosts",
            trust_stat_reviews: "Customer reviews",
            trust_stat_platform: "Platform rating",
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
            property_badge_verified: "Verified",
            property_badge_owner: "Active host",
            property_caption: "Selected listings curated to meet JatimPrivateStay public quality standards.",
            property_proof_status: "Status",
            property_proof_status_value: "Active",
            property_proof_rating: "Rating",
            property_proof_reviews: "Reviews",
            property_cta: "View property detail",
            review_title: "Customer Testimonials",
            review_subtitle: "A few user reviews about their experience using JatimPrivateStay.",
            review_role: "JatimPrivateStay user",
            review_empty: "The website is easy to understand, looks neat, and helps visitors feel more confident to continue booking.",
            scenery_title: "East Java Scenery",
            scenery_subtitle: "Soak in the landscapes around your favorite destinations.",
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
    const translateText = (key, params = {}) => {
        const dict = translations[currentLang] || translations.id;
        let text = dict[key] || "";
        Object.keys(params).forEach((param) => {
            text = text.replace(`{${param}}`, params[param]);
        });
        return text;
    };

    const applyLanguage = (lang) => {
        currentLang = lang;
        const dict = translations[lang] || translations.id;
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

    const sceneryTrack = document.getElementById("sceneryTrack");
    const scenerySlides = sceneryTrack ? Array.from(sceneryTrack.children) : [];
    const sceneryDots = document.getElementById("sceneryDots");
    const prevBtn = document.getElementById("sceneryPrev");
    const nextBtn = document.getElementById("sceneryNext");
    let sceneryIndex = 0;
    let sceneryTimer;

    const renderDots = () => {
        if (!sceneryDots) return;
        sceneryDots.innerHTML = "";
        scenerySlides.forEach((_, idx) => {
            const dot = document.createElement("button");
            dot.type = "button";
            dot.className = "carousel-dot" + (idx === sceneryIndex ? " active" : "");
            dot.addEventListener("click", () => goToSlide(idx));
            sceneryDots.appendChild(dot);
        });
    };

    const goToSlide = (index) => {
        if (!sceneryTrack) return;
        sceneryIndex = (index + scenerySlides.length) % scenerySlides.length;
        sceneryTrack.style.transform = `translateX(-${sceneryIndex * 100}%)`;
        renderDots();
    };

    const nextSlide = () => goToSlide(sceneryIndex + 1);
    const prevSlide = () => goToSlide(sceneryIndex - 1);

    const startAuto = () => {
        stopAuto();
        sceneryTimer = setInterval(nextSlide, 5000);
    };

    const stopAuto = () => {
        if (sceneryTimer) clearInterval(sceneryTimer);
    };

    if (scenerySlides.length) {
        renderDots();
        startAuto();
        nextBtn?.addEventListener("click", () => { nextSlide(); startAuto(); });
        prevBtn?.addEventListener("click", () => { prevSlide(); startAuto(); });
    }

    const mapElement = document.getElementById("destinationMap");
    const mapSection = document.querySelector(".map-section");
    if (mapElement && window.L) {
        const destinationMap = L.map(mapElement, { zoomControl: true, scrollWheelZoom: false }).setView([-7.5, 112.6], 9);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 18,
            attribution: "&copy; OpenStreetMap"
        }).addTo(destinationMap);

        const boundaryLayer = L.layerGroup().addTo(destinationMap);
        const markerLayer = L.layerGroup().addTo(destinationMap);
        const propertyFilterForm = document.getElementById("propertyFilterForm");
        const citySelect = document.getElementById("citySelect");
        const propertyTypeSelect = document.getElementById("propertyTypeSelect");
        const guestInput = document.getElementById("guestInput");
        const recommendList = document.getElementById("recommendList");
        const recommendCity = document.getElementById("recommendCity");
        const mapLoading = document.getElementById("mapLoading");
        const mapEmpty = document.getElementById("mapEmpty");
        let latestRecommendations = [];

        const cityBounds = {
            batu: { name: "Batu", bounds: [[-7.95, 112.45], [-7.85, 112.58]] },
            malang: { name: "Malang", bounds: [[-8.10, 112.55], [-7.93, 112.72]] },
            bromo: { name: "Bromo (Probolinggo/Pasuruan)", bounds: [[-7.98, 112.86], [-7.75, 113.15]] },
            trawas: { name: "Trawas", bounds: [[-7.75, 112.60], [-7.62, 112.75]] },
            tretes: { name: "Tretes (Prigen)", bounds: [[-7.78, 112.58], [-7.67, 112.72]] },
            banyuwangi: { name: "Banyuwangi", bounds: [[-8.50, 113.80], [-8.05, 114.45]] },
            lumajang: { name: "Lumajang", bounds: [[-8.30, 112.85], [-8.00, 113.20]] },
            pacitan: { name: "Pacitan", bounds: [[-8.35, 110.90], [-8.05, 111.35]] },
            situbondo: { name: "Situbondo", bounds: [[-7.90, 113.40], [-7.55, 114.10]] },
            bondowoso: { name: "Bondowoso (Ijen area)", bounds: [[-7.95, 113.70], [-7.55, 114.05]] },
            kediri: { name: "Kediri", bounds: [[-7.95, 111.95], [-7.70, 112.20]] }
        };

        const greenMarkerIcon = L.divIcon({
            className: "property-marker-icon",
            html: '<span style="display:block;width:18px;height:18px;background:#16a34a;border:3px solid #dcfce7;border-radius:999px;box-shadow:0 0 0 2px rgba(22,163,74,.3);"></span>',
            iconSize: [18, 18],
            iconAnchor: [9, 9],
        });

        const resolveCityName = (cityKey) => cityBounds[cityKey]?.name || cityKey;
        const formatPrice = (price, formatted) => formatted || `Rp ${Number(price || 0).toLocaleString("id-ID")}`;
        const escapeHtml = (value) => String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");

        const refreshMapSize = () => destinationMap.invalidateSize({ animate: false });
        window.addEventListener("resize", refreshMapSize);
        setTimeout(refreshMapSize, 200);

        const observer = new IntersectionObserver((entries) => {
            if (entries[0]?.isIntersecting) {
                setTimeout(() => destinationMap.invalidateSize({ animate: false }), 150);
            }
        }, { threshold: 0.2 });
        if (mapSection) observer.observe(mapSection);

        const setLoadingState = (isLoading) => {
            if (!mapLoading) return;
            mapLoading.classList.toggle("is-hidden", !isLoading);
        };

        const setEmptyState = (isEmpty) => {
            if (!mapEmpty) return;
            mapEmpty.classList.toggle("is-hidden", !isEmpty);
        };

        const expandBounds = (bounds, factor = 0.18) => {
            const southWest = bounds[0];
            const northEast = bounds[1];

            const latSpan = Math.abs(northEast[0] - southWest[0]);
            const lngSpan = Math.abs(northEast[1] - southWest[1]);
            const latPad = Math.max(latSpan * factor, 0.02);
            const lngPad = Math.max(lngSpan * factor, 0.02);

            return [
                [southWest[0] - latPad, southWest[1] - lngPad],
                [northEast[0] + latPad, northEast[1] + lngPad],
            ];
        };

        const drawBoundary = (cityKey) => {
            boundaryLayer.clearLayers();
            if (!cityKey || !cityBounds[cityKey]) {
                destinationMap.setView([-7.5, 112.6], 9);
                return;
            }

            const widenedBounds = expandBounds(cityBounds[cityKey].bounds);
            const rectangle = L.rectangle(widenedBounds, {
                color: "#16a34a",
                fillColor: "#16a34a",
                fillOpacity: 0.2,
                weight: 2
            }).addTo(boundaryLayer);

            destinationMap.fitBounds(rectangle.getBounds(), { padding: [18, 18] });
        };

        const renderRecommendations = (cityKey, recommendations = []) => {
            if (!recommendList || !recommendCity) return;
            recommendList.innerHTML = "";

            if (!cityKey || !cityBounds[cityKey]) {
                recommendCity.textContent = translateText("map_recommend_placeholder");
                return;
            }

            recommendCity.textContent = translateText("map_recommend_best", { city: resolveCityName(cityKey) });

            recommendations.slice(0, 3).forEach((property) => {
                const card = document.createElement("article");
                card.className = "recommend-card";

                const title = document.createElement("div");
                title.className = "recommend-title";
                title.textContent = property.name || "-";

                const location = document.createElement("div");
                location.className = "recommend-meta";
                location.textContent = [property.city, property.province].filter(Boolean).join(", ") || translateText("map_fallback_location");

                const footer = document.createElement("div");
                footer.className = "recommend-footer";

                const price = document.createElement("span");
                price.className = "recommend-meta";
                price.textContent = formatPrice(property.price_per_night, property.price_formatted);

                const action = document.createElement("a");
                action.className = "recommend-action";
                action.textContent = translateText("map_detail_button");
                action.href = property.detail_url || "#";

                footer.appendChild(price);
                footer.appendChild(action);
                card.appendChild(title);
                card.appendChild(location);
                card.appendChild(footer);
                recommendList.appendChild(card);
            });
        };

        const renderMarkers = (properties) => {
            markerLayer.clearLayers();

            properties.forEach((property) => {
                const lat = Number(property.latitude);
                const lng = Number(property.longitude);
                if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                    return;
                }

                const marker = L.marker([lat, lng], { icon: greenMarkerIcon }).addTo(markerLayer);
                const popupHtml = `
                    <div style="min-width:200px;">
                        <strong>${escapeHtml(property.name)}</strong>
                        <div style="margin-top:6px;">${escapeHtml(formatPrice(property.price_per_night, property.price_formatted))} / malam</div>
                        <div style="color:#52606d;margin-top:4px;">Kapasitas ${escapeHtml(property.guest_capacity)} tamu</div>
                        <a href="${escapeHtml(property.detail_url || "#")}" style="display:inline-block;margin-top:8px;padding:6px 10px;border-radius:999px;background:#16a34a;color:#fff;text-decoration:none;font-size:12px;">${escapeHtml(translateText("map_detail_button"))}</a>
                    </div>
                `;
                marker.bindPopup(popupHtml);
            });
        };

        const runPropertySearch = async () => {
            if (!citySelect || !propertyTypeSelect || !guestInput) return;

            const city = citySelect.value;
            const params = new URLSearchParams({
                daerah: city,
                tipe: propertyTypeSelect.value || "semua",
                tamu: guestInput.value || "1",
            });

            setLoadingState(true);
            setEmptyState(false);
            drawBoundary(city);

            try {
                const response = await fetch(`/api/properties?${params.toString()}`);
                if (!response.ok) {
                    throw new Error("Failed to fetch properties");
                }

                const data = await response.json();
                const properties = Array.isArray(data.properties) ? data.properties : [];
                const recommendations = Array.isArray(data.recommendations) ? data.recommendations : [];

                latestRecommendations = recommendations;
                renderMarkers(properties);
                renderRecommendations(city, recommendations);
                setEmptyState(properties.length === 0);
            } catch (error) {
                markerLayer.clearLayers();
                latestRecommendations = [];
                renderRecommendations(city, []);
                setEmptyState(true);
            } finally {
                setLoadingState(false);
            }
        };

        propertyFilterForm?.addEventListener("submit", (event) => {
            event.preventDefault();
            runPropertySearch();
        });

        citySelect?.addEventListener("change", () => {
            drawBoundary(citySelect.value);
            runPropertySearch();
        });

        document.getElementById("langSelect")?.addEventListener("change", () => {
            renderRecommendations(citySelect?.value || "", latestRecommendations);
        });

        if (citySelect) {
            citySelect.value = citySelect.value || "batu";
            runPropertySearch();
        }
    }

    const ownerFloatingCard = document.getElementById("ownerFloatingCard");
    const ownerFloatingIcon = document.getElementById("ownerFloatingIcon");
    const ownerCardCloseBtn = document.getElementById("ownerCardCloseBtn");

    if (ownerFloatingCard && ownerFloatingIcon && ownerCardCloseBtn) {
        const transitionDuration = 230;

        ownerCardCloseBtn.addEventListener("click", () => {
            ownerFloatingCard.classList.add("owner-hide");
            setTimeout(() => {
                ownerFloatingCard.classList.add("d-none");
                ownerFloatingCard.classList.remove("owner-hide");
                ownerFloatingIcon.classList.remove("d-none", "owner-hide");
            }, transitionDuration);
        });

        ownerFloatingIcon.addEventListener("click", () => {
            ownerFloatingIcon.classList.add("owner-hide");
            setTimeout(() => {
                ownerFloatingIcon.classList.add("d-none");
                ownerFloatingIcon.classList.remove("owner-hide");
                ownerFloatingCard.classList.remove("d-none");
            }, transitionDuration);
        });
    }

</script>
</body>
</html>


