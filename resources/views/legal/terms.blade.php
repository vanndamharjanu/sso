<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat Layanan - SSO UIN SAIZU</title>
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
                <h1 class="page-title">Syarat Layanan SSO UIN SAIZU</h1>
                <p>Layanan Single Sign-On (SSO) UIN Prof. K.H. Saifuddin Zuhri Purwokerto digunakan untuk autentikasi terpusat pegawai dan sivitas akademika pada sistem informasi resmi kampus.</p>
                <h2 style="font-size: 1.05rem; font-weight: 800;">1. Tanggung Jawab Pengguna</h2>
                <p>Setiap pemilik akun wajib menjaga kerahasiaan kata sandi, tidak membagikan akses kepada pihak lain, dan menekan tombol Keluar setelah menggunakan perangkat bersama.</p>
                <h2 style="font-size: 1.05rem; font-weight: 800;">2. Batasan Akses</h2>
                <p>Hak akses ke masing-masing aplikasi mengikuti status keaktifan dan afiliasi resmi (pegawai atau mahasiswa). Akun yang dinonaktifkan atau pensiun otomatis dibatasi dari aplikasi internal pegawai.</p>
                <h2 style="font-size: 1.05rem; font-weight: 800;">3. Pencatatan Keamanan</h2>
                <p>Aktivitas masuk, keluar, dan percobaan gagal dicatat oleh sistem untuk keperluan audit keamanan dan penanganan kendala akses.</p>
            </div>
        </article>
    </main>
</body>
</html>
