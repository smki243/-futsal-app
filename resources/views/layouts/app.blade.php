<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Futsal Pro') }}</title>

        <!-- Scripts -->
        <link rel="stylesheet" href="{{ asset('css/futsal.css') }}">
        <script src="https://unpkg.com/lucide@latest"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body>
        <!-- Global Loading Spinner -->
        <div id="global-loader" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 9999; display: flex; flex-direction: column; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
            <div style="width: 60px; height: 60px; border: 5px solid rgba(191, 255, 0, 0.1); border-top-color: var(--primary); border-radius: 50%; animation: spin 1s linear infinite;"></div>
            <div style="margin-top: 20px; color: white; font-weight: 700; letter-spacing: 2px; font-size: 14px;">PROCESSING...</div>
        </div>

        <style>
            @keyframes spin { to { transform: rotate(360deg); } }
            
            /* Toast Notification Style */
            .toast-notification {
                position: fixed; top: 30px; right: 30px; 
                background: #fff; color: #000;
                padding: 16px 24px; border-radius: 12px;
                display: flex; align-items: center; gap: 12px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.4);
                transform: translateX(120%); transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                z-index: 10000; border-left: 6px solid var(--primary);
                font-weight: 600;
            }
            .toast-notification.show { transform: translateX(0); }
        </style>

        <div id="toast" class="toast-notification">
            <i data-lucide="check-circle" style="color: var(--primary);"></i>
            <span id="toast-message">Success! Action completed.</span>
        </div>

        <div class="sidebar">
            <div style="margin-bottom: 40px; padding: 0 16px;">
                <h1 style="color: var(--primary); font-size: 24px; font-weight: 800;">FUTSAL<span style="color: white;">PRO</span></h1>
            </div>

            <nav>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard"></i> Dashboard
                </a>
                
                @if(Auth::user()->isAdmin())
                <a href="{{ route('schedules.index') }}" class="nav-link {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                    <i data-lucide="calendar"></i> Jadwal Latihan
                </a>
                <a href="{{ route('players.index') }}" class="nav-link {{ request()->routeIs('players.*') ? 'active' : '' }}">
                    <i data-lucide="users"></i> Daftar Pemain
                </a>
                <a href="{{ route('player_registrations.index') }}" class="nav-link {{ request()->routeIs('player_registrations.*') ? 'active' : '' }}">
                    <i data-lucide="user-plus"></i> Pendaftaran Masuk
                </a>
                <a href="{{ route('registrations.index') }}" class="nav-link {{ request()->routeIs('registrations.*') ? 'active' : '' }}">
                    <i data-lucide="swords"></i> Pendaftaran Sparing
                </a>
                <a href="{{ route('status_requests.index') }}" class="nav-link {{ request()->routeIs('status_requests.*') ? 'active' : '' }}">
                    <i data-lucide="user-x"></i> Permintaan Status
                </a>
                <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <i data-lucide="credit-card"></i> Pemasukan
                </a>
                <a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                    <i data-lucide="trending-down"></i> Pengeluaran
                </a>
                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i data-lucide="file-text"></i> Laporan Tim
                </a>
                @else
                <a href="{{ route('schedules.index') }}" class="nav-link {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                    <i data-lucide="calendar"></i> Jadwal Saya
                </a>
                <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <i data-lucide="credit-card"></i> Pembayaran Saya
                </a>
                @endif

                <div style="margin-top: 40px; border-top: 1px solid var(--border); padding-top: 20px;">
                    <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px;">
                        <img src="{{ Auth::user()->avatar_url }}" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover;">
                        Profil Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                        @csrf
                        <button type="submit" class="nav-link" style="width: 100%; border: none; background: none; cursor: pointer; color: var(--danger);">
                            <i data-lucide="log-out"></i> Logout
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <div class="main-content">
            <header>
                <div>
                    <h2 style="font-weight: 700; margin: 0;">{{ $header ?? 'Dashboard' }}</h2>
                    <p style="color: var(--text-muted); margin: 4px 0 0 0;">Welcome back, {{ Auth::user()->name }}</p>
                </div>
                <div class="header-actions">
                    {{ $actions ?? '' }}
                </div>
            </header>

            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Mobile Bottom Navigation -->
        <div class="bottom-nav">
            <a href="{{ route('dashboard') }}" class="bottom-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" size="20"></i>
                <span>Home</span>
            </a>
            
            @if(Auth::user()->isAdmin())
            <a href="{{ route('schedules.index') }}" class="bottom-nav-link {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                <i data-lucide="calendar" size="20"></i>
                <span>Jadwal</span>
            </a>
            <a href="{{ route('payments.index') }}" class="bottom-nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                <i data-lucide="wallet" size="20"></i>
                <span>Kas Tim</span>
            </a>
            <a href="{{ route('reports.index') }}" class="bottom-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i data-lucide="bar-chart-2" size="20"></i>
                <span>Laporan</span>
            </a>
            @else
            <a href="{{ route('schedules.index') }}" class="bottom-nav-link {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                <i data-lucide="calendar" size="20"></i>
                <span>Jadwal</span>
            </a>
            <a href="{{ route('payments.index') }}" class="bottom-nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                <i data-lucide="credit-card" size="20"></i>
                <span>Bayar</span>
            </a>
            @endif

            <a href="{{ route('profile.edit') }}" class="bottom-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i data-lucide="user" size="20"></i>
                <span>Profil</span>
            </a>
        </div>

        <script>
            lucide.createIcons();

            // --- Global Toast Function ---
            function showToast(message) {
                const toast = document.getElementById('toast');
                document.getElementById('toast-message').innerText = message;
                toast.classList.add('show');
                setTimeout(() => { toast.classList.remove('show'); }, 4000);
            }

            @if(session('success'))
                showToast("{{ session('success') }}");
            @endif

            // --- Form Loading Handler ---
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (this.id === 'logout-form') return;
                    document.getElementById('global-loader').style.display = 'flex';
                });
            });

            // Hide loader when page is loaded (useful for back button)
            window.onpageshow = function(event) {
                if (event.persisted) {
                    document.getElementById('global-loader').style.display = 'none';
                }
            };
            
            // Initial hide of loader
            document.getElementById('global-loader').style.display = 'none';
        </script>
    </body>
</html>
