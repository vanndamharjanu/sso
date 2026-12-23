@extends('layouts.app')

@section('title', 'Akses Aplikasi Dibatasi')

@section('content')
<div style="max-width: 540px; margin: 24px auto;">
    <section class="card">
        <div class="card-body form-stack">
            <span class="badge badge-danger" style="align-self: flex-start;">Akses Dibatasi</span>
            <h1 class="page-title" style="font-size: 1.35rem;">Akun Anda tidak memiliki izin ke {{ $client->name }}</h1>
            <p style="font-size: 0.94rem; color: var(--saizu-navy-body);">
                Aplikasi <strong>{{ $client->name }}</strong> hanya mengizinkan afiliasi aktif:
                <strong>{{ implode(', ', $client->allowed_affiliations ?? []) ?: 'tertentu' }}</strong>.
                Afiliasi aktif akun Anda saat ini:
                <strong>{{ implode(', ', $user->activeAffiliationTypes()) ?: 'tidak ada afiliasi aktif' }}</strong>.
            </p>
            <div class="action-row">
                <a href="{{ route('portal.index') }}" class="btn btn-primary">Kembali ke Portal Aplikasi</a>
            </div>
        </div>
    </section>
</div>
@endsection
