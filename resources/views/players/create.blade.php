<x-app-layout>
    <x-slot name="header">Tambah Pemain Baru</x-slot>

    <div class="futsal-card" style="max-width: 600px;">
        <form action="{{ route('players.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nama Lengkap</label>
                <input type="text" name="name" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Email</label>
                <input type="email" name="email" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Password</label>
                <input type="password" name="password" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Posisi</label>
                    <select name="position" style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                        <option value="Pivot">Pivot</option>
                        <option value="Flank">Flank</option>
                        <option value="Anchor">Anchor</option>
                        <option value="Gk">Gk</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Telepon</label>
                    <input type="text" name="phone" style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                </div>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn-primary">Simpan Pemain</button>
                <a href="{{ route('players.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
