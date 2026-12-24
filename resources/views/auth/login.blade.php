<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SSO UIN SAIZU</title>
    <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preload" as="image" href="{{ asset('img/rektorat-1.webp') }}" media="(min-width: 900px)"
        fetchpriority="high">
    <link rel="stylesheet" href="{{ asset('css/sso.css') }}?v=20">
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
            <div class="brand-ribbon login-mobile-ribbon" aria-hidden="true"></div>

            {{-- Panel Kiri (Desktop) --}}
            <aside class="login-aside" aria-label="Informasi layanan masuk UIN SAIZU">
                <div class="login-aside-bg" aria-hidden="true"></div>
                <div class="login-aside-overlay" aria-hidden="true"></div>
                <div>
                    <div class="login-aside-brand">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo UIN SAIZU" width="44" height="44"
                            class="login-aside-logo" fetchpriority="high">
                        <div>
                            <div class="login-aside-brand-name">SSO UIN SAIZU</div>
                            <div class="login-aside-brand-sub">Single Sign-On</div>
                        </div>
                    </div>

                    <div class="login-aside-body">
                        <h2>Satu akun untuk semua layanan <span class="login-aside-accent">UIN SAIZU.</span></h2>
                        <p class="login-aside-lead">
                            Masuk sekali untuk membuka aplikasi internal kampus tanpa perlu mengetik kata sandi berulang
                            kali.
                        </p>

                        <ul class="aside-points">
                            <li>
                                <span class="aside-point-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                                        <path
                                            d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                                        <path
                                            d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="aside-point-title">Akun tetap terhubung</span>
                                    <span class="aside-point-desc">Riwayat akun tetap terjaga meski status atau nomor
                                        induk Anda diperbarui.</span>
                                </span>
                            </li>
                            <li>
                                <span class="aside-point-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                                        <path
                                            d="M5.338 1.59a61 61 0 0 0-2.837.856.48.48 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.7 10.7 0 0 0 2.287 2.233c.346.244.652.42.893.533q.18.085.293.118a1 1 0 0 0 .101.025 1 1 0 0 0 .1-.025q.114-.034.294-.118c.24-.113.547-.29.893-.533a10.7 10.7 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.8 11.8 0 0 1-2.517 2.453 7 7 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7 7 0 0 1-1.048-.625 11.8 11.8 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 63 63 0 0 1 5.072.56" />
                                        <path
                                            d="M10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="aside-point-title">Riwayat masuk terpantau</span>
                                    <span class="aside-point-desc">Aktivitas masuk tercatat di menu Akun Saya agar Anda
                                        bisa mengecek keamanan akun sendiri.</span>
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
                        width="44" height="44" class="login-brand-logo" fetchpriority="high">
                    <div>
                        <div class="login-mobile-brand-name">SSO UIN SAIZU</div>
                        <div class="login-mobile-brand-sub">Single Sign-On</div>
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
                    <div id="loginErrors" class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="form-stack login-form"
                    data-submit-lock>
                    @csrf

                    <div class="floating-field">
                        <input id="nip" type="text" name="nip" value="{{ old('nip') }}"
                            class="floating-input tabular-nums {{ $errors->has('nip') ? 'is-invalid' : '' }}"
                            aria-invalid="{{ $errors->has('nip') ? 'true' : 'false' }}"
                            @if ($errors->any()) aria-describedby="loginErrors" @endif placeholder=" "
                            autocomplete="username" inputmode="text" required autofocus>
                        <label for="nip" class="floating-label">Username</label>
                    </div>

                    <div class="floating-field">
                        <input id="password" type="password" name="password"
                            class="floating-input has-toggle {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                            @if ($errors->any()) aria-describedby="loginErrors" @endif placeholder=" "
                            autocomplete="current-password" required>
                        <label for="password" class="floating-label">Kata Sandi</label>
                        <button type="button" class="floating-toggle" id="togglePassword"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                            <svg id="eyeShowIcon" width="18" height="18" viewBox="0 0 16 16"
                                fill="currentColor" aria-hidden="true">
                                <path
                                    d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z" />
                                <path
                                    d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                            </svg>
                            <svg id="eyeHideIcon" width="18" height="18" viewBox="0 0 16 16"
                                fill="currentColor" aria-hidden="true" hidden>
                                <path
                                    d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z" />
                                <path
                                    d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829" />
                                <path
                                    d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z" />
                            </svg>
                        </button>
                    </div>

                    <div class="login-form-meta">
                        <label class="check-row" for="remember">
                            <input id="remember" type="checkbox" name="remember" value="1"
                                {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="login-forgot-link">
                            Lupa Kata Sandi?
                        </a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block login-submit-btn"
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
                    showIcon.hidden = show;
                    hideIcon.hidden = !show;
                    toggle.setAttribute('aria-pressed', String(show));
                    toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            }

            const lockedForms = document.querySelectorAll('form[data-submit-lock]');
            lockedForms.forEach((form) => {
                const btn = form.querySelector('button[type="submit"]');
                if (!btn) return;
                btn.dataset.defaultText = btn.textContent.trim();
                form.addEventListener('submit', () => {
                    btn.disabled = true;
                    btn.textContent = btn.getAttribute('data-loading-text') || 'Memproses...';
                });
            });

            window.addEventListener('pageshow', () => {
                lockedForms.forEach((form) => {
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn && btn.disabled) {
                        btn.disabled = false;
                        btn.textContent = btn.dataset.defaultText || 'Masuk';
                    }
                });
            });
        })();
    </script>
</body>

</html>
