<x-app-layout>
    <x-slot name="header">Daftarkan Sparing</x-slot>

    <div class="futsal-card" style="max-width: 600px;">
        <form action="{{ route('registrations.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nama Tim Kamu</label>
                <input type="text" name="team_name" placeholder="Contoh: Garuda FC" required 
                       style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Tanggal Sparing yang Diinginkan</label>
                <input type="date" name="sparing_date" required 
                       style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nama Manager/Penanggung Jawab</label>
                <input type="text" name="manager_name" required 
                       style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
            </div>

            <div class="responsive-grid" style="gap: 20px; margin-bottom: 30px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nomor WhatsApp</label>
                    <input type="text" name="phone" placeholder="0812..." required 
                           style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Jumlah Pemain</label>
                    <input type="number" name="player_count" value="12" required 
                           style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                </div>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Catatan Tambahan (Opsional)</label>
                <textarea name="notes" placeholder="Misal: Jam main jam 8 malam ya coach..." style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;"></textarea>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn-primary">Kirim Undangan Sparing</button>
                <a href="{{ route('registrations.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
