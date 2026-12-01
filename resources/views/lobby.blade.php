@extends('layouts.app')

@section('title', 'Gaming Lobby - red247.online | Casino, Crash, Lottery & Sports')

@section('styles')
<style>
    /* Lobby Custom Styling */
    .lobby-hero {
        background: radial-gradient(circle at 85% 15%, rgba(225, 29, 72, 0.22), transparent 45%),
                    radial-gradient(circle at 15% 85%, rgba(56, 189, 248, 0.2), transparent 45%),
                    radial-gradient(circle at 50% 50%, rgba(236, 72, 153, 0.12), transparent 50%),
                    linear-gradient(135deg, #050811 0%, #0b1325 50%, #070e1c 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 26px;
        position: relative;
        overflow: hidden;
        color: #ffffff;
        box-shadow: 0 16px 50px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.1);
    }
    .lobby-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: 
            linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 36px 36px;
        pointer-events: none;
    }
    .hero-badge-vip {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #000;
        font-weight: 800;
        font-size: 0.75rem;
        padding: 6px 16px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 18px rgba(245, 158, 11, 0.45);
        letter-spacing: 0.5px;
    }
    .hero-stat-pill {
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .hero-stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
    }

    /* Hero Spotlight 2x2 Arena Cards */
    .hero-arena-card {
        border-radius: 18px;
        padding: 14px 16px;
        color: #ffffff;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        min-height: 142px;
        transition: all 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(14px);
    }
    .hero-arena-card:hover {
        transform: translateY(-4px) scale(1.02);
        color: #ffffff;
    }
    .hero-arena-card::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    }

    /* Category Pill Selector */
    .category-scroll-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 6px;
        scrollbar-width: none;
    }
    .category-scroll-wrap::-webkit-scrollbar {
        display: none;
    }
    .category-btn {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 10px 20px;
        border-radius: 50px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        text-decoration: none;
    }
    .category-btn:hover {
        background: #f8fafc;
        color: #0f172a;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .category-btn.active {
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff;
        border-color: #38bdf8;
        box-shadow: 0 6px 18px rgba(2, 132, 199, 0.35);
        transform: translateY(-2px);
    }
    .category-btn .category-count {
        background: rgba(0, 0, 0, 0.08);
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.75rem;
    }
    .category-btn.active .category-count {
        background: rgba(255, 255, 255, 0.25);
        color: #fff;
    }

    /* ========================================================
       ULTRA-PREMIUM CASINO GAME CARDS (AESTHETICS & MICRO-ANIMATIONS)
       ======================================================== */
    .game-card-wrapper {
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.25s ease;
    }

    .luxury-game-card {
        background: linear-gradient(180deg, #0e172a 0%, #070d1c 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 24px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.12);
        transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        isolation: isolate;
    }

    .luxury-game-card:hover {
        transform: translateY(-8px) scale(1.012);
        border-color: rgba(255, 255, 255, 0.28);
        box-shadow: 0 24px 50px -8px rgba(0, 0, 0, 0.65), 
                    0 0 35px -5px var(--card-accent, rgba(2, 132, 199, 0.35)),
                    inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }

    /* Ambient Spotlight behind Header */
    .card-art-banner {
        padding: 22px 20px 18px;
        position: relative;
        overflow: hidden;
        color: #ffffff;
        min-height: 172px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .card-art-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: 
            radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px);
        background-size: 16px 16px;
        opacity: 0.35;
        pointer-events: none;
        z-index: 1;
    }

    .card-art-banner::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 55px;
        background: linear-gradient(to top, #0e172a, transparent);
        pointer-events: none;
        z-index: 1;
    }

    /* Shimmer Sweep Animation on Card Hover */
    .luxury-game-card .card-shimmer-sweep {
        position: absolute;
        top: 0;
        left: -150%;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            115deg,
            transparent 20%,
            rgba(255, 255, 255, 0.06) 45%,
            rgba(255, 255, 255, 0.16) 50%,
            rgba(255, 255, 255, 0.06) 55%,
            transparent 80%
        );
        transform: skewX(-20deg);
        pointer-events: none;
        z-index: 5;
        transition: left 0.75s ease;
    }
    .luxury-game-card:hover .card-shimmer-sweep {
        left: 150%;
    }

    /* Status Badges in Art Banner */
    .game-status-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        padding: 4px 11px;
        border-radius: 50px;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }
    .game-status-chip.is-live {
        background: rgba(225, 29, 72, 0.35);
        border: 1px solid rgba(244, 63, 94, 0.6);
        color: #fff;
    }
    .game-status-chip.is-live-success {
        background: rgba(16, 185, 129, 0.35);
        border: 1px solid rgba(52, 211, 153, 0.6);
        color: #fff;
    }
    .game-status-chip.is-upcoming {
        background: rgba(100, 116, 139, 0.35);
        border: 1px solid rgba(148, 163, 184, 0.4);
        color: #e2e8f0;
    }

    .game-cat-chip {
        font-size: 0.68rem;
        font-weight: 700;
        color: #e2e8f0;
        background: rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        padding: 4px 10px;
        border-radius: 50px;
        letter-spacing: 0.4px;
    }

    /* 3D Floating Icon */
    .game-3d-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.28) 0%, rgba(255, 255, 255, 0.08) 100%);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35), inset 0 1px 1px rgba(255, 255, 255, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.85rem;
        color: #ffffff;
        margin-bottom: 12px;
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
    }
    .luxury-game-card:hover .game-3d-icon-box {
        transform: scale(1.12) rotate(4deg);
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.45), 0 0 20px var(--card-accent, rgba(255,255,255,0.3));
    }

    .game-card-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 1.25rem;
        color: #ffffff;
        margin-bottom: 0;
        letter-spacing: -0.3px;
        line-height: 1.2;
        text-shadow: 0 2px 8px rgba(0,0,0,0.4);
    }

    /* Content Area below Banner */
    .card-content-area {
        padding: 16px 20px 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex-grow: 1;
        background: linear-gradient(180deg, #0e172a 0%, #070d1c 100%);
        z-index: 2;
    }

    .game-card-desc {
        font-size: 0.82rem;
        color: #94a3b8;
        line-height: 1.45;
        margin-bottom: 12px;
        min-height: 38px;
    }

    /* Tag Pills */
    .game-tags-list {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .game-tag-pill {
        font-size: 0.68rem;
        font-weight: 700;
        color: #cbd5e1;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 50px;
        padding: 3px 9px;
        display: inline-flex;
        align-items: center;
        letter-spacing: 0.3px;
    }

    /* Metrics Bar (Payout & Online) */
    .game-metrics-bar {
        background: rgba(255, 255, 255, 0.035);
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 14px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        backdrop-filter: blur(8px);
    }
    .metric-label {
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.6px;
        color: #64748b;
        text-transform: uppercase;
        display: block;
        margin-bottom: 2px;
    }
    .payout-badge {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.82rem;
        font-weight: 800;
        color: #38bdf8;
        text-shadow: 0 0 10px rgba(56, 189, 248, 0.35);
        display: block;
    }
    .players-online-count {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
    }

    /* Radar Beacon Animation */
    .live-radar-dot {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 10px #10b981;
        animation: radarPulse 1.8s infinite;
    }
    @keyframes radarPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1.1); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    /* Premium Action Buttons */
    .btn-luxury-play {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 11px 20px;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        font-weight: 800;
        font-size: 0.85rem;
        letter-spacing: 0.8px;
        text-decoration: none;
        position: relative;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
        transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-luxury-play:hover {
        transform: translateY(-2px);
        color: #ffffff;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45), 0 0 25px var(--card-accent, rgba(255,255,255,0.4));
        border-color: rgba(255, 255, 255, 0.5);
    }
    .btn-luxury-play .btn-icon-arrow {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        transition: transform 0.25s ease, background 0.25s ease;
    }
    .btn-luxury-play:hover .btn-icon-arrow {
        transform: translateX(4px);
        background: rgba(255, 255, 255, 0.35);
    }

    .btn-luxury-next {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 11px 20px;
        border-radius: 50px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(217, 119, 6, 0.15) 100%);
        border: 1px solid rgba(245, 158, 11, 0.5);
        color: #fbbf24;
        font-weight: 800;
        font-size: 0.82rem;
        letter-spacing: 0.6px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(245, 158, 11, 0.15);
    }
    .btn-luxury-next:hover {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.3) 0%, rgba(217, 119, 6, 0.25) 100%);
        color: #fef08a;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.3);
    }

    .btn-luxury-disabled {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 11px 20px;
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #64748b;
        font-weight: 700;
        font-size: 0.82rem;
        letter-spacing: 0.6px;
        cursor: not-allowed;
    }

    /* Live Big Winners Ticker Bar with Smooth Auto-Marquee */
    .winners-ticker-bar {
        background: linear-gradient(135deg, #090e1a 0%, #111a2f 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 12px 18px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 16px;
        overflow: hidden;
        box-shadow: 0 6px 22px rgba(0,0,0,0.25);
        position: relative;
    }
    .ticker-badge {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #000;
        font-weight: 800;
        font-size: 0.72rem;
        padding: 5px 12px;
        border-radius: 50px;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 10px rgba(245, 158, 11, 0.4);
        flex-shrink: 0;
        z-index: 2;
    }
    .ticker-marquee-wrapper {
        overflow: hidden;
        white-space: nowrap;
        flex-grow: 1;
        position: relative;
    }
    .ticker-scroll-content {
        display: inline-flex;
        align-items: center;
        gap: 28px;
        animation: tickerScroll 35s linear infinite;
    }
    .winners-ticker-bar:hover .ticker-scroll-content {
        animation-play-state: paused;
    }
    @keyframes tickerScroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .ticker-item {
        font-size: 0.82rem;
        color: #cbd5e1;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .ticker-win-amt {
        color: #10b981;
        font-weight: 800;
        font-family: 'JetBrains Mono', monospace;
    }

    /* Search input in Lobby */
    .search-game-box {
        position: relative;
        min-width: 240px;
    }
    .search-game-box input {
        border-radius: 50px;
        padding: 8px 16px 8px 38px;
        font-size: 0.85rem;
        border: 1px solid #cbd5e1;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }
    .search-game-box i {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.85rem;
    }
</style>
@endsection

@section('content')
<div class="container-xl py-4">

    <!-- 1. Hero Showcase Banner -->
    <div class="lobby-hero p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <!-- Left Hero Content -->
            <div class="col-lg-6">
                <div class="hero-badge-vip mb-3">
                    <i class="fa-solid fa-crown text-dark"></i>
                    <span>PREMIER GAMING ARENA • 100% PROBABLY FAIR</span>
                </div>
                <h1 class="display-6 fw-bold mb-3 text-white" style="letter-spacing: -0.5px; line-height: 1.15;">
                    Real-Time Casino, Multiplier Crash & Lottery
                </h1>
                <p class="lead text-light opacity-80 fs-6 mb-4" style="max-width: 520px;">
                    Play India's favorite high-multiplier games with automated fair round settlements, instant UPI deposits, and direct bank withdrawals.
                </p>

                <!-- Hero Action Buttons -->
                <div class="d-flex align-items-center gap-3 flex-wrap mb-4">
                    <a href="#gamesSection" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: none;">
                        <i class="fa-solid fa-gamepad me-1"></i> Browse All Games
                    </a>
                    @auth
                        <a href="{{ route('wallet.deposit') }}" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                            <i class="fa-solid fa-plus-circle me-1"></i> Deposit Balance
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-success rounded-pill px-4 py-2 fw-bold text-white shadow-sm" style="background: #25D366; border: none;" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-whatsapp me-1"></i> Register on WhatsApp
                        </a>
                    @endauth
                </div>

                <!-- Platform Live Trust Metrics -->
                <div class="row g-2 pt-2" style="max-width: 540px;">
                    <div class="col-6 col-sm-3">
                        <div class="hero-stat-pill">
                            <div class="hero-stat-icon text-warning" style="background: rgba(245, 158, 11, 0.15);">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div>
                                <div class="fw-bold font-monospace fs-6 mb-0 text-white">15.8K+</div>
                                <div class="text-white-50" style="font-size: 0.68rem;">Active Players</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="hero-stat-pill">
                            <div class="hero-stat-icon text-success" style="background: rgba(16, 185, 129, 0.15);">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div>
                                <div class="fw-bold font-monospace fs-6 mb-0 text-white">30s</div>
                                <div class="text-white-50" style="font-size: 0.68rem;">Instant UPI</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="hero-stat-pill">
                            <div class="hero-stat-icon text-info" style="background: rgba(56, 189, 248, 0.15);">
                                <i class="fa-solid fa-trophy"></i>
                            </div>
                            <div>
                                <div class="fw-bold font-monospace fs-6 mb-0 text-white">₹2.8M+</div>
                                <div class="text-white-50" style="font-size: 0.68rem;">Daily Payout</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="hero-stat-pill">
                            <div class="hero-stat-icon text-danger" style="background: rgba(225, 29, 72, 0.15);">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div>
                                <div class="fw-bold font-monospace fs-6 mb-0 text-white">100%</div>
                                <div class="text-white-50" style="font-size: 0.68rem;">Probably Fair</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Hero: Featured Live Game Arenas (2x2 Grid) -->
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-white-50 small fw-bold text-uppercase tracking-wider">
                        <i class="fa-solid fa-fire text-danger me-1"></i> HOT LIVE ARENAS
                    </span>
                    <span class="badge bg-danger rounded-pill px-2 py-0 fw-bold" style="font-size: 0.68rem;">REAL-TIME MULTIPLIERS</span>
                </div>

                <div class="row g-3">
                    <!-- 1. AVIATOR CRASH (NOW LIVE & SPOTLIGHTED!) -->
                    <div class="col-sm-6">
                        @if($setting->isGameActive('aviator'))
                            <a href="{{ route('aviator.index') }}" class="hero-arena-card" style="border: 1px solid rgba(225, 29, 72, 0.45); background: linear-gradient(145deg, rgba(225, 29, 72, 0.18) 0%, rgba(15, 23, 42, 0.9) 100%); box-shadow: 0 8px 24px rgba(225, 29, 72, 0.22);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; background: linear-gradient(135deg, #e11d48, #f43f5e); font-size: 1.25rem; box-shadow: 0 4px 14px rgba(225, 29, 72, 0.4);">
                                        <i class="fa-solid fa-plane-departure"></i>
                                    </div>
                                    <span class="badge bg-danger rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem; animation: pulseDot 2s infinite;">
                                        🔥 LIVE CRASH
                                    </span>
                                </div>
                                <div>
                                    <div class="fw-bold fs-6 text-white mb-0">Aviator Crash</div>
                                    <div class="small text-danger fw-bold font-monospace">Up to 1,000X Multiplier</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-white border-opacity-10">
                                    <span class="text-white-50 small font-monospace" style="font-size: 0.72rem;">5,840+ Playing</span>
                                    <span class="btn btn-sm btn-danger rounded-pill px-3 py-1 fw-bold text-white shadow-sm" style="font-size: 0.75rem; background: linear-gradient(135deg, #e11d48, #be123c);">
                                        PLAY NOW &rarr;
                                    </span>
                                </div>
                            </a>
                        @else
                            <div class="hero-arena-card opacity-50" style="cursor: not-allowed; border: 1px solid rgba(148, 163, 184, 0.3); background: linear-gradient(145deg, rgba(51, 65, 85, 0.4) 0%, rgba(15, 23, 42, 0.9) 100%);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; background: #475569; font-size: 1.25rem;">
                                        <i class="fa-solid fa-plane-departure"></i>
                                    </div>
                                    <span class="badge bg-secondary rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">INACTIVE</span>
                                </div>
                                <div>
                                    <div class="fw-bold fs-6 text-white mb-0">Aviator Crash</div>
                                    <div class="small text-white-50 fw-bold font-monospace">Currently Disabled</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-white border-opacity-10">
                                    <span class="text-white-50 small font-monospace" style="font-size: 0.72rem;">Paused</span>
                                    <span class="badge bg-secondary rounded-pill px-3 py-1 fw-bold">UNAVAILABLE</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- 2. WINGO COLOR GAME -->
                    <div class="col-sm-6">
                        @if($setting->isGameActive('wingo'))
                            <a href="{{ route('wingo.index') }}" class="hero-arena-card" style="border: 1px solid rgba(236, 72, 153, 0.45); background: linear-gradient(145deg, rgba(236, 72, 153, 0.18) 0%, rgba(15, 23, 42, 0.9) 100%); box-shadow: 0 8px 24px rgba(236, 72, 153, 0.22);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; background: linear-gradient(135deg, #ec4899, #8b5cf6); font-size: 1.25rem; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.4);">
                                        <i class="fa-solid fa-gamepad"></i>
                                    </div>
                                    <span class="badge bg-light text-dark rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">
                                        ⚡ 30s ROUNDS
                                    </span>
                                </div>
                                <div>
                                    <div class="fw-bold fs-6 text-white mb-0">WinGo Color</div>
                                    <div class="small fw-bold font-monospace" style="color: #f472b6;">Colors & 9X Multipliers</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-white border-opacity-10">
                                    <span class="text-white-50 small font-monospace" style="font-size: 0.72rem;">3,890+ Playing</span>
                                    <span class="btn btn-sm rounded-pill px-3 py-1 fw-bold text-white shadow-sm" style="font-size: 0.75rem; background: linear-gradient(135deg, #ec4899, #8b5cf6);">
                                        PLAY NOW &rarr;
                                    </span>
                                </div>
                            </a>
                        @else
                            <div class="hero-arena-card opacity-50" style="cursor: not-allowed; border: 1px solid rgba(148, 163, 184, 0.3); background: linear-gradient(145deg, rgba(51, 65, 85, 0.4) 0%, rgba(15, 23, 42, 0.9) 100%);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; background: #475569; font-size: 1.25rem;">
                                        <i class="fa-solid fa-gamepad"></i>
                                    </div>
                                    <span class="badge bg-secondary rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">INACTIVE</span>
                                </div>
                                <div>
                                    <div class="fw-bold fs-6 text-white mb-0">WinGo Color</div>
                                    <div class="small text-white-50 fw-bold font-monospace">Currently Disabled</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-white border-opacity-10">
                                    <span class="text-white-50 small font-monospace" style="font-size: 0.72rem;">Paused</span>
                                    <span class="badge bg-secondary rounded-pill px-3 py-1 fw-bold">UNAVAILABLE</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- 3. ANDAR BAHAR LIVE -->
                    <div class="col-sm-6">
                        @if($setting->isGameActive('andar_bahar'))
                            <a href="{{ route('andar-bahar.index') }}" class="hero-arena-card" style="border: 1px solid rgba(245, 158, 11, 0.45); background: linear-gradient(145deg, rgba(245, 158, 11, 0.18) 0%, rgba(15, 23, 42, 0.9) 100%); box-shadow: 0 8px 24px rgba(245, 158, 11, 0.22);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-dark" style="width: 42px; height: 42px; background: linear-gradient(135deg, #f59e0b, #d97706); font-size: 1.25rem; box-shadow: 0 4px 14px rgba(245, 158, 11, 0.4);">
                                        <i class="fa-solid fa-diamond"></i>
                                    </div>
                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">
                                        👑 50:50 CARDS
                                    </span>
                                </div>
                                <div>
                                    <div class="fw-bold fs-6 text-white mb-0">Andar Bahar</div>
                                    <div class="small text-warning fw-bold font-monospace">1.95X Real-Time Payout</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-white border-opacity-10">
                                    <span class="text-white-50 small font-monospace" style="font-size: 0.72rem;">2,410+ Playing</span>
                                    <span class="btn btn-sm btn-warning rounded-pill px-3 py-1 fw-bold text-dark shadow-sm" style="font-size: 0.75rem;">
                                        PLAY NOW &rarr;
                                    </span>
                                </div>
                            </a>
                        @else
                            <div class="hero-arena-card opacity-50" style="cursor: not-allowed; border: 1px solid rgba(148, 163, 184, 0.3); background: linear-gradient(145deg, rgba(51, 65, 85, 0.4) 0%, rgba(15, 23, 42, 0.9) 100%);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; background: #475569; font-size: 1.25rem;">
                                        <i class="fa-solid fa-diamond"></i>
                                    </div>
                                    <span class="badge bg-secondary rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">INACTIVE</span>
                                </div>
                                <div>
                                    <div class="fw-bold fs-6 text-white mb-0">Andar Bahar</div>
                                    <div class="small text-white-50 fw-bold font-monospace">Currently Disabled</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-white border-opacity-10">
                                    <span class="text-white-50 small font-monospace" style="font-size: 0.72rem;">Paused</span>
                                    <span class="badge bg-secondary rounded-pill px-3 py-1 fw-bold">UNAVAILABLE</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- 4. 2-DIGIT LOTTERY -->
                    <div class="col-sm-6">
                        @if($setting->isGameActive('lottery'))
                            <a href="{{ route('lottery.index') }}" class="hero-arena-card" style="border: 1px solid rgba(56, 189, 248, 0.45); background: linear-gradient(145deg, rgba(56, 189, 248, 0.18) 0%, rgba(15, 23, 42, 0.9) 100%); box-shadow: 0 8px 24px rgba(56, 189, 248, 0.22);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; background: linear-gradient(135deg, #0284c7, #0369a1); font-size: 1.25rem; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.4);">
                                        <i class="fa-solid fa-dice"></i>
                                    </div>
                                    <span class="badge bg-info text-dark rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">
                                        🎯 90X JACKPOT
                                    </span>
                                </div>
                                <div>
                                    <div class="fw-bold fs-6 text-white mb-0">2-Digit Lottery</div>
                                    <div class="small text-info fw-bold font-monospace">Hourly Draws (XA–XJ)</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-white border-opacity-10">
                                    <span class="text-white-50 small font-monospace" style="font-size: 0.72rem;">1,240+ Playing</span>
                                    <span class="btn btn-sm btn-info rounded-pill px-3 py-1 fw-bold text-dark shadow-sm" style="font-size: 0.75rem;">
                                        PLAY NOW &rarr;
                                    </span>
                                </div>
                            </a>
                        @else
                            <div class="hero-arena-card opacity-50" style="cursor: not-allowed; border: 1px solid rgba(148, 163, 184, 0.3); background: linear-gradient(145deg, rgba(51, 65, 85, 0.4) 0%, rgba(15, 23, 42, 0.9) 100%);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; background: #475569; font-size: 1.25rem;">
                                        <i class="fa-solid fa-dice"></i>
                                    </div>
                                    <span class="badge bg-secondary rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">INACTIVE</span>
                                </div>
                                <div>
                                    <div class="fw-bold fs-6 text-white mb-0">2-Digit Lottery</div>
                                    <div class="small text-white-50 fw-bold font-monospace">Currently Disabled</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-white border-opacity-10">
                                    <span class="text-white-50 small font-monospace" style="font-size: 0.72rem;">Paused</span>
                                    <span class="badge bg-secondary rounded-pill px-3 py-1 fw-bold">UNAVAILABLE</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Live Big Winners Ticker Bar (Smooth Continuous Marquee) -->
    <div class="winners-ticker-bar mb-4">
        <div class="ticker-badge">
            <i class="fa-solid fa-trophy text-warning"></i>
            <span>LIVE WINNERS</span>
        </div>
        <div class="ticker-marquee-wrapper" id="tickerMarqueeWrapper">
            <div class="ticker-scroll-content" id="tickerScrollContent">
                @foreach($recentWinners as $w)
                    <div class="ticker-item">
                        <span class="badge bg-dark border border-secondary text-light rounded-pill px-2 py-0 font-monospace" style="font-size: 0.72rem;">
                            {{ $w['user'] }}
                        </span>
                        <span class="text-white-50">won</span>
                        <span class="ticker-win-amt">+₹{{ number_format($w['amount'], 2) }}</span>
                        <span class="text-white-50">on</span>
                        <span class="badge rounded-pill px-2 py-0 text-white" style="font-size: 0.72rem; background: rgba(255, 255, 255, 0.15);">
                            {{ $w['game'] }}
                        </span>
                        <span class="text-white-50 ms-2">•</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 3. Category Filter & Search Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4" id="gamesSection">
        <div>
            <h3 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary" style="width: 40px; height: 40px; font-size: 1.2rem;">
                    <i class="fa-solid fa-layer-group"></i>
                </span>
                <span>Game Catalog</span>
            </h3>
            <p class="text-muted small mb-0">Select your preferred category to browse active games and upcoming releases.</p>
        </div>

        <!-- Search Bar -->
        <div class="search-game-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" class="form-control" id="gameSearchInput" placeholder="Search game name..." oninput="filterGamesCatalog()" />
        </div>
    </div>

    <!-- Category Pills Tabs -->
    <div class="category-scroll-wrap mb-4">
        @foreach($categories as $cat)
            <button type="button" class="category-btn {{ $cat['id'] === 'all' ? 'active' : '' }}" data-category="{{ $cat['id'] }}" onclick="selectCategory('{{ $cat['id'] }}', this)">
                <i class="fa-solid {{ $cat['icon'] }}"></i>
                <span>{{ $cat['name'] }}</span>
                <span class="category-count">{{ $cat['count'] }}</span>
            </button>
        @endforeach
    </div>

    <!-- 4. Game Cards Grid (Dynamic & Filterable) -->
    <div class="row g-4 mb-5" id="gamesCatalogGrid">
        @foreach($games as $game)
            <div class="col-sm-6 col-lg-4 col-xl-3 game-card-wrapper" data-category="{{ $game['category'] }}" data-name="{{ strtolower($game['title']) }}">
                <div class="luxury-game-card" style="--card-accent: {{ $game['accent_color'] }};">
                    <!-- Shimmer Reflection on Hover -->
                    <div class="card-shimmer-sweep"></div>

                    <!-- Top Ambient Art Banner -->
                    <div class="card-art-banner" style="background: {{ $game['bg_gradient'] }};">
                        <!-- Top Meta Status & Category -->
                        <div class="d-flex align-items-center justify-content-between mb-2 position-relative" style="z-index: 2;">
                            <div class="game-status-chip {{ $game['status'] === 'active' ? ($game['badge_class'] === 'bg-success' ? 'is-live-success' : 'is-live') : 'is-upcoming' }}">
                                @if($game['status'] === 'active')
                                    <span class="live-radar-dot" style="width: 6px; height: 6px;"></span>
                                    <span>{{ $game['badge'] }}</span>
                                @else
                                    <i class="fa-regular fa-clock me-1"></i>
                                    <span>{{ $game['badge'] }}</span>
                                @endif
                            </div>
                            <div class="game-cat-chip">
                                <span>{{ $game['category_name'] }}</span>
                            </div>
                        </div>

                        <!-- 3D Floating Icon Box -->
                        <div class="position-relative" style="z-index: 2;">
                            <div class="game-3d-icon-box">
                                <i class="fa-solid {{ $game['icon'] }}"></i>
                            </div>
                            <h4 class="game-card-title">{{ $game['title'] }}</h4>
                        </div>
                    </div>

                    <!-- Content & Action Area -->
                    <div class="card-content-area">
                        <div>
                            <p class="game-card-desc">{{ $game['subtitle'] }}</p>

                            <!-- Feature Tags -->
                            @if(!empty($game['tags']))
                                <div class="game-tags-list">
                                    @foreach($game['tags'] as $tag)
                                        <span class="game-tag-pill">
                                            <i class="fa-solid fa-sparkles text-warning me-1" style="font-size: 0.65rem;"></i>{{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div>
                            <!-- Metrics Bar (Multiplier & Community) -->
                            <div class="game-metrics-bar">
                                <div>
                                    <span class="metric-label">Max Multiplier</span>
                                    <span class="payout-badge">{{ $game['payout'] }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="metric-label">Live Action</span>
                                    <div class="players-online-count">
                                        @if($game['active_players'] > 0)
                                            <span class="live-radar-dot"></span>
                                            <span class="font-monospace fw-bold text-light">{{ number_format($game['active_players']) }}</span>
                                            <span class="text-white-50" style="font-size: 0.72rem;">Online</span>
                                        @else
                                            <span class="text-white-50 small"><i class="fa-regular fa-hourglass-half me-1"></i> Preview</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- CTA Button -->
                            @if($game['status'] === 'active')
                                <a href="{{ $game['route'] }}" class="btn-luxury-play" style="background: {{ $game['bg_gradient'] }};">
                                    <span>PLAY NOW</span>
                                    <span class="btn-icon-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                                </a>
                            @elseif($game['status'] === 'next')
                                <button type="button" class="btn-luxury-next" onclick="showNextGameNotice('{{ $game['title'] }}')">
                                    <i class="fa-solid fa-star text-warning me-2"></i>
                                    <span>STARTING NEXT</span>
                                </button>
                            @elseif($game['status'] === 'inactive')
                                <button type="button" class="btn-luxury-disabled" disabled>
                                    <i class="fa-solid fa-ban me-2"></i>
                                    <span>INACTIVE</span>
                                </button>
                            @else
                                <button type="button" class="btn-luxury-disabled" disabled>
                                    <i class="fa-solid fa-code me-2"></i>
                                    <span>{{ $game['badge'] ?? 'COMING SOON' }}</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- 5. Platform Highlights & Trust Factors -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-primary bg-primary bg-opacity-10 mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Instant UPI & QR Payouts</h5>
                <p class="text-muted small mb-0">Deposit seamlessly via dynamic QR codes and withdraw your winnings straight to your bank account with fast admin processing.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-success bg-success bg-opacity-10 mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">100% Probably Fair Logic</h5>
                <p class="text-muted small mb-0">Automated transparent round generators ensure legitimate, mathematically fair odds and automated payout calculations every round.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-info bg-info bg-opacity-10 mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">24x7 Dedicated Live Support</h5>
                <p class="text-muted small mb-0">Round-the-clock player assistance via WhatsApp and direct helpline to resolve deposit, game or withdrawal queries instantly.</p>
            </div>
        </div>
    </div>

</div>

<!-- Modal for Next Game Announcement -->
<div class="modal fade" id="nextGameModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #d97706 0%, #b45309 100%);">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-white text-warning mb-2" style="width: 64px; height: 64px; font-size: 2rem;">
                    <i class="fa-solid fa-diamond"></i>
                </div>
                <h4 class="fw-bold mb-1" id="nextGameTitle">Andar Bahar</h4>
                <div class="badge bg-black bg-opacity-30 rounded-pill px-3 py-1">Next Game in Development</div>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="text-muted mb-3">
                    We are currently building the dedicated <strong>Andar Bahar Live Game Arena</strong> with authentic card cutting, Joker card detection, automated 50:50 card deal, and instant payouts!
                </p>
                <div class="p-3 bg-light rounded-3 text-start small mb-4">
                    <div class="fw-bold text-dark mb-1"><i class="fa-solid fa-check text-success me-1"></i> What's Coming:</div>
                    <ul class="mb-0 ps-3 text-muted">
                        <li>Live interactive card deal table (Andar vs Bahar)</li>
                        <li>Joker card matching rules with 2X returns</li>
                        <li>Live round history & trend card streak indicator</li>
                    </ul>
                </div>
                <button type="button" class="btn btn-dark rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Got It!</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let activeCategory = 'all';

    function selectCategory(catId, btn) {
        activeCategory = catId;
        document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        filterGamesCatalog();
    }

    function filterGamesCatalog() {
        const query = (document.getElementById('gameSearchInput')?.value || '').trim().toLowerCase();
        const cards = document.querySelectorAll('.game-card-wrapper');

        cards.forEach(card => {
            const cardCat = card.getAttribute('data-category');
            const cardName = card.getAttribute('data-name') || '';

            const matchesCat = (activeCategory === 'all' || cardCat === activeCategory);
            const matchesQuery = (!query || cardName.includes(query));

            if (matchesCat && matchesQuery) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function showNextGameNotice(title) {
        document.getElementById('nextGameTitle').textContent = title;
        const modal = new bootstrap.Modal(document.getElementById('nextGameModal'));
        modal.show();
    }

    // Live Infinite Random Winners Ticker Stream
    (function initLiveWinnersTicker() {
        const scrollContent = document.getElementById('tickerScrollContent');
        const tickerBar = document.querySelector('.winners-ticker-bar');
        if (!scrollContent || !tickerBar) return;

        const liveNames = [
            'Aarav', 'Rohit', 'Suresh', 'Priya', 'Ankit', 'Amit', 'Neha', 'Deepak',
            'Pooja', 'Sanjay', 'Kunal', 'Ajay', 'Sunita', 'Vishal', 'Ritu', 'Ravi',
            'Manish', 'Vikram', 'Rahul', 'Rajesh', 'Mohit', 'Karan', 'Gaurav', 'Vikas',
            'Sachin', 'Pankaj', 'Dinesh', 'Manoj', 'Akash', 'Sunny', 'Harsh', 'Arjun',
            'Rakesh', 'Anil', 'Mukesh', 'Simran', 'Kavita', 'Sunil', 'Naveen', 'Devendra',
            'Ashok', 'Pradeep', 'Chetan', 'Yash', 'Abhishek', 'Kartik', 'Sumit', 'Alok',
            'Varun', 'Nitin', 'Vijay', 'Hemant', 'Tarun', 'Bhavna', 'Meena', 'Divya'
        ];

        function getRandomWinnerItem() {
            const name = liveNames[Math.floor(Math.random() * liveNames.length)] + '***' + (Math.floor(Math.random() * 9) + 1);
            const generators = [
                () => ({ game: `Aviator Crash (${(Math.random() * 28 + 1.8).toFixed(2)}x)`, amount: (Math.floor(Math.random() * 450) + 12) * 50 }),
                () => {
                    const types = ['Red 2X', 'Green 2X', 'Violet 4.5X', `Number ${Math.floor(Math.random() * 10)} (9X)`, 'Big 2X', 'Small 2X'];
                    return { game: `WinGo 30s (${types[Math.floor(Math.random() * types.length)]})`, amount: (Math.floor(Math.random() * 280) + 8) * 50 };
                },
                () => {
                    const types = ['Green 2X', 'Red 2X', 'Big 2X', 'Small 2X', `Number ${Math.floor(Math.random() * 10)} (9X)`];
                    return { game: `WinGo 1m (${types[Math.floor(Math.random() * types.length)]})`, amount: (Math.floor(Math.random() * 320) + 10) * 50 };
                },
                () => {
                    const slots = ['XA', 'XB', 'XC', 'XD', 'XE', 'XF', 'XG', 'XH', 'XI', 'XJ'];
                    return { game: `2-Digit Lottery (${slots[Math.floor(Math.random() * slots.length)]} 90X)`, amount: (Math.floor(Math.random() * 420) + 9) * 100 };
                },
                () => ({ game: `Mines 5x5 (${Math.floor(Math.random() * 13) + 3} Coins)`, amount: (Math.floor(Math.random() * 380) + 15) * 50 }),
                () => {
                    const boosts = ['2.50x', '5.00x Boost', '12.50x Mega', '25.00x Ultra'];
                    return { game: `Vortex Wheel (${boosts[Math.floor(Math.random() * boosts.length)]})`, amount: (Math.floor(Math.random() * 520) + 20) * 50 };
                },
                () => {
                    const hands = ['Pair', 'Color Flush', 'Straight Run', 'Pure Sequence', 'Trio AAA'];
                    return { game: `20-20 Teen Patti (${hands[Math.floor(Math.random() * hands.length)]})`, amount: (Math.floor(Math.random() * 420) + 24) * 50 };
                },
                () => {
                    const sides = ['Andar 1.95X', 'Bahar 2.00X', 'First Card Match 15X'];
                    return { game: `Andar Bahar Live (${sides[Math.floor(Math.random() * sides.length)]})`, amount: (Math.floor(Math.random() * 300) + 12) * 50 };
                }
            ];
            const res = generators[Math.floor(Math.random() * generators.length)]();
            return { user: name, game: res.game, amount: res.amount };
        }

        function createWinnerNode(w) {
            const div = document.createElement('div');
            div.className = 'ticker-item';
            div.innerHTML = `
                <span class="badge bg-dark border border-secondary text-light rounded-pill px-2 py-0 font-monospace" style="font-size: 0.72rem;">
                    ${w.user}
                </span>
                <span class="text-white-50">won</span>
                <span class="ticker-win-amt">+₹${Number(w.amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                <span class="text-white-50">on</span>
                <span class="badge rounded-pill px-2 py-0 text-white" style="font-size: 0.72rem; background: rgba(255, 255, 255, 0.15);">
                    ${w.game}
                </span>
                <span class="text-white-50 ms-2">•</span>
            `;
            return div;
        }

        // Take over from static CSS animation with continuous smooth subpixel JS stream
        scrollContent.style.animation = 'none';

        let offset = 0;
        const speed = 0.9;
        let isPaused = false;

        tickerBar.addEventListener('mouseenter', () => { isPaused = true; });
        tickerBar.addEventListener('mouseleave', () => { isPaused = false; });
        tickerBar.addEventListener('touchstart', () => { isPaused = true; }, { passive: true });
        tickerBar.addEventListener('touchend', () => { isPaused = false; }, { passive: true });

        function tick() {
            if (!isPaused && !document.hidden) {
                offset += speed;
                const first = scrollContent.firstElementChild;
                if (first) {
                    const itemWidth = first.offsetWidth + 28; // 28px gap
                    if (offset >= itemWidth) {
                        offset -= itemWidth;
                        scrollContent.removeChild(first);
                        scrollContent.appendChild(createWinnerNode(getRandomWinnerItem()));
                    }
                }
                scrollContent.style.transform = `translate3d(-${offset}px, 0, 0)`;
            }
            requestAnimationFrame(tick);
        }

        requestAnimationFrame(tick);
    })();
</script>
@endsection
