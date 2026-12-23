<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SSO UIN SAIZU</title>
    <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sso.css') }}?v=14">
</head>

<body class="login-page">
    @php
        $hour = (int) now('Asia/Jakarta')->format('G');
        $greeting = match (true) {
            $hour >= 4 && $hour < 11 => 'Selamat pagi',
            $hour >= 11 && $hour < 15 => 'Selamat siang',
            $hour >= 15 && $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
    @endphp

    <main class="login-shell">
        <div class="login-frame">
            {{-- Panel Kiri (Desktop) --}}
            <aside class="login-aside" aria-label="Informasi layanan masuk UIN SAIZU">
                <div>
                    <div class="login-aside-brand">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo UIN SAIZU" width="44" height="44"
                            class="login-aside-logo" fetchpriority="high">
                        <div>
                            <div class="login-aside-brand-name">SSO UIN SAIZU</div>
                            <div class="login-aside-brand-sub">Single Sign-On</div>
                        </div>
                    </div>

                    <div style="margin-top: 28px;">
                        <h2>Satu akun untuk semua layanan <span class="login-aside-accent">UIN SAIZU.</span></h2>
                        <p class="login-aside-lead">
                            Masuk sekali untuk membuka aplikasi internal kampus tanpa perlu mengetik kata sandi berulang kali.
                        </p>

                        <ul class="aside-points">
                            <li>
                                <span class="aside-point-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <polyline points="16 11 18 13 22 9"/>
                                    </svg>
                                </span>
                                <span>
                                    <span class="aside-point-title">Akun tetap terhubung</span>
                                    <span class="aside-point-desc">Riwayat akun tetap terjaga meski status kepegawaian atau NIP diperbarui.</span>
                                </span>
                            </li>
                            <li>
                                <span class="aside-point-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                        <polyline points="9 12 11 14 15 10"/>
                                    </svg>
                                </span>
                                <span>
                                    <span class="aside-point-title">Riwayat masuk terpantau</span>
                                    <span class="aside-point-desc">Aktivitas masuk tercatat di menu Akun Saya agar Anda bisa mengecek keamanan akun sendiri.</span>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="login-aside-foot">
                    Dikelola oleh UIN Prof. K.H. Saifuddin Zuhri Purwokerto
                </div>
            </aside>

            {{-- Panel Kanan (Form Login) --}}
            <section class="login-panel" aria-labelledby="loginHeading">
                <div class="login-mobile-brand">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo UIN Prof. K.H. Saifuddin Zuhri Purwokerto"
                        width="42" height="42" class="login-brand-logo" fetchpriority="high">
                    <div>
                        <div style="font-size: 0.92rem; font-weight: 800; color: var(--saizu-navy); line-height: 1.15;">
                            SSO UIN SAIZU</div>
                        <div style="font-size: 0.74rem; color: var(--saizu-navy-muted);">Single Sign-On</div>
                    </div>
                </div>

                <div class="login-greeting">{{ $greeting }}</div>
                <h1 id="loginHeading" class="login-heading">Masuk ke SSO</h1>
                <p class="login-sub">
                    @if (!empty($targetClient))
                        Masuk dengan NIP untuk melanjutkan ke <strong>{{ $targetClient->name }}</strong>.
                    @else
                        Masuk dengan NIP Anda untuk membuka layanan kampus.
                    @endif
                </p>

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

                <form method="POST" action="{{ route('login.attempt') }}" class="form-stack" style="gap: 14px;"
                    data-submit-lock>
                    @csrf

                    <div class="floating-field">
                        <input id="nip" type="text" name="nip" value="{{ old('nip') }}"
                            class="floating-input tabular-nums {{ $errors->has('nip') ? 'is-invalid' : '' }}"
                            placeholder=" " autocomplete="username" inputmode="text" required autofocus>
                        <label for="nip" class="floating-label">Username (NIP)</label>
                    </div>

                    <div class="floating-field">
                        <input id="password" type="password" name="password"
                            class="floating-input has-toggle {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder=" " autocomplete="current-password" required>
                        <label for="password" class="floating-label">Kata Sandi</label>
                        <button type="button" class="floating-toggle" id="togglePassword"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                            <svg id="eyeShowIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg id="eyeHideIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display: none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: -4px 0; flex-wrap: wrap;">
                        <label class="check-row" for="remember">
                            <input id="remember" type="checkbox" name="remember" value="1"
                                {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" style="font-size: 0.86rem; font-weight: 700; color: var(--saizu-green); min-height: 44px; display: inline-flex; align-items: center;">
                            Lupa Kata Sandi?
                        </a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="min-height: 48px;"
                        data-loading-text="Memeriksa akun...">
                        Masuk
                    </button>
                </form>

                <div class="login-divider"><span>atau</span></div>

                <a href="{{ route('auth.google') }}" class="btn-google">
                    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4"
                            d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z" />
                        <path fill="#34A853"
                            d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z" />
                        <path fill="#FBBC05"
                            d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z" />
                        <path fill="#EA4335"
                            d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z" />
                    </svg>
                    <span>Masuk dengan Google</span>
                </a>

                <p class="login-security-note">Jangan bagikan kata sandi Anda kepada siapa pun.</p>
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
        (function() {
            const toggle = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            const showIcon = document.getElementById('eyeShowIcon');
            const hideIcon = document.getElementById('eyeHideIcon');
            if (toggle && input && showIcon && hideIcon) {
                toggle.addEventListener('click', () => {
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    showIcon.style.display = show ? 'none' : '';
                    hideIcon.style.display = show ? '' : 'none';
                    toggle.setAttribute('aria-pressed', String(show));
                    toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            }

            document.querySelectorAll('form[data-submit-lock]').forEach((form) => {
                form.addEventListener('submit', () => {
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn) {
                        btn.disabled = true;
                        btn.textContent = btn.getAttribute('data-loading-text') || 'Memproses...';
                    }
                });
            });
        })();
    </script>
</body>

</html>
