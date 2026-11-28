@extends('layouts.app')
@section('content')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        /* ── RESET ── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            overflow-x: hidden;
            max-width: 100%;
        }

        .sh-hero,
        .sh-layout,
        .sh-adv-section,
        .sh-app-section,
        .sh-coverage-section,
        .sh-related {
            overflow-x: hidden;
        }

        /* ── TOKENS ── */
        :root {
            --bg: #ffffff;
            --surface: #F8FAFC;
            --bg-gray: #EAEBED;
            --border: #E2E8F0;
            --text: #0F172A;
            --muted: #64748B;
            --accent: #0F172A;
            --accent2: #1E293B;
            --font: 'Montserrat', sans-serif;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            font-weight: 400;
            line-height: 1.6;
        }

        /* ── HERO ── */
        .sh-hero {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 9rem 1.5rem 5rem;
            position: relative;
            overflow: hidden;
        }

        .sh-hero::before {
            content: '';
            position: absolute;
            top: -150px;
            right: -100px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(14, 165, 233, .06) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .sh-hero::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -100px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(14, 165, 233, .04) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .sh-hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .sh-breadcrumb {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: .5rem;
            font-size: .75rem;
            font-weight: 500;
            color: var(--muted);
            margin-bottom: 2.5rem;
        }

        .sh-breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }

        .sh-breadcrumb a:hover {
            color: var(--accent);
        }

        .sh-breadcrumb-sep {
            opacity: .45;
            font-size: .65rem;
        }

        .sh-breadcrumb-current {
            color: var(--text);
            font-weight: 700;
        }

        /* label */
        .sh-label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 1.25rem;
        }

        .sh-label::before {
            content: '';
            display: block;
            width: 5px;
            height: 5px;
            background: #0F172A;
            border-radius: 50%;
        }

        .sh-h1 {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 400;
            color: var(--text);
            line-height: 1.15;
            letter-spacing: -.03em;
            margin-bottom: 1.5rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .sh-short-desc {
            font-size: 1rem;
            color: var(--muted);
            line-height: 1.7;
            max-width: 650px;
            margin: 0 auto;
        }

        .sh-layout {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 1.5rem 6rem;
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 3.5rem;
            align-items: start;
            overflow-x: hidden;
            width: 100%;
            box-sizing: border-box;
        }

        @media (max-width: 1024px) {
            .sh-layout {
                grid-template-columns: 1fr;
                padding-bottom: 3rem;
            }
        }

        @media (max-width: 640px) {
            .sh-layout {
                padding: 1.5rem 1rem 3rem;
                overflow-x: hidden;
                width: 100%;
            }
        }

        /* ── GALLERY SLIDER 1:1 ── */
        .sh-gallery {
            margin-bottom: 2.5rem;
        }

        .sh-swiper-main {
            width: 100%;
            max-width: 100%;
            border-radius: 0 !important;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            margin-bottom: .75rem;
            /* Force 1:1 square ratio */
            position: relative;
            padding-bottom: 100%;
            height: 0;
        }

        @media (max-width:640px) {
            .sh-gallery {
                margin-left: 0;
                margin-right: 0;
                overflow: hidden;
            }

            .sh-swiper-main {
                width: 100%;
                max-width: 100%;
                border-radius: 0 !important;
                padding-bottom: 100%;
            }

            .sh-swiper-thumbs .swiper-slide {
                width: 64px !important;
                height: 64px !important;
                border-radius: 0 !important;
            }
        }

        .sh-swiper-main .swiper-wrapper {
            position: absolute;
            inset: 0;
            height: 100%;
        }

        .sh-swiper-main .swiper-slide {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .sh-swiper-main .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            border-radius: 0 !important;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        /* Nav arrows */
        .sh-swiper-main .swiper-button-next,
        .sh-swiper-main .swiper-button-prev {
            width: 38px !important;
            height: 38px !important;
            background: rgba(255, 255, 255, .95);
            border-radius: 0 !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, .12);
            color: var(--accent) !important;
        }

        .sh-swiper-main .swiper-button-next::after,
        .sh-swiper-main .swiper-button-prev::after {
            font-size: 14px !important;
            font-weight: 900;
        }

        /* Thumb strip */
        .sh-swiper-thumbs {
            width: 100%;
        }

        .sh-swiper-thumbs .swiper-wrapper {
            gap: 8px;
        }

        .sh-swiper-thumbs .swiper-slide {
            width: 80px !important;
            height: 80px !important;
            border-radius: 0 !important;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            opacity: .5;
            flex-shrink: 0;
            transition: opacity .25s, border-color .25s;
        }

        .sh-swiper-thumbs .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 0 !important;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        .sh-swiper-thumbs .swiper-slide-thumb-active {
            opacity: 1;
            border-color: var(--accent);
        }

        /* ── ARTICLE CONTENT ── */
        .sh-content {
            color: var(--muted);
            font-size: .9375rem;
            line-height: 1.85;
            font-weight: 400;
        }

        .sh-content h1,
        .sh-content h2,
        .sh-content h3,
        .sh-content h4 {
            color: var(--text);
            font-weight: 600;
            line-height: 1.3;
            margin: 2rem 0 .875rem;
            letter-spacing: -.015em;
        }

        .sh-content h2 {
            font-size: 1.4rem;
        }

        .sh-content h3 {
            font-size: 1.15rem;
        }

        .sh-content p {
            margin-bottom: 1.1rem;
        }

        .sh-content ul,
        .sh-content ol {
            margin: .875rem 0 1.1rem 1.4rem;
        }

        .sh-content li {
            margin-bottom: .4rem;
        }

        .sh-content strong {
            color: var(--text);
            font-weight: 600;
        }

        .sh-content img {
            max-width: 100%;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        /* ── SIDEBAR ── */
        .sh-sidebar-card {
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
            position: sticky;
            top: 90px;
        }

        .sh-sidebar-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 1rem;
        }

        .sh-sidebar-badge::before {
            content: '';
            display: inline-block;
            width: 5px;
            height: 5px;
            background: var(--accent);
            border-radius: 50%;
        }

        .sh-sidebar-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text);
            line-height: 1.3;
            margin-bottom: .625rem;
        }

        .sh-sidebar-desc {
            font-size: .875rem;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--border);
            padding-bottom: 1.25rem;
        }

        .sh-info-row {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .55rem 0;
            font-size: .8rem;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }

        .sh-info-row:last-of-type {
            border-bottom: none;
        }

        .sh-info-icon {
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(14, 165, 233, .08);
            border-radius: 8px;
            color: var(--accent);
        }

        .sh-btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: #fff !important;
            font-size: .9375rem;
            font-weight: 600;
            padding: .875rem 1.5rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: all .3s var(--ease);
            box-shadow: 0 6px 18px rgba(37, 211, 102, .35);
            width: 100%;
            margin-top: 1.5rem;
            margin-bottom: .625rem;
        }

        .sh-btn-primary:hover {
            background: linear-gradient(135deg, #22C55E 0%, #0E7461 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(37, 211, 102, .45);
        }

        /* Star badge overlay on product image */
        .sh-img-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 10;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            color: #fff;
            font-size: .8rem;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 30px;
            letter-spacing: .01em;
            pointer-events: none;
        }
        .sh-img-badge .star { color: #F59E0B; font-size: .95rem; }

        .sh-btn-outline {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            background: transparent;
            color: var(--text) !important;
            font-size: .9375rem;
            font-weight: 600;
            padding: .875rem 1.5rem;
            border-radius: 50px;
            border: 1.5px solid var(--border);
            cursor: pointer;
            text-decoration: none !important;
            transition: all .3s;
            width: 100%;
        }

        .sh-btn-outline:hover {
            border-color: var(--accent);
            color: var(--accent) !important;
        }

        /* ── MARKETPLACE BUTTONS ── */
        .sh-btn-shopee {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            background: linear-gradient(135deg, #EE4D2D 0%, #FF6633 100%);
            color: #ffffff !important;
            font-size: .9375rem;
            font-weight: 600;
            padding: .875rem 1.5rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: all .3s var(--ease);
            box-shadow: 0 6px 18px rgba(238, 77, 45, .25);
            width: 100%;
            margin-top: .625rem;
        }
        .sh-btn-shopee:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(238, 77, 45, .35);
            filter: brightness(1.05);
        }

        .sh-btn-tokopedia {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            background: linear-gradient(135deg, #03AC0E 0%, #00C853 100%);
            color: #ffffff !important;
            font-size: .9375rem;
            font-weight: 600;
            padding: .875rem 1.5rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: all .3s var(--ease);
            box-shadow: 0 6px 18px rgba(3, 172, 14, .25);
            width: 100%;
            margin-top: .625rem;
        }
        .sh-btn-tokopedia:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(3, 172, 14, .35);
            filter: brightness(1.05);
        }

        .sh-btn-tiktok {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            background: linear-gradient(135deg, #03AC0E 0%, #00C853 100%);
            color: #ffffff !important;
            font-size: .9375rem;
            font-weight: 600;
            padding: .875rem 1.5rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: all .3s var(--ease);
            box-shadow: 0 6px 18px rgba(3, 172, 14, .25);
            width: 100%;
            margin-top: .625rem;
        }
        .sh-btn-tiktok:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(3, 172, 14, .35);
            filter: brightness(1.05);
        }

        /* ── SECTION SHARED LABELS ── */
        .cv-section-label {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .875rem;
        }

        .cv-section-label::before {
            content: '';
            display: inline-block;
            width: 5px;
            height: 5px;
            background: #0F172A;
            border-radius: 50%;
        }

        .cv-section-title {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 500;
            color: var(--text);
            line-height: 1.15;
            letter-spacing: -.03em;
            margin-bottom: 0;
        }

        /* ── KEUNGGULAN ── */
        .sh-adv-section {
            background: var(--bg);
            padding: 5rem 1.5rem;
            border-top: 1px solid var(--border);
        }

        .sh-adv-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .sh-adv-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .sh-adv-header-desc {
            max-width: 320px;
            font-size: .875rem;
            color: var(--muted);
            line-height: 1.65;
            text-align: right;
        }

        .sh-adv-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
        }

        .sh-adv-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 20px;
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            gap: .75rem;
            transition: all .35s var(--ease);
            min-height: 200px;
        }

        .sh-adv-card:hover {
            border-color: var(--accent);
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(14, 165, 233, .08);
        }

        .sh-adv-card.accent {
            background: var(--accent);
            border-color: var(--accent);
        }

        .sh-adv-card.accent-dark {
            background: var(--text);
            border-color: var(--text);
        }

        .sh-adv-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sh-adv-card-icon.blue-bg {
            background: #F1F5F9;
            color: #0F172A;
        }

        .sh-adv-card-icon.white-bg {
            background: rgba(255, 255, 255, .2);
            color: #fff;
        }

        .sh-adv-card-icon.dark-bg {
            background: rgba(255, 255, 255, .08);
            color: #334155;
        }

        .sh-adv-num {
            font-size: 2.5rem;
            font-weight: 300;
            line-height: 1;
            letter-spacing: -.04em;
            color: var(--text);
        }

        .sh-adv-num.white {
            color: #fff;
        }

        .sh-adv-num.blue {
            color: #334155;
        }

        .sh-adv-title {
            font-size: .9375rem;
            font-weight: 600;
            color: var(--text);
        }

        .sh-adv-title.white {
            color: #fff;
        }

        .sh-adv-title.light {
            color: rgba(255, 255, 255, .9);
        }

        .sh-adv-desc {
            font-size: .8rem;
            color: var(--muted);
            line-height: 1.6;
            margin-top: auto;
        }

        .sh-adv-desc.white {
            color: rgba(255, 255, 255, .75);
        }

        @media (max-width: 1024px) {
            .sh-adv-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sh-adv-section {
                padding: 3.5rem 0;
            }

            .sh-adv-cards {
                grid-template-columns: none !important;
                grid-auto-flow: column;
                grid-auto-columns: 78vw;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding-bottom: 1.5rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                gap: 1rem;
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }

            .sh-adv-cards::-webkit-scrollbar {
                display: none;
            }

            .sh-adv-cards>* {
                scroll-snap-align: start;
            }

            .sh-adv-card-span-2 {
                grid-column: auto !important;
                flex-direction: column !important;
                align-items: flex-start !important;
            }
        }

        /* ── APLIKASI ── */
        .sh-app-section {
            background: var(--surface);
            padding: 5rem 1.5rem;
            border-top: 1px solid var(--border);
        }

        .sh-app-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .sh-app-header {
            max-width: 600px;
            margin-bottom: 3rem;
        }

        .sh-app-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .sh-app-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            transition: all .3s var(--ease);
            overflow: hidden;
        }

        .sh-app-card:hover {
            border-color: var(--accent);
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(14, 165, 233, .08);
        }

        .sh-app-icon {
            width: 50px;
            height: 50px;
            background: #F8FAFC;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            transition: all .3s;
            flex-shrink: 0;
        }

        .sh-app-card:hover .sh-app-icon {
            background: var(--accent);
            color: #fff;
        }

        .sh-app-img-wrapper {
            width: 100%;
            aspect-ratio: 4/3;
            overflow: hidden;
            background: var(--surface);
        }

        .sh-app-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .sh-app-card:hover .sh-app-img-wrapper img {
            transform: scale(1.05);
        }

        .sh-app-card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            flex: 1;
        }

        .sh-app-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--text);
            margin: 0;
        }

        .sh-app-desc {
            font-size: .9rem;
            color: var(--muted);
            line-height: 1.7;
            margin: 0;
        }

        @media (max-width: 1024px) {
            .sh-app-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sh-app-section {
                padding: 3.5rem 0;
            }

            .sh-app-header {
                padding: 0 1.5rem;
            }

            .sh-app-grid {
                grid-template-columns: none !important;
                grid-auto-flow: column;
                grid-auto-columns: 78vw;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding-bottom: 1.5rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                gap: 1rem;
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }

            .sh-app-grid::-webkit-scrollbar {
                display: none;
            }

            .sh-app-grid>* {
                scroll-snap-align: start;
            }
        }

        /* ── COVERAGE / MELAYANI ── */
        .sh-coverage-section {
            background: #F8FAFC;
            padding: 6rem 0 0;
            position: relative;
        }

        .sh-coverage-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .sh-coverage-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .sh-coverage-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 500;
            color: var(--text);
            line-height: 1.1;
            letter-spacing: -.04em;
            flex-shrink: 0;
            min-width: 220px;
        }

        .sh-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            flex: 1;
        }

        .sh-stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .04);
            display: flex;
            flex-direction: column;
            transition: transform .3s;
        }

        .sh-stat-card:hover {
            transform: translateY(-5px);
        }

        .sh-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .sh-stat-label {
            font-size: .65rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .1em;
        }

        .sh-stat-icon {
            color: var(--text);
            opacity: .8;
        }

        .sh-stat-val {
            font-size: 3.5rem;
            font-weight: 300;
            color: var(--text);
            line-height: 1;
            letter-spacing: -.05em;
            display: flex;
            align-items: baseline;
            gap: 0.1em;
        }

        .sh-stat-val span {
            color: var(--accent);
            font-size: 2rem;
            font-weight: 600;
            line-height: 1;
        }

        .sh-glass-box {
            background: rgba(255, 255, 255, .4);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 24px;
            padding: 3rem;
            margin-top: 5rem;
        }

        .sh-glass-title {
            font-size: 2rem;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 2rem;
            letter-spacing: -.04em;
        }

        .sh-cities-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }

        .sh-city-item {
            font-size: .875rem;
            color: #1E293B;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .sh-city-item::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: transparent;
            border: 1.5px solid #94A3B8;
            flex-shrink: 0;
        }

        .sh-city-item.active::before {
            background: var(--accent);
            border-color: var(--accent);
        }

        @keyframes pulse-dot {
            0% {
                transform: scale(1);
                opacity: .6;
            }

            50% {
                transform: scale(1.5);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 0;
            }
        }

        /* ── RELATED ── */
        .sh-related {
            background: var(--surface);
            border-top: 1px solid var(--border);
            padding: 4rem 1.5rem 6rem;
        }

        .sh-related-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .sh-related-title {
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 500;
            color: var(--text);
            margin-bottom: 2rem;
            letter-spacing: -.02em;
        }

        .sh-related-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .sh-related-card {
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 0 !important;
            overflow: hidden;
            text-decoration: none !important;
            transition: all .35s var(--ease);
            outline: none !important;
        }

        .sh-related-card:hover,
        .sh-related-card:focus {
            border-color: #10B981 !important;
            outline: none !important;
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(16, 185, 129, .15);
        }

        .sh-related-img {
            width: 100%;
            aspect-ratio: 1 / 1 !important;
            object-fit: cover;
            display: block;
            border-radius: 0 !important;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        .sh-related-body {
            padding: 1.1rem 1.25rem 1.25rem;
        }

        .sh-related-name {
            font-size: .9375rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: .4rem;
            line-height: 1.3;
        }

        .sh-related-desc {
            font-size: .8rem;
            color: var(--muted);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ── LIGHTBOX ── */
        #sh-lightbox {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0, 0, 0, .92);
            backdrop-filter: blur(8px);
            align-items: center;
            justify-content: center;
            cursor: zoom-out;
        }

        #sh-lightbox.open {
            display: flex;
        }

        #sh-lightbox img {
            max-width: 90vw;
            max-height: 90vh;
            border-radius: 12px;
            object-fit: contain;
            box-shadow: 0 20px 80px rgba(0, 0, 0, .6);
            cursor: default;
            user-select: none;
        }

        #sh-lightbox-close {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: background .2s;
            z-index: 2;
        }

        #sh-lightbox-close:hover {
            background: rgba(255, 255, 255, .2);
        }

        #sh-lightbox-prev,
        #sh-lightbox-next {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: background .2s;
            z-index: 2;
        }

        #sh-lightbox-prev {
            left: 1.25rem;
        }

        #sh-lightbox-next {
            right: 1.25rem;
        }

        #sh-lightbox-prev:hover,
        #sh-lightbox-next:hover {
            background: rgba(255, 255, 255, .2);
        }

        #sh-lightbox-counter {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            color: rgba(255, 255, 255, .65);
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .1em;
            z-index: 2;
        }

        /* make main slides show cursor zoom-in */
        .sh-swiper-main .swiper-slide {
            cursor: zoom-in;
        }

        /* ── FAQ ACCORDION ── */
        .sh-faq-list {
            display: flex;
            flex-direction: column;
            gap: .625rem;
        }

        .sh-faq-item {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            transition: border-color .25s;
        }

        .sh-faq-item.open {
            border-color: var(--accent);
        }

        .sh-faq-q {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.1rem 1.375rem;
            cursor: pointer;
            user-select: none;
        }

        .sh-faq-q-text {
            font-size: .9375rem;
            font-weight: 600;
            color: var(--text);
            line-height: 1.4;
        }

        .sh-faq-chevron {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            background: #F1F5F9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform .3s, background .2s;
            color: #64748B;
        }

        .sh-faq-item.open .sh-faq-chevron {
            transform: rotate(180deg);
            background: var(--accent);
            color: #fff;
        }

        .sh-faq-a {
            max-height: 0;
            overflow: hidden;
            transition: max-height .35s cubic-bezier(0.22, 1, 0.36, 1), padding .3s;
            padding: 0 1.375rem;
            font-size: .9rem;
            color: var(--muted);
            line-height: 1.75;
        }

        .sh-faq-item.open .sh-faq-a {
            max-height: 800px;
            padding: 0 1.375rem 1.25rem;
        }

        /* ── RESPONSIVE ── */
        @media (max-width:1200px) {
            .sh-coverage-header-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 2rem;
            }
        }

        @media (max-width:1024px) {
            .sh-layout {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .sh-sidebar-card {
                position: static;
            }

            .sh-adv-cards,
            .sh-app-grid,
            .sh-stats-grid,
            .sh-related-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sh-cities-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .sh-adv-header-desc {
                text-align: left;
                max-width: none;
            }
        }

        @media (max-width:640px) {
            .sh-hero {
                padding: 7rem 1rem 2.5rem;
            }

            .sh-hero-inner {
                padding: 0 .25rem;
            }

            .sh-layout {
                padding: 1.75rem 1rem 3rem;
            }

            .sh-adv-section,
            .sh-app-section,
            .sh-coverage-section,
            .sh-related {
                padding: 3.5rem 1rem;
            }

            .sh-adv-cards,
            .sh-app-grid,
            .sh-related-grid {
                grid-template-columns: 1fr;
            }

            .sh-stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .sh-stat-val {
                font-size: 2.5rem;
            }

            .sh-cities-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sh-glass-box {
                padding: 1.75rem 1rem;
                margin-top: 3rem;
            }

            .sh-coverage-section {
                padding: 4rem 1rem;
            }

            .sh-adv-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .sh-h1 {
                font-size: 1.75rem;
            }

            .sh-short-desc {
                font-size: .9rem;
            }

            #sh-lightbox-prev {
                left: .5rem;
            }

            #sh-lightbox-next {
                right: .5rem;
            }
        }
    </style>

    {{-- ═══ HERO ═══ --}}
    <section class="sh-hero">
        <div class="sh-hero-inner">
            <nav class="sh-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sh-breadcrumb-sep">/</span>
                <a href="{{ route('products') }}">Produk &amp; Layanan</a>
                <span class="sh-breadcrumb-sep">/</span>
                <span class="sh-breadcrumb-current">{{ $service->name }}</span>
            </nav>

            <div class="sh-label">Detail Produk</div>
            <h1 class="sh-h1">{{ $service->name }}</h1>
            @if($service->short_desc)
                <p class="sh-short-desc">{{ $service->short_desc }}</p>
            @endif

            @if($service->price && $service->price > 0)
                <div style="display:flex; align-items:center; justify-content:center; gap:12px; margin-top:1.5rem; flex-wrap:wrap;">
                    <div style="font-size: 1.5rem; font-weight: 800; color: #0F172A; background: #ffffff; padding: 6px 18px; border-radius: 30px; border: 1.5px solid #E2E8F0; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                        {{ $service->formatted_price }}
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- ═══ DETAIL LAYOUT ═══ --}}
    <section class="sh-layout">
        {{-- LEFT: Gallery + Content --}}
        <div style="min-width:0;overflow:hidden;width:100%;">
            @php
                $imgs = [];
                if ($service->image) {
                    $imgs[] = asset('storage/' . $service->image);
                } elseif ($service->category && $service->category->image) {
                    $imgs[] = asset('storage/' . $service->category->image);
                } else {
                    $imgs[] = asset('images/service-default.jpg');
                }
                if (is_array($service->gallery)) {
                    foreach ($service->gallery as $g)
                        $imgs[] = asset('storage/' . $g);
                }
            @endphp

            <div class="sh-gallery">
                <div class="sh-swiper-main swiper" id="sh-swiper-main">
                    <div class="swiper-wrapper">
                        @foreach($imgs as $img)
                            <div class="swiper-slide">
                                <img src="{{ $img }}" alt="{{ $service->alt_text }}">
                            </div>
                        @endforeach
                    </div>
                    @if(count($imgs) > 1)
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    @endif
                    {{-- Star rating badge overlay: top-left of photo --}}
                    @if($service->rating && $service->rating > 0)
                        <div class="sh-img-badge">
                            <span class="star">★</span>
                            <span>{{ number_format($service->rating, 1) }}</span>
                            @if(!empty($service->sold_count))
                                <span style="opacity:.55; margin:0 1px;">·</span>
                                <span>{{ $service->sold_count }} terjual</span>
                            @endif
                        </div>
                    @endif
                </div>

                @if(count($imgs) > 1)
                    <div class="sh-swiper-thumbs swiper" id="sh-swiper-thumbs">
                        <div class="swiper-wrapper">
                            @foreach($imgs as $img)
                                <div class="swiper-slide"><img src="{{ $img }}" alt="thumb"></div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="sh-content">
                {!! $service->description ?? '<p>Belum ada deskripsi untuk produk ini.</p>' !!}
            </div>

            {{-- Spesifikasi Table --}}
            @if(is_array($service->specifications) && count($service->specifications) > 0)
                <div style="margin-top:3rem;">
                    <h2 style="font-size:1.5rem; font-weight:700; color:var(--text); margin-bottom:1.25rem;">Spesifikasi Teknis
                        Lengkap</h2>
                    <div style="overflow-x:auto; -webkit-overflow-scrolling: touch;">
                        <table
                            style="width:100%; border-collapse:collapse; text-align:left; font-size:.9rem; color:var(--muted);">
                            <tbody>
                                @foreach($service->specifications as $spec)
                                    <tr style="border-bottom:1px solid var(--border);">
                                        <td
                                            style="padding:1rem; width:35%; font-weight:600; color:var(--text); background:var(--surface);">
                                            {{ $spec['key'] }}
                                        </td>
                                        <td style="padding:1rem;">{{ $spec['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- FAQ Accordion (matches FAQ Schema) --}}
            @php
                $faqs = is_array($service->faqs) && !empty($service->faqs) ? $service->faqs : [
                    ['q' => 'Apakah melayani pengiriman ke seluruh Indonesia?', 'a' => 'Ya, kami melayani pengiriman produk ke seluruh wilayah Indonesia menggunakan ekspedisi darat maupun laut yang terpercaya dan berasuransi.'],
                    ['q' => 'Apakah produk yang dijual resmi dan original?', 'a' => 'Tentu saja. Semua produk yang kami sediakan adalah 100% original, resmi dari pabrik, dan dilengkapi dengan jaminan kualitas.'],
                    ['q' => 'Apakah melayani pembelian untuk skala proyek besar?', 'a' => 'Sangat bisa. Kami siap mensuplai kebutuhan tableware dan peralatan makan dalam jumlah besar untuk keperluan industri, HORECA, maupun restoran.']
                ];
            @endphp
            @if(count($faqs) > 0)
                <div style="margin-top:3rem;" id="faq-section">
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem;">
                        <h2 style="font-size:1.5rem;font-weight:700;color:var(--text);margin:0;">FAQ - {{ $service->name }}</h2>
                    </div>
                    <div class="sh-faq-list" itemscope itemtype="https://schema.org/FAQPage">
                        @foreach($faqs as $idx => $f)
                            <div class="sh-faq-item" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                                <div class="sh-faq-q" onclick="shToggleFaq(this.parentElement)" aria-expanded="false" role="button">
                                    <span class="sh-faq-q-text" itemprop="name">{{ $f['q'] ?? '' }}</span>
                                    <div class="sh-faq-chevron" aria-hidden="true">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="sh-faq-a" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                                    <span itemprop="text">{{ $f['a'] ?? '' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- JSON-LD FAQ Schema --}}
                <script type="application/ld+json">
                        {
                          "@@context": "https://schema.org",
                          "@@type": "FAQPage",
                          "mainEntity": [
                            @foreach($faqs as $idx => $f)
                                {
                                  "@@type": "Question",
                                  "name": "{{ addslashes(strip_tags($f['q'] ?? '')) }}",
                                  "acceptedAnswer": {
                                    "@@type": "Answer",
                                    "text": "{{ addslashes(strip_tags($f['a'] ?? '')) }}"
                                  }
                                }{{ $idx < count($faqs) - 1 ? ',' : '' }}
                            @endforeach
                          ]
                        }
                        </script>
            @endif

        </div>

        {{-- RIGHT: Sidebar CTA --}}
        <aside>
            <div class="sh-sidebar-card">
                <div class="sh-sidebar-badge">Konsultasi Gratis</div>
                <h3 class="sh-sidebar-title">Tertarik dengan {{ $service->name }}?</h3>
                <p class="sh-sidebar-desc">Tim kami siap membantu Anda mendapatkan informasi lengkap dan penawaran
                    terbaik.</p>

                <div class="sh-info-row">
                    <div class="sh-info-icon">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path
                                d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.67A2 2 0 012 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.9a16 16 0 006.18 6.18l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
                        </svg>
                    </div>
                    <span>Konsultasi via telepon tersedia</span>
                </div>
                <div class="sh-info-row">
                    <div class="sh-info-icon">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </div>
                    <span>Respons cepat di jam kerja</span>
                </div>
                <div class="sh-info-row">
                    <div class="sh-info-icon">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                    </div>
                    <span>Garansi kualitas Terbaik</span>
                    </div>

                    <a href="javascript:void(0)" onclick="openOrderModal('Produk: {{ addslashes($service->name) }}')"
                        class="sh-btn-primary">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        Chat via WhatsApp
                    </a>

                    @if($service->shopee_link)
                        <a href="{{ $service->shopee_link }}" target="_blank" rel="noopener noreferrer" class="sh-btn-shopee">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12zm-7-8c-1.66 0-3-1.34-3-3H7c0 2.76 2.24 5 5 5s5-2.24 5-5h-2c0 1.66-1.34 3-3 3z"/>
                            </svg>
                            Beli di Shopee
                        </a>
                    @endif

                    @if($service->tokopedia_link)
                        <a href="{{ $service->tokopedia_link }}" target="_blank" rel="noopener noreferrer" class="sh-btn-tokopedia">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12zm-7-8c-1.66 0-3-1.34-3-3H7c0 2.76 2.24 5 5 5s5-2.24 5-5h-2c0 1.66-1.34 3-3 3z"/>
                            </svg>
                            Beli di Tokopedia
                        </a>
                    @endif

                    @if($service->tiktok_link)
                        <a href="{{ $service->tiktok_link }}" target="_blank" rel="noopener noreferrer" class="sh-btn-tiktok">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 11-2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 105.55 6.29V9a8.27 8.27 0 004.84 1.54V7.08a4.85 4.85 0 01-1.07-.39z"/>
                            </svg>
                            Beli di TikTok Shop
                        </a>
                    @endif

                    @if($service->brochure)
                        <a href="{{ asset('storage/' . $service->brochure) }}" target="_blank" class="sh-btn-outline"
                            style="margin-top:.625rem; margin-bottom:1.5rem;">
                            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Unduh Brosur/Datasheet
                        </a>
                    @endif

                </div>{{-- /.sh-sidebar-card --}}
            </aside>
        </section>

        {{-- JSON-LD Product Schema --}}
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org/",
          "@@type": "Product",
          "name": "{{ addslashes($service->name) }}",
          "image": [
            @foreach($imgs as $idx => $img)
              "{{ $img }}"{{ $idx < count($imgs) - 1 ? ',' : '' }}
            @endforeach
          ],
          "description": "{{ addslashes(strip_tags($service->short_desc ?? $service->name)) }}",
          "brand": {
            "@@type": "Brand",
            "name": "{{ addslashes($companyName ?? 'UD. Sukses Makmur') }}"
          }
          @if($service->price && $service->price > 0),
          "offers": {
            "@@type": "Offer",
            "url": "{{ url()->current() }}",
            "priceCurrency": "IDR",
            "price": "{{ (int) $service->price }}",
            "itemCondition": "https://schema.org/NewCondition",
            "availability": "https://schema.org/InStock"
          }
          @endif
          @if($service->rating && $service->rating > 0),
          "aggregateRating": {
            "@@type": "AggregateRating",
            "ratingValue": "{{ number_format($service->rating, 1) }}",
            "reviewCount": "{{ (int) preg_replace('/[^0-9]/', '', $service->sold_count) ?: 10 }}"
          }
          @endif
        }
        </script>


        {{-- ═══ LIGHTBOX MODAL ═══ --}}
        <div id="sh-lightbox" role="dialog" aria-modal="true" aria-label="Lihat gambar">
            <button id="sh-lightbox-close" aria-label="Tutup">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
            <button id="sh-lightbox-prev" aria-label="Sebelumnya">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
            </button>
            <img id="sh-lightbox-img" src="" alt="Zoom gambar produk">
            <button id="sh-lightbox-next" aria-label="Selanjutnya">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </button>
            <div id="sh-lightbox-counter"></div>
        </div>

        {{-- ═══ KEUNGGULAN ═══ --}}
        <div style="margin-top: 4rem;">
            @include('components.keunggulan')
        </div>


        {{-- ═══ APLIKASI ═══ --}}
        @include('components.aplikasi')

        {{-- ═══ RELATED ═══ --}}
        @if($related->count() > 0)
            <section class="sh-related">
                <div class="sh-related-inner">
                    <div class="cv-section-label" style="margin-bottom:.75rem;">Produk Lainnya</div>
                    <h3 class="sh-related-title">Produk &amp; Layanan Lainnya</h3>
                    <div class="sh-related-grid">
                        @foreach($related as $r)
                            <a href="{{ route('products.show', $r->slug) }}" class="sh-related-card">
                                <img src="{{ $r->image_url }}" alt="{{ $r->alt_text }}" class="sh-related-img" loading="lazy">
                                <div class="sh-related-body">
                                    <div class="sh-related-name">{{ $r->name }}</div>
                                    <p class="sh-related-desc">{{ $r->short_desc }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // ── GALLERY SWIPER ──
                var imgs = @json($imgs ?? []);
                var thumbsEl = document.getElementById('sh-swiper-thumbs');
                var mainSwiper;
                if (thumbsEl) {
                    var swiperThumbs = new Swiper('#sh-swiper-thumbs', {
                        spaceBetween: 8,
                        slidesPerView: 'auto',
                        freeMode: true,
                        watchSlidesProgress: true,
                    });
                    mainSwiper = new Swiper('#sh-swiper-main', {
                        spaceBetween: 0,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        thumbs: { swiper: swiperThumbs },
                    });
                } else {
                    var mainEl = document.getElementById('sh-swiper-main');
                    if (mainEl) mainSwiper = new Swiper('#sh-swiper-main', { spaceBetween: 0 });
                }

                // ── LIGHTBOX ──
                var lb = document.getElementById('sh-lightbox');
                var lbImg = document.getElementById('sh-lightbox-img');
                var lbCounter = document.getElementById('sh-lightbox-counter');
                var lbIdx = 0;

                function lbOpen(idx) {
                    lbIdx = idx;
                    lbImg.src = imgs[lbIdx];
                    lbCounter.textContent = (lbIdx + 1) + ' / ' + imgs.length;
                    lb.classList.add('open');
                    document.body.style.overflow = 'hidden';
                }
                function lbClose() {
                    lb.classList.remove('open');
                    lbImg.src = '';
                    document.body.style.overflow = '';
                }
                function lbNext() {
                    lbIdx = (lbIdx + 1) % imgs.length;
                    lbImg.src = imgs[lbIdx];
                    lbCounter.textContent = (lbIdx + 1) + ' / ' + imgs.length;
                }
                function lbPrev() {
                    lbIdx = (lbIdx - 1 + imgs.length) % imgs.length;
                    lbImg.src = imgs[lbIdx];
                    lbCounter.textContent = (lbIdx + 1) + ' / ' + imgs.length;
                }

                document.getElementById('sh-lightbox-close').onclick = lbClose;
                document.getElementById('sh-lightbox-prev').onclick = function (e) { e.stopPropagation(); lbPrev(); };
                document.getElementById('sh-lightbox-next').onclick = function (e) { e.stopPropagation(); lbNext(); };
                lb.addEventListener('click', function (e) { if (e.target === lb) lbClose(); });
                document.addEventListener('keydown', function (e) {
                    if (!lb.classList.contains('open')) return;
                    if (e.key === 'Escape') lbClose();
                    if (e.key === 'ArrowRight') lbNext();
                    if (e.key === 'ArrowLeft') lbPrev();
                });

                // Attach click on main swiper slides
                var mainEl2 = document.getElementById('sh-swiper-main');
                if (mainEl2 && imgs.length > 0) {
                    mainEl2.addEventListener('click', function () {
                        var active = mainSwiper ? mainSwiper.activeIndex : 0;
                        lbOpen(active);
                    });
                }
            });

            // ── FAQ ACCORDION ──
            function shToggleFaq(item) {
                var isOpen = item.classList.contains('open');
                // Close all
                document.querySelectorAll('.sh-faq-item.open').forEach(function (el) {
                    el.classList.remove('open');
                    el.querySelector('.sh-faq-q').setAttribute('aria-expanded', 'false');
                });
                // Open clicked (unless it was already open)
                if (!isOpen) {
                    item.classList.add('open');
                    item.querySelector('.sh-faq-q').setAttribute('aria-expanded', 'true');
                    // Smooth scroll into view on mobile
                    if (window.innerWidth < 768) {
                        setTimeout(function () { item.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }, 50);
                    }
                }
            }
        </script>

@endsection