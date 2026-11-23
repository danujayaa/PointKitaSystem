<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Reset Password PointKita</title>
</head>

<body>

    <h2>Reset Password</h2>

    <p>
        Halo {{ $user->name }},
    </p>

    <p>
        Kami menerima permintaan untuk mengatur ulang password
        akun PointKita Anda.
    </p>

    <p>
        Gunakan kode OTP berikut:
    </p>

    <h1 style="letter-spacing: 8px;">
        {{ $otp }}
    </h1>

    <p>
        Kode ini berlaku selama <strong>5 menit</strong>.
    </p>

    <p>
        Jika Anda tidak meminta reset password,
        silakan abaikan email ini.
    </p>

    <p>
        Terima kasih,<br>
        PointKita
    </p>

</body>

</html>
