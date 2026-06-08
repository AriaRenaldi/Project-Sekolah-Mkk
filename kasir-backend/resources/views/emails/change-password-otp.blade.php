<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Perubahan Password</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            padding: 30px;
        }
        .otp-code {
            font-size: 48px;
            font-weight: bold;
            text-align: center;
            color: #f5576c;
            letter-spacing: 10px;
            margin: 30px 0;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 2px dashed #f5576c;
        }
        .info-box {
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .warning {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 14px;
        }
        .details {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #eee;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f5576c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔑 Perubahan Password</h1>
        </div>
        <div class="content">
            <p>Halo <strong>{{ $name }}</strong>,</p>
            <p>Kami menerima permintaan untuk mengubah password akun Anda di <strong>{{ config('app.name') }}</strong>.</p>
            
            <div class="details">
                <p><strong>📧 Email:</strong> {{ $email }}</p>
                <p><strong>🔑 Level:</strong> {{ $level }}</p>
                <p><strong>⏰ Waktu Request:</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
            </div>
            
            <p>Gunakan kode OTP berikut untuk melanjutkan proses perubahan password:</p>
            
            <div class="otp-code">
                {{ $otp }}
            </div>
            
            <div class="info-box">
                <p><strong>⏰ Berlaku hingga:</strong> {{ now()->addMinutes(5)->format('H:i:s') }}</p>
                <p><strong>🔢 Kode:</strong> {{ $otp }}</p>
            </div>
            
            <div class="warning">
                <p><strong>⚠️ PENTING:</strong></p>
                <ul>
                    <li>Jangan bagikan kode ini kepada siapapun, termasuk pihak yang mengaku sebagai admin</li>
                    <li>Jika Anda tidak meminta perubahan password, abaikan email ini dan segera hubungi admin</li>
                    <li>Kode akan kadaluarsa dalam 5 menit</li>
                </ul>
            </div>
            
            <p style="text-align: center; margin-top: 30px;">
                <a href="{{ config('app.frontend_url') ?? '#' }}/change-password?email={{ $email }}" class="button">
                    Lanjutkan Change Password
                </a>
            </p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>Email ini dikirim otomatis, mohon tidak membalas.</p>
        </div>
    </div>
</body>
</html>