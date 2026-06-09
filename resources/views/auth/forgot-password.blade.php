<x-guest-layout>
    <div style="margin-bottom: 24px; font-size: 14px; color: var(--text-muted);">
        Lupa password? Jangan khawatir. Masukkan alamat email kamu dan kami akan mengirimkan link untuk mengatur ulang password.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Validation Errors -->
    <x-auth-validation-errors class="mb-4" :errors="$errors" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus 
                   style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px;">
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                Kirim Link Reset Password
            </button>
            <a href="{{ route('login') }}" style="text-align: center; font-size: 14px; color: var(--text-muted); text-decoration: none;">
                Kembali ke Log in
            </a>
        </div>
    </form>
</x-guest-layout>
