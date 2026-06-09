<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran FUTSAL PRO Diterima</title>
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
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #333333;
            font-size: 14px;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #888888;
            font-weight: 600;
        }
        .info-value {
            color: #ffffff;
            font-weight: 700;
        }
        .badge {
            display: inline-block;
            background-color: rgba(234, 179, 8, 0.1);
            color: #eab308;
            border: 1px solid rgba(234, 179, 8, 0.2);
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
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
            <h2 class="title">Pendaftaran Anda Telah Diterima!</h2>
            <p class="desc">Halo <strong>{{ $registration->name }}</strong>, terima kasih telah mendaftar di FUTSAL PRO. Tim kami sedang meninjau pendaftaran Anda. Status Anda saat ini adalah:</p>
            
            <div style="text-align: center; margin-bottom: 24px;">
                <span class="badge">Menunggu Konfirmasi</span>
            </div>

            <div class="info-card">
                <h3 class="info-title">Detail Pendaftaran</h3>
                <div class="info-row">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $registration->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Alamat Email</span>
                    <span class="info-value">{{ $registration->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nomor WhatsApp</span>
                    <span class="info-value">{{ $registration->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Posisi Favorit</span>
                    <span class="info-value">{{ $registration->position }}</span>
                </div>
            </div>

            <p class="desc" style="margin-bottom: 0;">Kami akan mengirimkan notifikasi email berikutnya segera setelah pendaftaran Anda disetujui oleh admin.</p>
        </div>
        <div class="footer">
            &copy; 2026 FUTSAL PRO. All rights reserved.<br>
            Aplikasi Manajemen Futsal Profesional.
        </div>
    </div>
</body>
</html>
