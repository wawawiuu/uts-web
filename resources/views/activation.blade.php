<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Aktivasi Akun Anda</title>
    <style>
        body {
            background-color: #f5f5f0;
            color: #4b2e05;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .email-container {
            background-color: #fffdf8;
            border: 2px solid #d2b48c;
            border-radius: 12px;
            padding: 30px;
            max-width: 600px;
            margin: 20px auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #6b4f2a;
            text-align: center;
        }
        p {
            font-size: 16px;
            line-height: 1.6;
        }
        a.activate-btn {
            display: inline-block;
            background-color: #8b5e3c;
            color: white !important;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            margin-top: 15px;
            font-weight: bold;
        }
        a.activate-btn:hover {
            background-color: #6f4425;
        }
        .footer {
            text-align: center;
            font-size: 13px;
            color: #8b7d6b;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h2>Aktivasi Akun Admin Gudang Anda</h2>
        <p>Halo <strong>{{ $user->name }}</strong>,</p>
        <p>Terima kasih telah mendaftar di sistem manajemen pengguna kami.  
        Klik tombol di bawah ini untuk mengaktifkan akun Anda:</p>

        <p style="text-align:center;">
            <a href="{{ $activationLink }}" style="padding:10px 20px; background-color:#3490dc; color:white; text-decoration:none;">
    Aktifkan Akun
</a>
        </p>

        <p>Jika Anda tidak mendaftar akun ini, abaikan email ini.</p>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Sistem Manajemen Gudang - Semua Hak Dilindungi.</p>
        </div>
    </div>
</body>
</html>
