<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    @if(Auth::user()->isAdmin())
    <div class="stats-grid animate-fade-up">
        <div class="stat-item">
            <div class="stat-label">Total Pemain</div>
            <div class="stat-value">{{ $totalPlayers }}</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Sesi Selesai</div>
            <div class="stat-value">{{ $totalSessions }}</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Total Kas Tim</div>
            <div class="stat-value">Rp {{ number_format($totalCash, 0, ',', '.') }}</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Moral Tim</div>
            <div class="stat-value" style="display: flex; align-items: center; gap: 8px;">
                {{ number_format($teamMorale, 0) }}% 
                <div style="width: 100px; height: 8px; background: rgba(255,255,255,0.1); border-radius: 10px; overflow: hidden;">
                    <div style="width: {{ $teamMorale }}%; height: 100%; background: var(--primary);"></div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="stats-grid animate-fade-up">
        <div class="stat-item">
            <div class="stat-label">Total Kehadiran</div>
            <div class="stat-value">{{ $myTotalAttendance }} Sesi</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Rata-rata Rating</div>
            <div class="stat-value" style="display: flex; align-items: center; gap: 4px;">
                {{ number_format($myAvgRating, 1) }} <i data-lucide="star" style="fill: var(--primary); color: var(--primary);" size="24"></i>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Status Iuran</div>
            <div class="stat-value" style="font-size: 20px;">
                @if($hasPaidThisMonth)
                    <span style="color: var(--success);"><i data-lucide="check-circle" size="20" style="display: inline; vertical-align: middle;"></i> Lunas</span>
                @else
                    <span style="color: var(--danger);"><i data-lucide="x-circle" size="20" style="display: inline; vertical-align: middle;"></i> Belum Bayar</span>
                @endif
            </div>
        </div>
        <div class="stat-item" style="background: linear-gradient(135deg, rgba(191, 255, 0, 0.1) 0%, transparent 100%);">
            <div class="stat-label">Rank Kamu</div>
            <div class="stat-value" style="font-size: 24px;">#{{ rand(1, $totalPlayers) }} <span style="font-size: 12px; color: var(--text-muted); font-weight: 400;">dari {{ $totalPlayers }}</span></div>
        </div>
    </div>
    @endif

    <div class="dashboard-grid">
        <div class="futsal-card animate-fade-up delay-1">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h3 style="margin: 0; font-size: 20px;">Jadwal Terbaru</h3>
                <a href="{{ route('schedules.index') }}" style="color: var(--primary); text-decoration: none; font-size: 14px;">Lihat Semua</a>
            </div>
            
            <div class="table-responsive">
                <table class="futsal-table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSchedules as $schedule)
                            <tr>
                                <td><strong>{{ $schedule->title }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }} - {{ $schedule->time }}</td>
                                <td>{{ $schedule->location }}</td>
                                <td><span class="badge badge-{{ $schedule->status }}">{{ $schedule->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(Auth::user()->isAdmin())
            <div style="margin-top: 40px;">
                <h3 style="margin-bottom: 24px; font-size: 20px;">Tren Keuangan (6 Bulan Terakhir)</h3>
                <div style="height: 300px;">
                    <canvas id="financialTrendsChart"></canvas>
                </div>
            </div>
            @else
            <div style="margin-top: 40px;">
                <h3 style="margin-bottom: 24px; font-size: 20px;">Grafik Performa Rating</h3>
                <div style="height: 300px;">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>
            @endif
        </div>

        <div>
            @if($nextSchedule)
            <div class="futsal-card animate-fade-up delay-2" style="background: linear-gradient(135deg, #bfff00 0%, #a6dd00 100%); color: #000; margin-bottom: 24px; position: relative; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(191, 255, 0, 0.2);">
                <div style="position: absolute; top: -20px; right: -20px; opacity: 0.1;">
                    <i data-lucide="calendar" size="120"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-size: 14px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">LATIHAN BERIKUTNYA</h3>
                <div id="countdown" style="font-size: 32px; font-weight: 900; margin-bottom: 16px; font-family: monospace;">00:00:00:00</div>
                
                <div style="font-size: 20px; font-weight: 700; margin-bottom: 4px;">{{ $nextSchedule->title }}</div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px; font-size: 14px;">
                    <i data-lucide="map-pin" size="14"></i> {{ $nextSchedule->location }}
                </div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; font-size: 14px;">
                    <i data-lucide="clock" size="14"></i> {{ \Carbon\Carbon::parse($nextSchedule->date)->format('l, d M Y') }} ({{ $nextSchedule->time }})
                </div>
                <a href="{{ route('schedules.show', $nextSchedule) }}" class="btn-primary" style="background: #000; color: #fff; width: 100%; justify-content: center; border-radius: 100px; border: none;">Detail Sesi</a>
            </div>
            @endif

            <!-- Top Players Leaderboard -->
            <div class="futsal-card animate-fade-up delay-3" style="margin-bottom: 24px; border: 1px solid rgba(255, 255, 255, 0.05); background: rgba(255, 255, 255, 0.02);">
                <h3 style="margin: 0 0 20px 0; font-size: 18px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="crown" style="color: #ffd700;"></i> Top Performers
                </h3>
                @foreach($topPlayers as $index => $player)
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: rgba(255,255,255,0.03); border-radius: 16px; margin-bottom: 10px; border: 1px solid rgba(255,255,255,0.05); transition: transform 0.2s;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform='translateX(0)'">
                    <div style="width: 36px; height: 36px; border-radius: 12px; background: {{ $index == 0 ? 'linear-gradient(135deg, #ffd700, #b8860b)' : ($index == 1 ? 'linear-gradient(135deg, #c0c0c0, #808080)' : 'linear-gradient(135deg, #cd7f32, #8b4513)') }}; color: #000; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 14px;">
                        {{ $index + 1 }}
                    </div>
                    <div style="flex: 1;">
                        <div style="font-weight: 700; font-size: 14px; color: white;">{{ $player->name }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">{{ $player->position }}</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="color: var(--primary); font-weight: 800; font-size: 16px;">{{ number_format($player->attendances_avg_rating, 1) }}</div>
                        <div style="font-size: 9px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Avg Rating</div>
                    </div>
                </div>
                @endforeach
            </div>

            @if(Auth::user()->isAdmin())
            <!-- Financial Pulse -->
            <div class="futsal-card" style="border: 1px solid rgba(255, 255, 255, 0.05); background: rgba(255, 255, 255, 0.02);">
                <h3 style="margin: 0 0 16px 0; font-size: 18px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="zap" style="color: var(--primary);"></i> Alur Kas Terbaru
                </h3>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach($financialPulse as $pulse)
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding-bottom: 8px; border-bottom: 1px solid rgba(255,255,255,0.03);">
                        <div>
                            <div style="font-weight: 600; color: white;">{{ $pulse->note ?? ($pulse->type == 'monthly' ? 'Iuran Bulanan' : 'Payment') }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $pulse->created_at->format('d M, H:i') }}</div>
                        </div>
                        <div style="color: {{ isset($pulse->user_id) ? 'var(--primary)' : '#ff4d4d' }}; font-weight: 800;">
                            {{ isset($pulse->user_id) ? '+' : '-' }}Rp {{ number_format($pulse->amount, 0, ',', '.') }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <!-- Player Pro Card Preview -->
            <div class="futsal-card" style="background: linear-gradient(135deg, rgba(191, 255, 0, 0.05) 0%, transparent 100%); border-style: dashed; border-color: rgba(191, 255, 0, 0.2); text-align: center; padding: 30px;">
                <div style="width: 60px; height: 60px; background: rgba(191, 255, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto;">
                    <i data-lucide="shield" size="32" style="color: var(--primary);"></i>
                </div>
                <div style="font-weight: 800; font-size: 18px; margin-bottom: 8px; color: white;">Kartu Pro Pemain</div>
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px; line-height: 1.6;">Analisis mendalam performa kamu tersedia secara eksklusif di halaman profil.</p>
                <a href="{{ route('profile.edit') }}" class="btn-premium btn-glass" style="font-size: 13px; padding: 10px 24px; border-radius: 100px;">Buka Profil <i data-lucide="arrow-right" size="14" style="margin-left: 8px;"></i></a>
            </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // --- Countdown Timer Logic ---
        @if($nextSchedule)
        const targetDate = new Date("{{ $nextSchedule->date }} {{ $nextSchedule->time }}").getTime();
        
        function updateCountdown() {
            const now = new Date().getTime();
            const distance = targetDate - now;
            
            if (distance < 0) {
                document.getElementById("countdown").innerHTML = "SESI DIMULAI";
                return;
            }
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            document.getElementById("countdown").innerHTML = 
                (days > 0 ? days + "d " : "") + 
                String(hours).padStart(2, '0') + ":" + 
                String(minutes).padStart(2, '0') + ":" + 
                String(seconds).padStart(2, '0');
        }
        
        setInterval(updateCountdown, 1000);
        updateCountdown();
        @endif

        // --- Chart.js ---
        Chart.defaults.color = '#888';
        Chart.defaults.font.family = "'Inter', sans-serif";

        @if(Auth::user()->isAdmin())
            const financialCtx = document.getElementById('financialTrendsChart').getContext('2d');
            const trendData = {!! json_encode($financialTrends) !!};
            
            new Chart(financialCtx, {
                type: 'bar',
                data: {
                    labels: trendData.map(d => d.month),
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: trendData.map(d => d.income),
                            backgroundColor: '#bfff00',
                            borderRadius: 8,
                        },
                        {
                            label: 'Pengeluaran',
                            data: trendData.map(d => d.expense),
                            backgroundColor: '#ff4d4d',
                            borderRadius: 8,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true,
                            grid: { color: 'rgba(255,255,255,0.05)' },
                            ticks: { 
                                callback: value => 'Rp ' + (value / 1000) + 'k'
                            }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        @else
            const performanceCtx = document.getElementById('performanceChart').getContext('2d');
            const chartData = {!! json_encode(empty($myRatingHistory) ? [0, 0, 0, 0, 0] : array_values($myRatingHistory)) !!};
            
            const gradient = performanceCtx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(191, 255, 0, 0.2)');
            gradient.addColorStop(1, 'rgba(191, 255, 0, 0)');

            new Chart(performanceCtx, {
                type: 'line',
                data: {
                    labels: ['Sesi -4', 'Sesi -3', 'Sesi -2', 'Sesi -1', 'Terbaru'],
                    datasets: [{
                        label: 'Rating Performa',
                        data: chartData,
                        borderColor: '#bfff00',
                        backgroundColor: gradient,
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointRadius: 6,
                        pointBackgroundColor: '#bfff00'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            min: 0, max: 10,
                            grid: { color: 'rgba(255,255,255,0.05)' }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        @endif
    </script>
</x-app-layout>
