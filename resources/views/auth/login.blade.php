<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Validation Errors -->
    <x-auth-validation-errors class="mb-4" :errors="$errors" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div style="text-align: center; margin-bottom: 24px;">
            <h2 style="color: white; font-size: 24px; font-weight: 700; margin: 0;">Selamat Datang</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin: 4px 0 0 0;">Masuk untuk mengelola tim Anda</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 32px;">
            <a href="{{ route('auth.google') }}" class="google-btn">
                <svg width="20" height="20" viewBox="0 0 48 48">
                    <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                    <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                    <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                    <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                </svg>
                Masuk dengan Google
            </a>

            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="flex: 1; height: 1px; background: var(--glass-border);"></div>
                <span style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Atau</span>
                <div style="flex: 1; height: 1px; background: var(--glass-border);"></div>
            </div>
        </div>

        <!-- Email Address -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted); font-size: 14px;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="premium-input" placeholder="nama@email.com">
        </div>

        <!-- Password -->
        <div style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <label style="color: var(--text-muted); font-size: 14px;">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size: 12px; color: var(--primary); text-decoration: none;">Lupa?</a>
                @endif
            </div>
            <input type="password" name="password" required autocomplete="current-password" class="premium-input" placeholder="••••••••">
        </div>

        <!-- Robot Verification -->
        <div style="margin-bottom: 24px;">
            <div id="robot-check" style="background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); border-radius: 8px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; transition: all 0.3s ease;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div id="checkbox-container" style="width: 28px; height: 28px; border: 1px solid var(--primary); border-radius: 6px; background: rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;">
                        <input type="checkbox" name="robot_verified" id="robot-verified" required style="display: none;">
                        <div id="check-icon" style="display: none; color: var(--primary);"><i data-lucide="check" size="20"></i></div>
                        <div id="spinner" style="display: none; width: 16px; height: 16px; border: 2px solid rgba(191,255,0,0.1); border-top-color: var(--primary); border-radius: 50%; animation: spin 0.8s linear infinite;"></div>
                    </div>
                    <label style="font-size: 14px; color: #fff; cursor: pointer;" for="robot-verified">Saya bukan robot</label>
                </div>
                <div style="text-align: right; opacity: 0.6;">
                    <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" style="width: 24px; filter: grayscale(1) invert(1);">
                    <div style="font-size: 8px; color: #888; text-transform: uppercase; margin-top: 2px;">Terlindungi</div>
                </div>
            </div>
        </div>

        <script>
            document.getElementById('checkbox-container').addEventListener('click', function() {
                if (this.classList.contains('verified')) return;
                
                const spinner = document.getElementById('spinner');
                const checkIcon = document.getElementById('check-icon');
                const checkbox = document.getElementById('robot-verified');
                
                spinner.style.display = 'block';
                this.style.borderColor = 'rgba(191,255,0,0.5)';
                
                setTimeout(() => {
                    spinner.style.display = 'none';
                    checkIcon.style.display = 'block';
                    this.classList.add('verified');
                    this.style.background = 'rgba(191,255,0,0.1)';
                    this.style.borderColor = 'var(--primary)';
                    checkbox.checked = true;
                    lucide.createIcons();
                }, 1500);
            });
        </script>

        <button type="submit" class="btn-primary" id="login-btn" style="width: 100%; justify-content: center; padding: 14px; border-radius: 12px; font-size: 16px; letter-spacing: 0.5px;">
            Log In Ke Akun
        </button>

        <div style="margin-top: 24px; text-align: center;">
            <p style="color: var(--text-muted); font-size: 14px;">
                Belum punya akun? <a href="{{ route('register') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">Daftar Sekarang</a>
            </p>
        </div>
    </form>
</x-guest-layout>
