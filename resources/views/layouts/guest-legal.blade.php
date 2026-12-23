<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SSO UIN SAIZU</title>
    <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/sso.css') }}?v=13">
</head>
<body class="app-shell">
    <div class="brand-ribbon" aria-hidden="true"></div>

    <header class="app-header">
        <div class="guest-container guest-header-bar">
            <a href="{{ route('login') }}" class="brand-link">
                <img src="{{ asset('img/logo.png') }}" alt="Logo UIN SAIZU" width="36" height="36" class="brand-logo" fetchpriority="high">
                <span class="brand-text">
                    <span class="brand-title">SSO UIN SAIZU</span>
                    <span class="brand-subtitle">Single Sign-On</span>
                </span>
            </a>

            <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Kembali ke Halaman Masuk</a>
        </div>
    </header>

    <main class="guest-container guest-main">
        <nav class="guest-legal-tabs" aria-label="Dokumen layanan SSO">
            <a href="{{ route('legal.terms') }}" class="guest-legal-tab {{ request()->routeIs('legal.terms') ? 'is-active' : '' }}">Syarat Layanan</a>
            <a href="{{ route('legal.privacy') }}" class="guest-legal-tab {{ request()->routeIs('legal.privacy') ? 'is-active' : '' }}">Kebijakan Privasi</a>
        </nav>

        @yield('content')
    </main>

    <footer class="app-footer" style="padding-left: 0; padding-right: 0;">
        <div class="guest-container">
            <div class="footer-inner">
                <span>&copy; {{ date('Y') }} SSO UIN SAIZU</span>
                <div class="footer-links">
                    <a href="{{ route('legal.terms') }}">Syarat Layanan</a>
                    <a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
