@php
    $retryAfter = 30;
    if (isset($exception) && method_exists($exception, 'getHeaders')) {
        $headers = $exception->getHeaders();
        if (!empty($headers['Retry-After']) && is_numeric($headers['Retry-After'])) {
            $retryAfter = max(5, min(300, (int) $headers['Retry-After']));
        }
    }
@endphp
@extends('errors.layout')

@section('title', 'Terlalu Banyak Permintaan (429)')
@section('code', '429')
@section('tone', 'warn')
@section('badge', 'Tarik Napas Sebentar')
@section('heading', 'Pelan-Pelan Aja, Servernya Nggak Lari Kok')
@section('message', 'Terlalu banyak permintaan dikirim dalam waktu singkat. Beri jeda sejenak agar SSO UIN SAIZU tetap gesit melayani seluruh sivitas akademika.')

@section('illustration')
    <svg viewBox="0 0 180 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="34" y="34" width="76" height="106" rx="10" fill="#ffffff" stroke="#1e3a5f" stroke-width="3" />
        <rect x="44" y="48" width="56" height="16" rx="4" fill="#f4f8f5" stroke="#b8cfc1" stroke-width="2" />
        <circle cx="54" cy="56" r="3" fill="#136f3a" />
        <circle cx="64" cy="56" r="3" fill="#d99b1e" />
        <rect x="44" y="74" width="56" height="16" rx="4" fill="#f4f8f5" stroke="#b8cfc1" stroke-width="2" />
        <circle cx="54" cy="82" r="3" fill="#136f3a" />
        <circle cx="64" cy="82" r="3" fill="#b91c1c" />
        <rect x="44" y="100" width="56" height="24" rx="4" fill="#fef6e4" stroke="#f3d082" stroke-width="2" />
        <circle cx="132" cy="96" r="28" fill="#ffffff" stroke="#1e3a5f" stroke-width="3" />
        <g class="anim-spin">
            <path d="M132 96 C126 82, 138 74, 140 84 C142 90, 136 94, 132 96 Z" fill="#136f3a" />
            <path d="M132 96 C146 90, 154 102, 144 104 C138 106, 134 100, 132 96 Z" fill="#136f3a" />
            <path d="M132 96 C138 110, 126 118, 124 108 C122 102, 128 98, 132 96 Z" fill="#136f3a" />
            <path d="M132 96 C118 102, 110 90, 120 88 C126 86, 130 92, 132 96 Z" fill="#136f3a" />
            <circle cx="132" cy="96" r="5" fill="#1e3a5f" />
        </g>
        <path d="M116 42 C116 42 122 50 122 54 C122 57.3 119.3 60 116 60 C112.7 60 110 57.3 110 54 C110 50 116 42 116 42 Z" fill="#0f766e" />
    </svg>
@endsection

@section('actions')
    <button type="button" class="btn-primary" onclick="window.location.reload()">Coba Lagi Sekarang</button>
    <a href="{{ url('/') }}" class="btn-secondary">Kembali ke Beranda</a>
@endsection

@section('hint')
    <p class="meta-hint">
        Silakan tunggu <strong id="countdown">{{ $retryAfter }}</strong> detik sebelum mencoba lagi.
    </p>
@endsection

@section('scripts')
    <script>
        (function() {
            var sisa = {{ (int) $retryAfter }};
            var el = document.getElementById('countdown');
            var timer = setInterval(function() {
                sisa -= 1;
                if (el) el.textContent = String(Math.max(0, sisa));
                if (sisa <= 0) {
                    clearInterval(timer);
                }
            }, 1000);
        })();
    </script>
@endsection
