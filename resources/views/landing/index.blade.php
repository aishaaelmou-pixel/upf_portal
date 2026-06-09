@extends('layouts.landing')

@php
    $logoSrc = asset('images/upf-logo.svg');
    $videoMp4 = file_exists(public_path('videos/upf-campus.mp4'));
    $locale = app()->getLocale();
@endphp

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .landing-body {
        overflow-x: hidden;
        background:
            linear-gradient(180deg, #f8fafc 0%, #eef4f8 42%, #f8fafc 100%);
    }

    [data-theme="dark"] .landing-body {
        background:
            linear-gradient(180deg, #0c1222 0%, #0f172a 42%, #0c1222 100%);
    }

    .landing-body .container {
        width: min(100% - 48px, 1320px) !important;
        max-width: 1320px !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }

    .lp-navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        padding: 0.6rem 0;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .lp-navbar.scrolled {
        padding: 0.35rem 0;
    }

    .lp-navbar .nav-inner {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 40px;
        padding: 0.35rem 0.8rem 0.35rem 1.25rem;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        display: grid !important;
        grid-template-columns: auto 1fr auto;
        align-items: center !important;
        gap: 1.2rem !important;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        overflow: visible !important;
    }

    .lp-navbar.scrolled .nav-inner {
        background: rgba(255, 255, 255, 0.88);
        border-color: rgba(43, 76, 140, 0.08);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
    }

    [data-theme="dark"] .lp-navbar.scrolled .nav-inner {
        background: rgba(15, 23, 46, 0.82);
        border-color: rgba(255, 255, 255, 0.06);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.25);
    }

    .lp-logo {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        text-decoration: none;
    }

    .lp-logo img {
        height: 28px !important; /* Reduced by 30% from 40px */
        width: auto !important;
        object-fit: contain;
        border-radius: 4px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .lp-logo:hover img {
        transform: scale(1.02);
    }

    .brand-name {
        font-size: 0.88rem !important;
        color: #fff !important;
        font-weight: 800;
        letter-spacing: 0.02em;
        white-space: nowrap;
    }

    .lp-navbar.scrolled .brand-name {
        color: var(--lp-text) !important;
    }

    [data-theme="dark"] .lp-navbar.scrolled .brand-name {
        color: #fff !important;
    }

    /* Centered Navigation Links */
    .lp-nav-links {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 0.8rem !important;
        margin: 0 !important;
        padding: 0 !important;
        list-style: none !important;
    }

    .lp-nav-links a {
        position: relative !important;
        color: rgba(255, 255, 255, 0.8) !important;
        font-weight: 700 !important;
        font-size: 0.78rem !important;
        letter-spacing: 0.01em;
        padding: 0.2rem 0.6rem !important;
        border-radius: 0 !important;
        transition: color 0.3s ease !important;
        background: transparent !important;
        text-decoration: none !important;
    }

    /* Animated underline positioned directly under the text */
    .lp-nav-links a::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 50%;
        width: 0;
        height: 2px;
        background: var(--lp-accent, #B02A7C);
        transition: width 0.3s ease, left 0.3s ease;
        transform: translateX(-50%);
    }

    .lp-nav-links a:hover::after,
    .lp-nav-links a.active::after {
        width: 70%;
    }

    .lp-nav-links a:hover,
    .lp-nav-links a.active {
        color: #fff !important;
    }

    /* Scrolled active link styles */
    .lp-navbar.scrolled .lp-nav-links a {
        color: var(--lp-text) !important;
    }

    .lp-navbar.scrolled .lp-nav-links a::after {
        background: var(--lp-primary);
    }

    .lp-navbar.scrolled .lp-nav-links a:hover,
    .lp-navbar.scrolled .lp-nav-links a.active {
        color: var(--lp-primary) !important;
    }

    /* Dark Mode scrolled active link styles */
    [data-theme="dark"] .lp-navbar.scrolled .lp-nav-links a {
        color: rgba(255, 255, 255, 0.8) !important;
    }

    [data-theme="dark"] .lp-navbar.scrolled .lp-nav-links a::after {
        background: var(--lp-accent);
    }

    [data-theme="dark"] .lp-navbar.scrolled .lp-nav-links a:hover,
    [data-theme="dark"] .lp-navbar.scrolled .lp-nav-links a.active {
        color: #fff !important;
    }

    /* Action Container */
    .lp-nav-actions {
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
    }

    /* Lang Switcher */
    .lang-switcher {
        display: inline-flex !important;
        align-items: center !important;
        gap: 2px !important;
        background: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.16) !important;
        border-radius: 30px !important;
        padding: 3px !important;
        backdrop-filter: blur(10px);
    }

    .lang-switcher a {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 26px !important;
        height: 22px !important;
        border-radius: 11px !important;
        font-size: 0.68rem !important;
        font-weight: 800 !important;
        color: rgba(255, 255, 255, 0.7) !important;
        text-decoration: none;
        transition: all 0.3s ease !important;
    }

    .lang-switcher a.active,
    .lang-switcher a:hover {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #fff !important;
    }

    /* Scrolled state language switcher */
    .lp-navbar.scrolled .lang-switcher {
        background: rgba(43, 76, 140, 0.06) !important;
        border-color: rgba(43, 76, 140, 0.12) !important;
    }

    .lp-navbar.scrolled .lang-switcher a {
        color: var(--lp-text) !important;
    }

    .lp-navbar.scrolled .lang-switcher a.active,
    .lp-navbar.scrolled .lang-switcher a:hover {
        background: var(--lp-primary) !important;
        color: #fff !important;
    }

    /* Dark theme scrolled state language switcher */
    [data-theme="dark"] .lp-navbar.scrolled .lang-switcher {
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
    }

    [data-theme="dark"] .lp-navbar.scrolled .lang-switcher a {
        color: rgba(255, 255, 255, 0.7) !important;
    }

    [data-theme="dark"] .lp-navbar.scrolled .lang-switcher a.active,
    [data-theme="dark"] .lp-navbar.scrolled .lang-switcher a:hover {
        background: var(--lp-accent) !important;
        color: #fff !important;
    }

    /* Theme toggle button (Glass sphere) */
    .btn-glass {
        background: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.16) !important;
        color: #fff !important;
        width: 28px !important;
        height: 28px !important;
        border-radius: 50% !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        font-size: 0.75rem !important;
        transition: all 0.3s ease !important;
    }

    .btn-glass:hover {
        background: rgba(255, 255, 255, 0.18) !important;
        transform: scale(1.05);
    }

    /* Scrolled state Theme Switcher */
    .lp-navbar.scrolled .btn-glass {
        background: rgba(43, 76, 140, 0.06) !important;
        border-color: rgba(43, 76, 140, 0.12) !important;
        color: var(--lp-text) !important;
    }

    .lp-navbar.scrolled .btn-glass:hover {
        background: rgba(43, 76, 140, 0.12) !important;
    }

    [data-theme="dark"] .lp-navbar.scrolled .btn-glass {
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        color: #fff !important;
    }

    [data-theme="dark"] .lp-navbar.scrolled .btn-glass:hover {
        background: rgba(255, 255, 255, 0.14) !important;
    }

    /* Premium Compact Login Button integrated into nav-inner */
    .btn-login-hero {
        background: linear-gradient(135deg, var(--lp-primary) 0%, #0d9488 100%) !important;
        color: #fff !important;
        font-weight: 750 !important;
        padding: 0.4rem 1.1rem !important;
        border-radius: 20px !important;
        border: none !important;
        box-shadow: 0 4px 10px rgba(43, 76, 140, 0.2) !important;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        text-decoration: none !important;
        font-size: 0.78rem !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.4rem !important;
    }

    .btn-login-hero:hover {
        transform: translateY(-1px) scale(1.02) !important;
        box-shadow: 0 6px 16px rgba(13, 148, 136, 0.3) !important;
    }

    /* Responsiveness breakpoint */
    @media (max-width: 1350px) {
        .lp-navbar .nav-inner {
            display: flex !important;
            justify-content: space-between !important;
            padding: 0.35rem 0.8rem !important;
        }

        .lp-nav-links {
            display: none !important;
            position: absolute !important;
            top: 100% !important;
            left: 0 !important;
            right: 0 !important;
            flex-direction: column !important;
            background: rgba(21, 29, 46, 0.98) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-top: none !important;
            padding: 1.25rem !important;
            gap: 0.8rem !important;
            border-radius: 0 0 16px 16px !important;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.2) !important;
        }

        .lp-nav-links.open {
            display: flex !important;
        }

        .lp-nav-links a {
            width: 100% !important;
            text-align: center !important;
            padding: 0.5rem 0 !important;
        }

        .lp-nav-links a::after {
            display: none !important;
        }

        [data-theme="light"] .lp-navbar.scrolled .lp-nav-links {
            background: rgba(255, 255, 255, 0.98) !important;
            border-color: rgba(43, 76, 140, 0.08) !important;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.1) !important;
        }

        .lp-menu-toggle {
            display: block !important;
            order: 2 !important;
        }
    }

    .hero-section {
        min-height: 86vh;
        padding: 90px 0 45px;
    }

    .hero-video-overlay {
        background:
            linear-gradient(90deg, rgba(8,19,43,.88) 0%, rgba(20,45,83,.76) 46%, rgba(15,118,110,.46) 100%),
            linear-gradient(180deg, rgba(0,0,0,.18) 0%, rgba(0,0,0,.42) 100%);
    }

    .particles { display: none; }

    .hero-badge {
        background: rgba(255,255,255,.14);
        border-color: rgba(255,255,255,.22);
        border-radius: 8px;
        font-weight: 850;
        box-shadow: 0 12px 28px rgba(0,0,0,.16);
    }

    .hero-title {
        max-width: 780px;
        font-size: clamp(2.65rem, 3.4vw, 3.65rem) !important;
        line-height: 1.12;
        font-weight: 950;
        letter-spacing: 0;
        text-shadow: 0 18px 42px rgba(0,0,0,.28);
    }

    .hero-subtitle {
        max-width: 100%;
        font-size: clamp(1rem, 1.15vw, 1.18rem) !important;
        color: rgba(255,255,255,.88);
        font-weight: 500;
    }

    .btn-hero-primary,
    .btn-hero-outline {
        border-radius: 8px;
        padding: .9rem 1.35rem;
    }

    .btn-hero-outline {
        background: rgba(255,255,255,.12);
        border-color: rgba(255,255,255,.24);
    }

    .hero-album-card {
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,.22);
        box-shadow: 0 28px 70px rgba(0,0,0,.35);
        max-height: 330px;
    }

    .hero-stats-card {
        padding: 1.35rem 1rem !important;
    }

    .hero-stat-number {
        font-size: clamp(2rem, 3.1vw, 3rem) !important;
        line-height: 1;
    }

    .hero-album-card::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: linear-gradient(180deg, transparent 52%, rgba(0,0,0,.45) 100%);
        z-index: 2;
    }

    .hero-album-caption {
        z-index: 3;
        border-radius: 8px;
        background: rgba(15,23,42,.72);
        font-weight: 850;
    }

    .glass-card {
        border-radius: 8px;
        border-color: rgba(255,255,255,.2);
        box-shadow: 0 18px 44px rgba(15,23,42,.14);
    }

    .section-light,
    .lp-section {
        background: transparent !important;
    }

    .lp-section {
        padding: 4.35rem 0;
    }

    .lp-section-title {
        color: var(--lp-text);
        font-size: clamp(1.75rem, 3vw, 2.45rem);
        font-weight: 950;
        letter-spacing: 0;
    }

    .lp-section-subtitle {
        color: var(--lp-muted);
        font-size: 1rem;
        margin-bottom: 2.25rem;
    }

    .glass-card {
        padding: 1.25rem !important;
    }

    .feature-icon {
        width: 48px !important;
        height: 48px !important;
        font-size: 1.15rem !important;
    }

    .stat-num {
        font-size: clamp(2rem, 2.7vw, 2.8rem) !important;
        line-height: 1;
    }

    .testimonial-card {
        padding: 1.35rem !important;
    }

    .testimonial-card blockquote {
        font-size: .95rem;
        line-height: 1.55;
    }

    .news-card .news-img {
        height: 128px !important;
        font-size: 2.25rem !important;
    }

    .news-card .news-body {
        padding: 1.1rem !important;
    }

    .faq-item button {
        padding: .9rem 1.05rem !important;
    }

    .contact-glass {
        padding: 1.35rem !important;
    }

    .glass-card-light,
    .contact-glass,
    .filiere-details-container,
    .faq-item {
        border-radius: 8px !important;
        border: 1px solid rgba(43,76,140,.12) !important;
        background: rgba(255,255,255,.92) !important;
        box-shadow: 0 18px 42px rgba(15,23,42,.08) !important;
    }

    .glass-card-light:hover,
    .contact-glass:hover,
    .filiere-tab-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 54px rgba(15,23,42,.12) !important;
    }

    .feature-icon,
    .filiere-tab-icon {
        border-radius: 8px;
        background: linear-gradient(135deg, #2B4C8C 0%, #0F766E 100%);
        box-shadow: 0 12px 26px rgba(43,76,140,.22);
    }

    .filiere-tab-card {
        border-radius: 8px;
        border-color: rgba(43,76,140,.12);
        box-shadow: 0 12px 30px rgba(15,23,42,.06);
    }

    .filiere-tab-card.active {
        background: linear-gradient(135deg, #203a70 0%, #2B4C8C 58%, #0F766E 100%);
        box-shadow: 0 22px 46px rgba(43,76,140,.22);
    }

    .filiere-tab-card.active .badge {
        background: rgba(255,255,255,.18) !important;
        color: #fff !important;
    }

    .accordion-item {
        border-radius: 8px !important;
        border-color: rgba(43,76,140,.10) !important;
        box-shadow: 0 12px 26px rgba(15,23,42,.04) !important;
    }

    .accordion-button {
        border-radius: 8px !important;
        font-weight: 850;
    }

    .stat-num {
        color: #203a70;
        font-weight: 950;
    }

    .news-card .news-img {
        background: linear-gradient(135deg, #203a70 0%, #0F766E 100%);
    }

    .testimonial-card blockquote,
    .news-card p,
    .faq-answer {
        color: #475569;
    }

    .contact-glass .form-control {
        border-radius: 8px;
        border-color: rgba(43,76,140,.14);
        padding: .78rem .9rem;
    }

    .quick-access-band {
        margin-top: -3.1rem;
        position: relative;
        z-index: 4;
    }

    .quick-access-shell {
        width: min(100%, 1296px);
        margin: 0 auto;
        background: rgba(255,255,255,.94);
        border: 1px solid rgba(43,76,140,.12);
        border-radius: 8px;
        box-shadow: 0 24px 60px rgba(15,23,42,.16);
        padding: 1rem;
    }

    .quick-access-card {
        height: 100%;
        display: flex;
        gap: .85rem;
        align-items: flex-start;
        padding: 1rem;
        border-radius: 8px;
        text-decoration: none;
        color: var(--lp-text);
        border: 1px solid transparent;
        transition: transform .2s ease, border-color .2s ease, background .2s ease;
    }

    .quick-access-card:hover {
        transform: translateY(-3px);
        border-color: rgba(43,76,140,.16);
        background: #f8fafc;
        color: var(--lp-text);
    }

    .quick-access-icon {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: linear-gradient(135deg, #2B4C8C 0%, #0F766E 100%);
        box-shadow: 0 12px 24px rgba(43,76,140,.22);
    }

    .quick-access-card h6 {
        font-weight: 950;
        margin: 0 0 .2rem;
    }

    .quick-access-card p {
        margin: 0;
        color: #64748b;
        font-size: .84rem;
        line-height: 1.45;
    }

    .portal-flow {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
        margin-top: 2.25rem;
    }

    .portal-flow-step {
        position: relative;
        background: rgba(255,255,255,.92);
        border: 1px solid rgba(43,76,140,.12);
        border-radius: 8px;
        padding: 1.25rem;
        box-shadow: 0 16px 38px rgba(15,23,42,.07);
    }

    .portal-flow-step span {
        display: inline-flex;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        align-items: center;
        justify-content: center;
        background: #203a70;
        color: #fff;
        font-weight: 900;
        margin-bottom: .8rem;
    }

    .portal-flow-step h6 {
        font-weight: 950;
        margin-bottom: .35rem;
    }

    .portal-flow-step p {
        margin: 0;
        color: #64748b;
        font-size: .86rem;
    }

    .lp-footer {
        background: linear-gradient(135deg, #111827 0%, #203a70 58%, #0f3f3a 100%);
    }

    [data-theme="dark"] .landing-body {
        background: linear-gradient(180deg, #080f1f 0%, #0c1222 48%, #0b1120 100%);
    }

    [data-theme="dark"] .text-muted,
    [data-theme="dark"] .glass-card-light p,
    [data-theme="dark"] .lp-section-subtitle {
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] .glass-card-light,
    [data-theme="dark"] .contact-glass,
    [data-theme="dark"] .filiere-details-container,
    [data-theme="dark"] .faq-item,
    [data-theme="dark"] .quick-access-shell,
    [data-theme="dark"] .portal-flow-step {
        background: rgba(21,29,46,.92) !important;
        border-color: rgba(148,163,184,.14) !important;
        box-shadow: 0 18px 42px rgba(0,0,0,.28) !important;
    }

    [data-theme="dark"] #filieres {
        background: linear-gradient(180deg, #0b1220 0%, #111827 100%) !important;
    }

    [data-theme="dark"] #filieres .lp-section-title,
    [data-theme="dark"] #filieres .filiere-tab-info h5,
    [data-theme="dark"] #filieres .filiere-header h3,
    [data-theme="dark"] #filieres .accordion-button,
    [data-theme="dark"] #filieres .list-group-item span.fw-semibold {
        color: #f8fafc !important;
    }

    [data-theme="dark"] #filieres .lp-section-subtitle,
    [data-theme="dark"] #filieres .filiere-header p,
    [data-theme="dark"] #filieres .list-group-item.text-muted {
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] #filieres .filiere-tab-card {
        background: rgba(21,29,46,.94) !important;
        border-color: rgba(148,163,184,.2) !important;
    }

    [data-theme="dark"] #filieres .filiere-tab-card:not(.active):hover {
        border-color: rgba(96,165,250,.42) !important;
        background: rgba(30,41,59,.98) !important;
    }

    [data-theme="dark"] #filieres .filiere-tab-card.active {
        background: linear-gradient(135deg, #1d4ed8 0%, #0f766e 100%) !important;
        border-color: rgba(191,219,254,.32) !important;
    }

    [data-theme="dark"] #filieres .filiere-tab-card.active .filiere-tab-info h5,
    [data-theme="dark"] #filieres .filiere-tab-card.active .filiere-tab-icon i {
        color: #ffffff !important;
    }

    [data-theme="dark"] #filieres .filiere-tab-icon {
        background: linear-gradient(135deg, #1e40af 0%, #0f766e 100%) !important;
        color: #dbeafe !important;
    }

    [data-theme="dark"] #filieres .filiere-tab-card .badge {
        background: rgba(59,130,246,.95) !important;
        color: #ffffff !important;
    }

    [data-theme="dark"] #filieres .accordion-item,
    [data-theme="dark"] #filieres .accordion-body,
    [data-theme="dark"] #filieres .card,
    [data-theme="dark"] #filieres .card-body,
    [data-theme="dark"] #filieres .list-group-item {
        background: #111827 !important;
        border-color: rgba(148,163,184,.18) !important;
        color: #f8fafc !important;
    }

    [data-theme="dark"] #filieres .accordion-button {
        background: #162033 !important;
        border-color: rgba(148,163,184,.18) !important;
        box-shadow: none !important;
    }

    [data-theme="dark"] #filieres .accordion-button::after {
        filter: invert(1) grayscale(1) brightness(1.8);
    }

    [data-theme="dark"] #filieres .badge.bg-secondary-subtle {
        background: rgba(148,163,184,.18) !important;
        color: #e2e8f0 !important;
    }

    [data-theme="dark"] .quick-access-card {
        color: #f8fafc;
    }

    [data-theme="dark"] .quick-access-card:hover {
        background: rgba(255,255,255,.04);
        color: #f8fafc;
    }

    [data-theme="dark"] .quick-access-card p,
    [data-theme="dark"] .portal-flow-step p {
        color: #cbd5e1;
    }

    [data-theme="dark"] .testimonial-card blockquote,
    [data-theme="dark"] .news-card p,
    [data-theme="dark"] .faq-answer {
        color: #cbd5e1;
    }

    .social-links a {
        width: 46px;
        height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #0d6efd !important;
        background: rgba(15,23,42,.08);
        border: 1px solid rgba(15,23,42,.08);
        border-radius: 12px;
        margin-right: .5rem;
        font-size: 1.1rem;
        transition: transform .2s ease, background .2s ease, border-color .2s ease, color .2s ease;
    }

    .social-links a:hover {
        transform: translateY(-2px);
        color: #fff !important;
        background: #0d6efd;
        border-color: #0d6efd;
    }

    [data-theme="dark"] .social-links a,
    .lp-footer .social-links a {
        color: #60a5fa !important;
        background: rgba(148,163,184,.14);
        border-color: rgba(148,163,184,.1);
    }

    [data-theme="dark"] .social-links a:hover,
    .lp-footer .social-links a:hover {
        color: #fff !important;
        background: #2563eb;
        border-color: #60a5fa;
    }

    @media (max-width: 1350px) {
        .lp-navbar .nav-inner {
            border-radius: 8px;
        }

        .lp-nav-links {
            border-radius: 8px;
            margin-top: .5rem;
            left: .75rem;
            right: .75rem;
        }
    }

    @media (max-width: 991px) {
        .landing-body .container {
            width: min(100% - 28px, 720px) !important;
        }

        .hero-section {
            padding-top: 80px;
            min-height: auto;
        }

        .hero-title {
            font-size: 2.25rem !important;
        }

        .quick-access-band {
            margin-top: 0;
            padding-top: 1rem;
        }

        .portal-flow {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

@if(session('contact_success'))
<div id="contactFlash" data-message="{{ __('landing.contact_success') }}" hidden></div>
@endif

{{-- NAVBAR --}}
<nav class="lp-navbar" id="lpNavbar">
    <div class="container">
        <div class="nav-inner">
            <a href="#accueil" class="lp-logo">
                <img src="{{ $logoSrc }}" alt="Université Privée de Fès">
                <span class="brand-name d-none d-md-block">UPF Portal</span>
            </a>

            <button class="lp-menu-toggle" id="lpMenuToggle" aria-label="Menu"><i class="bi bi-list"></i></button>

            <ul class="lp-nav-links">
                <li><a href="#accueil">{{ __('landing.nav_home') }}</a></li>
                <li><a href="#presentation">{{ __('landing.nav_about') }}</a></li>
                <li><a href="#filieres">Filières</a></li>
                <li><a href="#statistiques">{{ __('landing.nav_stats') }}</a></li>
                <li><a href="#temoignages">{{ __('landing.nav_testimonials') }}</a></li>
                <li><a href="#actualites">{{ __('landing.nav_news') }}</a></li>
                <li><a href="#carte">🗺️ Carte</a></li>
                <li><a href="#faq">{{ __('landing.nav_faq') }}</a></li>
                <li><a href="#contact">{{ __('landing.nav_contact') }}</a></li>
            </ul>

            <div class="lp-nav-actions">
                <div class="lang-switcher">
                    <i class="bi bi-globe2 lang-globe-icon"></i>
                    <a href="{{ route('locale.switch', 'fr') }}" class="{{ $locale === 'fr' ? 'active' : '' }}">FR</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="{{ $locale === 'en' ? 'active' : '' }}">EN</a>
                    <a href="{{ route('locale.switch', 'ar') }}" class="{{ $locale === 'ar' ? 'active' : '' }}">AR</a>
                </div>
                <button type="button" class="btn-glass" id="themeToggle"
                        data-dark-label="{{ __('landing.dark_mode') }}"
                        data-light-label="{{ __('landing.light_mode') }}"
                        title="{{ __('landing.dark_mode') }}">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
                <a href="{{ route('login') }}" class="btn-login-hero">
                    <i class="bi bi-person"></i> <span class="d-none d-sm-inline">{{ __('landing.nav_login') }}</span>
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- HERO + VIDEO --}}
<section class="hero-section" id="accueil">
    <div class="hero-video-wrap">
        @if($videoMp4)
        <video autoplay muted loop playsinline poster="{{ asset('images/upf-logo.svg') }}">
            <source src="{{ asset('videos/upf-campus.mp4') }}" type="video/mp4">
            @if(file_exists(public_path('videos/upf-campus.webm')))
            <source src="{{ asset('videos/upf-campus.webm') }}" type="video/webm">
            @endif
        </video>
        @else
        <div class="hero-fallback-bg"></div>
        @endif
        <div class="hero-video-overlay"></div>
    </div>

    <div class="particles">
        @for($i = 0; $i < 12; $i++)
        <span class="particle" style="left:{{ rand(5,95) }}%;top:{{ rand(10,90) }}%;animation-delay:{{ $i * 0.5 }}s"></span>
        @endfor
    </div>

    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="hero-badge">
                    <img src="{{ $logoSrc }}" alt="UPF" height="28" class="me-2" style="background:#fff;border-radius:6px;padding:2px 4px">
                    {{ __('landing.hero_badge') }}
                </div>
                <h1 class="hero-title">{{ __('landing.hero_title') }}</h1>
                <p class="hero-subtitle">{{ __('landing.hero_subtitle') }}</p>
                <div class="hero-cta">
                    <a href="{{ route('login') }}" class="btn-hero-primary">
                        <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('landing.hero_cta_login') }}
                    </a>
                    <a href="#presentation" class="btn-hero-outline">{{ __('landing.hero_cta_discover') }}</a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block">
                {{-- Album Photo Premium --}}
                <div class="hero-album-card reveal visible mb-4" style="animation-delay:0.4s">
                    <div class="hero-album-slides">
                        <div class="album-slide active" style="background-image: url('{{ asset('images/hero-1.png') }}')"></div>
                        <div class="album-slide" style="background-image: url('{{ asset('images/hero-3.png') }}')"></div>
                        <div class="album-slide" style="background-image: url('{{ asset('images/hero-4.jpg') }}')"></div>
                        <div class="album-slide" style="background-image: url('{{ asset('images/hero-5.jpg') }}')"></div>
                        <div class="album-slide" style="background-image: url('{{ asset('images/hero-8.png') }}')"></div>
                        <div class="album-slide" style="background-image: url('{{ asset('images/hero-9.jpg') }}')"></div>
                        <div class="album-slide" style="background-image: url('{{ asset('images/hero-10.jpg') }}')"></div>
                        <div class="album-slide" style="background-image: url('{{ asset('images/hero-12.jpg') }}')"></div>
                    </div>
                    <div class="hero-album-caption">
                        <span><i class="bi bi-images me-1"></i> Campus UPF</span>
                    </div>
                </div>

                {{-- Statistiques --}}
                <div class="glass-card reveal visible" style="animation-delay:0.5s">
                    <div class="row g-3 text-center text-white">
                        <div class="col-4">
                            <div class="display-6 fw-bold">3600</div>
                            <small class="opacity-75">Lauréats</small>
                        </div>
                        <div class="col-4">
                            <div class="display-6 fw-bold">30</div>
                            <small class="opacity-75">Filières</small>
                        </div>
                        <div class="col-4">
                            <div class="display-6 fw-bold">76</div>
                            <small class="opacity-75">Enseignants</small>
                        </div>
                        <div class="col-12 mt-2 pt-2 border-top border-white border-opacity-25">
                            <small><i class="bi bi-globe2 me-1"></i> 21 Nationalités · 7 Établissements · 50 Partenaires</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ACCÈS RAPIDE --}}
<section class="quick-access-band">
    <div class="container">
        <div class="quick-access-shell reveal visible">
            <div class="row g-2">
                <div class="col-md-4">
                    <a href="{{ route('login') }}" class="quick-access-card">
                        <span class="quick-access-icon"><i class="bi bi-mortarboard"></i></span>
                        <span>
                            <h6>Espace étudiant</h6>
                            <p>Notes, absences, emploi du temps, cours, IA académique et demandes administratives.</p>
                        </span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('login') }}" class="quick-access-card">
                        <span class="quick-access-icon"><i class="bi bi-person-workspace"></i></span>
                        <span>
                            <h6>Espace professeur</h6>
                            <p>Modules, supports, vidéos, quiz, présences, annonces et suivi pédagogique.</p>
                        </span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('login') }}" class="quick-access-card">
                        <span class="quick-access-icon"><i class="bi bi-shield-check"></i></span>
                        <span>
                            <h6>Administration</h6>
                            <p>Gestion académique, étudiants, professeurs, salles, demandes et statistiques.</p>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PRÉSENTATION --}}
<section class="lp-section section-light" id="presentation">
    <div class="container">
        <h2 class="lp-section-title reveal">{{ __('landing.about_title') }}</h2>
        <p class="lp-section-subtitle reveal">{{ __('landing.about_subtitle') }}</p>
        <p class="text-center text-muted mb-5 reveal" style="max-width:100%;margin:0 auto 3rem">{{ __('landing.about_text') }}</p>

        <div class="row g-4">
            @foreach([
                ['bi-bar-chart-line-fill', 'feature_notes', 'feature_notes_desc'],
                ['bi-calendar-week', 'feature_edt', 'feature_edt_desc'],
                ['bi-collection-play-fill', 'feature_classroom', 'feature_classroom_desc'],
                ['bi-file-earmark-pdf-fill', 'feature_admin', 'feature_admin_desc'],
                ['bi-robot', 'feature_ai', 'feature_ai_desc'],
                ['bi-calendar-date-fill', 'feature_calendar', 'feature_calendar_desc'],
            ] as $f)
            <div class="col-md-6 col-lg-4">
                <div class="glass-card glass-card-light reveal h-100">
                    <div class="feature-icon"><i class="bi {{ $f[0] }}"></i></div>
                    <h5 class="fw-bold">{{ __('landing.'.$f[1]) }}</h5>
                    <p class="text-muted small mb-0">{{ __('landing.'.$f[2]) }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="portal-flow reveal">
            <div class="portal-flow-step">
                <span>1</span>
                <h6>Se connecter</h6>
                <p>Chaque profil accède à un espace sécurisé selon son rôle.</p>
            </div>
            <div class="portal-flow-step">
                <span>2</span>
                <h6>Suivre</h6>
                <p>Notes, absences, modules, planning et progression en temps réel.</p>
            </div>
            <div class="portal-flow-step">
                <span>3</span>
                <h6>Apprendre</h6>
                <p>Supports, vidéos, quiz et IA académique pour réviser efficacement.</p>
            </div>
            <div class="portal-flow-step">
                <span>4</span>
                <h6>Réussir</h6>
                <p>Objectifs personnalisés, alertes et accompagnement continu.</p>
            </div>
        </div>
    </div>
</section>

{{-- FILIÈRES SECTION --}}
<section class="lp-section" id="filieres" style="background: linear-gradient(180deg, #f8fafc 0%, #edf2f7 100%);">
    <div class="container">
        <h2 class="lp-section-title reveal">Nos Filières & Programmes</h2>
        <p class="lp-section-subtitle reveal">Découvrez nos parcours d'excellence et explorez les modules par année et par semestre.</p>
        
        <div class="row g-4 mt-3">
            {{-- Left column: filiere selector tabs --}}
            <div class="col-lg-4">
                <div class="filiere-tabs-wrapper reveal">
                    @foreach($filieres as $index => $filiere)
                    <div class="filiere-tab-card @if($index === 0) active @endif" data-filiere-id="{{ $filiere->id }}" onclick="switchFiliere({{ $filiere->id }}, this)">
                        <div class="filiere-tab-icon">
                            @if($filiere->code === 'GI')
                                <i class="bi bi-laptop"></i>
                            @elseif($filiere->code === 'SE')
                                <i class="bi bi-cpu"></i>
                            @elseif($filiere->code === 'BUS')
                                <i class="bi bi-briefcase"></i>
                            @elseif($filiere->code === 'AD')
                                <i class="bi bi-heart-pulse"></i>
                            @elseif($filiere->code === 'GC')
                                <i class="bi bi-bricks"></i>
                            @else
                                <i class="bi bi-book"></i>
                            @endif
                        </div>
                        <div class="filiere-tab-info">
                            <h5 class="mb-1 fw-bold">{{ $filiere->name }}</h5>
                            <span class="badge bg-primary text-white">5 ans d'études</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            {{-- Right column: Active filiere details & accordion --}}
            <div class="col-lg-8">
                <div class="filiere-details-container reveal">
                    @foreach($filieres as $index => $filiere)
                    <div class="filiere-pane @if($index === 0) active @endif" id="filiere-pane-{{ $filiere->id }}">
                        <div class="filiere-header mb-4">
                            <h3 class="fw-bold text-primary">{{ $filiere->name }}</h3>
                            <p class="text-muted">{{ $filiere->description }}</p>
                        </div>
                        
                        <div class="accordion" id="accordion-filiere-{{ $filiere->id }}">
                            @for($y = 1; $y <= 5; $y++)
                            <div class="accordion-item border border-light-subtle rounded-3 mb-3 overflow-hidden shadow-sm">
                                <h2 class="accordion-header" id="heading-{{ $filiere->id }}-Y{{ $y }}">
                                    <button class="accordion-button @if($y !== 1) collapsed @endif fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $filiere->id }}-Y{{ $y }}" aria-expanded="@if($y === 1) true @else false @endif" aria-controls="collapse-{{ $filiere->id }}-Y{{ $y }}">
                                        <i class="bi bi-award text-primary me-2"></i> {{ $y }}<sup>e</sup> Année
                                    </button>
                                </h2>
                                <div id="collapse-{{ $filiere->id }}-Y{{ $y }}" class="accordion-collapse collapse @if($y === 1) show @endif" aria-labelledby="heading-{{ $filiere->id }}-Y{{ $y }}" data-bs-parent="#accordion-filiere-{{ $filiere->id }}">
                                    <div class="accordion-body bg-light-subtle">
                                        <div class="row g-3">
                                            @foreach(['S1' => 1, 'S2' => 2] as $semName => $semNum)
                                            <div class="col-md-6">
                                                <div class="card h-100 border-0 shadow-sm rounded-3">
                                                    <div class="card-header bg-primary bg-gradient text-white py-2 fw-semibold">
                                                        <i class="bi bi-bookmark-star-fill me-1"></i> Semestre {{ $semName }}
                                                    </div>
                                                    <div class="card-body">
                                                        <ul class="list-group list-group-flush">
                                                            @php
                                                                $semModules = $filiere->modules->where('year', $y)->where('semester', $semNum);
                                                            @endphp
                                                            @forelse($semModules as $module)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent border-light-subtle">
                                                                <span class="fw-semibold">{{ $module->name }}</span>
                                                                <span class="badge bg-secondary-subtle text-secondary small">{{ $module->code }}</span>
                                                            </li>
                                                            @empty
                                                            <li class="list-group-item text-muted small bg-transparent">Aucun module défini.</li>
                                                            @endforelse
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function switchFiliere(filiereId, element) {
    // Deactivate all tab cards
    document.querySelectorAll('.filiere-tab-card').forEach(function(card) {
        card.classList.remove('active');
    });
    
    // Activate clicked card
    element.classList.add('active');
    
    // Hide all details panes
    document.querySelectorAll('.filiere-pane').forEach(function(pane) {
        pane.classList.remove('active');
    });
    
    // Show active pane
    const activePane = document.getElementById('filiere-pane-' + filiereId);
    if (activePane) {
        activePane.classList.add('active');
    }
}
</script>
{{-- STATISTIQUES --}}
<section class="lp-section" id="statistiques" style="background:linear-gradient(180deg,var(--lp-bg) 0%,#e8eef5 100%)">
    <div class="container">
        <h2 class="lp-section-title reveal">{{ __('landing.stats_title') }}</h2>
        <div class="row g-4 mt-2">
            <div class="col-6 col-lg-4">
                <div class="glass-card glass-card-light reveal text-center">
                    <i class="bi bi-mortarboard-fill fs-2 mb-2 d-block" style="color:var(--lp-primary)"></i>
                    <div class="stat-num" data-count="3600">0</div>
                    <div class="stat-label">Lauréats</div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="glass-card glass-card-light reveal text-center">
                    <i class="bi bi-building-fill fs-2 mb-2 d-block" style="color:var(--lp-primary)"></i>
                    <div class="stat-num" data-count="7">0</div>
                    <div class="stat-label">Établissements Et Centres De Formation</div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="glass-card glass-card-light reveal text-center">
                    <i class="bi bi-diagram-3-fill fs-2 mb-2 d-block" style="color:var(--lp-primary)"></i>
                    <div class="stat-num" data-count="30">0</div>
                    <div class="stat-label">Filières Reconnues Par L'État</div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="glass-card glass-card-light reveal text-center">
                    <i class="bi bi-people-fill fs-2 mb-2 d-block" style="color:var(--lp-primary)"></i>
                    <div class="stat-num" data-count="76">0</div>
                    <div class="stat-label">Enseignants Chercheurs Dont 75% Docteurs</div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="glass-card glass-card-light reveal text-center">
                    <i class="bi bi-globe2 fs-2 mb-2 d-block" style="color:var(--lp-primary)"></i>
                    <div class="stat-num" data-count="21">0</div>
                    <div class="stat-label">Nationalités Représentées Sur Le Campus</div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="glass-card glass-card-light reveal text-center">
                    <i class="bi bi-laptop-fill fs-2 mb-2 d-block" style="color:var(--lp-primary)"></i>
                    <div class="stat-num" data-count="50">0</div>
                    <div class="stat-label">Écoles Et Universités Partenaires Dans Le Monde</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- TÉMOIGNAGES --}}
<section class="lp-section section-light" id="temoignages">
    <div class="container">
        <h2 class="lp-section-title reveal">{{ __('landing.testimonials_title') }}</h2>
        <div class="row g-4 mt-2">
            @foreach([1, 2, 3] as $t)
            <div class="col-lg-4">
                <div class="glass-card glass-card-light testimonial-card reveal">
                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    <blockquote>« {{ __('landing.testimonial_'.$t.'_text') }} »</blockquote>
                    <div class="testimonial-author">
                        <div class="avatar">{{ mb_substr(__('landing.testimonial_'.$t.'_author'), 0, 1) }}</div>
                        <div>
                            <strong class="d-block">{{ __('landing.testimonial_'.$t.'_author') }}</strong>
                            <small class="text-muted">{{ __('landing.testimonial_'.$t.'_role') }}</small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ACTUALITÉS --}}
<section class="lp-section" id="actualites">
    <div class="container">
        <h2 class="lp-section-title reveal">{{ __('landing.news_title') }}</h2>
        <div class="row g-4 mt-2">
            @foreach([1, 2, 3] as $n)
            <div class="col-md-4">
                <article class="glass-card glass-card-light news-card reveal h-100">
                    <div class="news-img"><i class="bi bi-newspaper"></i></div>
                    <div class="news-body">
                        <p class="news-date mb-2"><i class="bi bi-calendar3 me-1"></i>{{ __('landing.news_'.$n.'_date') }}</p>
                        <h5 class="fw-bold">{{ __('landing.news_'.$n.'_title') }}</h5>
                        <p class="text-muted small">{{ __('landing.news_'.$n.'_excerpt') }}</p>
                        <a href="#contact" class="small fw-semibold text-decoration-none" style="color:var(--lp-primary)">{{ __('landing.news_read_more') }} <i class="bi bi-arrow-right"></i></a>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="lp-section section-light" id="faq">
    <div class="container">
        <h2 class="lp-section-title reveal">{{ __('landing.faq_title') }}</h2>
        <div class="row justify-content-center mt-4">
            <div class="col-lg-8">
                @foreach([1, 2, 3, 4] as $f)
                <div class="faq-item reveal">
                    <button type="button">
                        {{ __('landing.faq_'.$f.'_q') }}
                        <i class="bi bi-chevron-down transition-all"></i>
                    </button>
                    <div class="faq-answer">{{ __('landing.faq_'.$f.'_a') }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- CONTACT --}}
<section class="lp-section" id="contact">
    <div class="container">
        <h2 class="lp-section-title reveal">{{ __('landing.contact_title') }}</h2>
        <div class="row g-4 mt-2">
            <div class="col-lg-5">
                <div class="contact-glass reveal h-100">
                    <p class="mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i>{{ __('landing.contact_address') }}</p>
                    <p class="mb-3"><i class="bi bi-envelope-fill text-primary me-2"></i><a href="mailto:contact@upf.ma">contact@upf.ma</a></p>
                    <p class="mb-4"><i class="bi bi-telephone-fill text-primary me-2"></i>{{ __('landing.contact_phone') }}</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/upf.ac.ma/" target="_blank" rel="noopener" title="Facebook UPF" aria-label="Facebook UPF"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/upf_university/" target="_blank" rel="noopener" title="Instagram UPF" aria-label="Instagram UPF"><i class="bi bi-instagram"></i></a>
                        <a href="https://ma.linkedin.com/company/universite-upf-officielle" target="_blank" rel="noopener" title="LinkedIn UPF" aria-label="LinkedIn UPF"><i class="bi bi-linkedin"></i></a>
                        <a href="https://www.youtube.com/@universitepriveedefes2023" target="_blank" rel="noopener" title="YouTube UPF" aria-label="YouTube UPF"><i class="bi bi-youtube"></i></a>
                        <a href="https://www.upf.ma" target="_blank" rel="noopener" title="Site UPF"><i class="bi bi-globe2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <form class="contact-glass reveal" id="contactForm" action="{{ route('landing.contact') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('landing.contact_form_name') }}</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('landing.contact_form_email') }}</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('landing.contact_form_message') }}</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-hero-primary w-100 py-3">
                                <i class="bi bi-send me-2"></i>{{ __('landing.contact_form_send') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- MAP SECTION --}}
<section class="lp-section section-light" id="carte">
    <div class="container">
        <h2 class="lp-section-title reveal">🗺️ Carte UPF - Itinéraire</h2>
        <p class="lp-section-subtitle reveal">Trouvez facilement votre chemin vers l'Université Privée de Fès</p>
        
        <div class="glass-card glass-card-light reveal">
            <div id="geoStatus" class="alert alert-info d-none mb-3">
                <i class="bi bi-geo-alt me-2"></i><span id="geoMessage"></span>
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Point de départ</label>
                    <input type="text" id="startLocation" placeholder="Votre position actuelle" 
                        class="form-control" readonly>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Destination</label>
                    <input type="text" id="endLocation" value="UPF - Université Privée de Fès" readonly
                        class="form-control" style="background: #f8fafc;">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button onclick="recalculateRoute()" 
                        class="btn btn-hero-primary w-100">
                        <i class="bi bi-arrow-clockwise me-2"></i>Recalculer
                    </button>
                </div>
            </div>
            
            <div id="map" style="height: 450px; border-radius: 8px; border: 1px solid rgba(43,76,140,.12);"></div>
            
            <div id="routeInfo" class="mt-4 p-3" style="display: none; background: rgba(43,76,140,.05); border-radius: 8px; border: 1px solid rgba(43,76,140,.12);">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Informations sur l'itinéraire</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <p id="distance" class="mb-1 fw-semibold"></p>
                        <p id="duration" class="mb-0 fw-semibold"></p>
                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-outline-primary btn-sm w-100" onclick="toggleSteps()">
                            <i class="bi bi-list-task me-2"></i>Afficher les étapes
                        </button>
                    </div>
                </div>
                <div id="routeSteps" class="mt-3" style="display: none;">
                    <h6 class="fw-bold mb-2">Étapes détaillées:</h6>
                    <ul id="stepsList" class="list-group list-group-flush"></ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="lp-footer">
    <div class="container pb-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <a href="#accueil" class="lp-logo d-inline-flex mb-3">
                    <img src="{{ $logoSrc }}" alt="UPF" height="40">
                    <span class="brand-name ms-2 text-white">UPF Portal</span>
                </a>
                <p class="small opacity-75">{{ __('landing.footer_desc') }}</p>
                <p class="small mb-0"><i class="bi bi-mortarboard me-1"></i> {{ __('landing.footer_year') }}</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="fw-bold mb-3">{{ __('landing.footer_links') }}</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#presentation">{{ __('landing.nav_about') }}</a></li>
                    <li class="mb-2"><a href="#faq">{{ __('landing.nav_faq') }}</a></li>
                    <li class="mb-2"><a href="{{ route('login') }}">{{ __('landing.nav_login') }}</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="fw-bold mb-3">&nbsp;</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#">{{ __('landing.footer_legal') }}</a></li>
                    <li class="mb-2"><a href="#">{{ __('landing.footer_privacy') }}</a></li>
                    <li class="mb-2"><a href="#contact">{{ __('landing.nav_contact') }}</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="fw-bold mb-3">{{ __('landing.nav_contact') }}</h6>
                <p class="small mb-1"><i class="bi bi-envelope me-2"></i>contact@upf.ma</p>
                <p class="small mb-3"><i class="bi bi-telephone me-2"></i>+212 5 35 00 00 00</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/upf.ac.ma/" target="_blank" rel="noopener" title="Facebook UPF" aria-label="Facebook UPF"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/upf_university/" target="_blank" rel="noopener" title="Instagram UPF" aria-label="Instagram UPF"><i class="bi bi-instagram"></i></a>
                    <a href="https://ma.linkedin.com/company/universite-upf-officielle" target="_blank" rel="noopener" title="LinkedIn UPF" aria-label="LinkedIn UPF"><i class="bi bi-linkedin"></i></a>
                    <a href="https://www.youtube.com/@universitepriveedefes2023" target="_blank" rel="noopener" title="YouTube UPF" aria-label="YouTube UPF"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>
        <hr class="border-white border-opacity-25 my-4">
        <div class="text-center small opacity-75">
            © {{ date('Y') }} Université Privée de Fès — UPF Portal. {{ __('landing.footer_rights') }}
            <br><span class="opacity-50">TW2 — Pr. Marwane KZADRI — PFM 2025/2026</span>
        </div>
    </div>
</footer>

{{-- Leaflet JS --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing map...');
    
    // UPF coordinates (Fès) - Exact position
    const UPF_COORDS = { lat: 34.006890, lon: -5.016874 };
    
    let map = null;
    let routeLayer = null;
    let startMarker = null;
    let upfMarker = null;
    let userCoords = null;
    
    // Show geolocation status message
    function showGeoStatus(message, type = 'info') {
        const geoStatus = document.getElementById('geoStatus');
        const geoMessage = document.getElementById('geoMessage');
        geoStatus.className = `alert alert-${type} mb-3`;
        geoStatus.classList.remove('d-none');
        geoMessage.textContent = message;
    }
    
    // Hide geolocation status
    function hideGeoStatus() {
        document.getElementById('geoStatus').classList.add('d-none');
    }
    
    // Initialize map
    function initMap(centerCoords, zoom = 14) {
        if (map) {
            map.remove();
        }
        
        map = L.map('map').setView([centerCoords.lat, centerCoords.lon], zoom);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        console.log('Map initialized at:', centerCoords);
        
        // Add UPF marker
        upfMarker = L.marker([UPF_COORDS.lat, UPF_COORDS.lon], {
            icon: L.divIcon({
                className: 'custom-div-icon',
                html: '<div style="background-color: #dc3545; width: 30px; height: 30px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>',
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            })
        }).addTo(map);
        upfMarker.bindPopup('<b>🎓 UPF - Université Privée de Fès</b><br>Votre destination');
        
        // Add click event for manual location selection
        map.on('click', async function(e) {
            const lat = e.latlng.lat;
            const lon = e.latlng.lon;
            userCoords = { lat, lon };
            
            // Reverse geocoding
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`);
                const data = await response.json();
                
                if (data.display_name) {
                    document.getElementById('startLocation').value = data.display_name;
                    await calculateRoute();
                }
            } catch (error) {
                console.error('Reverse geocoding error:', error);
            }
        });
    }
    
    // Get user's current location
    function getUserLocation() {
        showGeoStatus('📍 Récupération de votre position en cours...');
        
        if (!navigator.geolocation) {
            showGeoStatus('❌ La géolocalisation n\'est pas supportée par votre navigateur.', 'danger');
            // Fallback to Ain Chkef, Fès
            initMap({ lat: 34.0350, lon: -5.0050 });
            document.getElementById('startLocation').value = 'Ain Chkef, Fès, Maroc (position par défaut)';
            return;
        }
        
        navigator.geolocation.getCurrentPosition(
            async function(position) {
                userCoords = {
                    lat: position.coords.latitude,
                    lon: position.coords.longitude
                };
                
                console.log('User location obtained:', userCoords);
                
                // Reverse geocoding to get address
                try {
                    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${userCoords.lat}&lon=${userCoords.lon}`);
                    const data = await response.json();
                    
                    if (data.display_name) {
                        document.getElementById('startLocation').value = data.display_name;
                        showGeoStatus('✅ Position trouvée: ' + data.display_name.split(',')[0], 'success');
                    } else {
                        document.getElementById('startLocation').value = `${userCoords.lat.toFixed(4)}, ${userCoords.lon.toFixed(4)}`;
                        showGeoStatus('✅ Position GPS obtenue', 'success');
                    }
                } catch (error) {
                    console.error('Reverse geocoding error:', error);
                    document.getElementById('startLocation').value = `${userCoords.lat.toFixed(4)}, ${userCoords.lon.toFixed(4)}`;
                    showGeoStatus('✅ Position GPS obtenue', 'success');
                }
                
                // Initialize map centered on user's location
                initMap(userCoords);
                
                // Auto-calculate route to UPF
                setTimeout(() => {
                    calculateRoute();
                    hideGeoStatus();
                }, 1000);
            },
            function(error) {
                console.error('Geolocation error:', error);
                let errorMessage = '';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = '❌ Vous avez refusé la géolocalisation. Utilisation de la position par défaut.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = '❌ Position indisponible. Utilisation de la position par défaut.';
                        break;
                    case error.TIMEOUT:
                        errorMessage = '❌ Délai dépassé. Utilisation de la position par défaut.';
                        break;
                    default:
                        errorMessage = '❌ Erreur de géolocalisation. Utilisation de la position par défaut.';
                }
                showGeoStatus(errorMessage, 'warning');
                
                // Fallback to Ain Chkef, Fès
                initMap({ lat: 34.0350, lon: -5.0050 });
                document.getElementById('startLocation').value = 'Ain Chkef, Fès, Maroc (position par défaut)';
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    }
    
    // Calculate route using OSRM
    async function calculateRoute() {
        if (!userCoords) {
            showGeoStatus('❌ Aucune position de départ définie.', 'warning');
            return;
        }
        
        showGeoStatus('🔄 Calcul de l\'itinéraire en cours...');
        
        // Remove existing route and marker
        if (routeLayer) {
            map.removeLayer(routeLayer);
        }
        if (startMarker) {
            map.removeLayer(startMarker);
        }
        
        // Add start marker
        startMarker = L.marker([userCoords.lat, userCoords.lon], {
            icon: L.divIcon({
                className: 'custom-div-icon',
                html: '<div style="background-color: #0d6efd; width: 30px; height: 30px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>',
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            })
        }).addTo(map);
        startMarker.bindPopup('<b>🚗 Votre position</b><br>Point de départ');
        
        // Fit map to show both points
        const bounds = L.latLngBounds([
            [userCoords.lat, userCoords.lon],
            [UPF_COORDS.lat, UPF_COORDS.lon]
        ]);
        map.fitBounds(bounds, { padding: [50, 50] });
        
        // Get route from OSRM with step-by-step instructions
        try {
            const response = await fetch(`https://router.project-osrm.org/route/v1/driving/${userCoords.lon},${userCoords.lat};${UPF_COORDS.lon},${UPF_COORDS.lat}?overview=full&geometries=geojson&steps=true`);
            const data = await response.json();
            
            if (data.code === 'Ok' && data.routes.length > 0) {
                const route = data.routes[0];
                const coordinates = route.geometry.coordinates.map(coord => [coord[1], coord[0]]);
                
                // Draw route
                routeLayer = L.polyline(coordinates, {
                    color: '#0d6efd',
                    weight: 5,
                    opacity: 0.7
                }).addTo(map);
                
                // Show route info
                const distance = (route.distance / 1000).toFixed(2);
                const duration = Math.round(route.duration / 60);
                
                document.getElementById('routeInfo').style.display = 'block';
                document.getElementById('distance').textContent = '📏 Distance: ' + distance + ' km';
                document.getElementById('duration').textContent = '⏱️ Durée estimée: ' + duration + ' minutes';
                
                // Display step-by-step directions
                displayRouteSteps(route.legs[0].steps);
                
                hideGeoStatus();
            } else {
                showGeoStatus('❌ Impossible de calculer l\'itinéraire. Veuillez réessayer.', 'danger');
            }
        } catch (error) {
            console.error('Routing error:', error);
            showGeoStatus('❌ Erreur lors du calcul de l\'itinéraire. Veuillez réessayer.', 'danger');
        }
    }
    
    // Display step-by-step directions
    function displayRouteSteps(steps) {
        const stepsList = document.getElementById('stepsList');
        stepsList.innerHTML = '';
        
        steps.forEach((step, index) => {
            const instruction = step.maneuver.type.replace(/_/g, ' ');
            const distance = (step.distance / 1000).toFixed(2);
            
            const li = document.createElement('li');
            li.className = 'list-group-item';
            li.innerHTML = `
                <div class="d-flex align-items-start">
                    <span class="badge bg-primary me-2">${index + 1}</span>
                    <div>
                        <strong>${instruction}</strong>
                        <small class="text-muted d-block">${distance} km</small>
                    </div>
                </div>
            `;
            stepsList.appendChild(li);
        });
    }
    
    // Toggle step-by-step directions visibility
    function toggleSteps() {
        const routeSteps = document.getElementById('routeSteps');
        const button = event.target;
        
        if (routeSteps.style.display === 'none') {
            routeSteps.style.display = 'block';
            button.innerHTML = '<i class="bi bi-eye-slash me-2"></i>Masquer les étapes';
        } else {
            routeSteps.style.display = 'none';
            button.innerHTML = '<i class="bi bi-list-task me-2"></i>Afficher les étapes';
        }
    }
    
    // Recalculate route (for manual trigger)
    function recalculateRoute() {
        if (userCoords) {
            calculateRoute();
        } else {
            getUserLocation();
        }
    }
    
    // Make functions available globally
    window.calculateRoute = calculateRoute;
    window.recalculateRoute = recalculateRoute;
    window.toggleSteps = toggleSteps;
    
    // Initialize on page load
    try {
        getUserLocation();
    } catch (error) {
        console.error('Error initializing map:', error);
        showGeoStatus('❌ Erreur lors du chargement de la carte. Veuillez rafraîchir la page.', 'danger');
    }
});
</script>

@endsection
