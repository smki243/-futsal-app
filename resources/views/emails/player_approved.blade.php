<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran FUTSAL PRO Disetujui</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&display=swap');
        body {
            background-color: #111111;
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #ffffff;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #1a1a1a;
            border-radius: 16px;
            border: 1px solid #333333;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .header {
            padding: 30px;
            text-align: center;
            border-bottom: 1px solid #333333;
            background: linear-gradient(135deg, #1a1a1a 0%, #111111 100%);
        }
        .logo {
            font-size: 28px;
            font-weight: 800;
            color: #bfff00;
            letter-spacing: 1px;
            margin: 0;
            text-transform: uppercase;
        }
        .logo span {
            color: #ffffff;
        }
        .body-content {
            padding: 40px 30px;
        }
        .title {
            font-size: 22px;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 16px;
            color: #ffffff;
        }
        .desc {
            color: #a3a3a3;
            font-size: 15px;
            margin-bottom: 24px;
        }
        .info-card {
            background-color: #222222;
            border: 1px solid #444444;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .info-title {
            font-size: 14px;
            font-weight: 700;
            color: #bfff00;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 0;
            margin-bottom: 12px;
        }
        .credential-box {
            background-color: #111111;
            border: 1px dashed #bfff00;
            border-radius: 8px;
            padding: 16px;
            margin-top: 12px;
        }
        .credential-row {
            margin: 8px 0;
            font-size: 15px;
        }
        .credential-label {
            color: #888888;
            display: inline-block;
            width: 90px;
        }
        .credential-value {
            color: #ffffff;
            font-weight: 700;
        }
        .badge {
            display: inline-block;
            background-color: rgba(191, 255, 0, 0.1);
            color: #bfff00;
            border: 1px solid rgba(191, 255, 0, 0.2);
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .btn-primary {
            display: block;
            background-color: #bfff00;
            color: #111111;
            text-align: center;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            padding: 14px 24px;
            border-radius: 8px;
            margin: 30px 0;
            box-shadow: 0 4px 14px rgba(191, 255, 0, 0.3);
            transition: all 0.2s ease;
        }
        .footer {
            padding: 30px;
            text-align: center;
            border-top: 1px solid #333333;
            color: #666666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="logo">FUTSAL<span>PRO</span></h1>
        </div>
        <div class="body-content">
            <h2 class="title">Selamat! Pendaftaran Anda Disetujui</h2>
            <p class="desc">Halo <strong>{{ $registration->name }}</strong>, pendaftaran Anda di FUTSAL PRO telah disetujui oleh Admin. Akun Anda telah berhasil dibuat.</p>
            
            <div style="text-align: center; margin-bottom: 24px;">
                <span class="badge">DISETUJUI</span>
            </div>

            <div class="info-card">
                <h3 class="info-title">Detail Akun Anda</h3>
                <p class="desc" style="margin-bottom: 10px; font-size: 14px;">Gunakan kredensial berikut untuk masuk ke dashboard pemain:</p>
                <div class="credential-box">
                    <div class="credential-row">
                        <span class="credential-label">Email:</span>
                        <span class="credential-value">{{ $registration->email }}</span>
                    </div>
                    <div class="credential-row">
                        <span class="credential-label">Password:</span>
                        <span class="credential-value" style="color: #bfff00; font-family: monospace; font-size: 16px;">{{ $password }}</span>
                    </div>
                </div>
            </div>

            <a href="{{ url('/login') }}" class="btn-primary">LOGIN SEKARANG</a>

            <p class="desc" style="margin-bottom: 0; font-size: 13px; text-align: center; color: #666666;">Demi keamanan, harap ganti password Anda di halaman profil setelah berhasil login.</p>
        </div>
        <div class="footer">
            &copy; 2026 FUTSAL PRO. All rights reserved.<br>
            Aplikasi Manajemen Futsal Profesional.
        </div>
    </div>
</body>
</html>
