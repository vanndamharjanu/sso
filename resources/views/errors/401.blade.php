@extends('errors.layout')

@section('title', 'Autentikasi Diperlukan (401)')
@section('code', '401')
@section('tone', 'danger')
@section('badge', 'Belum Masuk')
@section('heading', 'Eits, Masuk Dulu Yuk!')
@section('message', 'Kartu akses SSO Anda belum terdeteksi di sistem, atau sesi masuk sebelumnya sudah berakhir. Masuk kembali dengan NIP Anda untuk membuka halaman ini.')

@section('illustration')
    <svg viewBox="0 0 180 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M72 10 L86 44 M108 10 L94 44" stroke="#136f3a" stroke-width="6" stroke-linecap="round" />
        <rect x="82" y="38" width="16" height="12" rx="3" fill="#1e3a5f" />
        <g class="anim-float">
            <rect x="44" y="48" width="92" height="96" rx="12" fill="#ffffff" stroke="#1e3a5f" stroke-width="3" />
            <rect x="44" y="48" width="92" height="22" rx="10" fill="#136f3a" />
            <rect x="74" y="55" width="32" height="5" rx="2.5" fill="#e8f5ee" />
            <circle cx="90" cy="92" r="14" fill="#edf2f7" stroke="#1e3a5f" stroke-width="2.5" />
            <circle cx="90" cy="88" r="4.5" fill="#4a6482" />
            <path d="M81 101 C83 96, 97 96, 99 101" stroke="#4a6482" stroke-width="2.5" stroke-linecap="round" />
            <rect x="64" y="114" width="52" height="6" rx="3" fill="#cbd5e1" />
            <rect x="72" y="125" width="36" height="5" rx="2.5" fill="#e2e8f0" />
            <circle cx="132" cy="126" r="18" fill="#fdecec" stroke="#b91c1c" stroke-width="2.5" />
            <path d="M126 125 V121 C126 117.7 128.7 115 132 115 C135.3 115 138 117.7 138 121 V125" stroke="#b91c1c" stroke-width="2.5" stroke-linecap="round" />
            <rect x="123" y="125" width="18" height="13" rx="3" fill="#b91c1c" />
            <circle cx="132" cy="131.5" r="2" fill="#ffffff" />
        </g>
    </svg>
@endsection

@section('actions')
    <a href="{{ url('/login') }}" class="btn-primary">Masuk ke SSO</a>
    <a href="{{ url('/') }}" class="btn-secondary">Kembali ke Beranda</a>
@endsection
