<x-app-layout>
    <x-slot name="header">Absensi: {{ $schedule->title }}</x-slot>

    @if(!Auth::user()->isAdmin())
        <!-- Player View: Check-in Form -->
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="futsal-card">
                <div style="text-align: center; margin-bottom: 30px;">
                    <h3 style="margin-bottom: 8px;">Bukti Kehadiran</h3>
                    <p style="color: var(--text-muted); font-size: 14px;">Silakan upload foto selfie kamu di lapangan sebagai bukti kehadiran.</p>
                </div>

                @if($myAttendance && $myAttendance->photo)
                    <div style="text-align: center;">
                        <div style="background: rgba(191, 255, 0, 0.1); color: var(--primary); padding: 16px; border-radius: 12px; margin-bottom: 24px; border: 1px solid var(--primary);">
                            <i data-lucide="check-circle" style="margin-bottom: 8px;"></i>
                            <div>Kamu sudah berhasil absen hari ini!</div>
                        </div>
                        <img src="{{ asset('storage/' . $myAttendance->photo) }}" 
                             style="width: 100%; border-radius: 16px; border: 1px solid var(--border); margin-bottom: 20px;" 
                             alt="Bukti Kehadiran">
                        <p style="color: var(--text-muted); font-size: 12px;">Waktu Absen: {{ $myAttendance->updated_at->format('H:i') }} WIB</p>
                    </div>
                @else
                    <form action="{{ route('attendance.store', $schedule) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div style="margin-bottom: 30px;">
                            <div id="photo-preview-container" style="display: none; margin-bottom: 20px;">
                                <img id="photo-preview" src="#" style="width: 100%; max-width: 400px; margin: 0 auto; display: block; border-radius: 16px; border: 2px solid var(--primary);">
                            </div>
                            
                            <div id="camera-container" style="display: none; margin-bottom: 20px; text-align: center;">
                                <video id="camera-stream" autoplay playsinline style="width: 100%; max-width: 400px; border-radius: 16px; border: 2px solid var(--primary); background: #000;"></video>
                                <div style="display: flex; gap: 16px; justify-content: center; margin-top: 16px;">
                                    <button type="button" onclick="takeSnapshot()" class="btn-primary">
                                        <i data-lucide="camera"></i> Jepret Foto
                                    </button>
                                    <button type="button" onclick="closeCamera()" class="btn-outline">Batal</button>
                                </div>
                            </div>

                            <div id="upload-options" style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                                <button type="button" onclick="openCamera()" class="btn-primary" style="flex: 1; min-width: 200px; justify-content: center; padding: 20px;">
                                    <i data-lucide="camera" size="24"></i> Buka Kamera
                                </button>
                                <label for="photo-input" class="btn-outline" style="flex: 1; min-width: 200px; justify-content: center; padding: 20px; cursor: pointer; margin: 0;">
                                    <i data-lucide="upload" size="24"></i> Upload File
                                </label>
                            </div>

                            <input type="file" id="photo-input" name="photo" accept="image/*" capture="user" required style="display: none;" onchange="previewImage(this)">
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 16px;">
                            Kirim Absensi Saya
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <script>
            let stream = null;

            async function openCamera() {
                const cameraContainer = document.getElementById('camera-container');
                const uploadOptions = document.getElementById('upload-options');
                const previewContainer = document.getElementById('photo-preview-container');
                
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } });
                    const video = document.getElementById('camera-stream');
                    video.srcObject = stream;
                    cameraContainer.style.display = 'block';
                    uploadOptions.style.display = 'none';
                    previewContainer.style.display = 'none';
                } catch (err) {
                    alert('Tidak dapat mengakses kamera. Pastikan Anda memberikan izin akses kamera di browser Anda.');
                    console.error(err);
                }
            }

            function closeCamera() {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }
                document.getElementById('camera-container').style.display = 'none';
                document.getElementById('upload-options').style.display = 'flex';
            }

            function takeSnapshot() {
                const video = document.getElementById('camera-stream');
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);
                
                canvas.toBlob((blob) => {
                    const file = new File([blob], "selfie_absensi.jpg", { type: "image/jpeg" });
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    document.getElementById('photo-input').files = dt.files;
                    
                    document.getElementById('photo-preview').src = canvas.toDataURL('image/jpeg');
                    document.getElementById('photo-preview-container').style.display = 'block';
                    
                    closeCamera();
                }, 'image/jpeg', 0.8);
            }

            function previewImage(input) {
                const container = document.getElementById('photo-preview-container');
                const preview = document.getElementById('photo-preview');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        container.style.display = 'block';
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
    @else
        <!-- Admin View: List of Attendances -->
        <div class="futsal-card">
            <h3 style="margin-bottom: 24px;">Data Absensi Pemain</h3>
            
            <table class="futsal-table">
                <thead>
                    <tr>
                        <th>Pemain</th>
                        <th>Status</th>
                        <th>Bukti Foto</th>
                        <th>Rating / Note</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <form action="{{ route('attendance.store', $schedule) }}" method="POST">
                        @csrf
                        @foreach($users as $user)
                        @php $att = $attendances->where('user_id', $user->id)->first(); @endphp
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $user->name }}</div>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $user->position }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $att ? $att->status : 'absent' }}">
                                    {{ $att ? strtoupper($att->status) : 'BELUM ABSEN' }}
                                </span>
                            </td>
                            <td>
                                @if($att && $att->photo)
                                    <a href="{{ asset('storage/' . $att->photo) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $att->photo) }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border);">
                                    </a>
                                @else
                                    <span style="color: var(--text-muted); font-size: 12px;">Tanpa Foto</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <input type="number" name="attendances[{{ $user->id }}][rating]" value="{{ $att->rating ?? '' }}" min="1" max="10" placeholder="Star" style="width: 60px; background: #1a1a1a; border: 1px solid var(--border); border-radius: 6px; padding: 4px 8px; color: white;">
                                    <input type="text" name="attendances[{{ $user->id }}][performance_note]" value="{{ $att->performance_note ?? '' }}" placeholder="Catatan Pelatih" style="flex: 1; background: #1a1a1a; border: 1px solid var(--border); border-radius: 6px; padding: 4px 8px; color: white;">
                                    <input type="hidden" name="attendances[{{ $user->id }}][status]" value="{{ $att ? $att->status : 'absent' }}">
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <select onchange="this.parentElement.previousElementSibling.querySelector('input[type=hidden]').value = this.value" style="background: #1a1a1a; border: 1px solid var(--border); border-radius: 6px; padding: 4px; color: white; font-size: 12px;">
                                        <option value="present" {{ ($att && $att->status == 'present') ? 'selected' : '' }}>Hadir</option>
                                        <option value="absent" {{ (!$att || $att->status == 'absent') ? 'selected' : '' }}>Alpa</option>
                                        <option value="sick" {{ ($att && $att->status == 'sick') ? 'selected' : '' }}>Sakit</option>
                                        <option value="permission" {{ ($att && $att->status == 'permission') ? 'selected' : '' }}>Izin</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="5" style="text-align: right; padding-top: 30px;">
                                <button type="submit" class="btn-primary">Simpan Rating & Status</button>
                            </td>
                        </tr>
                    </form>
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>
