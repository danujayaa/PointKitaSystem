<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Email</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:30px;">

    <div style="
        max-width:500px;
        margin:auto;
        background:#ffffff;
        padding:30px;
        border-radius:12px;
    ">

        <h2>Verifikasi Email</h2>

        <p>
            Halo {{ $user->name }},
        </p>

        <p>
            Gunakan kode berikut untuk memverifikasi alamat email Anda:
        </p>

        <div style="
            font-size:32px;
            font-weight:bold;
            letter-spacing:8px;
            text-align:center;
            margin:25px 0;
        ">
            {{ $otp }}
        </div>

        <p>
            Kode ini berlaku selama <strong>5 menit</strong>.
        </p>

        <p>
            Jika Anda tidak melakukan pendaftaran akun,
            abaikan email ini.
        </p>

        <p>
            Terima kasih,<br>
            <strong>PointKita</strong>
        </p>

    </div>

</body>
</html>
