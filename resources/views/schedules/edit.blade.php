<x-app-layout>
    <x-slot name="header">Edit Jadwal: {{ $schedule->title }}</x-slot>

    <div class="futsal-card" style="max-width: 600px;">
        <form action="{{ route('schedules.update', $schedule) }}" method="POST">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Judul Latihan</label>
                <input type="text" name="title" value="{{ $schedule->title }}" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Tanggal</label>
                    <input type="date" name="date" value="{{ $schedule->date }}" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Waktu</label>
                    <input type="time" name="time" value="{{ $schedule->time }}" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Lokasi</label>
                <input type="text" name="location" value="{{ $schedule->location }}" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Pelatih</label>
                <select name="coach_id" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                    @foreach($coaches as $coach)
                        <option value="{{ $coach->id }}" {{ $schedule->coach_id == $coach->id ? 'selected' : '' }}>{{ $coach->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn-primary">Perbarui Jadwal</button>
                <a href="{{ route('schedules.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
