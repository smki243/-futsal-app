<x-guest-layout>
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="color: white; margin-bottom: 8px;">Gabung FUTSAL PRO</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Isi formulir di bawah untuk mendaftar sebagai pemain.</p>
    </div>

    @if(session('success'))
        <div style="background: rgba(191, 255, 0, 0.1); color: var(--primary); padding: 16px; border-radius: 12px; border: 1px solid var(--primary); margin-bottom: 24px; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('player_registrations.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nama Lengkap</label>
            <input type="text" name="name" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Alamat Email</label>
            <input type="email" name="email" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nomor WhatsApp</label>
            <input type="text" name="phone" placeholder="0812..." required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Posisi Favorit</label>
            <select name="position" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                <option value="Anchor">Anchor</option>
                <option value="Flank">Flank</option>
                <option value="Pivot">Pivot</option>
                <option value="Goalkeeper">Goalkeeper</option>
            </select>
        </div>

        <div class="responsive-grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 20px;">
            <div>
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Provinsi</label>
                <select id="province-select" name="province" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                    <option value="">Pilih Provinsi</option>
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Kota/Kabupaten</label>
                <select id="city-select" name="city" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
                    <option value="">Pilih Kota</option>
                </select>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Alamat Lengkap</label>
            <textarea name="address" rows="2" required style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white; resize: none;"></textarea>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px;">
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Kirim Pendaftaran</button>
            <a href="{{ route('login') }}" style="text-align: center; font-size: 14px; color: var(--text-muted); text-decoration: none;">Sudah punya akun? Log in</a>
        </div>
    </form>

    <script>
        let regionData = [];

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
                    provSelect.appendChild(opt);
                });
            } catch (e) {
                console.error("Error loading regions:", e);
            }
        }

        document.getElementById('province-select').addEventListener('change', function() {
            const cityName = this.value;
            const citySelect = document.getElementById('city-select');
            citySelect.innerHTML = '<option value="">Pilih Kota</option>';
            
            const selectedProv = regionData.find(p => p.name === cityName);
            if (selectedProv) {
                selectedProv.cities.forEach(city => {
                    const opt = document.createElement('option');
                    opt.value = city;
                    opt.innerText = city;
                    citySelect.appendChild(opt);
                });
            }
        });

        loadRegionData();
    </script>
</x-guest-layout>
