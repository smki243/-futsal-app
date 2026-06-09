<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Futsal Pro - Elite Management Platform</title>
        <link rel="stylesheet" href="{{ asset('css/futsal.css') }}">
        <script src="https://unpkg.com/lucide@latest"></script>
        <style>
            /* ============================================
               BASE & RESET
            ============================================ */
            * { box-sizing: border-box; }
            body { 
                background: #050505; 
                color: white; 
                margin: 0; 
                font-family: 'Outfit', 'Inter', sans-serif; 
                overflow-x: hidden;
                -webkit-font-smoothing: antialiased;
            }
            
            :root {
                --primary: #bfff00;
                --primary-glow: rgba(191, 255, 0, 0.4);
            }

            /* ============================================
               ANIMATIONS
            ============================================ */
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes shimmer {
                0% { background-position: -200% 0; }
                100% { background-position: 200% 0; }
            }
            @keyframes floatOrb {
                0% { transform: translate(0, 0) scale(1); }
                100% { transform: translate(15%, 15%) scale(1.1); }
            }
            @keyframes gridMove {
                0% { transform: perspective(1000px) rotateX(60deg) translateY(0) translateZ(-400px); }
                100% { transform: perspective(1000px) rotateX(60deg) translateY(60px) translateZ(-400px); }
            }
            @keyframes pulse {
                0%, 100% { box-shadow: 0 0 8px var(--primary); }
                50% { box-shadow: 0 0 20px var(--primary); }
            }

            .animate-fade-in { 
                animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards; 
                opacity: 0; 
            }
            .delay-1 { animation-delay: 0.2s; }
            .delay-2 { animation-delay: 0.4s; }
            .delay-3 { animation-delay: 0.6s; }

            /* ============================================
               NAVIGATION
            ============================================ */
            .nav-top { 
                position: fixed; 
                top: 0; left: 0; right: 0; 
                padding: 20px 48px; 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                z-index: 1000; 
                backdrop-filter: blur(20px); 
                -webkit-backdrop-filter: blur(20px);
                border-bottom: 1px solid rgba(255,255,255,0.05); 
                background: rgba(5,5,5,0.6); 
                transition: all 0.3s ease;
            }

            .nav-logo {
                color: white; 
                font-size: 22px; 
                margin: 0; 
                font-weight: 900; 
                letter-spacing: -1px;
                white-space: nowrap;
                flex-shrink: 0;
            }

            .nav-logo span {
                color: var(--primary);
            }

            .nav-links {
                display: flex;
                gap: 24px;
                align-items: center;
                flex-shrink: 0;
            }

            .login-link {
                color: #aaa; 
                text-decoration: none; 
                font-weight: 600; 
                transition: color 0.3s;
                font-size: 14px;
                white-space: nowrap;
            }

            .login-link:hover {
                color: white;
            }

            .nav-google-btn {
                padding: 10px 20px; 
                font-size: 13px; 
                display: flex; 
                align-items: center; 
                gap: 8px;
                background: rgba(255, 255, 255, 0.04);
                color: white;
                border: 1px solid rgba(255, 255, 255, 0.12);
                backdrop-filter: blur(20px);
                border-radius: 100px;
                text-decoration: none;
                font-weight: 700;
                transition: all 0.3s ease;
                white-space: nowrap;
            }

            .nav-google-btn:hover {
                background: rgba(255, 255, 255, 0.08);
                border-color: rgba(255, 255, 255, 0.3);
                transform: translateY(-2px);
            }

            .nav-google-text {
                display: inline;
            }

            /* ============================================
               HERO SECTION
            ============================================ */
            .hero { 
                min-height: 100vh; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                text-align: center; 
                position: relative; 
                overflow: hidden; 
                padding: 140px 20px 80px 20px;
            }

            .hero-bg { 
                position: absolute; inset: 0; z-index: 0; background: #000; 
            }
            .hero-bg::before {
                content: '';
                position: absolute;
                inset: 0;
                background: radial-gradient(circle at 50% 50%, rgba(191, 255, 0, 0.05) 0%, transparent 70%);
                z-index: 1;
            }
            .hero-bg::after {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(to bottom, transparent 0%, #050505 100%);
                z-index: 2;
            }
            
            /* Dynamic Glowing Orbs */
            .orb { 
                position: absolute; border-radius: 50%; 
                filter: blur(100px); opacity: 0.3; 
                animation: floatOrb 15s ease-in-out infinite alternate; 
                z-index: 1; 
            }
            .orb-1 { top: -10%; left: -10%; width: 50vw; height: 50vw; background: var(--primary); }
            .orb-2 { bottom: -20%; right: -10%; width: 60vw; height: 60vw; background: #00ff88; animation-delay: -5s; }

            /* Tech Grid Overlay */
            .grid-overlay {
                position: absolute; inset: 0; z-index: 2;
                background-image: 
                    linear-gradient(rgba(191, 255, 0, 0.05) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(191, 255, 0, 0.05) 1px, transparent 1px);
                background-size: 60px 60px;
                transform: perspective(1000px) rotateX(60deg) translateY(0) translateZ(-400px);
                animation: gridMove 40s linear infinite;
            }

            .hero-content { 
                position: relative; z-index: 10; 
                max-width: 1000px; 
                width: 100%;
                padding: 0;
            }

            /* Badge */
            .hero-badge {
                display: inline-flex; 
                align-items: center; 
                gap: 8px; 
                padding: 10px 24px; 
                background: rgba(255, 255, 255, 0.05); 
                color: #fff; 
                border-radius: 100px; 
                font-weight: 700; 
                font-size: 13px; 
                margin-bottom: 40px; 
                border: 1px solid rgba(255, 255, 255, 0.1); 
                backdrop-filter: blur(10px); 
                letter-spacing: 1px;
            }

            .hero-badge-dot {
                width: 8px; height: 8px; 
                border-radius: 50%; 
                background: var(--primary); 
                animation: pulse 2s ease-in-out infinite;
                flex-shrink: 0;
            }
            
            /* Hero Typography */
            .hero-title { 
                font-size: clamp(48px, 8vw, 96px); 
                font-weight: 900; 
                margin: 0; 
                line-height: 0.95; 
                letter-spacing: -3px; 
                text-transform: uppercase; 
                font-family: 'Outfit'; 
            }

            .hero-title span { 
                background: linear-gradient(135deg, var(--primary) 0%, #00ff88 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                display: block;
            }

            .hero-desc { 
                font-size: clamp(16px, 2.5vw, 24px); 
                color: #a0a0a0; 
                margin: 32px auto 48px auto; 
                max-width: 750px; 
                line-height: 1.6; 
                font-weight: 300;
                padding: 0 10px;
            }

            /* ============================================
               BUTTONS
            ============================================ */
            .btn-group { 
                display: flex; 
                gap: 20px; 
                justify-content: center; 
                flex-wrap: wrap;
                padding: 0 10px;
            }

            .btn-premium {
                padding: 18px 42px; 
                font-size: 16px; 
                font-weight: 800; 
                border-radius: 100px;
                text-decoration: none; 
                transition: all 0.4s cubic-bezier(0.2, 1, 0.3, 1);
                display: inline-flex; 
                align-items: center; 
                gap: 12px; 
                text-transform: uppercase; 
                letter-spacing: 1px;
                white-space: nowrap;
            }

            .btn-glow {
                background: var(--primary);
                color: #000;
                box-shadow: 0 10px 40px var(--primary-glow);
            }
            .btn-glow:hover {
                transform: translateY(-5px) scale(1.02);
                box-shadow: 0 20px 60px var(--primary-glow);
            }
            .btn-glass {
                background: rgba(255, 255, 255, 0.03);
                color: white;
                border: 1px solid rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(20px);
            }
            .btn-glass:hover {
                background: rgba(255, 255, 255, 0.08);
                border-color: rgba(255, 255, 255, 0.3);
                transform: translateY(-5px);
            }

            /* ============================================
               STATS ROW
            ============================================ */
            .stats-row { 
                margin-top: 80px; 
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 0;
                padding: 48px 0 0 0; 
                border-top: 1px solid rgba(255,255,255,0.08);
                width: 100%;
            }

            .stat-block { 
                text-align: center;
                padding: 16px 8px;
                position: relative;
            }

            .stat-block:not(:last-child)::after {
                content: '';
                position: absolute;
                right: 0;
                top: 20%;
                height: 60%;
                width: 1px;
                background: rgba(255,255,255,0.08);
            }

            .stat-number { 
                font-size: clamp(32px, 5vw, 52px); 
                font-weight: 900; 
                color: white; 
                margin-bottom: 4px;
                line-height: 1;
            }

            .stat-label { 
                color: #555; 
                font-size: 12px; 
                font-weight: 600; 
                text-transform: uppercase; 
                letter-spacing: 2px;
            }

            /* ============================================
               FEATURES SECTION
            ============================================ */
            .features-section {
                background: #050505;
                padding: 120px 0;
                position: relative;
            }

            .features-container {
                max-width: 1400px;
                margin: 0 auto;
                padding: 0 40px;
            }

            .features-header {
                text-align: center;
                margin-bottom: 80px;
                max-width: 800px;
                margin-inline: auto;
                padding: 0 20px;
            }

            .features-title {
                color: white;
                font-size: clamp(36px, 5vw, 64px);
                font-weight: 900;
                margin: 0 0 20px 0;
                letter-spacing: -2px;
                font-family: 'Outfit';
                line-height: 1.05;
            }

            .features-subtitle {
                color: #555;
                font-size: clamp(16px, 2vw, 22px);
                line-height: 1.6;
                font-weight: 300;
                margin: 0;
            }

            .features-grid { 
                display: grid; 
                grid-template-columns: repeat(3, 1fr); 
                gap: 32px; 
            }

            .feature-card {
                background: rgba(255, 255, 255, 0.02);
                padding: 48px 36px;
                border-radius: 32px;
                border: 1px solid rgba(255, 255, 255, 0.06);
                backdrop-filter: blur(40px);
                transition: all 0.4s cubic-bezier(0.2, 1, 0.3, 1);
                position: relative;
                overflow: hidden;
            }

            .feature-card::before {
                content: '';
                position: absolute;
                top: 0; left: 0; right: 0;
                height: 1px;
                background: linear-gradient(90deg, transparent, rgba(191,255,0,0.3), transparent);
                opacity: 0;
                transition: opacity 0.4s;
            }

            .feature-card:hover {
                transform: translateY(-10px);
                background: rgba(255, 255, 255, 0.04);
                border-color: rgba(191, 255, 0, 0.15);
                box-shadow: 0 30px 60px rgba(0,0,0,0.5);
            }

            .feature-card:hover::before {
                opacity: 1;
            }

            .icon-wrapper {
                width: 72px; height: 72px; border-radius: 20px;
                background: linear-gradient(135deg, rgba(191, 255, 0, 0.12), rgba(191, 255, 0, 0.02));
                color: var(--primary);
                display: flex; align-items: center; justify-content: center;
                margin-bottom: 32px;
            }

            .feature-card h3 { 
                color: white; 
                font-size: 22px; 
                margin: 0 0 12px 0; 
                font-weight: 800; 
            }

            .feature-card p { 
                color: #888; 
                line-height: 1.7; 
                font-size: 15px; 
                margin: 0; 
            }

            /* ============================================
               FOOTER
            ============================================ */
            .site-footer {
                background: #000;
                padding: 80px 20px;
                border-top: 1px solid rgba(255,255,255,0.05);
                text-align: center;
            }

            .footer-logo {
                color: white;
                font-size: 28px;
                margin: 0 0 16px 0;
                font-weight: 900;
                letter-spacing: -1px;
                font-family: 'Outfit';
            }

            .footer-logo span {
                color: var(--primary);
            }

            .footer-copy {
                color: #333;
                font-size: 13px;
                margin: 0;
                letter-spacing: 1px;
                font-weight: 500;
            }

            /* ============================================
               RESPONSIVE - TABLET (max-width: 1024px)
            ============================================ */
            @media (max-width: 1024px) {
                .features-grid {
                    grid-template-columns: 1fr 1fr;
                }

                .feature-card:last-child {
                    grid-column: span 2;
                }
            }

            /* ============================================
               RESPONSIVE - MOBILE (max-width: 768px)
            ============================================ */
            @media (max-width: 768px) {
                .nav-top {
                    padding: 14px 20px;
                }

                .nav-logo {
                    font-size: 20px;
                }

                .nav-links {
                    gap: 14px;
                }

                .nav-google-text {
                    display: none;
                }

                .nav-google-btn {
                    padding: 8px 12px;
                    font-size: 0;
                    gap: 0;
                }

                .nav-google-btn svg {
                    width: 20px;
                    height: 20px;
                }

                .hero {
                    padding: 120px 20px 60px 20px;
                    min-height: 100svh;
                }

                .hero-badge {
                    font-size: 11px;
                    padding: 8px 16px;
                    gap: 6px;
                    margin-bottom: 28px;
                    letter-spacing: 0.5px;
                }

                .hero-title {
                    letter-spacing: -2px;
                }

                .hero-desc {
                    margin: 24px auto 36px auto;
                    padding: 0;
                }

                .btn-group {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 14px;
                    padding: 0;
                }

                .btn-premium {
                    padding: 16px 28px;
                    font-size: 14px;
                    justify-content: center;
                    gap: 10px;
                }

                .stats-row {
                    margin-top: 48px;
                    padding-top: 32px;
                }

                .stat-label {
                    font-size: 10px;
                    letter-spacing: 1px;
                }

                /* Features - Horizontal Swipe on Mobile */
                .features-section {
                    padding: 80px 0;
                }

                .features-container {
                    padding: 0 20px;
                }

                .features-header {
                    margin-bottom: 48px;
                    padding: 0;
                }

                .features-grid {
                    display: flex;
                    gap: 16px;
                    overflow-x: auto;
                    scroll-snap-type: x mandatory;
                    -webkit-overflow-scrolling: touch;
                    padding: 0 20px 20px 20px;
                    margin: 0 -20px;
                    /* Hide scrollbar for cleaner look */
                    scrollbar-width: none;
                    -ms-overflow-style: none;
                }

                .features-grid::-webkit-scrollbar {
                    display: none;
                }

                .feature-card {
                    min-width: 280px;
                    max-width: 320px;
                    flex-shrink: 0;
                    scroll-snap-align: center;
                    padding: 36px 28px;
                    border-radius: 24px;
                }

                .feature-card:last-child {
                    grid-column: unset;
                }

                .icon-wrapper {
                    width: 56px;
                    height: 56px;
                    border-radius: 16px;
                    margin-bottom: 24px;
                }

                .feature-card h3 {
                    font-size: 20px;
                }

                .feature-card p {
                    font-size: 14px;
                }

                /* Swipe Indicator */
                .swipe-indicator {
                    display: flex;
                }

                .site-footer {
                    padding: 60px 20px;
                }

                .footer-logo {
                    font-size: 24px;
                }

                .footer-copy {
                    font-size: 11px;
                }
            }

            /* ============================================
               RESPONSIVE - SMALL MOBILE (max-width: 400px)
            ============================================ */
            @media (max-width: 400px) {
                .nav-top {
                    padding: 12px 16px;
                }

                .nav-logo {
                    font-size: 18px;
                }

                .nav-links {
                    gap: 10px;
                }

                .login-link {
                    font-size: 13px;
                }

                .hero {
                    padding: 110px 16px 50px 16px;
                }

                .hero-badge {
                    font-size: 10px;
                    padding: 7px 14px;
                }

                .hero-title {
                    letter-spacing: -1px;
                }

                .btn-premium {
                    padding: 14px 24px;
                    font-size: 13px;
                }

                .feature-card {
                    min-width: 260px;
                }
            }

            /* Swipe indicator - hidden on desktop */
            .swipe-indicator {
                display: none;
                justify-content: center;
                align-items: center;
                gap: 8px;
                margin-top: 20px;
                color: #444;
                font-size: 12px;
                font-weight: 500;
                letter-spacing: 1px;
                text-transform: uppercase;
            }

            .swipe-dots {
                display: flex;
                gap: 6px;
                justify-content: center;
                margin-top: 16px;
            }

            .swipe-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: rgba(255,255,255,0.15);
                transition: all 0.3s ease;
            }

            .swipe-dot.active {
                width: 20px;
                border-radius: 3px;
                background: var(--primary);
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="nav-top">
            <h1 class="nav-logo">
                FUTSAL<span>PRO</span>
            </h1>
            <div class="nav-links">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-premium btn-glow" style="padding: 12px 24px; font-size: 14px;">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="login-link">Log In</a>
                    <a href="{{ route('auth.google') }}" class="nav-google-btn">
                        <svg width="16" height="16" viewBox="0 0 48 48">
                            <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                            <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                            <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                            <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                        </svg>
                        <span class="nav-google-text">Google Login</span>
                    </a>
                @endauth
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-bg"></div>
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>
            <div class="grid-overlay"></div>
            
            <div class="hero-content">
                <div class="hero-badge animate-fade-in">
                    <div class="hero-badge-dot"></div>
                    THE FUTURE OF FUTSAL MANAGEMENT
                </div>
                
                <h1 class="hero-title animate-fade-in delay-1">DOMINATE THE COURT.<span>WE HANDLE THE REST.</span></h1>
                
                <p class="hero-desc animate-fade-in delay-2">Elevate your team with professional-grade analytics, seamless scheduling, and transparent financial management. Designed for the elite.</p>
                
                <div class="btn-group animate-fade-in delay-3">
                    <a href="{{ route('auth.google') }}" class="btn-premium btn-glow">
                        <svg width="22" height="22" viewBox="0 0 48 48">
                            <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                            <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                            <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                            <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                        </svg>
                        Get Started
                    </a>
                    <a href="{{ route('player_registrations.create') }}" class="btn-premium btn-glass">
                        <i data-lucide="user-plus" size="22"></i> Join Team
                    </a>
                </div>

                <div class="stats-row animate-fade-in delay-3">
                    <div class="stat-block">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Active Players</div>
                    </div>
                    <div class="stat-block">
                        <div class="stat-number">150+</div>
                        <div class="stat-label">Sessions</div>
                    </div>
                    <div class="stat-block">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Security</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section" id="features">
            <div class="features-container">
                <div class="features-header">
                    <h2 class="features-title">ENGINEERED FOR EXCELLENCE</h2>
                    <p class="features-subtitle">Professional tools for modern coaches and team managers. Simplified.</p>
                </div>

                <div class="features-grid" id="featuresGrid">
                    <div class="feature-card">
                        <div class="icon-wrapper"><i data-lucide="shield-check" size="36"></i></div>
                        <h3>Pro Scheduling</h3>
                        <p>Advanced matchmaking and automated session management. Focus on training, not logistics.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="icon-wrapper"><i data-lucide="trending-up" size="36"></i></div>
                        <h3>Deep Analytics</h3>
                        <p>Track attendance, performance ratings, and growth metrics with detailed visual charts.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="icon-wrapper"><i data-lucide="credit-card" size="36"></i></div>
                        <h3>Smart Treasury</h3>
                        <p>Integrated payment processing and comprehensive expense tracking for 100% transparency.</p>
                    </div>
                </div>

                <!-- Swipe indicator for mobile -->
                <div class="swipe-indicator">
                    <i data-lucide="move-horizontal" size="14"></i>
                    <span>Geser untuk lihat lebih</span>
                </div>
                <div class="swipe-dots" id="swipeDots">
                    <div class="swipe-dot active"></div>
                    <div class="swipe-dot"></div>
                    <div class="swipe-dot"></div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="site-footer">
            <h2 class="footer-logo">
                FUTSAL<span>PRO</span>
            </h2>
            <p class="footer-copy">&copy; 2026 ELITE MANAGEMENT PLATFORM. ALL RIGHTS RESERVED.</p>
        </footer>

        <script>
            lucide.createIcons();
            
            // Intersection Observer for Scroll Animations
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.feature-card').forEach(el => observer.observe(el));

            // Swipe dots indicator for features on mobile
            const featuresGrid = document.getElementById('featuresGrid');
            const dots = document.querySelectorAll('.swipe-dot');

            if (featuresGrid && dots.length) {
                featuresGrid.addEventListener('scroll', () => {
                    const scrollLeft = featuresGrid.scrollLeft;
                    const cardWidth = featuresGrid.querySelector('.feature-card')?.offsetWidth || 280;
                    const gap = 16;
                    const index = Math.round(scrollLeft / (cardWidth + gap));
                    
                    dots.forEach((dot, i) => {
                        dot.classList.toggle('active', i === index);
                    });
                });
            }
        </script>
    </body>
</html>
