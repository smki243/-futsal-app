<x-app-layout>
    <x-slot name="header">Statistik: {{ $player->name }}</x-slot>

    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-label">Total Sesi</div>
            <div class="stat-value">{{ $totalSessions }}</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Kehadiran</div>
            <div class="stat-value">{{ $presentCount }}</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Avg Rating</div>
            <div class="stat-value">{{ number_format($player->attendances->avg('rating'), 1) }} ⭐</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Attendance Rate</div>
            <div class="stat-value">{{ number_format($attendanceRate, 1) }}%</div>
        </div>
    </div>

    <div class="futsal-card">
        <h3 style="margin: 0 0 24px 0;">Riwayat Latihan & Performa</h3>
        <table class="futsal-table">
            <thead>
                <tr>
                    <th>Sesi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Rating</th>
                    <th>Catatan Performa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($player->attendances->sortByDesc('created_at') as $attendance)
                    <tr>
                        <td><strong>{{ $attendance->schedule->title }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($attendance->schedule->date)->format('d M Y') }}</td>
                        <td><span class="badge badge-{{ $attendance->status }}">{{ $attendance->status }}</span></td>
                        <td style="color: var(--primary);">{{ $attendance->rating ? str_repeat('⭐', $attendance->rating) : '-' }}</td>
                        <td style="font-size: 14px; color: var(--text-muted);">{{ $attendance->performance_note ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
