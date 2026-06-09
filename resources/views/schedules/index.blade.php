<x-app-layout>
    <x-slot name="header">Jadwal Latihan</x-slot>
    @if(Auth::user()->isAdmin())
    <x-slot name="actions">
        <a href="{{ route('schedules.create') }}" class="btn-primary">
            <i data-lucide="plus"></i> Tambah Jadwal
        </a>
    </x-slot>
    @endif

    <div style="margin-bottom: 24px;">
        <form action="{{ route('schedules.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 12px; width: 100%;">
            <div style="flex: 1; min-width: 200px; display: flex; gap: 12px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama latihan, lokasi, atau tipe..." style="flex: 1; background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 12px; color: white;">
                <button type="submit" class="btn-primary" style="padding: 12px 24px;">
                    <i data-lucide="search"></i>
                </button>
            </div>
            @if(request('search'))
                <a href="{{ route('schedules.index') }}" class="btn-outline" style="padding: 12px; display: flex; align-items: center; justify-content: center;">Reset</a>
            @endif
        </form>
    </div>

    <div class="futsal-card">
        <div class="table-responsive">
            <table class="futsal-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal & Waktu</th>
                        <th>Lokasi</th>
                        <th>Pelatih</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schedules as $schedule)
                        <tr>
                            <td>
                                <div style="font-weight: 700; font-size: 16px;">{{ $schedule->title }}</div>
                                <span class="badge" style="background: {{ $schedule->type === 'sparing' ? '#3b82f6' : 'rgba(191, 255, 0, 0.1)' }}; color: {{ $schedule->type === 'sparing' ? 'white' : 'var(--primary)' }}; font-size: 10px;">
                                    {{ strtoupper($schedule->type) }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <i data-lucide="calendar" size="14"></i> {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                                </div>
                                <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text-muted);">
                                    <i data-lucide="clock" size="14"></i> {{ $schedule->time }}
                                </div>
                            </td>
                            <td>{{ $schedule->location }}</td>
                            <td>{{ $schedule->coach->name }}</td>
                            <td>
                                @if(Auth::user()->isAdmin())
                                    <span class="badge badge-{{ $schedule->status }}">{{ $schedule->status }}</span>
                                @else
                                    @if($schedule->attendances->isNotEmpty())
                                        <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid #10b981;"><i data-lucide="check" size="12"></i> Hadir</span>
                                    @else
                                        <span class="badge" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444;"><i data-lucide="x" size="12"></i> Belum Absen</span>
                                    @endif
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <a href="{{ route('schedules.show', $schedule) }}" class="btn-outline" style="padding: 8px 12px;">
                                        <i data-lucide="eye" size="16"></i>
                                    </a>
                                    @if(Auth::user()->isAdmin())
                                    <a href="{{ route('schedules.edit', $schedule) }}" class="btn-outline" style="padding: 8px 12px;">
                                        <i data-lucide="edit" size="16"></i>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
