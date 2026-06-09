<x-app-layout>
    <x-slot name="header">Permintaan Status Pemain</x-slot>

    <div class="futsal-card">
        <table class="futsal-table">
            <thead>
                <tr>
                    <th>Pemain</th>
                    <th>Jenis Pengajuan</th>
                    <th>Alasan</th>
                    <th>Tanggal</th>
                    <th>Status Saat Ini</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $reg)
                    <tr>
                        <td>
                            <div style="font-weight: 700;">{{ $reg->user->name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $reg->user->email }}</div>
                        </td>
                        <td>
                            <span class="badge" style="background: {{ $reg->type == 'exit' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(59, 130, 246, 0.1)' }}; color: {{ $reg->type == 'exit' ? '#ef4444' : '#3b82f6' }};">
                                {{ strtoupper($reg->type) }}
                            </span>
                        </td>
                        <td style="max-width: 300px; font-size: 13px; color: var(--text-muted);">
                            {{ $reg->reason }}
                        </td>
                        <td>{{ $reg->created_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $reg->status }}">{{ $reg->status }}</span>
                        </td>
                        <td style="text-align: right;">
                            @if($reg->status === 'pending')
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <form action="{{ route('status_requests.status', $reg) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn-primary" style="padding: 8px 16px; font-size: 12px; background: var(--success); border-color: var(--success);">Setujui</button>
                                    </form>
                                    <form action="{{ route('status_requests.status', $reg) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn-outline" style="padding: 8px 16px; font-size: 12px; color: var(--danger); border-color: var(--danger);">Tolak</button>
                                    </form>
                                </div>
                            @else
                                <span style="font-size: 11px; color: var(--text-muted);">Processed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 40px;">Belum ada permintaan perubahan status.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
