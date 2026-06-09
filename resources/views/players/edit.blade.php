<x-app-layout>
    <x-slot name="header">Edit Pemain: {{ $player->name }}</x-slot>

    <div class="futsal-card" style="max-width: 600px;">
        <form action="{{ route('players.update', $player) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nama Lengkap</label>
                <input type="text" name="name" value="{{ $player->name }}" required 
                       style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Posisi</label>
                <select name="position" style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                    <option value="Anchor" {{ $player->position == 'Anchor' ? 'selected' : '' }}>Anchor</option>
                    <option value="Flank" {{ $player->position == 'Flank' ? 'selected' : '' }}>Flank</option>
                    <option value="Pivot" {{ $player->position == 'Pivot' ? 'selected' : '' }}>Pivot</option>
                    <option value="Goalkeeper" {{ $player->position == 'Goalkeeper' ? 'selected' : '' }}>Goalkeeper</option>
                </select>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Metode Pembayaran (Payment Plan)</label>
                <select name="payment_plan" style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                    <option value="both" {{ $player->payment_plan == 'both' ? 'selected' : '' }}>Keduanya (Bulanan & Per Sesi)</option>
                    <option value="monthly" {{ $player->payment_plan == 'monthly' ? 'selected' : '' }}>Hanya Bulanan</option>
                    <option value="per_session" {{ $player->payment_plan == 'per_session' ? 'selected' : '' }}>Hanya Per Sesi</option>
                </select>
                <p style="color: var(--text-muted); font-size: 12px; margin-top: 8px;">Pilih metode pembayaran yang tersedia untuk pemain ini.</p>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <a href="{{ route('players.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
