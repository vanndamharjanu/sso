@extends('errors.layout')

@section('title', 'Akses Ditolak (403)')
@section('code', '403')
@section('tone', 'danger')
@section('badge', 'Ruangan Khusus')
@section('heading', 'Ups, Pintunya Khusus yang Punya Akses Nih!')
@section('message', 'Akun SSO Anda tidak memiliki izin untuk membuka halaman ini. Tenang, Anda tidak melakukan kesalahan, memang hanya peran tertentu yang boleh masuk ke ruang ini.')

@section('illustration')
    <svg viewBox="0 0 180 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="46" y="18" width="88" height="128" rx="8" fill="#ffffff" stroke="#1e3a5f" stroke-width="3" />
        <rect x="56" y="28" width="68" height="108" rx="4" fill="#f4f8f5" stroke="#b8cfc1" stroke-width="2" />
        <circle cx="114" cy="88" r="5" fill="#d99b1e" stroke="#1e3a5f" stroke-width="2" />
        <g class="anim-swing">
            <path d="M90 42 L76 58 M90 42 L104 58" stroke="#4a6482" stroke-width="2" stroke-linecap="round" />
            <circle cx="90" cy="42" r="3" fill="#1e3a5f" />
            <rect x="52" y="56" width="76" height="32" rx="6" fill="#fdecec" stroke="#b91c1c" stroke-width="2.5" />
            <line x1="64" y1="68" x2="116" y2="68" stroke="#b91c1c" stroke-width="3" stroke-linecap="round" />
            <line x1="72" y1="78" x2="108" y2="78" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round" />
        </g>
        <line x1="26" y1="146" x2="154" y2="146" stroke="#1e3a5f" stroke-width="3" stroke-linecap="round" />
    </svg>
@endsection

@section('extra')
    @if (isset($exception) && $exception->getMessage())
        <div class="detail-note" role="alert">
            Catatan sistem: {{ $exception->getMessage() }}
        </div>
    @endif
@endsection

@section('actions')
    <a href="{{ url('/portal') }}" class="btn-primary">Kembali ke Portal Aplikasi</a>
    <button type="button" class="btn-secondary" onclick="window.history.back()">Halaman Sebelumnya</button>
@endsection
