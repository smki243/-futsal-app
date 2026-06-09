<x-guest-layout>
    <!-- Validation Errors -->
    <x-auth-validation-errors class="mb-4" :errors="$errors" />

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus 
                   style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
        </div>

        <!-- Email Address -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required 
                   style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
        </div>

        <!-- Password -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Password</label>
            <input type="password" name="password" required autocomplete="new-password"
                   style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
        </div>

        <!-- Confirm Password -->
        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   style="width: 100%; background: #1a1a1a; border: 1px solid var(--border); border-radius: 8px; padding: 12px; color: white;">
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px;">
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                Daftar Sekarang
            </button>

            <a href="{{ route('login') }}" style="text-align: center; font-size: 14px; color: var(--text-muted); text-decoration: none;">
                Sudah punya akun? Log in
            </a>
        </div>
    </form>
</x-guest-layout>
