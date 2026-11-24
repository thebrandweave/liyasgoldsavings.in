<?php
// Liyas Gold Savings & Pro Gee Dee Ventures - Modern Apricode Agency UI
// Primary Color Palette: #B9E4E8 (Periwinkle) & #EEEEEE (Warm Cream)
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liyas Gold Savings - Strategic Multi-Venture Investment Ecosystem</title>
    <link rel="icon" type="image/webp" href="./assets/logo.webp">
    <link rel="shortcut icon" type="image/webp" href="./assets/logo.webp">
    <link rel="apple-touch-icon" href="./assets/logo.webp">
    <meta name="description" content="Liyas Gold Savings & Pro Gee Dee Ventures - Strategic investments across high-growth sectors: gold savings, precious assets, venture scaling, and infrastructure.">
    <meta name="keywords" content="gold savings, venture capital, private equity, precious assets, Sameer Akbar, India">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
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
           Apricode Agency Design System - Master Theme (Light Ivory & Periwinkle)
           Primary Palette: #B9E4E8 (Periwinkle) & #EEEEEE (Warm Cream) on Light Ivory
           ========================================================================== */
        :root {
            --apri-cream-bg: #F8FAFA;
            --apri-cream: #EEEEEE;
            --apri-cream-dark: #E0E4E5;
            --apri-periwinkle: #B9E4E8;
            --apri-periwinkle-light: #E0F5F7;
            --apri-periwinkle-subtle: rgba(185, 228, 232, 0.28);
            --apri-ink: #141726;
            --apri-ink-muted: #525A77;
            --apri-ink-subtle: #7982A3;
            --apri-card-bg: #FFFFFF;
            --apri-border: #B9E4E8;
            --apri-border-subtle: rgba(185, 228, 232, 0.55);
            --apri-border-hover: #7DC4CA;
            --apri-glow: 0 10px 30px rgba(185, 228, 232, 0.35);
            --apri-shadow-card: 0 16px 45px -5px rgba(185, 228, 232, 0.35), 0 0 25px rgba(185, 228, 232, 0.15);
            --apri-gradient-main: linear-gradient(135deg, #B9E4E8 0%, #EEEEEE 100%);
            --apri-gradient-reverse: linear-gradient(135deg, #EEEEEE 0%, #B9E4E8 100%);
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
            font-weight:400;
            font-style :normal;
        }

        /* Ambient Cursor Follower (Soft Periwinkle / Cream Glow) */
        .apri-cursor-glow {
            position: fixed;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(185, 228, 232, 0.25) 0%, rgba(255, 242, 224, 0.2) 45%, transparent 70%);
            pointer-events: none !important;
            transform: translate3d(-50%, -50%, 0);
            z-index: 0;
            opacity: 0;
            will-change: transform;
        }

        /* Card visibility safety guarantee: NEVER blank */
        .bento-tile, .capability-box, .media-card, .cta-grand-card, .stat-col, .portal-sculpture-shell, .hero-left-col > * {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateZ(0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        /* Typography & Core UI Tokens */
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
            margin-bottom: 22px;
        }

        .apri-pill-tag .pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #7DC4CA;
            box-shadow: 0 0 10px rgba(143, 157, 214, 0.7);
            animation: pulseDot 2s infinite ease-in-out;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 0.5; transform: scale(0.9); }
            50% { opacity: 1; transform: scale(1.2); }
        }

        .btn-apri-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--apri-gradient-main);
            color: var(--apri-ink) !important;
            font-size: 0.94rem;
            font-weight: 700;
            padding: 13px 32px;
            border-radius: var(--apri-radius-pill);
            text-decoration: none;
            border: 1.5px solid var(--apri-border);
            transition: var(--apri-transition);
            box-shadow: 0 4px 20px rgba(185, 228, 232, 0.4);
            cursor: pointer;
        }

        .btn-apri-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(185, 228, 232, 0.65);
            background: var(--apri-gradient-reverse);
            border-color: var(--apri-border-hover);
        }

        .btn-apri-glass {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #FFFFFF;
            color: var(--apri-ink) !important;
            font-size: 0.94rem;
            font-weight: 600;
            padding: 13px 32px;
            border-radius: var(--apri-radius-pill);
            text-decoration: none;
            border: 1.5px solid var(--apri-border);
            box-shadow: 0 4px 15px rgba(185, 228, 232, 0.25);
            transition: var(--apri-transition);
            cursor: pointer;
        }

        .btn-apri-glass:hover {
            background: var(--apri-cream);
            border-color: var(--apri-border-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(185, 228, 232, 0.4);
        }

        /* ==========================================================================
           1. MODERN APRICODE EDITORIAL HERO (Light Ivory & Periwinkle)
           ========================================================================== */
        .hero-portal-section {
            position: relative;
            padding: 111px 0 80px;
            min-height: 94vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            background: 
                radial-gradient(ellipse 65% 55% at 20% 25%, rgba(185, 228, 232, 0.35) 0%, transparent 70%),
                radial-gradient(ellipse 60% 50% at 85% 75%, rgba(255, 242, 224, 0.6) 0%, transparent 70%),
                var(--apri-cream-bg);
        }

        .hero-portal-section::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 30%;
            background: linear-gradient(180deg, transparent 0%, rgba(255, 242, 224, 0.4) 100%);
            pointer-events: none;
            z-index: 1;
        }

        .hero-portal-container {
            max-width: 1560px;
            width: 100%;
            margin: 0 auto;
            padding: 0 48px;
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-left-col {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .hero-headline {
            font-size: clamp(3.0rem, 6.2vw, 5.8rem);
            font-weight: 600;
            line-height: 1.04;
            letter-spacing: -0.03em;
            color: var(--apri-ink);
            margin-bottom: 24px;
        }
.hero1{
    font-size: clamp(3.0rem, 6.2vw, 4.8rem);
            font-weight: 400;
            line-height: 1.04;
            letter-spacing: -0.035em;
            color: var(--apri-ink);
            margin-bottom: 24px;
}

.hero2{
    font-size: clamp(3.4rem, 6.2vw, 5.8rem);
            font-weight: 400;
            line-height: 1.04;
            letter-spacing: -0.035em;
            color: var(--apri-ink);
            margin-bottom: 24px;
}
        .hero-headline-accent {
            background: linear-gradient(135deg, #141726 0%, #46517D 60%, #7DC4CA 100%);
            font-weight:700;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline;
        }

        .hero-lead {
            font-size: 1.15rem;
            color: var(--apri-ink-muted);
            line-height: 1.7;
            max-width: 580px;
            margin-bottom: 30px;
        }

        /* Apricode Signature Explore Cue */
        .apri-explore-cue {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            margin-bottom: 36px;
            padding: 8px 0;
            text-decoration: none;
            transition: var(--apri-transition);
        }

        .explore-text {
            font-size: 0.94rem;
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

        .hero-btn-row {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        /* ==========================================================================
           Apricode 3D Sculptural Portal Showcase (Right Column)
           ========================================================================== */
        .hero-right-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            perspective: 1200px;
        }

        .portal-sculpture-shell {
            position: relative;
            width: 100%;
            max-width: 540px;
            aspect-ratio: 1 / 1.05;
            border-radius: 46px;
            padding: 14px;
            background: linear-gradient(145deg, #FFFFFF 0%, #F5F7FD 50%, #EDEFFF 100%);
            border: 2px solid var(--apri-border);
            box-shadow: 
                0 30px 70px -15px rgba(185, 228, 232, 0.65),
                0 0 40px rgba(255, 242, 224, 0.5);
            transform: perspective(1200px) rotateY(-8deg) rotateX(4deg);
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.6s ease;
            transform-style: preserve-3d;
        }

        .portal-sculpture-shell:hover {
            transform: perspective(1200px) rotateY(-3deg) rotateX(2deg) translateY(-6px);
            box-shadow: 
                0 40px 90px -10px rgba(185, 228, 232, 0.8),
                0 0 60px rgba(255, 242, 224, 0.7);
        }

        /* Concentric stacked contour bevels (Apricode portal style) */
        .portal-contour-1 {
            position: absolute;
            inset: 10px;
            border-radius: 38px;
            border: 2px solid rgba(185, 228, 232, 0.45);
            box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.85);
            pointer-events: none;
        }

        .portal-contour-2 {
            position: absolute;
            inset: 20px;
            border-radius: 32px;
            border: 1.5px solid rgba(255, 242, 224, 0.35);
            box-shadow: inset 0 0 30px rgba(0, 0, 0, 0.75);
            pointer-events: none;
        }

        .portal-contour-3 {
            position: absolute;
            inset: 30px;
            border-radius: 26px;
            border: 1px solid rgba(185, 228, 232, 0.3);
            box-shadow: inset 0 0 35px rgba(0, 0, 0, 0.65);
            pointer-events: none;
        }

        .portal-viewport {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(185, 228, 232, 0.4);
            background: #070912;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 36px;
            z-index: 2;
        }

        .portal-display-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease;
            z-index: 1;
            will-change: transform, opacity;
        }

        .portal-viewport::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8, 10, 18, 0.15) 0%, rgba(8, 10, 18, 0.88) 100%);
            z-index: 2;
            pointer-events: none;
        }

        .portal-display-content {
            position: relative;
            z-index: 3;
        }

        .portal-tag {
            display: inline-block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #B9E4E8;
            background: rgba(185, 228, 232, 0.22);
            border: 1px solid rgba(185, 228, 232, 0.5);
            padding: 5px 14px;
            border-radius: 9999px;
            margin-bottom: 12px;
            backdrop-filter: blur(8px);
        }

        .portal-title {
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .portal-desc {
            color: #D3DCF2;
            font-size: 0.94rem;
            line-height: 1.6;
            margin-bottom: 20px;
            max-width: 440px;
        }

        /* Slide Counter Badge */
        .portal-slide-counter {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 8;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 9999px;
            background: rgba(12, 15, 28, 0.85);
            border: 1px solid rgba(185, 228, 232, 0.5);
            color: #EEEEEE;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        }

        /* Slide Progress Fill Line (Contained cleanly inside viewport) */
        .portal-progress-bar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            height: 4px;
            background: rgba(185, 228, 232, 0.22);
            z-index: 8;
            overflow: hidden;
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
        }

        .portal-progress-fill {
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #B9E4E8, #FFFFFF);
            box-shadow: 0 0 12px rgba(185, 228, 232, 0.95);
            transform: scaleX(0);
            transform-origin: left center;
            will-change: transform;
        }

        /* Prev & Next Navigation Arrows */
        .portal-nav-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            color: var(--apri-ink);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 16px rgba(185, 228, 232, 0.35);
            transition: var(--apri-transition);
        }

        .portal-nav-arrow:hover {
            background: var(--apri-gradient-main);
            color: var(--apri-ink);
            border-color: var(--apri-border-hover);
            transform: translateY(-50%) scale(1.12);
            box-shadow: 0 8px 25px rgba(185, 228, 232, 0.55);
        }

        .portal-nav-arrow.prev {
            left: -22px;
        }

        .portal-nav-arrow.next {
            right: -22px;
        }

        /* Interactive Venture Pill Selector underneath the portal */
        .portal-venture-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            max-width: 540px;
            margin-top: 24px;
            z-index: 3;
        }

        .portal-tab-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 9999px;
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            color: var(--apri-ink-muted);
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--apri-transition);
            box-shadow: 0 4px 14px rgba(185, 228, 232, 0.25);
            user-select: none;
        }

        .portal-tab-pill .pill-idx {
            font-family: 'JetBrains Mono', monospace;
            color: #236B73;
        }

        .portal-tab-pill:hover {
            color: var(--apri-ink);
            background: var(--apri-cream);
            border-color: var(--apri-border-hover);
            transform: translateY(-2px);
        }

        .portal-tab-pill.active {
            background: var(--apri-gradient-main);
            color: var(--apri-ink);
            border-color: var(--apri-border-hover);
            box-shadow: 0 6px 20px rgba(185, 228, 232, 0.45);
        }

        .portal-tab-pill.active .pill-idx {
            color: var(--apri-ink);
        }

        /* ==========================================================================
           2. FLOATING IMPACT STATS BAR (#EEEEEE & #B9E4E8)
           ========================================================================== */
        .stats-section-wrap {
            max-width: 1560px;
            margin: -25px auto 80px;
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
            font-size: 1.00rem;
            font-weight: 800;
            color: #236B73;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* ==========================================================================
           3. RUNNING TICKER
           ========================================================================== */
        .marquee-section {
            overflow: hidden;
            background: var(--apri-cream);
            border-top: 1.5px solid var(--apri-border);
            border-bottom: 1.5px solid var(--apri-border);
            padding: 16px 0;
            margin-bottom: 90px;
            user-select: none;
        }

        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeRail 35s linear infinite;
            will-change: transform;
            transform: translate3d(0, 0, 0);
        }

        .marquee-section:hover .marquee-track {
            animation-play-state: paused;
        }

        .marquee-block {
            display: flex;
            align-items: center;
            gap: 40px;
            padding-right: 40px;
        }

        .marquee-node {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--apri-ink);
            text-transform: uppercase;
            white-space: nowrap;
        }

        .marquee-node i {
            color: #236B73;
            font-size: 0.8rem;
        }

        @keyframes marqueeRail {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }

        /* ==========================================================================
           4. BENTO GRID
           ========================================================================== */
        .bento-section {
            max-width: 1560px;
            margin: 0 auto 110px;
            padding: 0 48px;
        }

        .section-header-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 40px;
            gap: 24px;
            flex-wrap: wrap;
        }

        .section-title {
            font-size: clamp(2.2rem, 4.5vw, 3.4rem);
            font-weight: 400;
            line-height: 1.12;
            letter-spacing: -0.02em;
            color: var(--apri-ink);
        }

        .bento-cards-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            grid-auto-rows: 180px;
            gap: 20px;
        }

        .bento-tile {
            position: relative;
            border-radius: var(--apri-radius-card);
            overflow: hidden;
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            transition: var(--apri-transition);
            box-shadow: 0 14px 40px -5px rgba(185, 228, 232, 0.3);
            cursor: pointer;
            transform: translateZ(0);
            will-change: transform;
        }

        .bento-tile:hover {
            border-color: var(--apri-border-hover);
            transform: translateY(-6px);
            box-shadow: 0 25px 60px -5px rgba(185, 228, 232, 0.5), 0 0 35px rgba(185, 228, 232, 0.3);
        }

        .bento-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .bento-tile.tile-water img {
            object-position: center top !important;
        }

        .bento-tile:hover img {
            transform: scale(1.08);
        }

        .bento-tile-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8, 10, 18, 0.15) 0%, rgba(8, 10, 18, 0.88) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px;
            z-index: 2;
        }

        .bento-tile-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .bento-chip {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--apri-ink);
            background: var(--apri-gradient-main);
            border: 1px solid var(--apri-border);
            padding: 5px 14px;
            border-radius: var(--apri-radius-pill);
        }

        .bento-circle-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 0.85rem;
            transition: var(--apri-transition);
        }

        .bento-tile:hover .bento-circle-btn {
            background: var(--apri-gradient-main);
            color: var(--apri-ink);
            transform: rotate(45deg);
        }

        .bento-tile-bottom h3 {
            font-size: 1.3rem;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
        }

        .bento-tile-bottom p.bento-tile-desc {
            font-size: 0.86rem;
            color: rgba(238, 238, 238, 0.92);
            margin-top: 6px;
            line-height: 1.42;
            font-weight: 500;
            max-width: 96%;
        }

        /* Bento Grid Dimensions */
        .tile-col-7-row-2 { grid-column: span 7; grid-row: span 2; }
        .tile-col-5-row-1 { grid-column: span 5; grid-row: span 1; }
        .tile-col-6-row-1 { grid-column: span 6; grid-row: span 1; }

        /* ==========================================================================
           5. PHILOSOPHY & PILLARS
           ========================================================================== */
        .capabilities-section {
            padding: 50px 0;
            background: var(--apri-cream);
            border-top: 1.5px solid var(--apri-border);
            border-bottom: 1.5px solid var(--apri-border);
            margin-bottom: 30px;
        }

        .capabilities-container {
            max-width: 1560px;
            margin: 0 auto;
            padding: 0 48px;
        }

        .capabilities-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
            margin-top: 48px;
        }

        .capability-box {
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            border-radius: var(--apri-radius-card);
            padding: 36px 30px;
            transition: var(--apri-transition);
            box-shadow: 0 14px 35px -5px rgba(185, 228, 232, 0.25);
            transform: translateZ(0);
        }

        .capability-box:hover {
            border-color: var(--apri-border-hover);
            transform: translateY(-6px);
            box-shadow: 0 22px 50px rgba(185, 228, 232, 0.45), 0 0 35px rgba(185, 228, 232, 0.25);
        }

        .capability-num {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.82rem;
            font-weight: 700;
            color: #3B4673;
            background: var(--apri-cream);
            border: 1px solid var(--apri-border);
            padding: 4px 12px;
            border-radius: var(--apri-radius-pill);
            display: inline-block;
            margin-bottom: 18px;
        }

        .capability-box h4 {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--apri-ink);
            margin-bottom: 12px;
        }

        .capability-box p {
            color: var(--apri-ink-muted);
            font-size: 0.98rem;
            line-height: 1.7;
            margin: 0;
        }

        /* ==========================================================================
           6. CURATED MILESTONES
           ========================================================================== */
        .gallery-rail-section {
            padding: 40px 0 100px;
            overflow: hidden;
            position: relative;
        }

        .gallery-rail-container {
            width: 100%;
            overflow: hidden;
            margin:50px 0 0 0;
        }

        .gallery-rail-track {
            display: flex;
            gap: 24px;
            width: max-content;
            animation: galleryRail 40s linear infinite;
            will-change: transform;
            transform: translate3d(0, 0, 0);
        }

        .gallery-rail-container:hover .gallery-rail-track {
            animation-play-state: paused;
        }

        .gallery-rail-card {
            width: 320px;
            height: 380px;
            border-radius: var(--apri-radius-card);
            overflow: hidden;
            border: 1.5px solid var(--apri-border);
            background: #FFFFFF;
            box-shadow: 0 14px 35px -5px rgba(185, 228, 232, 0.25);
            flex-shrink: 0;
            transition: var(--apri-transition);
            transform: translateZ(0);
        }

        .gallery-rail-card:hover {
            border-color: var(--apri-border-hover);
            transform: translateY(-6px);
            box-shadow: 0 22px 50px rgba(185, 228, 232, 0.45);
        }

        .gallery-rail-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .gallery-rail-card:hover img {
            transform: scale(1.06);
        }

        @keyframes galleryRail {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }

        /* ==========================================================================
           7. MEDIA HUB & VIDEO GRID
           ========================================================================== */
        .media-section {
            max-width: 1560px;
            margin: 0 auto 110px;
            padding: 0 48px;
        }

        .media-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
            margin-top: 40px;
        }

        .media-card {
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            border-radius: var(--apri-radius-card);
            padding: 16px;
            transition: var(--apri-transition);
            box-shadow: 0 14px 35px -5px rgba(185, 228, 232, 0.25);
            transform: translateZ(0);
        }

        .media-card:hover {
            border-color: var(--apri-border-hover);
            transform: translateY(-5px);
            box-shadow: 0 22px 50px rgba(185, 228, 232, 0.45);
        }

        .media-thumbnail {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            aspect-ratio: 16/9;
            background: #000;
            cursor: pointer;
        }

        .media-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .media-thumbnail:hover img {
            transform: scale(1.05);
        }

        .media-play-pill {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--apri-gradient-main);
            border: 1.5px solid var(--apri-border);
            color: var(--apri-ink);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(185, 228, 232, 0.6);
            transition: var(--apri-transition);
        }

        .media-thumbnail:hover .media-play-pill {
            transform: translate(-50%, -50%) scale(1.15);
            background: var(--apri-gradient-reverse);
        }

        .media-info {
            padding: 16px 8px 6px;
        }

        .media-info h6 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--apri-ink);
            margin-bottom: 6px;
        }

        .media-info p {
            font-size: 0.9rem;
            color: var(--apri-ink-muted);
            margin: 0;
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
            padding: 2px 45px;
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

        /* Backward Compatibility Fallback */
        .partner-logos-grid, .orbit-card {
            display: none;
        }

        /* Responsive Breakpoints */
        @media (max-width: 991px) {
            .hero-portal-container {
                grid-template-columns: 1fr;
                gap: 48px;
                padding: 0 24px;
                text-align: center;
            }

            .stats-section-wrap,
            .bento-section,
            .capabilities-container,
            .media-section,
            .cta-section {
                padding-inline: 24px;
            }

            .hero-left-col {
                align-items: center;
            }

            .hero-lead {
                margin-inline: auto;
            }

            .portal-sculpture-shell {
                transform: none;
                max-width: 480px;
            }

            .portal-sculpture-shell:hover {
                transform: translateY(-4px);
            }

            .stats-glass-card {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px;
            }

            .stat-col:nth-child(2)::after {
                display: none;
            }

            .capabilities-grid, .media-grid {
                grid-template-columns: 1fr;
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

            .hero-btn-row, .cta-layout .btn-row {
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

            .hero-portal-section {
                padding: 110px 0 40px;
            }

            .hero-headline {
                font-size: 2.3rem;
            }

            .stats-glass-card {
                grid-template-columns: 1fr;
            }

            .stat-col:not(:last-child)::after {
                display: none;
            }

            .tile-col-7-row-2, .tile-col-5-row-1, .tile-col-6-row-1 {
                grid-column: span 12;
                grid-row: span 1;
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
    <!-- Hardware-Accelerated Ambient Cursor -->
    <div class="apri-cursor-glow" id="cursorGlow"></div>

    <!-- Header Navigation -->
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <!-- ==========================================================================
         1. APRICODE EDITORIAL & 3D SCULPTURAL PORTAL HERO
         ========================================================================== -->
    <section class="hero-portal-section">
        <div class="hero-portal-container">
            
            <!-- Left Column: Apricode Giant Editorial Typography & Explore Pin -->
            <div class="hero-left-col">
                <div class="apri-pill-tag">
                    <span class="pill-dot"></span>
                    <span>Since ·2017</span>
                </div>
                <h1 class="hero-headline">
                    <span class="hero1">An Enterprise<br></span>
                    <span class="hero-headline-accent">Of Possibilities</span>
                    <!-- <span class="hero2"> What Lasts</span> -->
                </h1>
                <p class="hero-lead">
                    Connecting ideas, businesses and opportunities through a shared vision of excellence.
                    Growing with purpose. Building for generations.
                </p>

                <!-- Apricode Signature Explore Cue -->
                <div class="apri-explore-cue" onclick="apriScrollTo('#ventures')">
                    <span class="explore-text">Explore the experience</span>
                    <div class="explore-line-pin">
                        <span class="explore-line"></span>
                        <span class="explore-pin"></span>
                    </div>
                </div>

                <div class="hero-btn-row">
                    <!-- <a href="/opportunities.php" class="btn-apri-primary">
                        <span>Explore Opportunities</span>
                        <i class="fas fa-arrow-right"></i> -->
                    </a>
                    <!-- <a href="./about.php" class="btn-apri-glass">
                        <span>Our Philosophy</span>
                    </a> -->
                </div>
            </div>

            <!-- Right Column: Apricode 3D Sculptural Portal Showcase (Automated Continuous Venture Slider) -->
            <div class="hero-right-col">
                <div class="portal-sculpture-shell" id="portalShell">
                    <div class="portal-contour-1"></div>
                    <div class="portal-contour-2"></div>
                    <div class="portal-contour-3"></div>

                    <!-- Prev & Next Glass Navigation Arrows -->
                    <button class="portal-nav-arrow prev" id="portalPrev" aria-label="Previous Venture">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="portal-nav-arrow next" id="portalNext" aria-label="Next Venture">
                        <i class="fas fa-chevron-right"></i>
                    </button>

                    <div class="portal-viewport">
                        <!-- Slide Progress Fill Line (Cleanly contained within viewport with 24px border-radius) -->
                        <div class="portal-progress-bar">
                            <div class="portal-progress-fill" id="portalProgress"></div>
                        </div>

                        <!-- Slide Counter Badge -->
                        <div class="portal-slide-counter">
                            <span id="slideCurrent">01</span> / <span id="slideTotal">05</span>
                        </div>

                        <div class="portal-display-bg" id="displayBg" style="background-image: url('./assets/card_gold_diamonds.jpg');"></div>
                        <div class="portal-contour-1" style="inset: 6px; border-color: rgba(185, 228, 232, 0.25);"></div>
                        <div class="portal-display-content" id="displayContent">
                            <!-- <span class="portal-tag" id="displayTag">✦ LUXURY COMMODITIES & JEWELRY</span> -->
                            <h3 class="portal-title" id="displayTitle">Liyas Gold & Diamonds</h3>
                            <p class="portal-desc" id="displayDesc">
                                100% BIS hallmarked gold and certified diamond jewelry with transparent pricing and disciplined micro-savings schemes.
                            </p>
                            <div>
                                <!-- <a href="https://liyasgoldanddiamonds.com/" target="_blank" class="btn-apri-primary" id="displayLink" style="padding: 10px 24px; font-size: 0.88rem;"> -->
                                    <!-- <span>Explore Vertical</span>
                                    <i class="fas fa-arrow-right"></i> -->
                                <!-- </a> -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interactive Venture Selector Pills (Underneath Portal) -->
                <div class="portal-venture-pills" id="ventureTabs">
                    <button class="portal-tab-pill active" data-index="0">
                        <span class="pill-idx">01</span>
                        <span>Gold & Diamonds</span>
                    </button>
                    <button class="portal-tab-pill" data-index="1">
                        <span class="pill-idx">02</span>
                        <span>GD Edu Tech</span>
                    </button>
                    <button class="portal-tab-pill" data-index="2">
                        <span class="pill-idx">03</span>
                        <span>The Brand Weave</span>
                    </button>
                    <button class="portal-tab-pill" data-index="3">
                        <span class="pill-idx">04</span>
                        <span>Furniture & Electronics</span>
                    </button>
                    <button class="portal-tab-pill" data-index="4">
                        <span class="pill-idx">05</span>
                        <span>Liyas Water</span>
                    </button>
                </div>
            </div>

        </div>
    </section>

    <!-- ==========================================================================
         2. IMPACT STATS BAR (#EEEEEE & #B9E4E8)
         ========================================================================== -->
    <section class="stats-section-wrap">
        <div class="stats-glass-card">
            <div class="stat-col">
                <span class="stat-value">05+</span>
                <span class="stat-title">Business Ventures</span>
            </div>
            <div class="stat-col">
                <span class="stat-value">50,000+</span>
                <span class="stat-title">Trusted Customers</span>
            </div>
            <div class="stat-col">
                <span class="stat-value">100%</span>
                <span class="stat-title">COMMITMENT TO QUALITY</span>
            </div>
            <div class="stat-col">
                <span class="stat-value">01</span>
                <span class="stat-title">Shared Vision</span>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         3. CONTINUOUS RUNNING TICKER
         ========================================================================== -->
    <div class="marquee-section">
        <div class="marquee-track">
            <div class="marquee-block">
                <span class="marquee-node"><i class="fas fa-diamond"></i> CUSTOMER TRUST</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Venture Capital</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> EDUCATION & INNOVATION</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Sustainable Infrastructure</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Digital Innovation</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Generational Wealth</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Strategic Growth</span>
            </div>
            <div class="marquee-block">
                <span class="marquee-node"><i class="fas fa-diamond"></i> CUSTOMER TRUST</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Venture Capital</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> EDUCATION & INNOVATION</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Sustainable Infrastructure</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Digital Innovation</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Generational Wealth</span>
                <span class="marquee-node"><i class="fas fa-diamond"></i> Strategic Growth</span>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         4. ARCHITECTURAL BENTO GRID (Our Verticals)
         ========================================================================== -->
    <section class="bento-section" id="ventures">
        <div class="section-header-row">
            <div>
                <!-- <div class="apri-pill-tag"> -->
                    <!-- <span class="pill-dot"></span> -->
                    <!-- <span>Our Multi-Sector Portfolio</span> -->
                <!-- </div> -->
                <h2 class="section-title">
                   One Vision.<br>
                    <span class="apri-gradient-text">  Diverse Businesses.</span>
                </h2>
            </div>
            <!-- <div>
                <a href="./about.php" class="btn-apri-glass">
                    <span>View All Verticals</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div> -->
        </div>

        <div class="bento-cards-grid">
            
            <!-- Tile 1: Hero Bento (7 Cols, 2 Rows) - Liyas Gold & Diamonds -->
            <div class="bento-tile tile-col-7-row-2" onclick="window.open('https://liyasgoldanddiamonds.com/', '_blank')">
                <img src="./assets/card_gold_diamonds.jpg" alt="Liyas Gold & Diamonds" loading="lazy">
                <div class="bento-tile-overlay">
                    <div class="bento-tile-top">
                        <!-- <span class="bento-chip">✦ Precious Commodities & Jewelry</span> -->
                        <div class="bento-circle-btn"><i class="fas fa-arrow-up-right"></i></div>
                    </div>
                    <div class="bento-tile-bottom">
                        <h3>Liyas Gold & Diamonds</h3>
                        <!-- <p class="bento-tile-desc">100% BIS hallmarked gold and certified diamond jewelry with heritage bridal collections and flexible savings plans.</p> -->
                    </div>
                </div>
            </div>

            <!-- Tile 2: GD Edu Tech (5 Cols, 1 Row) -->
            <div class="bento-tile tile-col-5-row-1" onclick="window.open('https://gdedutech.com/', '_blank')">
                <img src="./assets/new2.jpg" alt="GD Edu Tech" loading="lazy">
                <div class="bento-tile-overlay">
                    <div class="bento-tile-top">
                        <!-- <span class="bento-chip">✦ EdTech & Skill Development</span> -->
                        <div class="bento-circle-btn"><i class="fas fa-arrow-up-right"></i></div>
                    </div>
                    <div class="bento-tile-bottom">
                        <h3>GD Edu Tech</h3>
                        <!-- <p class="bento-tile-desc">ISO & MSME certified industry training in Full Stack, Architecture, Design, and Digital Marketing.</p> -->
                    </div>
                </div>
            </div>

            <!-- Tile 3: The Brand Weave (5 Cols, 1 Row) -->
            <div class="bento-tile tile-col-5-row-1" onclick="window.open('https://thebrandweave.com/', '_blank')">
                <img src="./assets/card_brandweave.jpg" alt="The Brand Weave" loading="lazy">
                <div class="bento-tile-overlay">
                    <div class="bento-tile-top">
                        <!-- <span class="bento-chip">✦ Digital Studio & Marketing</span> -->
                        <div class="bento-circle-btn"><i class="fas fa-arrow-up-right"></i></div>
                    </div>
                    <div class="bento-tile-bottom">
                        <h3>The Brand Weave</h3>
                        <!-- <p class="bento-tile-desc">Full-service digital agency powering brand identities, SEO, performance marketing, and modern web applications.</p> -->
                    </div>
                </div>
            </div>

            <!-- Tile 4: Liyas Furniture and Electronics (6 Cols, 1 Row) -->
            <div class="bento-tile tile-col-6-row-1" onclick="window.open('https://www.liyaselectronicsandfurniture.com/', '_blank')">
                <img src="./assets/int.png" alt="Liyas Furniture and Electronics" loading="lazy">
                <div class="bento-tile-overlay">
                    <div class="bento-tile-top">
                        <!-- <span class="bento-chip">✦ Home Living & Electronics</span> -->
                        <div class="bento-circle-btn"><i class="fas fa-arrow-up-right"></i></div>
                    </div>
                    <div class="bento-tile-bottom">
                        <h3>Liyas Furniture & Electronics</h3>
                        <!-- <p class="bento-tile-desc">Comprehensive home living showroom featuring curated furniture, smart LED TVs, refrigerators, and household essentials.</p> -->
                    </div>
                </div>
            </div>

            <!-- Tile 5: Liyas Mineral Water (6 Cols, 1 Row) -->
            <div class="bento-tile tile-water tile-col-6-row-1" onclick="window.open('https://liyasinternational.com/', '_blank')">
                <img src="./assets/liyas-water.png" alt="Liyas Mineral Water" loading="lazy" style="object-position: center top !important;">
                <div class="bento-tile-overlay">
                    <div class="bento-tile-top">
                        <!-- <span class="bento-chip">✦ Packaged Mineral Water</span> -->
                        <div class="bento-circle-btn"><i class="fas fa-arrow-up-right"></i></div>
                    </div>
                    <div class="bento-tile-bottom">
                        <h3>Liyas Mineral Water</h3>
                        <!-- <p class="bento-tile-desc">Multi-stage RO & UV purified bottled drinking water with contact-less bottling and reliable doorstep delivery.</p> -->
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ==========================================================================
         5. PHILOSOPHY & PILLARS (#EEEEEE Container)
         ========================================================================== -->
    <section class="capabilities-section">
        <div class="capabilities-container">
            <!-- <div class="apri-pill-tag">
                <span class="pill-dot"></span>
                <span>OUR FOUNDATION</span>
            </div> -->
            <h2 class="section-title">
                Built on Trust.<br>
                <span class="apri-gradient-text"> Driven by Excellence</span>
            </h2>

            <div class="capabilities-grid">
                <div class="capability-box">
                    <div class="capability-num">01 / BUSINESS EXCELLENCE</div>
                    <h4>Quality Without Compromise</h4>
                    <p>We uphold high standards across every venture, delivering products and services built around quality, reliability and customer satisfaction.</p>
                </div>

                <div class="capability-box">
                    <div class="capability-num">02 / INNOVATION & GROWTH</div>
                    <h4>Growing Through Innovation</h4>
                    <p>We embrace new ideas, evolving opportunities and forward-thinking strategies to strengthen our businesses and create lasting value..</p>
                </div>

                <div class="capability-box">
                    <div class="capability-num">03 / TRUST & INTEGRITY</div>
                    <h4>Relationships That Last</h4>
                    <p>We believe lasting success comes from transparency, responsible practices and the trust we build with our customers, partners and communities.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         6. CURATED MILESTONES (Infinite Gallery Rail)
         ========================================================================== -->
    <section class="gallery-rail-section" id="gallery">
        <div style="max-width: 1560px; margin: 0 auto ; padding: 0 48px;">
            <!-- <div class="apri-pill-tag">
                <span class="pill-dot"></span>
                <span>Milestones & Moments</span>
            </div> -->
            <h2 class="section-title">
                Milestones That <br/><span class="apri-gradient-text"> Shape Our Journey</span>
            </h2>
        </div>

        <div class="gallery-rail-container">
            <div class="gallery-rail-track">
                <?php
                $galleryDir = __DIR__ . '/assets/gallery/';
                $galleryUrl = './assets/gallery/';
                $images = [];
                if (is_dir($galleryDir)) {
                    $images = array_values(array_filter(scandir($galleryDir), function ($file) use ($galleryDir) {
                        return !is_dir($galleryDir . $file) && preg_match('/\\.(jpg|jpeg|png|gif|webp)$/i', $file);
                    }));
                }

                if (!empty($images)):
                    $loopImages = array_merge($images, $images);
                    foreach ($loopImages as $img):
                ?>
                        <div class="gallery-rail-card">
                            <img src="<?php echo $galleryUrl . htmlspecialchars($img); ?>" alt="Ecosystem Milestone" loading="lazy">
                        </div>
                <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         7. MEDIA HUB & VIDEO GRID
         ========================================================================== -->
    <section class="media-section" id="media">
        <!-- <div class="apri-pill-tag">
            <span class="pill-dot"></span>
            <span>Inside the Ecosystem</span>
        </div> -->
        <h2 class="section-title">
         <span class="apri-gradient-text1">  Showcasing Our </span><br/>
            <span class="apri-gradient-text">Vision & Progress</span>
        </h2>

        <div class="media-grid">
            <div class="media-card">
                <div class="media-thumbnail" onclick="openVideoModal('NYHDu0_5afQ', 'Gee Dee Ventures Corporate Presentation')">
                    <img src="https://img.youtube.com/vi/NYHDu0_5afQ/maxresdefault.jpg" alt="Gee Dee Ventures Presentation" loading="lazy">
                    <div class="media-play-pill"><i class="fas fa-play"></i></div>
                </div>
                <div class="media-info">
                    <h6>Venture Roadmap & Strategy</h6>
                    <p>Corporate keynote & expansion thesis</p>
                </div>
            </div>

            <div class="media-card">
                <div class="media-thumbnail" onclick="openVideoModal('LfKhSRvn-Es', 'Ecosystem Insights')">
                    <img src="https://img.youtube.com/vi/LfKhSRvn-Es/hqdefault.jpg" alt="Ecosystem Insights" onerror="this.src='https://img.youtube.com/vi/LfKhSRvn-Es/mqdefault.jpg'" loading="lazy">
                    <div class="media-play-pill"><i class="fas fa-play"></i></div>
                </div>
                <div class="media-info">
                    <h6>Multi-Sector Growth</h6>
                    <p>New venture scaling & operational updates</p>
                </div>
            </div>

            <div class="media-card">
                <div class="media-thumbnail" onclick="openVideoModal('gnPM77ECZOM', 'Impact & Values')">
                    <img src="https://img.youtube.com/vi/gnPM77ECZOM/maxresdefault.jpg" alt="Impact & Values" loading="lazy">
                    <div class="media-play-pill"><i class="fas fa-play"></i></div>
                </div>
                <div class="media-info">
                    <h6>Sustainable Value Creation</h6>
                    <p>Ethical governance and community stewardship</p>
                </div>
            </div>
        </div>

        <!-- Video Modal -->
        <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content" style="background: rgba(14, 18, 32, 0.96); border: 2px solid rgba(185, 228, 232, 0.35); border-radius: 24px; overflow: hidden; box-shadow: 0 30px 80px rgba(0, 0, 0, 0.85), 0 0 40px rgba(185, 228, 232, 0.2);">
                    <div class="modal-header" style="border-bottom: 1px solid rgba(185, 228, 232, 0.2); padding: 18px 24px;">
                        <h5 class="modal-title" id="videoModalLabel" style="color: #FFFFFF; font-weight: 700;">Presentation</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="ratio ratio-16x9">
                            <iframe id="youtubeIframe" src="" title="Video Presentation" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         8. GRAND CTA BANNER (Color Combo: #EEEEEE & #B9E4E8)
         ========================================================================== -->
    <div class="cta-section">
        <div class="cta-grand-card">
            <div class="cta-layout">
                <div class="cta-content">
                    <!-- <div class="apri-pill-tag">
                        <span class="pill-dot"></span>
                        <span>BE PART OF OUR JOURNEY</span>
                    </div> -->
                    <h2>
                       Grow With Us<br>
                        <span class="apri-gradient-text">Build Something</span>
                        <span class="apri-gradient-text1"> Extraordinary</span>
                    </h2>
                    <div class="cta-desc-wrap">
                        <span class="cta-accent-bar"></span>
                        <p>
Discover the LIYAS ecosystem, explore our diverse businesses and connect with us to create meaningful opportunities through collaboration and shared growth.                        </p>
                    </div>
                    <div class="btn-row" style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <a href="./about.php" class="btn-apri-primary">
                            <i class="fa-solid fa-handshake"></i>
                            <span>About Us</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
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

    <!-- Agency Footer -->
    <?php include __DIR__ . '/../components/footer.php'; ?>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        /* ==========================================================================
           APRICODE SMOOTH SCROLL (LENIS) & GSAP ANIMATION ENGINE
           ========================================================================== */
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
                    gsap.ticker.add((time) => {
                        lenis.raf(time * 1000);
                    });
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
        } catch (e) {}

        // Handle incoming URL hash (e.g. index.php#contact or index.php#gallery) smoothly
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

        // Bind all local and relative anchor links to the smooth scroller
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

                    // Check if targeting the current page
                    const isCurrentPage = (
                        path === '' || 
                        path === './' || 
                        path === 'index.php' || 
                        path === './index.php' ||
                        path === window.location.pathname.split('/').pop()
                    );

                    if (isCurrentPage) {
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

        // GSAP Animations & Interactions
        document.addEventListener('DOMContentLoaded', function() {
            // High-Performance Cursor Follower (Centered and GPU Accelerated)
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

            // ==========================================================================
            // Automated Continuous Venture Slider (Cycles through the 5 ventures)
            // ==========================================================================
            const ventureSlides = [
                {
                    img: './assets/card_gold_diamonds.jpg',
                    // tag: '✦ LUXURY COMMODITIES & JEWELRY',
                    title: 'Liyas Gold & Diamonds',
                    desc: '100% BIS hallmarked gold and certified diamond jewelry with transparent pricing and disciplined micro-savings schemes.',
                    url: 'https://liyasgoldanddiamonds.com/'
                },
                {
                    img: './assets/new2.jpg',
                    // tag: '✦ EDTECH & SKILL DEVELOPMENT',
                    title: 'GD Edu Tech',
                    desc: 'ISO & MSME certified practical training in Full Stack Development, Architecture, Interior Design, Digital Marketing, and Media.',
                    url: 'https://gdedutech.com/'
                },
                {
                    img: './assets/card_brandweave.jpg',
                    // tag: '✦ DIGITAL STUDIO & MARKETING',
                    title: 'The Brand Weave',
                    desc: 'Full-service digital agency specializing in brand identity, SEO marketing, PPC advertising, and high-performance web development.',
                    url: 'https://thebrandweave.com/'
                },
                {
                    img: './assets/ef.jpg',
                    // tag: '✦ HOME LIVING & ELECTRONICS',
                    title: 'Liyas Furniture & Electronics',
                    desc: 'Comprehensive home living showroom featuring curated furniture collections, smart LED TVs, refrigerators, and modern household appliances.',
                    url: 'https://www.liyaselectronicsandfurniture.com/'
                },
                {
                    img: './assets/liyas.png',
                    // tag: '✦ PACKAGED MINERAL WATER',
                    title: 'Liyas Mineral Water',
                    desc: 'Premium multi-stage purified mineral water (RO, UV treated & mineral balanced) with contact-less bottling and reliable doorstep delivery.',
                    url: 'https://liyasinternational.com/'
                }
            ];

            let currentSlide = 0;
            const slideDuration = 4500; // 4.5 seconds per venture slide
            let isHovered = false;
            let progressTween = null;

            const displayBg = document.getElementById('displayBg');
            const displayContent = document.getElementById('displayContent');
            const displayTag = document.getElementById('displayTag');
            const displayTitle = document.getElementById('displayTitle');
            const displayDesc = document.getElementById('displayDesc');
            const displayLink = document.getElementById('displayLink');
            const progressFill = document.getElementById('portalProgress');
            const slideCounter = document.getElementById('slideCurrent');
            const slideTotal = document.getElementById('slideTotal');
            const pills = document.querySelectorAll('.portal-tab-pill');
            const portalShell = document.getElementById('portalShell');
            const ventureTabsWrap = document.getElementById('ventureTabs');

            if (slideTotal) {
                slideTotal.textContent = String(ventureSlides.length).padStart(2, '0');
            }

            function goToSlide(index, direction = 1) {
                currentSlide = (index + ventureSlides.length) % ventureSlides.length;
                const slide = ventureSlides[currentSlide];

                // Update counter badge
                if (slideCounter) {
                    slideCounter.textContent = String(currentSlide + 1).padStart(2, '0');
                }

                // Update active tab pill
                pills.forEach((p, idx) => {
                    if (idx === currentSlide) {
                        p.classList.add('active');
                    } else {
                        p.classList.remove('active');
                    }
                });

                // Smooth GSAP slide transition
                if (typeof gsap !== 'undefined' && displayBg) {
                    gsap.to(displayBg, {
                        opacity: 0.15,
                        scale: 1.08,
                        x: -direction * 35,
                        duration: 0.35,
                        ease: 'power2.in',
                        onComplete: () => {
                            displayBg.style.backgroundImage = `url('${slide.img}')`;
                            displayBg.style.backgroundPosition = (slide.img && slide.img.includes('liyas-water')) ? 'center top' : 'center center';
                            if (displayTag) displayTag.textContent = slide.tag;
                            if (displayTitle) displayTitle.textContent = slide.title;
                            if (displayDesc) displayDesc.textContent = slide.desc;
                            if (displayLink) displayLink.href = slide.url;

                            gsap.fromTo(displayBg, 
                                { opacity: 0.2, scale: 1.08, x: direction * 35 },
                                { opacity: 1, scale: 1, x: 0, duration: 0.65, ease: 'power2.out' }
                            );
                        }
                    });

                    if (displayContent) {
                        gsap.fromTo(displayContent.children,
                            { y: 15, opacity: 0 },
                            { y: 0, opacity: 1, stagger: 0.08, duration: 0.5, delay: 0.25, ease: 'power2.out' }
                        );
                    }
                } else {
                    if (displayBg) {
                        displayBg.style.backgroundImage = `url('${slide.img}')`;
                        displayBg.style.backgroundPosition = (slide.img && slide.img.includes('liyas-water')) ? 'center top' : 'center center';
                    }
                    if (displayTag) displayTag.textContent = slide.tag;
                    if (displayTitle) displayTitle.textContent = slide.title;
                    if (displayDesc) displayDesc.textContent = slide.desc;
                    if (displayLink) displayLink.href = slide.url;
                }

                startProgressTimer();
            }

            function startProgressTimer() {
                if (progressTween) progressTween.kill();

                if (progressFill && typeof gsap !== 'undefined') {
                    gsap.set(progressFill, { scaleX: 0, transformOrigin: 'left center' });
                    progressTween = gsap.to(progressFill, {
                        scaleX: 1,
                        duration: slideDuration / 1000,
                        ease: 'linear',
                        onComplete: () => {
                            if (!isHovered) {
                                goToSlide(currentSlide + 1, 1);
                            }
                        }
                    });
                }
            }

            // Start automated slider
            startProgressTimer();

            // Next & Prev Arrow Listeners
            const prevBtn = document.getElementById('portalPrev');
            const nextBtn = document.getElementById('portalNext');

            if (prevBtn) {
                prevBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    goToSlide(currentSlide - 1, -1);
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    goToSlide(currentSlide + 1, 1);
                });
            }

            // Interactive Tab Pills Click
            pills.forEach((pill, idx) => {
                pill.addEventListener('click', () => {
                    const direction = idx >= currentSlide ? 1 : -1;
                    goToSlide(idx, direction);
                });
            });

            // Pause on hover, resume on leave (and advance if elapsed)
            [portalShell, ventureTabsWrap].forEach(el => {
                if (!el) return;
                el.addEventListener('mouseenter', () => {
                    isHovered = true;
                    if (progressTween) progressTween.pause();
                });
                el.addEventListener('mouseleave', () => {
                    isHovered = false;
                    if (progressTween) {
                        if (progressTween.progress() >= 0.95) {
                            goToSlide(currentSlide + 1, 1);
                        } else {
                            progressTween.resume();
                        }
                    }
                });
            });

            // Mobile Touch Swipe Gestures for the Portal
            let touchStartX = 0;
            let touchEndX = 0;

            if (portalShell) {
                portalShell.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                }, { passive: true });

                portalShell.addEventListener('touchend', (e) => {
                    touchEndX = e.changedTouches[0].screenX;
                    const diffX = touchEndX - touchStartX;
                    if (Math.abs(diffX) > 40) {
                        if (diffX < 0) {
                            goToSlide(currentSlide + 1, 1); // Swipe left -> next
                        } else {
                            goToSlide(currentSlide - 1, -1); // Swipe right -> prev
                        }
                    }
                }, { passive: true });
            }

            // Safe GSAP Progressive Animations (NEVER blank - elements are 100% visible)
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                // Subtle entrance without hiding content
                gsap.from('.hero-left-col', {
                    y: 20,
                    duration: 0.8,
                    ease: 'power3.out',
                    clearProps: 'all'
                });

                gsap.from('.portal-sculpture-shell', {
                    scale: 0.96,
                    duration: 0.85,
                    ease: 'power3.out',
                    clearProps: 'all'
                });

                // Animated Number Counters for Stats
                ScrollTrigger.create({
                    trigger: '.stats-section-wrap',
                    start: 'top 85%',
                    once: true,
                    onEnter: () => {
                        const stats = [
                            { el: '.stat-col:nth-child(1) .stat-value', prefix: '0', target: 05, suffix: '+' },
                            { el: '.stat-col:nth-child(2) .stat-value', prefix: '', target: 50000, suffix: '+' },
                            { el: '.stat-col:nth-child(3) .stat-value', prefix: '', target: 100, suffix: '%' },
                            { el: '.stat-col:nth-child(4) .stat-value', prefix: '0', target: 01, suffix: '' }
                        ];

                        stats.forEach(s => {
                            const dom = document.querySelector(s.el);
                            if (!dom) return;
                            const obj = { val: 0 };
                            gsap.to(obj, {
                                val: s.target,
                                duration: 1.8,
                                ease: 'power2.out',
                                onUpdate: () => {
                                    if (s.isDecimal) {
                                        dom.textContent = s.prefix + obj.val.toFixed(1) + s.suffix;
                                    } else if (s.target >= 1000) {
                                        dom.textContent = s.prefix + Math.floor(obj.val).toLocaleString() + s.suffix;
                                    } else {
                                        dom.textContent = s.prefix + Math.floor(obj.val) + s.suffix;
                                    }
                                }
                            });
                        });
                    }
                });

                // Bento Cards Stagger (Subtle transform, no opacity zero trap)
                gsap.from('.bento-tile', {
                    scrollTrigger: {
                        trigger: '.bento-cards-grid',
                        start: 'top 85%',
                    },
                    y: 25,
                    stagger: 0.08,
                    duration: 0.7,
                    ease: 'power3.out',
                    clearProps: 'all'
                });

                // Capability Boxes
                gsap.from('.capability-box', {
                    scrollTrigger: {
                        trigger: '.capabilities-grid',
                        start: 'top 85%',
                    },
                    y: 25,
                    stagger: 0.1,
                    duration: 0.7,
                    ease: 'power3.out',
                    clearProps: 'all'
                });

                // Media Cards
                gsap.from('.media-card', {
                    scrollTrigger: {
                        trigger: '.media-grid',
                        start: 'top 85%',
                    },
                    y: 25,
                    stagger: 0.08,
                    duration: 0.7,
                    ease: 'power3.out',
                    clearProps: 'all'
                });

                // CTA Grand Card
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
        });

        // Modal Handlers
        function openLoginModal() {
            const overlay = document.getElementById('loginModal');
            if (overlay) {
                overlay.style.display = 'block';
                setTimeout(() => {
                    overlay.classList.add('active');
                    const modal = overlay.querySelector('.login-modal');
                    if (modal) modal.classList.add('active');
                }, 10);
            }
        }

        function closeLoginModal() {
            const overlay = document.getElementById('loginModal');
            if (overlay) {
                overlay.classList.remove('active');
                const modal = overlay.querySelector('.login-modal');
                if (modal) modal.classList.remove('active');
                setTimeout(() => {
                    overlay.style.display = 'none';
                }, 300);
            }
        }

        document.getElementById('loginModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeLoginModal();
        });

        // Video Modal Handler
        function openVideoModal(videoId, videoTitle) {
            const iframe = document.getElementById('youtubeIframe');
            const modalTitle = document.getElementById('videoModalLabel');
            if (modalTitle) modalTitle.textContent = videoTitle;
            if (iframe) iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1`;
            
            const modalEl = document.getElementById('videoModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
                modalEl.addEventListener('hidden.bs.modal', function() {
                    if (iframe) iframe.src = '';
                }, { once: true });
            }
        }
    </script>
</body>
</html>
