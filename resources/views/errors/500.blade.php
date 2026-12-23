@extends('errors.layout')

@section('title', 'Kendala Server (500)')
@section('code', '500')
@section('tone', 'danger')
@section('badge', 'Kendala Internal')
@section('heading', 'Sepertinya Ada Kabel Kesenggol di Ruang Server')
@section('message', 'Bukan salah Anda kok, terjadi kendala tak terduga di sisi server SSO. Silakan muat ulang beberapa saat lagi, atau hubungi Pengelola SSO jika kendala terus berulang.')

@section('illustration')
    <svg viewBox="0 0 180 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M20 96 H52" stroke="#1e3a5f" stroke-width="5" stroke-linecap="round" />
        <g class="anim-float">
            <rect x="48" y="80" width="26" height="32" rx="6" fill="#ffffff" stroke="#1e3a5f" stroke-width="3" />
            <line x1="74" y1="89" x2="86" y2="89" stroke="#1e3a5f" stroke-width="4" stroke-linecap="round" />
            <line x1="74" y1="103" x2="86" y2="103" stroke="#1e3a5f" stroke-width="4" stroke-linecap="round" />
        </g>
        <path d="M90 66 L96 76 M102 64 L100 75 M94 116 L90 126" stroke="#d99b1e" stroke-width="3" stroke-linecap="round" />
        <rect x="108" y="80" width="26" height="32" rx="6" fill="#fdecec" stroke="#b91c1c" stroke-width="3" />
        <path d="M134 96 H160" stroke="#b91c1c" stroke-width="5" stroke-linecap="round" />
        <circle cx="117" cy="90" r="2.5" fill="#b91c1c" />
        <circle cx="117" cy="102" r="2.5" fill="#b91c1c" />
        <rect x="52" y="28" width="76" height="24" rx="12" fill="#e8f5ee" stroke="#136f3a" stroke-width="2" />
        <circle cx="68" cy="40" r="4" fill="#136f3a" />
        <line x1="78" y1="40" x2="114" y2="40" stroke="#136f3a" stroke-width="3" stroke-linecap="round" />
    </svg>
@endsection

@section('actions')
    <button type="button" class="btn-primary" onclick="window.location.reload()">Muat Ulang Halaman</button>
    <a href="{{ url('/portal') }}" class="btn-secondary">Kembali ke Portal Aplikasi</a>
@endsection
