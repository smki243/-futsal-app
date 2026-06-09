<x-app-layout>
    <x-slot name="header">Daftar Pemain</x-slot>
    <x-slot name="actions">
        <a href="{{ route('players.create') }}" class="btn-primary">
            <i data-lucide="user-plus"></i> Tambah Pemain
        </a>
    </x-slot>

    <div style="margin-bottom: 24px;">
        <form action="{{ route('players.index') }}" method="GET" style="display: flex; gap: 12px; max-width: 500px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, posisi, atau kota..." style="flex: 1; background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 12px; color: white;">
            <button type="submit" class="btn-primary" style="padding: 12px 24px;">
                <i data-lucide="search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('players.index') }}" class="btn-outline" style="padding: 12px;">Reset</a>
            @endif
        </form>
    </div>

    <div class="futsal-card">
        <table class="futsal-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Posisi & Lokasi</th>
                    <th>Status</th>
                    <th>Kontak</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($players as $player)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 40px; height: 40px; background: #333; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--primary);">
                                    {{ substr($player->name, 0, 1) }}
                                </div>
                                <div>
                                    <div style="font-weight: 700;">{{ $player->name }}</div>
                                    <div style="font-size: 11px; color: var(--text-muted);">Member since {{ $player->created_at->format('M Y') }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="color: var(--primary); font-weight: 600;">{{ $player->position ?? 'Not Set' }}</div>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $player->city ?? '-' }}</div>
                        </td>
                        <td>
                            <form action="{{ route('players.status', $player) }}" method="POST" onchange="this.submit()">
                                @csrf
                                <select name="status" style="background: transparent; border: none; color: {{ $player->status == 'active' ? 'var(--success)' : ($player->status == 'inactive' ? 'var(--text-muted)' : 'var(--danger)') }}; font-weight: 700; font-size: 12px; cursor: pointer;">
                                    <option value="active" {{ $player->status == 'active' ? 'selected' : '' }}>ACTIVE</option>
                                    <option value="inactive" {{ $player->status == 'inactive' ? 'selected' : '' }}>INACTIVE</option>
                                    <option value="exited" {{ $player->status == 'exited' ? 'selected' : '' }}>EXITED</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <div style="font-size: 13px;">{{ $player->phone ?? '-' }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $player->email }}</div>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('players.stats', $player) }}" class="btn-outline" style="padding: 8px 12px; border-color: var(--primary); color: var(--primary);">
                                    <i data-lucide="bar-chart-2" size="16"></i>
                                </a>
                                <a href="{{ route('players.edit', $player) }}" class="btn-outline" style="padding: 8px 12px;">
                                    <i data-lucide="edit" size="16"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
