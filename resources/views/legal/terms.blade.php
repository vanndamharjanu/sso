@extends(auth()->check() ? 'layouts.app' : 'layouts.guest-legal')

@section('title', 'Syarat Layanan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Syarat Layanan SSO UIN SAIZU</h1>
        <p class="page-subtitle">Ketentuan penggunaan layanan masuk terpadu UIN Prof. K.H. Saifuddin Zuhri Purwokerto.</p>
    </div>
    @auth
        <a href="{{ route('portal.index') }}" class="btn btn-secondary btn-sm">Kembali ke Portal Aplikasi</a>
    @endauth
</div>

<article class="card">
    <div class="card-body form-stack" style="gap: 20px;">
        <p>
            Single Sign-On (SSO) UIN SAIZU adalah layanan autentikasi resmi yang dikelola oleh UIN Prof. K.H. Saifuddin Zuhri Purwokerto agar pegawai dan sivitas akademika dapat masuk ke berbagai aplikasi internal kampus menggunakan satu akun.
        </p>

        <section class="form-stack" style="gap: 6px;">
            <h2 style="font-size: 1.02rem; font-weight: 800;">1. Ruang Lingkup Penggunaan</h2>
            <p>
                Akun SSO hanya diperuntukkan bagi pegawai (dosen dan tenaga kependidikan) serta sivitas akademika yang terdaftar secara resmi di lingkungan UIN SAIZU. Anda menggunakan akun ini semata-mata untuk kepentingan dinas, akademik, dan layanan internal kampus.
            </p>
        </section>

        <section class="form-stack" style="gap: 6px;">
            <h2 style="font-size: 1.02rem; font-weight: 800;">2. Tanggung Jawab Pemilik Akun</h2>
            <p>
                Anda bertanggung jawab penuh atas kerahasiaan kata sandi dan seluruh aktivitas yang dilakukan melalui akun Anda. Jangan membagikan kata sandi kepada rekan kerja maupun pihak lain, segera perbarui kata sandi melalui menu Akun Saya jika melihat aktivitas mencurigakan, dan tekan tombol Keluar setelah menggunakan komputer bersama.
            </p>
        </section>

        <section class="form-stack" style="gap: 6px;">
            <h2 style="font-size: 1.02rem; font-weight: 800;">3. Status Keaktifan dan Batasan Akses</h2>
            <p>
                Hak masuk ke setiap aplikasi kampus mengikuti status keaktifan dan afiliasi resmi Anda. Aplikasi khusus kepegawaian hanya terbuka bagi pegawai aktif. Apabila pegawai pensiun, mutasi keluar, atau akun ditangguhkan oleh pengelola, akses ke aplikasi internal akan ditutup otomatis.
            </p>
        </section>

        <section class="form-stack" style="gap: 6px;">
            <h2 style="font-size: 1.02rem; font-weight: 800;">4. Pencatatan Keamanan dan Bantuan</h2>
            <p>
                Sistem mencatat waktu masuk, keluar, aplikasi yang dibuka, dan alamat IP untuk menjaga keamanan akun serta membantu penyelesaian kendala akses. Jika akun Anda terkunci atau mengalami kendala masuk, hubungi pengelola SSO atau unit kepegawaian UIN SAIZU.
            </p>
        </section>
    </div>
</article>
@endsection
