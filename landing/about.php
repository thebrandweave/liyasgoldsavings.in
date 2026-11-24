<?php 
require_once(__DIR__ . '/../config/config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Liyas International | Multi-Sector Ecosystem & Impact Ventures</title>
    <link rel="icon" type="image/webp" href="./assets/logo.webp">
    <link rel="shortcut icon" type="image/webp" href="./assets/logo.webp">
    <link rel="apple-touch-icon" href="./assets/logo.webp">
    <meta name="description" content="Discover Liyas International: our diversified venture ecosystem spanning precious commodities, tech education, digital branding, sustainable home living, and packaged mineral water.">
    <meta name="keywords" content="Liyas International, Liyas Gold & Diamonds, GD Edu Tech, The Brand Weave, Liyas Furniture and Electronics, Liyas Mineral Water, Sameer Akbar, venture ecosystem">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <!-- GSAP & Lenis Smooth Scroll -->
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script>
        // Smooth Anchor Transition: Prevent instant browser snap on incoming hash
        if (window.location.hash) {
            if ('scrollRestoration' in history) {
                history.scrollRestoration = 'manual';
            }
            window.scrollTo(0, 0);
        }
    </script>

    <style>
        /* ==========================================================================
           Apricode Agency Design System - About Us Template (Light Ivory & Periwinkle)
           Dominant Color Palette: #B9E4E8 (Periwinkle Lavender) & #EEEEEE (Warm Cream)
           ========================================================================== */
        :root {
            --apri-cream-bg: #F8FAFA;
            --apri-cream: #EEEEEE;
            --apri-cream-dark: #E0E4E5;
            --apri-periwinkle: #B9E4E8;
            --apri-periwinkle-light: #E0F5F7;
            --apri-periwinkle-subtle: rgba(185, 228, 232, 0.28);
            --apri-ink: #141726;
            --apri-ink-deep: #0B0D17;
            --apri-text-muted: #525A77;
            --apri-text-subtle: #7982A3;
            --apri-card-bg: #FFFFFF;
            --apri-border: #B9E4E8;
            --apri-border-subtle: rgba(185, 228, 232, 0.55);
            --apri-border-hover: #7DC4CA;
            --apri-glow: 0 10px 30px rgba(185, 228, 232, 0.35);
            --apri-gradient-btn: linear-gradient(135deg, #B9E4E8 0%, #EEEEEE 100%);
            --apri-gradient-text: linear-gradient(135deg, #141726 0%, #3B4673 100%);
            --apri-radius-card: 28px;
            --apri-radius-pill: 9999px;
            --apri-transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: auto !important;
            overflow-x: hidden;
            overflow-y: auto !important;
        }

        html.lenis, html.lenis body {
            height: auto;
        }

        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }

        .lenis.lenis-smooth [data-lenis-prevent] {
            overscroll-behavior: contain;
        }

        .lenis.lenis-stopped {
            overflow: visible !important;
        }

        .lenis.lenis-smooth iframe {
            pointer-events: none;
        }

        body {
            font-family: "Montserrat", sans-serif;
            background-color: var(--apri-cream-bg);
            color: var(--apri-ink);
            line-height: 1.6;
            overflow-x: hidden;
            overflow-y: visible !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            font-weight: 400;
            font-style: normal;
        }

        /* Ambient Cursor Follower */
        .apri-cursor-glow {
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(185, 228, 232, 0.25) 0%, rgba(255, 242, 224, 0.25) 45%, transparent 70%);
            pointer-events: none !important;
            transform: translate3d(-50%, -50%, 0);
            z-index: 0;
            opacity: 0;
            will-change: transform;
        }

        /* Card visibility safety guarantee: NEVER blank */
        .feature-card, .md-card, .support-card, .step-tile, .faq-item, .stat-card, .cta-banner-box {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateZ(0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        .apri-gradient-text {
            background: linear-gradient(135deg, #141726 0%, #3B4673 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline;
            font-weight: 600;
        }

        .apri-gradient-text1 {
            background: linear-gradient(135deg, #141726 0%, #3B4673 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline;
            font-weight: 400;
        }

        .hero-headline-accent {
            background: linear-gradient(135deg, #141726 0%, #46517D 60%, #7DC4CA 100%);
            font-weight: 600;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline;
        }

        .hero1 {
            font-size: clamp(3.0rem, 6.2vw, 5.8rem);
            font-weight: 700;
            line-height: 1.04;
            letter-spacing: -0.035em;
            color: var(--apri-ink);
            margin-bottom: 24px;
        }

        .hero2 {
            font-size: clamp(3.4rem, 6.2vw, 4.5rem);
            font-weight: 400;
            line-height: 1.04;
            letter-spacing: -0.035em;
            color: var(--apri-ink);
            margin-bottom: 24px;
        }

        .section-title {
            font-size: clamp(2.2rem, 4.5vw, 3.4rem);
            font-weight: 400;
            line-height: 1.12;
            letter-spacing: -0.02em;
            color: var(--apri-ink);
        }

        .hero-headline {
            font-size: clamp(3.0rem, 6.2vw, 5.8rem);
            font-weight: 600;
            line-height: 1.04;
            letter-spacing: -0.035em;
            color: var(--apri-ink);
            margin-bottom: 24px;
        }

        .apri-pill-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 18px;
            border-radius: var(--apri-radius-pill);
            background: var(--apri-cream);
            border: 1.5px solid var(--apri-border);
            color: var(--apri-ink);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-family: 'JetBrains Mono', monospace;
            box-shadow: 0 4px 15px rgba(185, 228, 232, 0.25);
            margin-bottom: 20px;
        }

        .apri-pill-tag .pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #7DC4CA;
            box-shadow: 0 0 10px rgba(143, 157, 214, 0.7);
        }

        /* Apricode Signature Explore Cue */
        .apri-explore-cue {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            margin-bottom: 28px;
            padding: 8px 0;
            text-decoration: none;
            transition: var(--apri-transition);
        }

        .explore-text {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--apri-ink);
            letter-spacing: 0.3px;
            position: relative;
        }

        .explore-text::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 100%;
            height: 1.5px;
            background: var(--apri-border);
            transition: width 0.3s ease;
        }

        .explore-line-pin {
            display: flex;
            align-items: center;
            position: relative;
            width: 55px;
            height: 16px;
        }

        .explore-line {
            width: 44px;
            height: 1.5px;
            background: var(--apri-ink);
            transition: width 0.35s ease;
        }

        .explore-pin {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #236B73;
            box-shadow: 0 0 10px rgba(79, 92, 168, 0.7);
            margin-left: -1px;
            transition: transform 0.35s ease;
        }

        .apri-explore-cue:hover .explore-line {
            width: 58px;
        }

        .apri-explore-cue:hover .explore-pin {
            transform: scale(1.3);
        }

        .btn-apri-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--apri-gradient-btn);
            color: var(--apri-ink) !important;
            font-size: 0.92rem;
            font-weight: 700;
            padding: 13px 30px;
            border-radius: var(--apri-radius-pill);
            text-decoration: none;
            border: 1.5px solid var(--apri-border);
            transition: var(--apri-transition);
            box-shadow: 0 4px 20px rgba(185, 228, 232, 0.4);
            cursor: pointer;
        }

        .btn-apri-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--apri-glow);
            border-color: #7DC4CA;
            background: linear-gradient(135deg, #EEEEEE 0%, #B9E4E8 100%);
        }

        .btn-apri-glass {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #FFFFFF;
            color: var(--apri-ink) !important;
            font-size: 0.92rem;
            font-weight: 700;
            padding: 12px 28px;
            border-radius: var(--apri-radius-pill);
            text-decoration: none;
            border: 1.5px solid var(--apri-border);
            backdrop-filter: blur(12px);
            transition: var(--apri-transition);
            box-shadow: 0 4px 15px rgba(185, 228, 232, 0.25);
            cursor: pointer;
        }

        .btn-apri-glass:hover {
            background: var(--apri-cream);
            border-color: #7DC4CA;
            color: var(--apri-ink) !important;
            transform: translateY(-2px);
        }

        /* ==========================================================================
           HERO SECTION (Scenic Mountain Vista Backdrop)
           ========================================================================== */
        .about-hero {
            position: relative;
            min-height: 86vh;
            padding: 160px 0 100px;
            display: flex;
            align-items: center;
            background-color: #DDEEF3;
            background-image: url('./landing_assets/images/about_hero_bg.png'), url('./landing_assets/images/about_hero_bg.png');
            background-repeat: no-repeat;
            background-position: right center;
            background-size: cover;
            overflow: hidden;
        }

        .about-hero-container {
            max-width: 1560px;
            width: 100%;
            margin: 0 auto;
            padding: 0 48px;
            position: relative;
            z-index: 2;
        }

        .hero-content-col {
            max-width: 580px;
        }

        .hero-headline {
            margin-bottom: 24px;
        }

        .hero-topline {
            font-size: clamp(2.8rem, 5.5vw, 4.5rem);
            font-weight: 400;
            line-height: 1.08;
            letter-spacing: -0.03em;
            color: var(--apri-ink);
            display: inline-block;
        }

        .hero-accent {
            font-size: clamp(3.2rem, 6.2vw, 5.8rem);
            font-weight: 800;
            line-height: 1.04;
            letter-spacing: -0.035em;
            background: linear-gradient(135deg, #141726 0%, #1A314B 35%, #2A7382 70%, #4FA3B3 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .hero-lead {
            font-size: 1.15rem;
            color: #525A77;
            line-height: 1.75;
            max-width: 540px;
            margin-bottom: 34px;
            font-weight: 400;
        }

        .hero-btn-row {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        /* ==========================================================================
           FLOATING IMPACT STATS BAR (#EEEEEE & #B9E4E8)
           ========================================================================== */
        .stats-section-wrap {
            max-width: 1560px;
            margin: -30px auto 70px;
            padding: 0 48px;
            position: relative;
            z-index: 10;
        }

        .stats-glass-card {
            background: #FFFFFF;
            border: 2px solid var(--apri-border);
            border-radius: var(--apri-radius-card);
            padding: 30px 28px;
            box-shadow: 0 20px 50px -5px rgba(185, 228, 232, 0.35);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .stat-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .stat-col:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 20%;
            height: 60%;
            width: 1.5px;
            background: var(--apri-border-subtle);
        }

        .stat-value {
            font-size: 3.0rem;
            font-weight: 400;
            color: var(--apri-ink);
            margin-bottom: 4px;
        }

        .stat-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #236B73;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* ==========================================================================
           WHY CHOOSE US / FEATURES SECTION
           ========================================================================== */
        .features-section {
            padding: 70px 0 80px;
            max-width: 1560px;
            margin: 0 auto;
            padding-inline: 48px;
        }

        .features-header {
            text-align: start;
            /* max-width: 800px; */
            margin: 0 auto 45px;
        }

        .features-header h2 {
            font-size: clamp(2.2rem, 4.5vw, 3.4rem);
            font-weight: 400;
            color: var(--apri-ink);
            line-height: 1.12;
            margin-bottom: 16px;
            letter-spacing: -0.02em;
        }

        .section-desc {
            font-size: 1.05rem;
            color: var(--apri-text-muted);
            line-height: 1.6;
            margin-top: 14px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 28px;
        }

        .feature-card {
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            border-radius: 24px;
            padding: 32px 28px;
            transition: var(--apri-transition);
            box-shadow: 0 8px 24px rgba(185, 228, 232, 0.22);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            border-color: var(--apri-border-hover);
            box-shadow: 0 16px 36px rgba(185, 228, 232, 0.4);
        }

        .feature-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .feature-icon-box {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            background: var(--apri-cream);
            border: 1.5px solid var(--apri-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #236B73;
            box-shadow: 0 4px 12px rgba(185, 228, 232, 0.3);
            transition: var(--apri-transition);
            margin: 0;
        }

        .feature-card:hover .feature-icon-box {
            background: var(--apri-periwinkle);
            transform: scale(1.06);
        }

        .feature-venture-badge {
            font-size: 0.72rem;
            font-weight: 700;
            color: #236B73;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-family: 'JetBrains Mono', monospace;
            background: var(--apri-cream);
            padding: 5px 12px;
            border-radius: var(--apri-radius-pill);
            border: 1px solid var(--apri-border);
            margin: 0;
        }

        .feature-card h3 {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--apri-ink);
            margin-bottom: 8px;
            letter-spacing: -0.01em;
        }

        .feature-card p.feature-desc {
            color: var(--apri-text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 14px;
        }

        .feature-solve-tag {
            background: #F8FAFA;
            border-left: 3px solid #236B73;
            padding: 10px 14px;
            border-radius: 0 12px 12px 0;
            font-size: 0.88rem;
            color: var(--apri-ink);
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .feature-solve-tag strong {
            color: #236B73;
            font-weight: 700;
        }

        .feature-link-btn {
            margin-top: auto;
            padding-top: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.88rem;
            font-weight: 700;
            color: #236B73;
            text-decoration: none;
            transition: var(--apri-transition);
            border-top: 1px solid var(--apri-border-subtle);
        }

        .feature-link-btn:hover {
            color: var(--apri-ink);
            padding-left: 3px;
        }

        /* ==========================================================================
           FOUNDATION PILLARS SECTION (Simple 3-Column Values)
           ========================================================================== */
        .pillars-section {
            padding: 70px 0 80px;
            background: #FFFFFF;
            border-top: 1.5px solid var(--apri-border-subtle);
            border-bottom: 1.5px solid var(--apri-border-subtle);
        }

        .pillars-container {
            max-width: 1560px;
            margin: 0 auto;
            padding: 0 48px;
        }

        .pillars-header {
            text-align: start;
            /* max-width: 700px; */
            margin: 0 auto 40px;
        }

        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .pillar-card {
            background: var(--apri-cream-bg);
            border: 1.5px solid var(--apri-border);
            border-radius: 20px;
            padding: 34px 28px;
            transition: var(--apri-transition);
        }

        .pillar-card:hover {
            transform: translateY(-4px);
            border-color: var(--apri-border-hover);
            box-shadow: 0 12px 30px rgba(185, 228, 232, 0.35);
        }

        .pillar-num {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.82rem;
            font-weight: 800;
            color: #236B73;
            letter-spacing: 1.5px;
            margin-bottom: 14px;
            display: inline-block;
        }

        .pillar-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--apri-ink);
            margin-bottom: 10px;
        }

        .pillar-card p {
            color: var(--apri-text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 0;
        }

        /* ==========================================================================
           MEET OUR MD SECTION
           ========================================================================== */
        .md-section {
            padding: 70px 0 80px;
            max-width: 1560px;
            margin: 0 auto;
            padding-inline: 48px;
        }

        .md-card {
            background: linear-gradient(135deg, #FFFFFF 0%, var(--apri-cream) 100%);
            border: 2px solid var(--apri-border);
            border-radius: 32px;
            padding: 44px;
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 44px;
            align-items: center;
            box-shadow: 0 20px 50px rgba(185, 228, 232, 0.3);
            position: relative;
            overflow: hidden;
        }

        .md-photo-wrap {
            position: relative;
            border-radius: 26px;
            overflow: hidden;
            border: 2px solid var(--apri-border);
            background: #FFFFFF;
            box-shadow: 0 12px 35px rgba(185, 228, 232, 0.35);
        }

        .md-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: var(--apri-transition);
        }

        .md-card:hover .md-photo-wrap img {
            transform: scale(1.04);
        }

        .md-quote-icon {
            font-size: 3.4rem;
            color: #236B73;
            line-height: 1;
            margin-bottom: 16px;
        }

        .md-statement {
            font-size: clamp(1.35rem, 2.3vw, 1.75rem);
            font-weight: 500;
            line-height: 1.5;
            color: var(--apri-ink);
            margin-bottom: 28px;
        }

        .md-statement span {
            color: #2F3964;
            font-weight: 800;
        }

        .md-meta {
            border-top: 1.5px solid var(--apri-border);
            padding-top: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .md-name-title h4 {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--apri-ink);
            margin: 0;
        }

        .md-name-title span {
            font-size: 0.9rem;
            color: #236B73;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .md-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            border-radius: var(--apri-radius-pill);
            padding: 8px 18px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--apri-ink);
            box-shadow: 0 4px 12px rgba(185, 228, 232, 0.25);
        }

        /* ==========================================================================
           8. GRAND CTA BANNER (Color Combo: #EEEEEE & #B9E4E8)
           ========================================================================== */
        .cta-section {
            max-width: 1440px;
            margin: 0 auto 50px;
            padding: 0 32px;
        }

        .cta-grand-card {
            position: relative;
            border-radius: 32px;
            overflow: hidden;
            background: linear-gradient(135deg, #FFFFFF 0%, #EEEEEE 100%);
            border: 2px solid var(--apri-border);
            padding: 38px 45px;
            box-shadow: 0 18px 50px rgba(185, 228, 232, 0.35);
            transform: translateZ(0);
        }

        /* ==========================================================================
           ORBITAL VENTURE ECOSYSTEM ANIMATION (Color Combo: #EEEEEE & #B9E4E8)
           ========================================================================== */
        :root {
            --orbit-radius: 175px;
            --orbit-speed: 46s;
        }

        .cta-layout {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 28px;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .cta-content h2 {
            font-size: clamp(2.1rem, 3.8vw, 3.2rem);
            font-weight: 400;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: var(--apri-ink);
            margin-bottom: 14px;
        }

        .cta-desc-wrap {
            display: flex;
            align-items: stretch;
            gap: 14px;
            margin-bottom: 24px;
            max-width: 480px;
        }

        .cta-accent-bar {
            width: 4px;
            background: linear-gradient(180deg, #236B73 0%, #B9E4E8 100%);
            border-radius: 4px;
            flex-shrink: 0;
        }

        .cta-desc-wrap p {
            color: var(--apri-ink-muted);
            font-size: 1rem;
            line-height: 1.6;
            margin: 0;
        }

        /* Orbit Ecosystem Stage - Generous, Crisp & Balanced */
        .orbit-ecosystem-stage {
            position: relative;
            width: 100%;
            max-width: 470px;
            height: 440px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            user-select: none;
        }

        /* Center Hub (Static Circle) */
        .orbit-center-hub {
            position: absolute;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #4eaeb6 0%, #236B73 65%, #184e54 100%);
            box-shadow: 0 0 0 9px rgba(185, 228, 232, 0.45),
                        0 0 0 20px rgba(185, 228, 232, 0.18),
                        0 18px 40px rgba(35, 107, 115, 0.35);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            z-index: 10;
            pointer-events: none;
            padding: 8px;
        }

        .orbit-center-hub .hub-icon {
            color: #FFFFFF;
            font-size: 1.55rem;
            margin-bottom: 4px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.15));
        }

        .orbit-center-hub .hub-label-sub {
            font-size: 0.64rem;
            font-weight: 700;
            letter-spacing: 0.22em;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.2;
            text-transform: uppercase;
        }

        .orbit-center-hub .hub-label-main {
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            color: #FFFFFF;
            line-height: 1.15;
            text-transform: uppercase;
        }

        .orbit-center-hub .hub-divider {
            width: 24px;
            height: 2px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 2px;
            margin-top: 5px;
        }

        /* Static Dashed Orbit Track & Subtle Node Markers */
        .orbit-track-ring {
            position: absolute;
            width: calc(var(--orbit-radius) * 2);
            height: calc(var(--orbit-radius) * 2);
            border-radius: 50%;
            border: 1.5px dashed rgba(35, 107, 115, 0.38);
            pointer-events: none;
            z-index: 1;
        }

        .orbit-track-ring::after {
            content: '';
            position: absolute;
            inset: -22px;
            border-radius: 50%;
            border: 1px solid rgba(185, 228, 232, 0.4);
        }

        .orbit-track-node {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #236B73;
            border: 1.5px solid #FFFFFF;
            box-shadow: 0 0 5px rgba(35, 107, 115, 0.5);
            top: 50%;
            left: 50%;
        }

        .orbit-track-node.n-1 { transform: translate(-50%, -50%) rotate(-90deg) translateX(var(--orbit-radius)); }
        .orbit-track-node.n-2 { transform: translate(-50%, -50%) rotate(-30deg) translateX(var(--orbit-radius)); }
        .orbit-track-node.n-3 { transform: translate(-50%, -50%) rotate(30deg) translateX(var(--orbit-radius)); }
        .orbit-track-node.n-4 { transform: translate(-50%, -50%) rotate(90deg) translateX(var(--orbit-radius)); }
        .orbit-track-node.n-5 { transform: translate(-50%, -50%) rotate(150deg) translateX(var(--orbit-radius)); }
        .orbit-track-node.n-6 { transform: translate(-50%, -50%) rotate(210deg) translateX(var(--orbit-radius)); }

        /* Rotating Satellites Layer */
        .orbit-rotator {
            position: absolute;
            inset: 0;
            animation: orbitSpin var(--orbit-speed) linear infinite;
            transform-origin: center center;
            z-index: 5;
            will-change: transform;
        }

        .orbit-slot {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            transform: rotate(var(--sat-angle));
        }

        .orbit-counter-align {
            position: absolute;
            top: 0;
            left: 0;
            transform: translateX(var(--orbit-radius)) rotate(calc(-1 * var(--sat-angle)));
        }

        .orbit-counter-spin {
            position: absolute;
            top: 0;
            left: 0;
            animation: orbitCounter var(--orbit-speed) linear infinite;
            transform-origin: center center;
            will-change: transform;
        }

        @keyframes orbitSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes orbitCounter {
            from { transform: translate(-50%, -50%) rotate(0deg); }
            to { transform: translate(-50%, -50%) rotate(-360deg); }
        }

        /* Hover Pause for Reading & Clicking */
        .orbit-ecosystem-stage:hover .orbit-rotator,
        .orbit-ecosystem-stage:hover .orbit-counter-spin {
            animation-play-state: paused;
        }

        /* Clean Circular Venture Satellites (Planetary Badges) */
        .orbit-circle-card {
            width: 86px;
            height: 86px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 2px solid rgba(185, 228, 232, 0.85);
            box-shadow: 0 5px 16px rgba(35, 107, 115, 0.13), 0 1px 3px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            text-decoration: none;
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.28s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.25s ease;
            cursor: pointer;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        .orbit-circle-card:hover {
            transform: scale(1.15);
            border-color: #236B73;
            box-shadow: 0 12px 28px rgba(35, 107, 115, 0.28);
            z-index: 25;
        }

        .orbit-circle-logo {
            max-width: 66%;
            max-height: 66%;
            object-fit: contain;
            transition: transform 0.25s ease;
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.06));
        }

        .orbit-circle-card:hover .orbit-circle-logo {
            transform: scale(1.08);
        }

        .orbit-card-tooltip {
            position: absolute;
            bottom: -32px;
            left: 50%;
            transform: translateX(-50%) translateY(4px);
            background: #141726;
            color: #FFFFFF;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(185, 228, 232, 0.3);
            z-index: 30;
        }

        .orbit-circle-card:hover .orbit-card-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        /* ==========================================================================
           FAQ SECTION (Simple, Clean, Minimalist Accordion)
           ========================================================================== */
        .faq-section {
            padding: 70px 0 90px;
            border-top: 1.5px solid var(--apri-border-subtle);
            background: var(--apri-cream-bg);
        }

        .faq-container {
            max-width: 820px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .faq-header {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 35px;
        }

        .faq-header h2 {
            font-size: clamp(2.2rem, 4.5vw, 3.4rem);
            font-weight: 400;
            color: var(--apri-ink);
            line-height: 1.12;
            margin-bottom: 10px;
            letter-spacing: -0.02em;
        }

        .faq-list-simple {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .faq-item {
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            border-radius: 16px;
            overflow: hidden;
            transition: var(--apri-transition);
            box-shadow: 0 4px 14px rgba(185, 228, 232, 0.18);
        }

        .faq-item:hover {
            border-color: var(--apri-border-hover);
        }

        .faq-question {
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            user-select: none;
            gap: 16px;
            background: #FFFFFF;
            transition: background 0.25s ease;
        }

        .faq-question span {
            font-size: 1rem;
            font-weight: 700;
            color: var(--apri-ink);
            line-height: 1.4;
        }

        .faq-question i {
            color: #236B73;
            font-size: 0.9rem;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s cubic-bezier(0.16, 1, 0.3, 1), padding 0.3s ease;
            color: var(--apri-text-muted);
            font-size: 0.94rem;
            line-height: 1.65;
            padding: 0 22px;
            background: #FFFFFF;
        }

        .faq-item.active .faq-answer {
            max-height: 200px;
            padding: 0 22px 18px;
        }

        /* ==========================================================================
           RESPONSIVE BREAKPOINTS
           ========================================================================== */
        @media (max-width: 1200px) {
            .about-hero {
                background-position: 70% center;
            }

            .md-card {
                grid-template-columns: 1fr;
                gap: 50px;
                padding-inline: 32px;
            }

            .pillars-grid {
                grid-template-columns: 1fr;
            }

            .stats-glass-card {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 991px) {
            .about-hero {
                min-height: auto;
                padding: 130px 0 80px;
                background-position: 80% center;
            }

            .hero-content-col {
                max-width: 100%;
                background: rgba(255, 255, 255, 0.65);
                backdrop-filter: blur(14px);
                -webkit-backdrop-filter: blur(14px);
                padding: 36px 30px;
                border-radius: 28px;
                border: 1px solid rgba(255, 255, 255, 0.85);
                box-shadow: 0 15px 35px rgba(185, 228, 232, 0.25);
            }

            .cta-layout {
                grid-template-columns: 1fr;
                gap: 28px;
                text-align: center;
            }

            .cta-desc-wrap {
                margin-inline: auto;
                text-align: left;
            }

            .cta-content p {
                margin-inline: auto;
            }

            .cta-layout .btn-row {
                justify-content: center;
            }

            :root {
                --orbit-radius: 155px;
            }

            .orbit-ecosystem-stage {
                max-width: 420px;
                height: 400px;
                margin: 10px auto 0;
            }

            .orbit-center-hub {
                width: 125px;
                height: 125px;
            }

            .orbit-circle-card {
                width: 76px;
                height: 76px;
            }
        }

        @media (max-width: 768px) {
            :root {
                --orbit-radius: 132px;
                --orbit-speed: 40s;
            }

            .cta-section {
                margin: 0 auto 35px;
                padding: 0 16px;
            }

            .cta-grand-card {
                padding: 28px 18px;
            }

            .about-hero {
                padding: 120px 0 60px;
            }

            .hero-topline {
                font-size: 2.4rem;
            }

            .hero-accent {
                font-size: 2.8rem;
            }

            .about-hero-container, .pillars-container, .md-card, .faq-container {
                padding-inline: 20px;
            }

            .stats-glass-card {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .stat-col:not(:last-child)::after {
                display: none;
            }

            .stats-section-wrap {
                padding: 0 20px;
                margin: -15px auto 50px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .md-card {
                padding: 32px 24px;
            }

            .orbit-ecosystem-stage {
                max-width: 350px;
                height: 340px;
            }

            .orbit-center-hub {
                width: 110px;
                height: 110px;
            }

            .orbit-center-hub .hub-icon {
                font-size: 1.25rem;
            }

            .orbit-center-hub .hub-label-sub {
                font-size: 0.52rem;
            }

            .orbit-center-hub .hub-label-main {
                font-size: 0.68rem;
            }

            .orbit-circle-card {
                width: 66px;
                height: 66px;
            }

            .orbit-circle-logo {
                max-width: 65%;
                max-height: 65%;
            }
        }

        @media (max-width: 576px) {
            .about-hero {
                padding: 110px 0 50px;
                background-position: 85% center;
            }

            .hero-content-col {
                padding: 24px 18px;
            }

            .hero-topline {
                font-size: 2.1rem;
            }

            .hero-accent {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            :root {
                --orbit-radius: 115px;
            }

            .orbit-ecosystem-stage {
                max-width: 310px;
                height: 300px;
            }

            .orbit-circle-card {
                width: 56px;
                height: 56px;
            }

            .orbit-center-hub {
                width: 96px;
                height: 96px;
            }

            .orbit-center-hub .hub-icon {
                font-size: 1.05rem;
            }

            .orbit-center-hub .hub-label-sub {
                font-size: 0.48rem;
            }

            .orbit-center-hub .hub-label-main {
                font-size: 0.62rem;
            }
        }
    </style>
</head>

<body>

    <!-- Ambient Glow Tracker -->
    <div class="apri-cursor-glow" id="cursorGlow"></div>

    <!-- Header Navigation (Apricode Top Bar) -->
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <!-- ==========================================================================
         ABOUT HERO SECTION (Scenic Mountain Vista Backdrop)
         ========================================================================== -->
    <section class="about-hero">
        <div class="about-hero-container">
            <div class="hero-content-col">
                <h1 class="hero-headline">
                    <span class="hero-topline">About Liyas</span><br>
                    <span class="hero-accent">International</span>
                </h1>
                <p class="hero-lead">
                    Liyas International unites purpose-driven enterprises across fine jewelry, tech education, digital agency, modern home living, and packaged drinking water—delivering certified quality, innovation, and generational value.
                </p>

                <div class="hero-btn-row">
                    <a href="#ventures-overview" class="btn-apri-primary">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Explore Verticals</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#leadership" class="btn-apri-glass">
                        <span>Our Leadership</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         FLOATING IMPACT STATS BAR (#EEEEEE & #B9E4E8)
         ========================================================================== -->
    <section class="stats-section-wrap">
        <div class="stats-glass-card">
            <div class="stat-col">
                <span class="stat-value">05+</span>
                <span class="stat-title">Business Verticals</span>
            </div>
            <div class="stat-col">
                <span class="stat-value">50,000+</span>
                <span class="stat-title">Customers & Learners</span>
            </div>
            <div class="stat-col">
                <span class="stat-value">100%</span>
                <span class="stat-title">Certified Standards</span>
            </div>
            <div class="stat-col">
                <span class="stat-value">01</span>
                <span class="stat-title">Shared Vision</span>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         OUR IMPACT VERTICALS (Clean, Short, Direct)
         ========================================================================== -->
    <section class="features-section" id="ventures-overview">
        <div class="features-header">
            <h2 class="section-title">
                Diverse Verticals,<br>
                <span class="apri-gradient-text">One Standard of Trust</span>
            </h2>
            <!-- <p class="section-desc">
                Purpose-built enterprises designed to solve real-world industry challenges.
            </p> -->
        </div>

        <div class="features-grid">
            <!-- 1. Liyas Gold & Diamonds -->
            <div class="feature-card">
                <div class="feature-card-header">
                    <div class="feature-icon-box">
                        <i class="fas fa-gem"></i>
                    </div>
                    <span class="feature-venture-badge">Fine Jewellery</span>
                </div>
                <h3>Liyas Gold & Diamonds</h3>
                <p class="feature-desc">100% BIS 916 hallmarked pure gold and certified diamonds with complete pricing transparency.</p>
                <a href="https://liyasgoldanddiamonds.com/" target="_blank" rel="noopener" class="feature-link-btn">
                    <span>Visit Website</span>
                    <i class="fas fa-arrow-up-right-from-square"></i>
                </a>
            </div>

            <!-- 2. GD Edu Tech -->
            <div class="feature-card">
                <div class="feature-card-header">
                    <div class="feature-icon-box">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <span class="feature-venture-badge">Tech Education</span>
                </div>
                <h3>GD Edu Tech</h3>
                <p class="feature-desc">ISO & MSME certified practical bootcamps in Full Stack, UI/UX, and Architecture for career readiness.</p>
                <a href="https://gdedutech.com/" target="_blank" rel="noopener" class="feature-link-btn">
                    <span>Visit Website</span>
                    <i class="fas fa-arrow-up-right-from-square"></i>
                </a>
            </div>

            <!-- 3. The Brand Weave -->
            <div class="feature-card">
                <div class="feature-card-header">
                    <div class="feature-icon-box">
                        <i class="fas fa-bezier-curve"></i>
                    </div>
                    <span class="feature-venture-badge">Digital Agency</span>
                </div>
                <h3>The Brand Weave</h3>
                <p class="feature-desc">Full-service digital agency delivering brand identity, high-performance web apps, and targeted growth.</p>
                <a href="https://thebrandweave.com/" target="_blank" rel="noopener" class="feature-link-btn">
                    <span>Visit Website</span>
                    <i class="fas fa-arrow-up-right-from-square"></i>
                </a>
            </div>

            <!-- 4. Liyas Furniture and Electronics -->
            <div class="feature-card">
                <div class="feature-card-header">
                    <div class="feature-icon-box">
                        <i class="fas fa-couch"></i>
                    </div>
                    <span class="feature-venture-badge">Home Living</span>
                </div>
                <h3>Liyas Furniture & Electronics</h3>
                <p class="feature-desc">Curated showroom featuring handcrafted living furniture, smart LED TVs, and home appliances.</p>
                <a href="https://www.liyaselectronicsandfurniture.com/" target="_blank" rel="noopener" class="feature-link-btn">
                    <span>Visit Website</span>
                    <i class="fas fa-arrow-up-right-from-square"></i>
                </a>
            </div>

            <!-- 5. Liyas Mineral Water -->
            <div class="feature-card">
                <div class="feature-card-header">
                    <div class="feature-icon-box">
                        <i class="fas fa-bottle-water"></i>
                    </div>
                    <span class="feature-venture-badge">Pure Hydration</span>
                </div>
                <h3>Liyas Mineral Water</h3>
                <p class="feature-desc">Scientific multi-stage RO+UV purified drinking water bottled with automated contactless hygiene.</p>
                <a href="https://liyasinternational.com/" target="_blank" rel="noopener" class="feature-link-btn">
                    <span>Visit Website</span>
                    <i class="fas fa-arrow-up-right-from-square"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         FOUNDATION PILLARS (Clean 3-Card Value Grid)
         ========================================================================== -->
    <section class="pillars-section" id="pillars">
        <div class="pillars-container">
            <div class="pillars-header">
                <h2 class="section-title">
                    Built on <br>
                    <span class="apri-gradient-text">Principles That Endure</span>
                </h2>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card">
                    <span class="pillar-num">01 / INTEGRITY</span>
                    <h3>Certified Standards</h3>
                    <p>Strict statutory compliance across all ventures—including 100% BIS gold hallmarking, ISO certifications, and health lab accreditations.</p>
                </div>

                <div class="pillar-card">
                    <span class="pillar-num">02 / PURPOSE</span>
                    <h3>Problem-First Focus</h3>
                    <p>Engineering practical, accessible solutions designed around genuine consumer needs, cutting out friction and delivering direct value.</p>
                </div>

                <div class="pillar-card">
                    <span class="pillar-num">03 / TRUST</span>
                    <h3>Generational Value</h3>
                    <p>Prioritizing long-term relationships, ethical transparency, and sustainable community stewardship over short-term gains.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         LEADERSHIP / MEET OUR MD (Clean & Dignified, No LinkedIn)
         ========================================================================== -->
    <section class="md-section" id="leadership">
        <div class="md-card">
            <div class="md-photo-wrap">
                <img src="./landing_assets/images/sameer.png" alt="Sameer Akbar - Managing Director" loading="lazy">
            </div>

            <div class="md-content">
                <div class="md-quote-icon">&#10077;</div>
                <div class="md-statement">
                    At <span>Liyas International</span>, our mission is to unite foundational industries—from <span>precious commodities and education</span> to <span>modern living and technology</span>—under an unwavering standard of <span>trust, innovation, and long-term customer value</span>.
                </div>
                <div class="md-meta">
                    <div class="md-name-title">
                        <h4>Sameer Akbar</h4>
                        <span>Managing Director & Founder</span>
                    </div>
                    <div class="md-badge-pill">
                        <i class="fas fa-shield-alt" style="color: #236B73;"></i>
                        <span>Executive Leadership</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         CALL TO ACTION: GRAND CTA BANNER & ORBITAL VENTURE ECOSYSTEM
         ========================================================================== -->
    <div class="cta-section" id="gold-savings">
        <div class="cta-grand-card">
            <div class="cta-layout">
                <div class="cta-content">
                    <h2>
                       Grow With Us<br>
                        <span class="apri-gradient-text">Build Something</span>
                        <span class="apri-gradient-text1"> Extraordinary</span>
                    </h2>
                    <div class="cta-desc-wrap">
                        <span class="cta-accent-bar"></span>
                        <p>
                            Discover the LIYAS ecosystem, explore our diverse businesses and connect with us to create meaningful opportunities through collaboration and shared growth.
                        </p>
                    </div>
                    <div class="btn-row" style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <!-- <a href="javascript:void(0)" onclick="openLoginModal()" class="btn-apri-primary">
                            <i class="fa-solid fa-coins"></i>
                            <span>Gold Savings Portal</span>
                            <i class="fas fa-arrow-right"></i>
                        </a> -->
                        <!-- <a href="https://liyasgoldanddiamonds.com/" target="_blank" rel="noopener noreferrer" class="btn-apri-glass">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            <span>Jewelry Store</span>
                        </a> -->
                    </div>
                </div>

                <!-- Orbital Venture Ecosystem Interactive Stage -->
                <div class="orbit-ecosystem-stage" aria-label="Our Venture Ecosystem interactive orbital display">
                    <!-- Center Hub (Static, Never Tilts) -->
                    <div class="orbit-center-hub">
                        <div class="hub-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <div class="hub-label-sub">OUR</div>
                        <div class="hub-label-main">VENTURE</div>
                        <div class="hub-label-main">ECOSYSTEM</div>
                        <div class="hub-divider"></div>
                    </div>

                    <!-- Orbit Track Ring (Static subtle dashed circle with accent nodes) -->
                    <div class="orbit-track-ring">
                        <span class="orbit-track-node n-1" title="The Brandweave node"></span>
                        <span class="orbit-track-node n-2" title="GD Edu Tech node"></span>
                        <span class="orbit-track-node n-3" title="Liyas Property &amp; Builders node"></span>
                        <span class="orbit-track-node n-4" title="GD Store node"></span>
                        <span class="orbit-track-node n-5" title="Liyas International node"></span>
                        <span class="orbit-track-node n-6" title="Liyas Gold &amp; Diamonds node"></span>
                    </div>

                    <!-- Slow, Smooth Revolving Circular Orbit Satellites -->
                    <div class="orbit-rotator">
                        <!-- 1. The Brandweave (Top / 12 o'clock) -->
                        <div class="orbit-slot" style="--sat-angle: -90deg;">
                            <div class="orbit-counter-align">
                                <div class="orbit-counter-spin">
                                    <a href="https://thebrandweave.com/" target="_blank" rel="noopener noreferrer" class="orbit-circle-card" title="The Brandweave - Digital &amp; Creative Solutions">
                                        <img src="landing_assets/images/gdlogo5.png" alt="The Brandweave" class="orbit-circle-logo">
                                        <span class="orbit-card-tooltip">The Brandweave</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- 2. GD Edu Tech (Top-Right / 2 o'clock) -->
                        <div class="orbit-slot" style="--sat-angle: -30deg;">
                            <div class="orbit-counter-align">
                                <div class="orbit-counter-spin">
                                    <a href="https://gdedutech.com/" target="_blank" rel="noopener noreferrer" class="orbit-circle-card" title="GD Edu Tech - Education &amp; Training">
                                        <img src="landing_assets/images/gdlogo2.png" alt="GD Edu Tech" class="orbit-circle-logo">
                                        <span class="orbit-card-tooltip">GD Edu Tech</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Liyas Property & Builders (Bottom-Right / 4 o'clock) -->
                        <div class="orbit-slot" style="--sat-angle: 30deg;">
                            <div class="orbit-counter-align">
                                <div class="orbit-counter-spin">
                                    <a href="./about.php" class="orbit-circle-card" title="Liyas Property &amp; Builders - Real Estate &amp; Development">
                                        <img src="landing_assets/images/gdlogo4.png" alt="Liyas Property &amp; Builders" class="orbit-circle-logo">
                                        <span class="orbit-card-tooltip">Liyas Builders</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- 4. GD Store (Bottom / 6 o'clock) -->
                        <div class="orbit-slot" style="--sat-angle: 90deg;">
                            <div class="orbit-counter-align">
                                <div class="orbit-counter-spin">
                                    <a href="https://www.liyaselectronicsandfurniture.com/" target="_blank" rel="noopener noreferrer" class="orbit-circle-card" title="GD Store / Liyas Furniture &amp; Electronics - Retail &amp; E-Commerce">
                                        <img src="landing_assets/images/gdlogo1.png" alt="GD Store" class="orbit-circle-logo">
                                        <span class="orbit-card-tooltip">GD Store</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- 5. Liyas International (Bottom-Left / 8 o'clock) -->
                        <div class="orbit-slot" style="--sat-angle: 150deg;">
                            <div class="orbit-counter-align">
                                <div class="orbit-counter-spin">
                                    <a href="https://liyasinternational.com/" target="_blank" rel="noopener noreferrer" class="orbit-circle-card" title="Liyas International - Trading &amp; Distribution">
                                        <img src="landing_assets/images/gdlogo3.webp" alt="Liyas International" class="orbit-circle-logo">
                                        <span class="orbit-card-tooltip">Liyas Water</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Liyas Gold & Diamonds (Top-Left / 10 o'clock) -->
                        <div class="orbit-slot" style="--sat-angle: 210deg;">
                            <div class="orbit-counter-align">
                                <div class="orbit-counter-spin">
                                    <a href="https://liyasgoldanddiamonds.com/" target="_blank" rel="noopener noreferrer" class="orbit-circle-card" title="Liyas Gold &amp; Diamonds - Jewellery">
                                        <img src="landing_assets/images/gdlogo6.png" alt="Liyas Gold &amp; Diamonds" class="orbit-circle-logo">
                                        <span class="orbit-card-tooltip">Liyas Gold</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         FAQ SECTION (Simple, Single-Column, Clean & Minimal)
         ========================================================================== -->
    <section class="faq-section" id="faq">
        <div class="faq-container">
            <div class="faq-header">
                <h2 class="section-title">
                    Frequently Asked <br>
                    <span class="apri-gradient-text">Questions</span>
                </h2>
                <!-- <p class="section-desc">
                    Quick answers about Liyas International and our ventures.
                </p> -->
            </div>

            <div class="faq-list-simple">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What is Liyas International?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Liyas International is a diversified enterprise uniting purpose-driven ventures across fine jewelry (Liyas Gold & Diamonds), tech education (GD Edu Tech), digital agency (The Brand Weave), home living (Liyas Furniture & Electronics), and packaged mineral water.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>What are the group's core business verticals?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Our ecosystem spans five dedicated verticals: Liyas Gold & Diamonds, GD Edu Tech, The Brand Weave, Liyas Furniture & Electronics, and Liyas Mineral Water.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>What is the Liyas Gold Savings Scheme?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        A disciplined micro-savings initiative allowing individuals to accumulate 100% BIS 916 hallmarked pure gold from ₹1,000/month with zero making charges upon jewelry redemption.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>How can I connect with your teams?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        You can reach our advisory desk anytime through our online portal or by emailing support@liyasinternational.com.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (Apricode Master Theme) -->
    <?php include __DIR__ . '/../components/footer.php'; ?>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Lenis Smooth Scroll Single Pipeline
        let lenis = null;

        // Global smooth anchor scroll utility
        function apriScrollTo(target, customDuration = 1.6) {
            const el = typeof target === 'string' ? document.querySelector(target) : target;
            if (!el) return;
            const duration = typeof customDuration === 'number' ? customDuration : 1.6;
            if (lenis) {
                lenis.scrollTo(el, { 
                    offset: -70, 
                    duration: duration, 
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)) 
                });
            } else {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        }

        try {
            if (typeof Lenis !== 'undefined') {
                lenis = new Lenis({
                    duration: 1.2,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    orientation: 'vertical',
                    gestureOrientation: 'vertical',
                    smoothWheel: true,
                    wheelMultiplier: 1.0,
                    touchMultiplier: 1.0,
                    infinite: false
                });

                if (typeof gsap !== 'undefined') {
                    if (typeof ScrollTrigger !== 'undefined') {
                        lenis.on('scroll', ScrollTrigger.update);
                    }
                    gsap.ticker.add((time) => lenis.raf(time * 1000));
                    gsap.ticker.lagSmoothing(0);
                } else {
                    function raf(time) {
                        lenis.raf(time);
                        requestAnimationFrame(raf);
                    }
                    requestAnimationFrame(raf);
                }
                lenis.start();
                window.lenis = lenis;
            }
        } catch(e) {}

        // Handle incoming URL hash smoothly
        function handleIncomingHash() {
            const hash = window.location.hash;
            if (hash && hash.length > 1) {
                const target = document.querySelector(hash);
                if (target && !window.__apriHashScrolled) {
                    window.__apriHashScrolled = true;
                    if (lenis) {
                        lenis.scrollTo(0, { immediate: true });
                    } else {
                        window.scrollTo(0, 0);
                    }
                    setTimeout(() => {
                        apriScrollTo(target, 1.8);
                    }, 200);
                }
            }
        }

        if (document.readyState === 'complete') {
            setTimeout(handleIncomingHash, 100);
        } else {
            window.addEventListener('load', () => setTimeout(handleIncomingHash, 100));
            setTimeout(handleIncomingHash, 450);
        }

        window.addEventListener('hashchange', () => {
            const hash = window.location.hash;
            if (hash && document.querySelector(hash)) {
                apriScrollTo(hash, 1.6);
            }
        });

        // Bind all local and relative anchor links to smooth scroller
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('a[href*="#"]').forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (!href || href === '#' || href.startsWith('javascript:')) return;

                    const hashIndex = href.indexOf('#');
                    if (hashIndex === -1) return;

                    const path = href.substring(0, hashIndex);
                    const hash = href.substring(hashIndex);

                    if (!hash || hash === '#') return;

                    const isLocal = (
                        path === '' || 
                        path === 'about.php' || 
                        path === './about.php'
                    );

                    if (isLocal) {
                        const target = document.querySelector(hash);
                        if (target) {
                            e.preventDefault();
                            if (history.pushState) {
                                history.pushState(null, '', hash);
                            }
                            apriScrollTo(target, 1.6);
                        }
                    }
                });
            });
        });

        // GSAP & Interactive Behaviors
        document.addEventListener('DOMContentLoaded', function() {
            // High-performance Cursor Glow (quickTo, Centered, GPU Accelerated)
            const cursorGlow = document.getElementById('cursorGlow');
            if (cursorGlow && window.innerWidth > 991 && typeof gsap !== 'undefined') {
                cursorGlow.style.opacity = '1';
                gsap.set(cursorGlow, { xPercent: -50, yPercent: -50 });
                const xTo = gsap.quickTo(cursorGlow, "x", { duration: 0.3, ease: "power3" });
                const yTo = gsap.quickTo(cursorGlow, "y", { duration: 0.3, ease: "power3" });
                window.addEventListener('mousemove', (e) => {
                    xTo(e.clientX);
                    yTo(e.clientY);
                }, { passive: true });
            }

            // Safe Non-Destructive GSAP Progressive Enhancements
            // NOTE: We do NOT use opacity: 0 with from() so elements NEVER get stuck blank
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                gsap.from('.about-hero .hero-content-col', {
                    y: 25,
                    duration: 0.85,
                    ease: 'power3.out',
                    clearProps: 'all'
                });

                gsap.from('.cta-grand-card', {
                    scrollTrigger: {
                        trigger: '.cta-section',
                        start: 'top 85%',
                    },
                    scale: 0.98,
                    duration: 0.75,
                    ease: 'power3.out',
                    clearProps: 'all'
                });
            }

            // FAQ Accordion (Single-Open Minimalist)
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const q = item.querySelector('.faq-question');
                if (!q) return;
                q.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');
                    faqItems.forEach(other => other.classList.remove('active'));
                    if (!isActive) {
                        item.classList.add('active');
                    }
                });
            });
        });

        // Login Modal Handlers
        function openLoginModal() {
            const overlay = document.getElementById('loginModal');
            if (overlay) {
                overlay.style.display = 'block';
                setTimeout(() => {
                    overlay.classList.add('active');
                    const modal = overlay.querySelector('.login-modal') || overlay.querySelector('.modal-content') || overlay;
                    if (modal) modal.classList.add('active');
                }, 10);
            } else {
                window.location.href = './';
            }
        }

        function closeLoginModal() {
            const overlay = document.getElementById('loginModal');
            if (overlay) {
                overlay.classList.remove('active');
                const modal = overlay.querySelector('.login-modal') || overlay.querySelector('.modal-content') || overlay;
                if (modal) modal.classList.remove('active');
                setTimeout(() => {
                    overlay.style.display = 'none';
                }, 300);
            }
        }

        document.getElementById('loginModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeLoginModal();
        });
    </script>
</body>
</html>
