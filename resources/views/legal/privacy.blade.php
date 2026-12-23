<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - SSO UIN SAIZU</title>
    <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sso.css') }}?v=2">
</head>
<body class="login-page">
    <div class="brand-ribbon" aria-hidden="true"></div>
    <main style="flex: 1; width: 100%; max-width: 780px; margin: 0 auto; padding: 28px 16px 48px;">
        <div style="margin-bottom: 18px;">
            <a href="{{ auth()->check() ? route('portal.index') : route('login') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <article class="card">
            <div class="card-body form-stack">
                <h1 class="page-title">Kebijakan Privasi SSO UIN SAIZU</h1>
                <p>SSO UIN SAIZU hanya memproses data identitas minimum yang diperlukan untuk memverifikasi pengguna pada aplikasi kampus yang terdaftar.</p>
                <h2 style="font-size: 1.05rem; font-weight: 800;">1. Data yang Dibagikan ke Aplikasi Klien</h2>
                <p>Saat Anda masuk ke aplikasi kampus melalui OAuth 2.0, SSO membagikan identitas permanen (UUID), nama, NIP/NIM, email terdaftar, jenis afiliasi, unit kerja, dan jabatan/prodi.</p>
                <h2 style="font-size: 1.05rem; font-weight: 800;">2. Perlindungan Data Sensitif</h2>
                <p>Kata sandi disimpan dalam bentuk hash bcrypt dan tidak pernah dikirim ke aplikasi klien. NIK tidak ditampilkan dalam bentuk teks biasa dan hanya digunakan sebagai hash kriptografi internal untuk mencegah akun ganda.</p>
                <h2 style="font-size: 1.05rem; font-weight: 800;">3. Log Akses</h2>
                <p>Alamat IP, waktu masuk, dan jenis kejadian autentikasi disimpan untuk mendeteksi percobaan penyalahgunaan akun dan membantu pemulihan akses.</p>
            </div>
        </article>
    </main>
</body>
</html>
