<x-app-layout>
    <x-slot name="header">Pendaftaran Pemain Baru</x-slot>

    <div style="margin-bottom: 24px;">
        <form action="{{ route('player_registrations.index') }}" method="GET" style="display: flex; gap: 12px; max-width: 500px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau kota..." style="flex: 1; background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 12px; color: white;">
            <button type="submit" class="btn-primary" style="padding: 12px 24px;">
                <i data-lucide="search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('player_registrations.index') }}" class="btn-outline" style="padding: 12px;">Reset</a>
            @endif
        </form>
    </div>

    <div class="futsal-card">
        <table class="futsal-table">
            <thead>
                <tr>
                    <th>Nama Calon Pemain</th>
                    <th>Email</th>
                    <th>WA</th>
                    <th>Posisi</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $reg)
                    <tr>
                        <td><strong>{{ $reg->name }}</strong></td>
                        <td>{{ $reg->email }}</td>
                        <td>{{ $reg->phone }}</td>
                        <td>{{ $reg->position }}</td>
                        <td><span class="badge badge-{{ $reg->status }}">{{ $reg->status }}</span></td>
                        <td style="text-align: right;">
                            @if($reg->status === 'pending')
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <form action="{{ route('player_registrations.status', $reg) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn-outline" style="color: var(--success); border-color: var(--success); padding: 6px 12px; font-size: 12px;">Terima & Buat Akun</button>
                                    </form>
                                    <form action="{{ route('player_registrations.status', $reg) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn-outline" style="color: var(--danger); border-color: var(--danger); padding: 6px 12px; font-size: 12px;">Tolak</button>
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
</x-app-layout>
