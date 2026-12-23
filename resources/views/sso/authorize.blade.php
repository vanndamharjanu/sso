@extends('layouts.app')

@section('title', 'Konfirmasi Akses Aplikasi')

@section('content')
<div style="max-width: 520px; margin: 16px auto;">
    <section class="card">
        <div class="card-header">
            <div>
                <h1 class="page-title" style="font-size: 1.3rem;">Izinkan Akses Aplikasi</h1>
                <p class="page-subtitle">Aplikasi berikut meminta izin membaca identitas SSO Anda.</p>
            </div>
        </div>
        <div class="card-body form-stack">
            <div>
                <div style="font-weight: 800; color: var(--saizu-navy); font-size: 1.05rem;">{{ $client->name }}</div>
                @if (! empty($client->description))
                    <p class="form-help" style="margin-top: 4px;">{{ $client->description }}</p>
                @endif
            </div>

            <div style="padding: 12px; border-radius: var(--radius-md); background-color: var(--saizu-surface-alt); border: 1px solid var(--saizu-border);">
                <div style="font-size: 0.82rem; font-weight: 700; color: var(--saizu-navy-muted); margin-bottom: 6px;">Masuk sebagai</div>
                <div style="font-weight: 700; color: var(--saizu-navy);">{{ $user->name }}</div>
                <div class="tabular-nums form-help">{{ $user->primaryNip() ?? $user->primaryNim() ?? $user->uuid }}</div>
            </div>

            @if (count($scopes) > 0)
                <div>
                    <div class="form-label" style="margin-bottom: 6px;">Data yang dibagikan</div>
                    <ul style="margin: 0; padding-left: 20px; color: var(--saizu-navy-body); font-size: 0.9rem;">
                        @foreach ($scopes as $scope)
                            <li>{{ $scope->description }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="action-row" style="margin-top: 8px;">
                <form method="POST" action="{{ route('passport.authorizations.approve') }}">
                    @csrf
                    <input type="hidden" name="state" value="{{ $request->state }}">
                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <button type="submit" class="btn btn-primary btn-block">Izinkan Akses</button>
                </form>

                <form method="POST" action="{{ route('passport.authorizations.deny') }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="state" value="{{ $request->state }}">
                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <button type="submit" class="btn btn-secondary btn-block">Batalkan</button>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
