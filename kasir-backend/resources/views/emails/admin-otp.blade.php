<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi OTP Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 24px;
        }
        .otp-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 36px;
            font-weight: bold;
            text-align: center;
            padding: 25px;
            border-radius: 10px;
            letter-spacing: 10px;
            margin: 30px 0;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .info {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
            font-size: 12px;
            color: #777;
        }
        .details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🔐 Verifikasi Akun Admin</h1>
        </div>
        
        <p>Halo <strong>{{ $adminName }}</strong>,</p>
        
        <p>Anda melakukan permintaan verifikasi untuk akun admin dengan detail:</p>
        
        <div class="details">
            <p><strong>Email:</strong> {{ $adminEmail }}</p>
            <p><strong>Username:</strong> {{ $adminName }}</p>
            <p><strong>Level:</strong> Admin</p>
        </div>
        
        <p>Gunakan kode OTP berikut untuk memverifikasi akun Anda:</p>
        
        <div class="otp-box">
            {{ $otp }}
        </div>
        
        <div class="info">
            <p><strong>⏰ Masa Berlaku:</strong> Kode ini akan kadaluarsa dalam <strong>5 menit</strong></p>
            <p><strong>📋 Kode:</strong> {{ $otp }}</p>
        </div>
        
        <div class="warning">
            <p><strong>⚠️ Peringatan Keamanan:</strong></p>
            <ul>
                <li>Jangan bagikan kode ini kepada siapa pun</li>
                <li>Jika Anda tidak meminta kode ini, abaikan email ini</li>
                <li>Tim kami tidak akan pernah meminta kode OTP Anda</li>
            </ul>
        </div>
        
        <p>Jika Anda mengalami kendala, silakan hubungi administrator.</p>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>