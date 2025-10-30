<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Aktivasi Akun - Sistem Manajemen Gudang</title>
</head>
<body>
    <h2>Halo, {{ $user->name }}!</h2>
    <p>Terima kasih telah mendaftar sebagai <strong>Admin Gudang</strong>.</p>

    <p>Silakan klik tombol berikut untuk mengaktifkan akun Anda:</p>
    <p><a href="{{ $activationLink }}" style="padding:10px 20px; background-color:#3490dc; color:white; text-decoration:none;">Aktifkan Akun</a></p>

    <br>
    <p>Salam hangat,</p>
    <p><strong>Tim Sistem Manajemen Gudang</strong></p>
</body>
</html>
