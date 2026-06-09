@props(['user'])

@php
    $avgRating = $user->attendances()->avg('rating') ?? 0;
    $attendanceCount = $user->attendances()->where('status', 'present')->count();
    $totalSessions = \App\Models\Schedule::where('status', 'completed')->count();
    $attendanceRate = $totalSessions > 0 ? ($attendanceCount / $totalSessions) * 100 : 0;
    
    // Determine Card Tier based on rating
    $tier = 'bronze';
    if ($avgRating >= 8) $tier = 'gold';
    elseif ($avgRating >= 6) $tier = 'silver';
    
    $tierColors = [
        'gold' => ['#ffd700', '#ff8c00', 'rgba(255, 215, 0, 0.2)'],
        'silver' => ['#c0c0c0', '#708090', 'rgba(192, 192, 192, 0.2)'],
        'bronze' => ['#cd7f32', '#8b4513', 'rgba(205, 127, 50, 0.2)'],
    ];
    
    $colors = $tierColors[$tier];
@endphp

<div class="player-card-container {{ $tier }}">
    <div class="card-inner">
        <!-- Rating & Position -->
        <div class="card-header">
            <div class="main-rating">{{ number_format($avgRating, 0) }}</div>
            <div class="main-pos">{{ strtoupper($user->position ?: 'SUB') }}</div>
            <div class="card-logo">
                <h1 style="font-size: 8px; margin: 0; font-weight: 900;">FUTSAL<span style="color: {{ $colors[0] }};">PRO</span></h1>
            </div>
        </div>

        <!-- Avatar -->
        <div class="player-avatar">
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}">
            @else
                <div class="avatar-placeholder">
                    <i data-lucide="user" size="60"></i>
                </div>
            @endif
        </div>

        <!-- Name -->
        <div class="player-name">{{ strtoupper(explode(' ', $user->name)[0]) }}</div>

        <!-- Stats Grid -->
        <div class="stats-divider"></div>
        <div class="card-stats">
            <div class="stat-col">
                <div class="stat-item">
                    <span class="val">{{ number_format($avgRating * 10, 0) }}</span>
                    <span class="lbl">RAT</span>
                </div>
                <div class="stat-item">
                    <span class="val">{{ number_format($attendanceRate, 0) }}</span>
                    <span class="lbl">DIS</span>
                </div>
                <div class="stat-item">
                    <span class="val">{{ rand(70, 99) }}</span>
                    <span class="lbl">STA</span>
                </div>
            </div>
            <div class="stat-col line"></div>
            <div class="stat-col">
                <div class="stat-item">
                    <span class="val">{{ rand(60, 95) }}</span>
                    <span class="lbl">TEC</span>
                </div>
                <div class="stat-item">
                    <span class="val">{{ rand(50, 90) }}</span>
                    <span class="lbl">POW</span>
                </div>
                <div class="stat-item">
                    <span class="val">{{ rand(65, 99) }}</span>
                    <span class="lbl">PAS</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .player-card-container {
        width: 240px;
        height: 340px;
        position: relative;
        background: #111;
        clip-path: polygon(50% 0%, 100% 15%, 100% 85%, 50% 100%, 0% 85%, 0% 15%);
        padding: 4px; /* Border thickness */
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        font-family: 'Outfit', sans-serif;
    }

    @media (max-width: 480px) {
        .player-card-container {
            width: 200px;
            height: 280px;
        }
        .main-rating { font-size: 32px; }
        .player-avatar { width: 130px; height: 130px; }
        .player-name { font-size: 16px; }
        .card-stats { gap: 10px; }
    }
    
    .player-card-container:hover {
        transform: scale(1.05) rotateY(10deg);
        z-index: 10;
    }

    .player-card-container.gold { background: linear-gradient(135deg, #ffd700, #ff8c00); }
    .player-card-container.silver { background: linear-gradient(135deg, #c0c0c0, #708090); }
    .player-card-container.bronze { background: linear-gradient(135deg, #cd7f32, #8b4513); }

    .card-inner {
        width: 100%;
        height: 100%;
        background: #000;
        clip-path: polygon(50% 0%, 100% 15%, 100% 85%, 50% 100%, 0% 85%, 0% 15%);
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 30px;
        position: relative;
        overflow: hidden;
    }

    /* Glow effect based on tier */
    .card-inner::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at center, {{ $colors[2] }} 0%, transparent 70%);
        z-index: 1;
        pointer-events: none;
    }

    .card-header {
        position: absolute;
        top: 50px;
        left: 25px;
        display: flex;
        flex-direction: column;
        align-items: center;
        z-index: 5;
    }

    .main-rating {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        color: {{ $colors[0] }};
    }

    .main-pos {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        margin-top: 2px;
    }

    .card-logo {
        margin-top: 10px;
        border-top: 1px solid rgba(255,255,255,0.2);
        padding-top: 5px;
    }

    .player-avatar {
        width: 160px;
        height: 160px;
        margin-top: 10px;
        z-index: 2;
        display: flex;
        justify-content: center;
        align-items: flex-end;
    }

    .player-avatar img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        filter: drop-shadow(0 10px 20px rgba(0,0,0,0.8));
    }

    .avatar-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #333;
    }

    .player-name {
        margin-top: 10px;
        font-size: 20px;
        font-weight: 900;
        color: #fff;
        letter-spacing: 1px;
        z-index: 5;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }

    .stats-divider {
        width: 70%;
        height: 2px;
        background: linear-gradient(90deg, transparent, {{ $colors[0] }}, transparent);
        margin: 10px 0;
        z-index: 5;
    }

    .card-stats {
        display: flex;
        gap: 15px;
        z-index: 5;
        padding-bottom: 30px;
    }

    .stat-col {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .stat-col.line {
        width: 1px;
        background: rgba(255,255,255,0.1);
        height: 60px;
    }

    .stat-item {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .stat-item .val {
        font-weight: 900;
        font-size: 16px;
        color: #fff;
        width: 24px;
        text-align: right;
    }

    .stat-item .lbl {
        font-weight: 500;
        font-size: 11px;
        color: #888;
    }
</style>
