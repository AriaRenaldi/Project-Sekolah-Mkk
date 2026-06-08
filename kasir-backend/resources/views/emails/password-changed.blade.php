<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Berhasil Diubah</title>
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
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            padding: 30px;
        }
        .success-icon {
            font-size: 64px;
            text-align: center;
            color: #4CAF50;
            margin: 20px 0;
        }
        .info-box {
            background-color: #e8f5e9;
            border: 1px solid #c8e6c9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .warning {
            background-color: #fff3e0;
            border: 1px solid #ffe0b2;
            color: #e65100;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Password Berhasil Diubah</h1>
        </div>
        <div class="content">
            <div class="success-icon">
                ✓
            </div>
            
            <p>Halo <strong>{{ $name }}</strong>,</p>
            
            <p>Password akun Anda di <strong>{{ config('app.name') }}</strong> telah berhasil diubah.</p>
            
            <div class="info-box">
                <p><strong>📧 Email:</strong> {{ $email }}</p>
                <p><strong>⏰ Waktu perubahan:</strong> {{ $time }}</p>
            </div>
            
            <div class="warning">
                <p><strong>⚠️ Jika ini bukan Anda:</strong></p>
                <p>Segera hubungi administrator dan lakukan pemulihan akun.</p>
            </div>
            
            <p>Untuk keamanan, selalu gunakan password yang kuat dan jangan bagikan kepada siapapun.</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>