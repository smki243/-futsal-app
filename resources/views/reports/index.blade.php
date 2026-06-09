<x-app-layout>
    <x-slot name="header">Laporan & Rekapitulasi</x-slot>

    <div class="responsive-grid" style="margin-bottom: 40px;">
        <div class="futsal-card">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
                <div style="width: 50px; height: 50px; background: rgba(191, 255, 0, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                    <i data-lucide="credit-card" size="28"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 20px;">Laporan Keuangan</h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin: 4px 0 0 0;">Rekap seluruh transaksi iuran pemain.</p>
                </div>
            </div>
            <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 30px;">
                Download data seluruh pembayaran pemain dalam format CSV untuk pembukuan kas tim.
            </p>
            <a href="{{ route('reports.export.payments') }}" class="btn-primary" style="width: 100%; justify-content: center;">
                <i data-lucide="download"></i> Download CSV Pembayaran
            </a>
        </div>

        <div class="futsal-card">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
                <div style="width: 50px; height: 50px; background: rgba(59, 130, 246, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                    <i data-lucide="clipboard-check" size="28"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 20px;">Laporan Absensi</h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin: 4px 0 0 0;">Rekap kehadiran dan rating performa.</p>
                </div>
            </div>
            <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 30px;">
                Download data absensi, rating pemain, dan catatan pelatih untuk evaluasi berkala.
            </p>
            <a href="{{ route('reports.export.attendance') }}" class="btn-primary" style="width: 100%; justify-content: center; background: #3b82f6; border-color: #3b82f6;">
                <i data-lucide="download"></i> Download CSV Absensi
            </a>
        </div>
    </div>

    <div class="futsal-card">
        <h3 style="margin: 0 0 30px 0; font-size: 20px; display: flex; align-items: center; gap: 12px;">
            <i data-lucide="bar-chart-2" style="color: var(--primary);"></i> Team Performance Overview
        </h3>
        
        <div class="responsive-grid" style="gap: 40px;">
            <div style="min-height: 300px;">
                <canvas id="teamTrendChart"></canvas>
            </div>
            <div class="mt-mobile-20">
                <h4 style="margin: 0 0 20px 0; font-size: 16px; color: var(--text-muted);">TOP CATEGORIES</h4>
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 12px; border: 1px solid var(--border);">
                        <div style="font-size: 12px; color: var(--primary); font-weight: 800; text-transform: uppercase; margin-bottom: 4px;">Top Scorer (Rating)</div>
                        <div style="font-size: 18px; font-weight: 700;">{{ $topPlayers[0]->name ?? 'N/A' }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">Avg Rating: {{ number_format($topPlayers[0]->attendances_avg_rating ?? 0, 1) }}</div>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 12px; border: 1px solid var(--border);">
                        <div style="font-size: 12px; color: #3b82f6; font-weight: 800; text-transform: uppercase; margin-bottom: 4px;">Most Disciplined</div>
                        <div style="font-size: 18px; font-weight: 700;">{{ $topPlayers[1]->name ?? 'N/A' }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">Attendance: 100%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('teamTrendChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Pemasukan (Rp)',
                    data: {!! json_encode($incomeData) !!},
                    backgroundColor: 'rgba(191, 255, 0, 0.6)',
                    borderRadius: 8
                }, {
                    label: 'Pengeluaran (Rp)',
                    data: {!! json_encode($expenseData) !!},
                    backgroundColor: 'rgba(239, 68, 68, 0.6)',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: '#888', font: { family: 'Outfit' } }
                    }
                },
                scales: {
                    y: { 
                        grid: { color: 'rgba(255,255,255,0.05)' }, 
                        ticks: { 
                            color: '#666',
                            callback: function(value) { return 'Rp ' + value.toLocaleString(); }
                        } 
                    },
                    x: { grid: { display: false }, ticks: { color: '#666' } }
                }
            }
        });
    </script>
</x-app-layout>
