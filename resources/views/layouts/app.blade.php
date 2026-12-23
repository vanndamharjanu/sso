<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal') - SSO UIN SAIZU</title>
    <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/sso.css') }}?v=11">
</head>

<body>
    <div class="sso-layout" id="ssoLayout">
        <div class="sso-sidebar-backdrop" id="sidebarBackdrop" hidden></div>

        <aside class="sso-sidebar" id="ssoSidebar" aria-label="Navigasi utama SSO">
            <div class="sso-sidebar-brand">
                <a href="{{ route('portal.index') }}" class="sso-sidebar-brand-link"
                    aria-label="Beranda Portal SSO UIN SAIZU">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo UIN SAIZU" width="36" height="36"
                        class="sso-sidebar-logo" fetchpriority="high">
                    <span class="sso-sidebar-brand-text">
                        <span class="sso-sidebar-brand-title d-block">SSO UIN SAIZU</span>
                        <span class="sso-sidebar-brand-sub d-block">Layanan Masuk Terpadu</span>
                    </span>
                </a>

                <button type="button" class="sso-sidebar-close" id="sidebarMobileClose" aria-label="Tutup navigasi">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="sso-sidebar-nav" aria-label="Menu portal dan administrasi">
                <div>
                    <div class="sso-nav-group-label">Layanan</div>
                    <div class="sso-nav-list">
                        <a href="{{ route('portal.index') }}"
                            class="sso-nav-item {{ request()->routeIs('portal.index') ? 'is-active' : '' }}"
                            title="Portal Aplikasi" aria-label="Portal Aplikasi"
                            @if (request()->routeIs('portal.index')) aria-current="page" @endif>
                            <i class="bi bi-grid" aria-hidden="true"></i>
                            <span class="sso-nav-label">Portal Aplikasi</span>
                        </a>

                        <a href="{{ route('portal.account') }}"
                            class="sso-nav-item {{ request()->routeIs('portal.account') ? 'is-active' : '' }}"
                            title="Akun Saya" aria-label="Akun Saya"
                            @if (request()->routeIs('portal.account')) aria-current="page" @endif>
                            <i class="bi bi-person-badge" aria-hidden="true"></i>
                            <span class="sso-nav-label">Akun Saya</span>
                        </a>
                    </div>
                </div>

                @if (auth()->user()?->is_admin)
                    <div>
                        <div class="sso-nav-group-label">Administrasi SSO</div>
                        <div class="sso-nav-list">
                            <a href="{{ route('admin.clients.index') }}"
                                class="sso-nav-item {{ request()->routeIs('admin.clients.*') ? 'is-active' : '' }}"
                                title="Aplikasi Klien" aria-label="Aplikasi Klien"
                                @if (request()->routeIs('admin.clients.*')) aria-current="page" @endif>
                                <i class="bi bi-window-stack" aria-hidden="true"></i>
                                <span class="sso-nav-label">Aplikasi Klien</span>
                            </a>

                            <a href="{{ route('admin.users.index') }}"
                                class="sso-nav-item {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}"
                                title="Pengguna SSO" aria-label="Pengguna SSO"
                                @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>
                                <i class="bi bi-people" aria-hidden="true"></i>
                                <span class="sso-nav-label">Pengguna SSO</span>
                            </a>

                            <a href="{{ route('admin.audit-logs.index') }}"
                                class="sso-nav-item {{ request()->routeIs('admin.audit-logs.*') ? 'is-active' : '' }}"
                                title="Log Akses" aria-label="Log Akses"
                                @if (request()->routeIs('admin.audit-logs.*')) aria-current="page" @endif>
                                <i class="bi bi-shield-check" aria-hidden="true"></i>
                                <span class="sso-nav-label">Log Akses</span>
                            </a>
                        </div>
                    </div>
                @endif
            </nav>

            <div class="sso-sidebar-footer">
                <a href="{{ route('portal.account') }}" class="sso-sidebar-user" title="Buka halaman Akun Saya">
                    <div class="sso-sidebar-user-name">{{ auth()->user()?->name }}</div>
                    <div class="sso-sidebar-user-id tabular-nums">
                        {{ auth()->user()?->primaryNip() ?? (auth()->user()?->primaryNim() ?? '-') }}
                        @if (auth()->user()?->is_admin)
                            | Admin
                        @endif
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sso-sidebar-logout" title="Keluar dari SSO"
                        aria-label="Keluar dari SSO">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span class="sso-logout-label">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="sso-content-shell">
            <header class="sso-topbar">
                <div class="sso-topbar-left">
                    <button type="button" class="menu-toggle-btn" id="sidebarMobileOpen" aria-controls="ssoSidebar"
                        aria-expanded="false">
                        <i class="bi bi-list" aria-hidden="true"></i>
                        <span>Menu</span>
                    </button>

                    <button type="button" class="sso-collapse-btn" id="sidebarDesktopToggle"
                        aria-controls="ssoSidebar" aria-expanded="true" aria-label="Ciutkan atau lebarkan sidebar"
                        title="Ciutkan atau lebarkan sidebar">
                        <i class="bi bi-layout-sidebar-inset" aria-hidden="true"></i>
                    </button>

                    <span class="sso-topbar-title">@yield('title', 'Portal Aplikasi')</span>
                </div>
            </header>

            <main class="app-main">
                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning" role="alert">{{ session('warning') }}</div>
                @endif

                @if (isset($errors) && $errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="app-footer">
                <div class="footer-inner">
                    <span>&copy; {{ date('Y') }} Single Sign-On UIN SAIZU</span>
                    <div class="footer-links">
                        <a href="{{ route('legal.terms') }}">Syarat Layanan</a>
                        <a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    {{-- Modal Ubah Kata Sandi SSO --}}
    @auth
        @php $pwErrors = isset($errors) ? $errors->getBag('passwordUpdate') : null; @endphp
        <div class="modal fade" id="modalUbahPassword" tabindex="-1" aria-labelledby="modalUbahPasswordLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-6 fw-bold" id="modalUbahPasswordLabel">Ubah Kata Sandi SSO</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form method="POST" action="{{ route('portal.password.update') }}" data-submit-lock>
                        @csrf
                        <div class="modal-body form-stack" style="gap: 14px;">
                            <p class="form-help">Perubahan ini berlaku untuk semua aplikasi yang terhubung ke SSO UIN
                                SAIZU.</p>

                            @if ($pwErrors && $pwErrors->any())
                                <div class="alert alert-danger mb-0" role="alert">
                                    @foreach ($pwErrors->all() as $err)
                                        <div>{{ $err }}</div>
                                    @endforeach
                                </div>
                            @endif

                            @if (!auth()->user()->must_change_password && !empty(auth()->user()->password))
                                <div class="form-group">
                                    <label for="modal_current_password" class="form-label">Kata Sandi Saat Ini</label>
                                    <input id="modal_current_password" type="password" name="current_password"
                                        class="form-control" autocomplete="current-password" required>
                                </div>
                            @endif

                            <div class="form-group">
                                <label for="modal_new_password" class="form-label">Kata Sandi Baru</label>
                                <input id="modal_new_password" type="password" name="password" class="form-control"
                                    autocomplete="new-password" minlength="8" required>
                                <span class="form-help">Minimal 8 karakter dan tidak boleh sama dengan NIP Anda.</span>
                            </div>

                            <div class="form-group">
                                <label for="modal_confirm_password" class="form-label">Konfirmasi Kata Sandi Baru</label>
                                <input id="modal_confirm_password" type="password" name="password_confirmation"
                                    class="form-control" autocomplete="new-password" minlength="8" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm" data-loading-text="Menyimpan...">Simpan
                                Kata Sandi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        (function() {
            const layout = document.getElementById('ssoLayout');
            const sidebar = document.getElementById('ssoSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const mobileOpen = document.getElementById('sidebarMobileOpen');
            const mobileClose = document.getElementById('sidebarMobileClose');
            const desktopToggle = document.getElementById('sidebarDesktopToggle');

            if (layout && desktopToggle && localStorage.getItem('sso_sidebar_collapsed') === '1') {
                layout.classList.add('is-collapsed');
                desktopToggle.setAttribute('aria-expanded', 'false');
            }

            if (layout && desktopToggle) {
                desktopToggle.addEventListener('click', () => {
                    const collapsed = layout.classList.toggle('is-collapsed');
                    desktopToggle.setAttribute('aria-expanded', String(!collapsed));
                    localStorage.setItem('sso_sidebar_collapsed', collapsed ? '1' : '0');
                });
            }

            const setMobileOpen = (isOpen) => {
                if (!sidebar || !backdrop || !mobileOpen || !mobileClose) return;
                sidebar.classList.toggle('is-mobile-open', isOpen);
                backdrop.classList.toggle('is-open', isOpen);
                backdrop.hidden = !isOpen;
                mobileOpen.setAttribute('aria-expanded', String(isOpen));
                if (isOpen) {
                    mobileClose.focus();
                } else {
                    mobileOpen.focus();
                }
            };

            if (sidebar && backdrop && mobileOpen && mobileClose) {
                mobileOpen.addEventListener('click', () => setMobileOpen(true));
                mobileClose.addEventListener('click', () => setMobileOpen(false));
                backdrop.addEventListener('click', () => setMobileOpen(false));
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && sidebar.classList.contains('is-mobile-open')) {
                        setMobileOpen(false);
                    }
                });
            }

            // Tutup drawer mobile saat membuka modal ubah kata sandi
            document.querySelectorAll('[data-bs-target="#modalUbahPassword"]').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    if (sidebar && sidebar.classList.contains('is-mobile-open')) {
                        setMobileOpen(false);
                    }
                });
            });

            // Buka modal otomatis jika ada error validasi sandi atau wajib ganti sandi
            @if ((isset($errors) && $errors->getBag('passwordUpdate')->any()) || session('open_password_modal'))
                window.addEventListener('DOMContentLoaded', () => {
                    const el = document.getElementById('modalUbahPassword');
                    if (el && window.bootstrap) {
                        new bootstrap.Modal(el).show();
                    }
                });
            @endif

            document.querySelectorAll('form[data-submit-lock]').forEach((form) => {
                form.addEventListener('submit', () => {
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn) {
                        btn.disabled = true;
                        btn.textContent = btn.getAttribute('data-loading-text') || 'Memproses...';
                    }
                });
            });

            document.querySelectorAll('[data-copy-target]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const target = document.getElementById(btn.getAttribute('data-copy-target'));
                    if (!target) return;
                    try {
                        await navigator.clipboard.writeText(target.textContent.trim());
                        const prev = btn.textContent;
                        btn.textContent = 'Tersalin';
                        setTimeout(() => {
                            btn.textContent = prev;
                        }, 1600);
                    } catch (err) {
                        // Fallback jika clipboard diblokir browser
                    }
                });
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
