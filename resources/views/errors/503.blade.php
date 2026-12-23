@extends('errors.layout')

@section('title', 'Pemeliharaan Sistem (503)')
@section('code', '503')
@section('tone', 'warn')
@section('badge', 'Pembaruan Sistem')
@section('heading', 'SSO UIN SAIZU Lagi Rehat Sebentar Biar Makin Kencang')
@section('message', 'Layanan masuk terpadu sedang menjalani pembaruan singkat agar semakin lancar. Proses ini biasanya selesai dalam beberapa detik hingga 2 menit.')

@section('illustration')
    <svg viewBox="0 0 180 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g class="anim-spin">
            <circle cx="76" cy="86" r="28" fill="#e8f5ee" stroke="#136f3a" stroke-width="4"/>
            <circle cx="76" cy="86" r="10" fill="#ffffff" stroke="#136f3a" stroke-width="3"/>
            <rect x="72" y="50" width="8" height="10" rx="2" fill="#136f3a"/>
            <rect x="72" y="112" width="8" height="10" rx="2" fill="#136f3a"/>
            <rect x="40" y="82" width="10" height="8" rx="2" fill="#136f3a"/>
            <rect x="102" y="82" width="10" height="8" rx="2" fill="#136f3a"/>
        </g>
        <g class="anim-swing">
            <path d="M108 56 L142 90 C146 94 146 100 142 104 C138 108 132 108 128 104 L94 70" fill="#ffffff" stroke="#1e3a5f" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="135" cy="97" r="3" fill="#d99b1e"/>
        </g>
        <rect x="42" y="132" width="96" height="10" rx="5" fill="#d5e3da"/>
        <rect x="42" y="132" width="64" height="10" rx="5" fill="#136f3a"/>
    </svg>
@endsection

@section('actions')
    <button type="button" class="btn-primary" onclick="window.location.reload()">Muat Ulang Sekarang</button>
@endsection

@section('hint')
    <p class="meta-hint">
        Halaman akan memuat ulang otomatis dalam <strong id="countdown">15</strong> detik.
    </p>
@endsection

@section('scripts')
    <script>
        (function () {
            var sisa = 15;
            var el = document.getElementById('countdown');
            var timer = setInterval(function () {
                sisa -= 1;
                if (el) el.textContent = String(Math.max(0, sisa));
                if (sisa <= 0) {
                    clearInterval(timer);
                    window.location.reload();
                }
            }, 1000);
        })();
    </script>
@endsection
