<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - SSO UIN SAIZU</title>
    <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sso.css') }}?v=14">
</head>
<body class="login-page">
    <main class="login-shell">
        <div class="login-frame" style="max-width: 520px; grid-template-columns: 1fr;">
            <section class="login-panel" aria-labelledby="forgotHeading">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo UIN SAIZU" width="42" height="42" class="login-brand-logo" fetchpriority="high">
                    <div>
                        <div style="font-size: 0.92rem; font-weight: 800; color: var(--saizu-navy); line-height: 1.15;">SSO UIN SAIZU</div>
                        <div style="font-size: 0.74rem; color: var(--saizu-navy-muted);">Langkah 1 dari 3</div>
                    </div>
                </div>

                <h1 id="forgotHeading" class="login-heading">Lupa Kata Sandi</h1>
                <p class="login-sub">Masukkan alamat email yang terdaftar pada akun SSO Anda. Kami akan mengirimkan kode verifikasi 6 digit.</p>

                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="form-stack" style="gap: 16px;" data-submit-lock>
                    @csrf

                    <div class="floating-field">
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            class="floating-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            placeholder=" " autocomplete="email" required autofocus>
                        <label for="email" class="floating-label">Alamat Email Terdaftar</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="min-height: 48px;" data-loading-text="Mengirim kode OTP...">
                        Kirim Kode OTP
                    </button>

                    <a href="{{ route('login') }}" class="btn btn-secondary btn-block">Kembali ke Halaman Masuk</a>
                </form>
            </section>
        </div>
    </main>

    <footer class="login-outer-footer">
        <span>&copy; {{ date('Y') }} SSO UIN SAIZU</span>
        <span class="footer-links">
            <a href="{{ route('legal.terms') }}">Syarat Layanan</a>
            <a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a>
        </span>
    </footer>

    <script>
        document.querySelectorAll('form[data-submit-lock]').forEach((form) => {
            form.addEventListener('submit', () => {
                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = btn.getAttribute('data-loading-text') || 'Memproses...';
                }
            });
        });
    </script>
</body>
</html>
