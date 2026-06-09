<x-app-layout>
    <x-slot name="header">Pengeluaran Tim</x-slot>

    <div style="display: flex; gap: 24px; margin-bottom: 24px; align-items: flex-start; flex-wrap: wrap;">
        <!-- Summary Card -->
        <div class="futsal-card" style="flex: 1; min-width: 300px; border-top: 4px solid var(--danger);">
            <h3 style="margin-bottom: 8px;">Total Pengeluaran</h3>
            <div style="font-size: 32px; font-weight: 800; color: var(--danger);">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 8px;">Keseluruhan biaya operasional tim.</p>
        </div>

        <!-- Add Expense Card -->
        <div class="futsal-card" style="flex: 2; min-width: 300px;">
            <h3 style="margin-bottom: 16px;">Catat Pengeluaran Baru</h3>
            <form action="{{ route('expenses.store') }}" method="POST" style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
                @csrf
                <div style="flex: 1; min-width: 200px;">
                    <label class="futsal-label">Deskripsi</label>
                    <input type="text" name="description" class="futsal-input" required placeholder="Contoh: Sewa Lapangan 2 Jam" style="margin-bottom: 0;">
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <label class="futsal-label">Jumlah (Rp)</label>
                    <input type="number" name="amount" class="futsal-input" required placeholder="150000" min="0" style="margin-bottom: 0;">
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <label class="futsal-label">Tanggal</label>
                    <input type="date" name="date" class="futsal-input" required value="{{ date('Y-m-d') }}" style="margin-bottom: 0;">
                </div>
                <div>
                    <button type="submit" class="btn-primary" style="height: 42px; display: flex; align-items: center; background: var(--danger);">Catat</button>
                </div>
            </form>
        </div>
    </div>

    <div style="margin-bottom: 24px;">
        <form action="{{ route('expenses.index') }}" method="GET" style="display: flex; gap: 12px; max-width: 500px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari deskripsi atau jumlah..." style="flex: 1; background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 12px; color: white;">
            <button type="submit" class="btn-primary" style="padding: 12px 24px; background: var(--danger);">
                <i data-lucide="search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('expenses.index') }}" class="btn-outline" style="padding: 12px;">Reset</a>
            @endif
        </form>
    </div>

    <div class="futsal-card">
        <h3 style="margin-bottom: 24px;">Riwayat Pengeluaran</h3>
        <div style="overflow-x: auto;">
            <table class="futsal-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Jumlah</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($expense->date)->format('d M Y') }}</td>
                            <td>{{ $expense->description }}</td>
                            <td style="color: var(--danger); font-weight: 600;">- Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                            <td style="text-align: right;">
                                <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan ini?');" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-outline" style="padding: 6px 12px; font-size: 12px; color: var(--danger); border-color: var(--danger);">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 24px; color: var(--text-muted);">Belum ada catatan pengeluaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
