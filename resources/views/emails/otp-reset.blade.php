<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi Reset Kata Sandi - SSO UIN SAIZU</title>
</head>
<body style="margin:0; padding:24px; background-color:#f4f8f5; font-family:Arial, Helvetica, sans-serif; color:#2b486b;">
    <div style="max-width:520px; margin:0 auto; background-color:#ffffff; border:1px solid #d5e3da; border-radius:12px; overflow:hidden;">
        <div style="height:4px; background-color:#136f3a;"></div>
        <div style="padding:24px;">
            <p style="margin:0 0 8px; font-size:12px; font-weight:700; color:#136f3a;">SSO UIN SAIZU PURWOKERTO</p>
            <h1 style="margin:0 0 14px; font-size:20px; color:#1e3a5f;">Kode Reset Kata Sandi</h1>
            <p style="margin:0 0 16px; font-size:14px; line-height:1.6;">
                Yth. <strong>{{ $recipientName }}</strong>, kami menerima permintaan reset kata sandi untuk akun SSO UIN SAIZU Anda. Masukkan kode verifikasi berikut:
            </p>
            <div style="margin:18px 0; padding:16px; text-align:center; background-color:#e8f5ee; border:1px solid #a9d9be; border-radius:10px;">
                <span style="font-size:30px; font-weight:800; letter-spacing:8px; color:#1e3a5f;">{{ $otpCode }}</span>
            </div>
            <p style="margin:0 0 12px; font-size:13px; color:#4a6482; line-height:1.6;">
                Kode ini berlaku selama <strong>5 menit</strong> dan hanya dapat digunakan satu kali. Jangan bagikan kode ini kepada siapa pun.
            </p>
            <p style="margin:0; font-size:12px; color:#4a6482;">
                Jika Anda tidak meminta reset kata sandi, abaikan email ini.
            </p>
        </div>
    </div>
</body>
</html>
