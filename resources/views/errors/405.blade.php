@extends('errors.layout')

@section('title', 'Metode Tidak Diizinkan (405)')
@section('code', '405')
@section('tone', 'brand')
@section('badge', 'Salah Jalur Akses')
@section('heading', 'Waduh, Salah Pintu Masuk!')
@section('message', 'Halaman ini tidak bisa dibuka langsung dari bilah alamat. Gunakan tombol menu resmi di dalam SSO UIN SAIZU agar proses berjalan lancar.')

@section('illustration')
    <svg viewBox="0 0 180 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="85" y="24" width="10" height="120" rx="4" fill="#1e3a5f" />
        <ellipse cx="90" cy="145" rx="34" ry="6" fill="#cbd5e1" />
        <g class="anim-float">
            <path d="M56 42 H132 L148 56 L132 70 H56 V42 Z" fill="#136f3a" stroke="#1e3a5f" stroke-width="2.5" stroke-linejoin="round" />
            <line x1="70" y1="56" x2="122" y2="56" stroke="#e8f5ee" stroke-width="3" stroke-linecap="round" />
        </g>
        <path d="M124 84 H48 L32 98 L48 112 H124 V84 Z" fill="#fef6e4" stroke="#d99b1e" stroke-width="2.5" stroke-linejoin="round" />
        <line x1="60" y1="98" x2="108" y2="98" stroke="#854d0e" stroke-width="3" stroke-linecap="round" />
    </svg>
@endsection

@section('actions')
    <a href="{{ url('/') }}" class="btn-primary">Kembali ke Beranda</a>
    <button type="button" class="btn-secondary" onclick="window.history.back()">Halaman Sebelumnya</button>
@endsection
