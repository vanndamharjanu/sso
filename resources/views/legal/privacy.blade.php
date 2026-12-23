@extends(auth()->check() ? 'layouts.app' : 'layouts.guest-legal')

@section('title', 'Kebijakan Privasi')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kebijakan Privasi SSO UIN SAIZU</h1>
        <p class="page-subtitle">Penjelasan singkat mengenai data identitas yang disimpan dan dibagikan oleh SSO UIN SAIZU.</p>
    </div>
    @auth
        <a href="{{ route('portal.index') }}" class="btn btn-secondary btn-sm">Kembali ke Portal Aplikasi</a>
    @endauth
</div>

<article class="card">
    <div class="card-body form-stack" style="gap: 20px;">
        <p class="legal-intro">
            Pengelola SSO UIN Prof. K.H. Saifuddin Zuhri Purwokerto hanya menyimpan dan memproses data identitas minimum yang dibutuhkan untuk memverifikasi akun Anda pada aplikasi resmi kampus.
        </p>

        <div class="legal-sections">
            <section class="legal-section">
                <h2>1. Data yang Disimpan di SSO</h2>
                <p>
                    Data identitas di SSO bersumber dari sistem data induk resmi UIN SAIZU, mencakup nomor identitas permanen akun, nama lengkap, NIP atau NIM, email terdaftar, status keaktifan, afiliasi, unit kerja, serta jabatan atau program studi.
                </p>
            </section>

            <section class="legal-section">
                <h2>2. Data yang Dibagikan ke Aplikasi Kampus</h2>
                <p>
                    Saat Anda masuk ke suatu aplikasi kampus melalui SSO, aplikasi tujuan hanya menerima profil identitas dasar yang diperlukan untuk mengenali akun Anda. Data bisnis masing-masing layanan tetap berada di aplikasi tersebut, dan SSO tidak pernah membagikan kata sandi Anda ke aplikasi mana pun.
                </p>
            </section>

            <section class="legal-section">
                <h2>3. Perlindungan Kata Sandi dan NIK</h2>
                <p>
                    Kata sandi disimpan dalam bentuk sandi teracak satu arah sehingga pengelola sistem pun tidak dapat membaca kata sandi asli Anda. Nomor Induk Kependudukan (NIK) tidak ditampilkan dalam bentuk teks biasa dan hanya diproses secara internal dalam bentuk sandi kriptografi untuk mencegah akun ganda.
                </p>
            </section>

            <section class="legal-section">
                <h2>4. Riwayat Akses dan Pembaruan Data</h2>
                <p>
                    Anda dapat memantau riwayat masuk terakhir melalui menu Akun Saya. Apabila terdapat perubahan nama, nomor induk, email, atau unit kerja, pembaruan dilakukan melalui sistem data induk resmi kampus sesuai status Anda agar identitas di seluruh aplikasi tetap selaras.
                </p>
            </section>
        </div>
    </div>
</article>
@endsection
