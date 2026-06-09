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
        <style>
            @media (max-width: 480px) {
                .guest-wrapper { padding: 16px !important; }
                .guest-wrapper .glass-card { padding: 24px !important; border-radius: 20px !important; }
                .guest-logo { font-size: 32px !important; }
                .guest-logo-wrap { margin-bottom: 28px !important; }
            }
        </style>
    </head>
    <body style="margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow-x: hidden;">
        <!-- Cinematic Background Elements -->
        <div class="cinematic-bg"></div>
        <div class="cinematic-overlay"></div>

        <div class="guest-wrapper" style="width: 100%; max-width: 440px; padding: 24px; position: relative; z-index: 10;" class="animate-fade-up">
            <div class="guest-logo-wrap" style="text-align: center; margin-bottom: 40px;">
                <h1 class="guest-logo" style="color: var(--primary); font-size: 42px; font-weight: 800; margin: 0; letter-spacing: -1px; text-shadow: 0 0 20px rgba(191, 255, 0, 0.3);">FUTSAL<span style="color: white;">PRO</span></h1>
                <p style="color: var(--text-muted); margin: 8px 0 0 0; font-size: 16px; font-weight: 400; letter-spacing: 2px; text-transform: uppercase;">Elite Management</p>
            </div>
            
            <div class="glass-card" style="padding: 32px;">
                {{ $slot }}
            </div>

            <p style="text-align: center; margin-top: 32px; color: var(--text-muted); font-size: 13px;">
                &copy; {{ date('Y') }} Futsal Pro Elite. Built for Champions.
            </p>
        </div>
        <script>
            lucide.createIcons();
        </script>
    </body>
</html>

