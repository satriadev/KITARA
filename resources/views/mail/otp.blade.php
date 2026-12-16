<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kode Verifikasi OTP KITARA</title>
</head>
<body>
    <main>
        <h1>Kode Verifikasi OTP KITARA</h1>
        <p>Halo {{ $recipientName }},</p>
        <p>Gunakan kode verifikasi berikut untuk mengaktifkan akun KITARA Anda:</p>
        <p><strong>{{ $code }}</strong></p>
        <p>Kode ini berlaku selama {{ $expiresInMinutes }} menit dan hanya dapat digunakan satu kali.</p>
        <p>Jika Anda tidak merasa mendaftar di KITARA, abaikan email ini.</p>
    </main>
</body>
</html>
