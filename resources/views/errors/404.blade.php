@extends('errors.layout')

@section('title', 'Halaman Tidak Ditemukan (404)')
@section('code', '404')
@section('tone', 'brand')
@section('badge', 'Alamat Tidak Ditemukan')
@section('heading', 'Halaman Ini Lagi Cuti... atau Memang Tidak Ada')
@section('message', 'Kami sudah mengecek seluruh sudut portal SSO UIN SAIZU, tapi alamat yang Anda buka tidak ketemu. Mungkin tautannya salah ketik atau halamannya sudah dipindahkan.')

@section('illustration')
    <svg viewBox="0 0 180 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M30 48 C30 42 35 38 41 38 H74 L84 50 H138 C144 50 148 54 148 60 V128 C148 134 144 138 138 138 H41 C35 138 30 134 30 128 V48 Z" fill="#ffffff" stroke="#1e3a5f" stroke-width="3" />
        <path d="M30 62 H148" stroke="#b8cfc1" stroke-width="2" />
        <rect x="52" y="54" width="66" height="58" rx="6" fill="#e8f5ee" stroke="#136f3a" stroke-width="2.5" />
        <text x="85" y="94" text-anchor="middle" font-size="32" font-weight="800" fill="#136f3a" font-family="system-ui, sans-serif">?</text>
        <g class="anim-swing">
            <circle cx="122" cy="96" r="24" fill="#ffffff" fill-opacity="0.9" stroke="#1e3a5f" stroke-width="3.5" />
            <circle cx="122" cy="96" r="16" fill="#e6f4f3" fill-opacity="0.7" />
            <line x1="139" y1="114" x2="156" y2="132" stroke="#136f3a" stroke-width="7" stroke-linecap="round" />
        </g>
    </svg>
@endsection

@section('actions')
    <a href="{{ url('/portal') }}" class="btn-primary">Kembali ke Portal Aplikasi</a>
    <button type="button" class="btn-secondary" onclick="window.history.back()">Halaman Sebelumnya</button>
@endsection
