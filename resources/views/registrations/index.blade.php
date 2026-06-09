<x-app-layout>
    <x-slot name="header">Daftar Undangan Sparing</x-slot>
    <x-slot name="actions">
        <a href="{{ route('registrations.create') }}" class="btn-primary">
            <i data-lucide="plus"></i> Tambah Undangan
        </a>
    </x-slot>

    <div style="margin-bottom: 24px;">
        <form action="{{ route('registrations.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 12px; width: 100%;">
            <div style="flex: 1; min-width: 200px; display: flex; gap: 12px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tim, manager, atau WA..." style="flex: 1; background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 12px; color: white;">
                <button type="submit" class="btn-primary" style="padding: 12px 24px;">
                    <i data-lucide="search"></i>
                </button>
            </div>
            @if(request('search'))
                <a href="{{ route('registrations.index') }}" class="btn-outline" style="padding: 12px; display: flex; align-items: center; justify-content: center;">Reset</a>
            @endif
        </form>
    </div>

    <div class="futsal-card">
        <div class="table-responsive">
            <table class="futsal-table">
                <thead>
                    <tr>
                        <th>Nama Tim Lawan</th>
                        <th>Tanggal Sparing</th>
                        <th>Manager</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registrations as $reg)
                        <tr>
                            <td><strong>{{ $reg->team_name }}</strong></td>
                            <td>{{ $reg->sparing_date ? \Carbon\Carbon::parse($reg->sparing_date)->format('d M Y') : '-' }}</td>
                            <td>{{ $reg->manager_name }}</td>
                            <td>{{ $reg->phone }}</td>
                            <td><span class="badge badge-{{ $reg->status }}">{{ $reg->status }}</span></td>
                            <td style="text-align: right;">
                                @if($reg->status === 'pending')
                                    <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                        <form action="{{ route('registrations.status', $reg) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn-outline" style="color: var(--success); border-color: var(--success); padding: 8px 16px; font-size: 13px;">Terima</button>
                                        </form>
                                        <form action="{{ route('registrations.status', $reg) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn-outline" style="color: var(--danger); border-color: var(--danger); padding: 8px 16px; font-size: 13px;">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span style="color: var(--text-muted); font-size: 12px;">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
