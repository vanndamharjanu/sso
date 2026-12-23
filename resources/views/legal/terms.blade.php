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
        <p class="legal-intro">
            Single Sign-On (SSO) UIN SAIZU adalah layanan autentikasi resmi yang dikelola oleh UIN Prof. K.H. Saifuddin Zuhri Purwokerto agar pegawai dan sivitas akademika dapat masuk ke berbagai aplikasi internal kampus menggunakan satu akun.
        </p>

        <div class="legal-sections">
            <section class="legal-section">
                <h2>1. Ruang Lingkup Penggunaan</h2>
                <p>
                    Akun SSO hanya diperuntukkan bagi pegawai (dosen dan tenaga kependidikan) serta sivitas akademika yang terdaftar secara resmi di lingkungan UIN SAIZU. Anda menggunakan akun ini semata-mata untuk kepentingan dinas, akademik, dan layanan internal kampus.
                </p>
            </section>

            <section class="legal-section">
                <h2>2. Tanggung Jawab Pemilik Akun</h2>
                <p>
                    Anda bertanggung jawab penuh atas kerahasiaan kata sandi dan seluruh aktivitas yang dilakukan melalui akun Anda. Jangan membagikan kata sandi kepada rekan kerja maupun pihak lain, segera perbarui kata sandi melalui menu Akun Saya jika melihat aktivitas mencurigakan, dan tekan tombol Keluar setelah menggunakan komputer bersama.
                </p>
            </section>

            <section class="legal-section">
                <h2>3. Status Keaktifan dan Batasan Akses</h2>
                <p>
                    Hak masuk ke setiap aplikasi kampus mengikuti status keaktifan dan afiliasi resmi Anda. Setiap aplikasi hanya terbuka bagi afiliasi yang diizinkan (misalnya pegawai aktif atau mahasiswa aktif). Apabila status keaktifan berakhir atau akun ditangguhkan oleh pengelola, akses ke aplikasi internal akan ditutup otomatis.
                </p>
            </section>

            <section class="legal-section">
                <h2>4. Pencatatan Keamanan dan Bantuan</h2>
                <p>
                    Sistem mencatat waktu masuk, keluar, aplikasi yang dibuka, dan alamat IP untuk menjaga keamanan akun serta membantu penyelesaian kendala akses. Jika akun Anda terkunci atau mengalami kendala masuk, hubungi pengelola SSO UIN SAIZU.
                </p>
            </section>
        </div>
    </div>
</article>
@endsection
