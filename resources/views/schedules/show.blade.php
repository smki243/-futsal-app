<x-app-layout>
    <x-slot name="header">{{ $schedule->title }}</x-slot>
    <x-slot name="actions">
        <div style="display: flex; gap: 12px;">
            @if(Auth::user()->isAdmin())
                @if($schedule->status === 'scheduled')
                    <form action="{{ route('schedules.complete', $schedule) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary" style="background: var(--success); color: #000;">
                            <i data-lucide="check-circle"></i> Selesaikan Sesi
                        </button>
                    </form>
                @endif
                <a href="{{ route('schedules.edit', $schedule) }}" class="btn-outline">
                    <i data-lucide="edit"></i> Edit
                </a>
            @endif
        </div>
    </x-slot>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px;">
        <!-- Info Column -->
        <div>
            <div class="futsal-card" style="margin-bottom: 24px;">
                <h3 style="margin: 0 0 16px 0; font-size: 18px;">Detail Sesi</h3>
                <div style="margin-bottom: 12px;">
                    <span style="color: var(--text-muted); font-size: 14px;">Tanggal</span>
                    <div style="font-weight: 600;">{{ \Carbon\Carbon::parse($schedule->date)->format('d F Y') }}</div>
                </div>
                <div style="margin-bottom: 12px;">
                    <span style="color: var(--text-muted); font-size: 14px;">Waktu</span>
                    <div style="font-weight: 600;">{{ $schedule->time }}</div>
                </div>
                <div style="margin-bottom: 12px;">
                    <span style="color: var(--text-muted); font-size: 14px;">Lokasi</span>
                    <div style="font-weight: 600;">{{ $schedule->location }}</div>
                </div>
                <div>
                    <span style="color: var(--text-muted); font-size: 14px;">Pelatih</span>
                    <div style="font-weight: 600;">{{ $schedule->coach->name }}</div>
                </div>
            </div>

            <div class="futsal-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h3 style="margin: 0; font-size: 18px;">Presensi</h3>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('attendance.index', $schedule) }}" class="btn-outline" style="padding: 4px 12px; font-size: 12px;">Update</a>
                    @else
                        @php $myAtt = $schedule->attendances->where('user_id', Auth::id())->first(); @endphp
                        @if(!$myAtt || !$myAtt->photo)
                            <a href="{{ route('attendance.index', $schedule) }}" class="btn-primary" style="padding: 4px 12px; font-size: 12px;">Absen Sekarang</a>
                        @else
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <img src="{{ asset('storage/' . $myAtt->photo) }}" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover; border: 1px solid var(--primary);">
                                <a href="{{ route('attendance.index', $schedule) }}" class="badge badge-present" style="text-decoration: none;">Lihat Bukti</a>
                            </div>
                        @endif
                    @endif
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @php
                        $presentCount = $schedule->attendances->where('status', 'present')->count();
                        $totalPlayers = \App\Models\User::where('role', 'player')->count();
                    @endphp
                    <div style="display: flex; justify-content: space-between;">
                        <span>Hadir</span>
                        <span style="color: var(--primary); font-weight: 700;">{{ $presentCount }}</span>
                    </div>
                    <div style="background: #333; height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background: var(--primary); width: {{ $totalPlayers > 0 ? ($presentCount/$totalPlayers)*100 : 0 }}%; height: 100%;"></div>
                    </div>
                    <span style="font-size: 12px; color: var(--text-muted);">{{ $presentCount }} dari {{ $totalPlayers }} pemain terdaftar</span>
                </div>
            </div>
        </div>

        <!-- Management Column -->
        <div style="display: flex; flex-direction: column; gap: 40px;">
            <!-- Notes -->
            <div class="futsal-card">
                <h3 style="margin: 0 0 24px 0; font-size: 20px;">Catatan & Dokumentasi</h3>
                
                @if(Auth::user()->isAdmin())
                <form action="{{ route('schedules.notes.store', $schedule) }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 30px;">
                    @csrf
                    <div style="margin-bottom: 16px;">
                        <textarea name="notes" placeholder="Fokus latihan hari ini (passing, shooting, dll)..." required 
                                  style="width: 100%; min-height: 100px; background: #1a1a1a; border: 1px solid var(--border); border-radius: 12px; padding: 16px; color: white; font-family: inherit;">{{ $schedule->notes ?? '' }}</textarea>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; margin-bottom: 8px; color: var(--text-muted); font-size: 14px;">Upload Dokumentasi (Foto)</label>
                        <input type="file" name="attachments[]" multiple style="color: var(--text-muted);">
                    </div>
                    <button type="submit" class="btn-primary" style="padding: 8px 20px; font-size: 14px;">Simpan Catatan</button>
                </form>
                @endif

                @if($schedule->notes)
                    <div style="background: #1a1a1a; padding: 20px; border-radius: 12px; border-left: 4px solid var(--primary); margin-bottom: 24px;">
                        <p style="margin: 0; white-space: pre-line;">{{ $schedule->notes }}</p>
                    </div>

                    @if($schedule->attachments)
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px;">
                            @foreach($schedule->attachments as $file)
                                <div style="aspect-ratio: 1; border-radius: 12px; overflow: hidden; border: 1px solid var(--border);">
                                    <img src="{{ asset('storage/' . $file) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    @if(!Auth::user()->isAdmin())
                    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i data-lucide="file-text" size="48" style="margin-bottom: 16px; opacity: 0.2;"></i>
                        <p>Belum ada catatan latihan untuk sesi ini.</p>
                    </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
