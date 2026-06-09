<x-app-layout>
    <x-slot name="header">Pengaturan Profil</x-slot>

    <div style="display: grid; grid-template-columns: {{ Auth::user()->role == 'player' ? '1fr 300px' : '1fr' }}; gap: 40px; align-items: start;">
        <div class="futsal-card">
            <div style="margin-bottom: 24px; border-bottom: 1px solid var(--border); padding-bottom: 16px; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 20px;">Pengaturan Profil</h3>
                <span class="badge" style="background: var(--primary); color: #000;">{{ strtoupper(Auth::user()->role) }}</span>
            </div>
            
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 30px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $user->name }}" required 
                               style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Alamat Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" required 
                               style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" 
                               style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Posisi</label>
                        <input type="text" value="{{ $user->position ?? '-' }}" disabled 
                               style="width: 100%; background: #111; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: #666; cursor: not-allowed;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Provinsi</label>
                        <select id="province-select" name="province" style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                            <option value="">Pilih Provinsi</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Kota/Kabupaten</label>
                        <select id="city-select" name="city" style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                            <option value="">Pilih Kota</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Alamat Lengkap</label>
                    <textarea name="address" rows="2" style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">{{ $user->address }}</textarea>
                </div>

                <script>
                    let regionData = [];
                    const currentProvince = "{{ $user->province }}";
                    const currentCity = "{{ $user->city }}";

                    async function loadRegionData() {
                        try {
                            const response = await fetch('/data/regions.json');
                            const data = await response.json();
                            regionData = data.provinces;
                            
                            const provSelect = document.getElementById('province-select');
                            regionData.forEach(prov => {
                                const opt = document.createElement('option');
                                opt.value = prov.name;
                                opt.innerText = prov.name;
                                if (prov.name === currentProvince) opt.selected = true;
                                provSelect.appendChild(opt);
                            });

                            if (currentProvince) updateCities(currentProvince);
                        } catch (e) {
                            console.error("Error loading regions:", e);
                        }
                    }

                    function updateCities(provinceName) {
                        const citySelect = document.getElementById('city-select');
                        citySelect.innerHTML = '<option value="">Pilih Kota</option>';
                        
                        const selectedProv = regionData.find(p => p.name === provinceName);
                        if (selectedProv) {
                            selectedProv.cities.forEach(city => {
                                const opt = document.createElement('option');
                                opt.value = city;
                                opt.innerText = city;
                                if (city === currentCity) opt.selected = true;
                                citySelect.appendChild(opt);
                            });
                        }
                    }

                    document.getElementById('province-select').addEventListener('change', function() {
                        updateCities(this.value);
                    });

                    loadRegionData();
                </script>

                <div style="border-top: 1px solid var(--border); padding-top: 30px; margin-top: 10px;">
                    <h4 style="margin-bottom: 20px; color: var(--primary);">Ubah Password</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Password Baru</label>
                            <input type="password" name="password" 
                                   style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" 
                                   style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                        </div>
                    </div>
                    <p style="color: var(--text-muted); font-size: 12px; margin-top: 12px;">Kosongkan jika tidak ingin mengubah password.</p>
                </div>

                <div style="margin-top: 40px;">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>

            @if(Auth::user()->isPlayer())
            <div style="margin-top: 60px; padding-top: 30px; border-top: 1px dashed var(--border);">
                <h3 style="margin-bottom: 8px; font-size: 18px; color: var(--danger);">Pengajuan Status Tim</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 24px;">Gunakan formulir ini jika Anda ingin keluar dari tim, sedang cedera, atau butuh waktu istirahat (vacation/rest).</p>
                
                <form action="{{ route('status_requests.store') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Jenis Pengajuan</label>
                        <select name="type" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                            <option value="exit">Keluar dari Tim (Exit)</option>
                            <option value="injury">Lapor Cedera (Injury)</option>
                            <option value="rest">Izin Istirahat / Vakum (Rest)</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Alasan / Keterangan</label>
                        <textarea name="reason" rows="3" required placeholder="Jelaskan alasan pengajuan Anda secara detail..." style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;"></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="background: var(--danger); border-color: var(--danger);">Kirim Pengajuan</button>
                </form>
            </div>
            @endif
        </div>

        @if(Auth::user()->role == 'player')
        <div style="text-align: center;">
            <h3 style="margin-bottom: 20px; font-size: 18px; color: var(--primary); font-weight: 800; letter-spacing: 1px;">ELITE PLAYER CARD</h3>
            <x-player-card :user="$user" />
            <p style="color: var(--text-muted); font-size: 12px; margin-top: 20px; line-height: 1.6;">Statistik ini diperbarui secara otomatis berdasarkan rating dari pelatih di setiap sesi latihan.</p>
        </div>
        @endif
    </div>
</x-app-layout>
