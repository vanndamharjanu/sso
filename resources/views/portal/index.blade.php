@extends('layouts.app')

@section('title', 'Portal Aplikasi')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Portal Aplikasi UIN SAIZU</h1>
        <p class="page-subtitle">Pilih layanan kampus yang terhubung dengan akun SSO Anda.</p>
    </div>
    @if ($user->is_admin)
        <a href="{{ route('admin.clients.create') }}" class="btn btn-primary btn-sm">Daftarkan Aplikasi</a>
    @endif
</div>

<section aria-labelledby="appsHeading">
    <div class="section-bar">
        <h2 id="appsHeading" class="section-bar-title">Aplikasi Terhubung</h2>
        <span class="form-help tabular-nums">{{ $apps->count() }} aplikasi aktif</span>
    </div>

    @if ($apps->isEmpty())
        <div class="card">
            <div class="card-body empty-state">
                <div class="empty-state-title">Belum ada aplikasi di portal Anda</div>
                <p style="font-size: 0.9rem; max-width: 440px; margin: 0 auto;">
                    @if ($user->is_admin)
                        Daftarkan aplikasi klien pertama beserta URL berandanya agar muncul di portal ini.
                    @else
                        Belum ada aplikasi dengan tautan beranda yang diizinkan untuk afiliasi akun Anda. Hubungi administrator jika Anda membutuhkan akses.
                    @endif
                </p>
                @if ($user->is_admin)
                    <div style="margin-top: 14px;">
                        <a href="{{ route('admin.clients.create') }}" class="btn btn-primary btn-sm">Daftarkan Aplikasi Pertama</a>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="apps-grid">
            @foreach ($apps as $app)
                @php
                    $initials = collect(preg_split('/[\s\-]+/', trim($app->name)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                        ->implode('');
                @endphp
                <a href="{{ $app->home_url }}" class="app-tile" target="_blank" rel="noopener noreferrer">
                    <div class="app-tile-head">
                        @if (! empty($app->logo_url))
                            <img src="{{ $app->logo_url }}" alt="Logo {{ $app->name }}" width="52" height="52" class="app-logo-img">
                        @else
                            <span class="app-monogram" aria-hidden="true">{{ $initials ?: 'AP' }}</span>
                        @endif
                        <div style="min-width: 0;">
                            <div class="app-tile-title text-break">{{ $app->name }}</div>
                            <p class="app-tile-desc">{{ $app->description ?: 'Layanan internal UIN Prof. K.H. Saifuddin Zuhri Purwokerto.' }}</p>
                        </div>
                    </div>
                    <div class="app-tile-foot">
                        <span class="app-tile-cta">Buka aplikasi</span>
                        @if (! empty($app->allowed_affiliations))
                            <span class="form-help">{{ implode(', ', array_map('ucfirst', $app->allowed_affiliations)) }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection
