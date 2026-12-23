@php
    $previous = url()->previous();
    $currentHost = request()->getHost();
    $prevHost = $previous ? parse_url($previous, PHP_URL_HOST) : null;
    $targetUrl = ($previous && $prevHost === $currentHost && $previous !== request()->fullUrl())
        ? $previous
        : url('/');
@endphp
@extends('errors.layout')

@section('title', 'Halaman Kedaluwarsa (419)')
@section('code', '419')
@section('tone', 'warn')
@section('badge', 'Sesi Formulir Habis')
@section('heading', 'Kopinya Sudah Dingin, Sesinya Ikut Habis')
@section('message', 'Halaman ini dibuka terlalu lama atau token keamanannya sudah diperbarui. Muat ulang halaman untuk mendapatkan sesi segar lalu lanjutkan lagi ya.')

@section('illustration')
    <svg viewBox="0 0 180 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g class="anim-steam">
            <path d="M68 48 C64 38, 74 34, 70 24" stroke="#d99b1e" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M88 44 C84 34, 94 30, 90 20" stroke="#e5b33f" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M106 48 C102 38, 112 34, 108 24" stroke="#d99b1e" stroke-width="2.5" stroke-linecap="round"/>
        </g>
        <path d="M46 64 H122 V108 C122 124 108 136 92 136 H76 C60 136 46 124 46 108 V64 Z" fill="#ffffff" stroke="#1e3a5f" stroke-width="3"/>
        <path d="M122 74 H136 C144 74 150 80 150 88 C150 96 144 102 136 102 H122" stroke="#1e3a5f" stroke-width="3" stroke-linecap="round"/>
        <rect x="54" y="72" width="60" height="10" rx="5" fill="#854d0e" fill-opacity="0.22"/>
        <circle cx="84" cy="105" r="14" fill="#fef6e4" stroke="#d99b1e" stroke-width="2.5"/>
        <path d="M84 98 V105 L89 108" stroke="#854d0e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M36 142 H134" stroke="#1e3a5f" stroke-width="3.5" stroke-linecap="round"/>
    </svg>
@endsection

@section('actions')
    <a href="{{ $targetUrl }}" class="btn-primary">Muat Ulang &amp; Lanjutkan</a>
    <a href="{{ url('/login') }}" class="btn-secondary">Ke Halaman Masuk</a>
@endsection

@section('scripts')
    <script>
        (function () {
            var targetUrl = @json($targetUrl);
            if (window.history && window.history.replaceState && targetUrl) {
                try {
                    window.history.replaceState(null, '', targetUrl);
                } catch (e) {}
            }
        })();
    </script>
@endsection
