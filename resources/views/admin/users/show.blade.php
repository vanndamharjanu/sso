@extends('layouts.app')

@section('title', 'Detail Pengguna SSO')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $user->name }}</h1>
        <p class="page-subtitle tabular-nums">UUID Permanen (sub): {{ $user->uuid }}</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Kembali ke Daftar</a>
</div>

<div class="portal-grid">
    <div class="form-stack">
        <section class="card">
            <div class="card-header">
                <h2 style="font-size: 1.05rem; font-weight: 800;">Riwayat Identifier</h2>
            </div>
            <div class="card-body">
                @if ($user->identifiers->isEmpty())
                    <p class="form-help">Belum ada identifier tercatat.</p>
                @else
                    <div class="form-stack" style="gap: 10px;">
                        @foreach ($user->identifiers as $ident)
                            <div style="padding: 12px; border: 1px solid var(--saizu-border); border-radius: var(--radius-md); display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <div>
                                    <strong style="color: var(--saizu-navy); text-transform: uppercase; font-size: 0.78rem;">{{ $ident->type }}</strong>
                                    <div class="tabular-nums text-break" style="font-weight: 700;">
                                        {{ $ident->type === 'nik_hash' ? 'Terverifikasi (Hash HMAC tersimpan)' : $ident->value }}
                                    </div>
                                    <div class="form-help">Sumber: {{ $ident->source_system }}</div>
                                </div>
                                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                    @if ($ident->is_primary)
                                        <span class="badge badge-green">Utama</span>
                                    @endif
                                    <span class="badge {{ $ident->status === 'active' ? 'badge-teal' : 'badge-neutral' }}">
                                        {{ ucfirst($ident->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 style="font-size: 1.05rem; font-weight: 800;">Afiliasi Kampus</h2>
            </div>
            <div class="card-body">
                @if ($user->affiliations->isEmpty())
                    <p class="form-help">Belum ada afiliasi tercatat.</p>
                @else
                    <div class="form-stack" style="gap: 12px;">
                        @foreach ($user->affiliations as $aff)
                            <div style="padding: 12px; border: 1px solid var(--saizu-border); border-radius: var(--radius-md);">
                                <div style="display: flex; justify-content: space-between; gap: 8px; flex-wrap: wrap; margin-bottom: 6px;">
                                    <strong style="color: var(--saizu-navy);">
                                        {{ ucfirst($aff->affiliation_type) }}{{ $aff->sub_type ? ' (' . $aff->sub_type . ')' : '' }}
                                    </strong>
                                    <span class="badge {{ $aff->isEligibleForAccess() ? 'badge-green' : 'badge-danger' }}">
                                        {{ ucfirst($aff->status) }}
                                    </span>
                                </div>
                                <div class="form-help text-break">
                                    Nomor: <span class="tabular-nums">{{ $aff->identifier_value ?: '-' }}</span> |
                                    Unit: {{ $aff->unit_name ?: '-' }} |
                                    Jabatan/Prodi: {{ $aff->position_title ?: '-' }}
                                </div>
                                <div class="form-help tabular-nums" style="margin-top: 4px;">
                                    Sumber: {{ $aff->source_system }} ({{ $aff->source_record_id ?: '-' }})
                                    @if ($aff->synced_at)
                                        | Sync: {{ $aff->synced_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>

    <div class="form-stack">
        <section class="card">
            <div class="card-header">
                <h2 style="font-size: 1.05rem; font-weight: 800;">Kontrol Akun</h2>
                <span class="badge {{ $user->isActive() ? 'badge-green' : 'badge-danger' }}">
                    {{ $user->isActive() ? 'Aktif' : ucfirst($user->status) }}
                </span>
            </div>
            <div class="card-body form-stack">
                <div>
                    <div class="mobile-meta-label">Email Google / Utama</div>
                    <div class="text-break">{{ $user->email ?: '-' }}</div>
                </div>

                @if (auth()->id() !== $user->id)
                    <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                        @csrf
                        <button type="submit" class="btn {{ $user->isActive() ? 'btn-danger-outline' : 'btn-primary' }} btn-block">
                            {{ $user->isActive() ? 'Tangguhkan Akun & Cabut Token' : 'Aktifkan Kembali Akun' }}
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" class="form-stack" style="padding-top: 12px; border-top: 1px solid var(--saizu-border);" data-submit-lock>
                    @csrf
                    <div class="form-group">
                        <label for="new_password" class="form-label">Reset Kata Sandi Pengguna</label>
                        <input id="new_password" type="password" name="new_password" class="form-control" minlength="8" placeholder="Minimal 8 karakter" required>
                    </div>
                    <button type="submit" class="btn btn-secondary btn-block" data-loading-text="Mereset...">Reset Kata Sandi</button>
                </form>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 style="font-size: 1.05rem; font-weight: 800;">Log Akses Pengguna</h2>
            </div>
            <div class="card-body">
                @if ($logs->isEmpty())
                    <p class="form-help">Belum ada riwayat akses.</p>
                @else
                    <div class="form-stack" style="gap: 10px;">
                        @foreach ($logs as $log)
                            <div style="padding-bottom: 10px; border-bottom: 1px solid #e7f0ea;">
                                <div style="display: flex; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
                                    <strong style="font-size: 0.86rem; color: var(--saizu-navy);">{{ $log->eventLabel() }}</strong>
                                    <span class="tabular-nums form-help">{{ $log->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                <div class="form-help tabular-nums">
                                    IP {{ $log->ip_address ?: '-' }} | {{ $log->client?->name ?? 'Portal SSO' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
