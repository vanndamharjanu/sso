@extends('layouts.app')

@section('title', 'Akun Saya')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Akun Saya</h1>
        <p class="page-subtitle">Informasi identitas resmi dan riwayat aktivitas masuk akun SSO Anda.</p>
    </div>
    <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalUbahPassword">Ubah Kata Sandi</button>
</div>

<div class="portal-grid">
    <section class="card" aria-labelledby="identityHeading">
        <div class="card-header">
            <h2 id="identityHeading" style="font-size: 0.98rem; font-weight: 800;">Identitas Akun</h2>
            <span class="badge {{ $user->isActive() ? 'badge-green' : 'badge-danger' }}">
                {{ $user->isActive() ? 'Aktif' : ucfirst($user->status) }}
            </span>
        </div>
        <div class="card-body">
            <dl class="info-dl">
                <div>
                    <dt>Nama Lengkap</dt>
                    <dd style="font-weight: 700;">{{ $user->name }}</dd>
                </div>

                <div>
                    <dt>NIP Aktif</dt>
                    <dd class="tabular-nums" style="font-weight: 700;">{{ $user->primaryNip() ?? '-' }}</dd>
                </div>

                @if ($user->primaryNim())
                    <div>
                        <dt>NIM Aktif</dt>
                        <dd class="tabular-nums" style="font-weight: 700;">{{ $user->primaryNim() }}</dd>
                    </div>
                @endif

                <div>
                    <dt>Email Terdaftar</dt>
                    <dd class="text-break">{{ $user->email ?: '-' }}</dd>
                </div>

                <div>
                    <dt>Afiliasi</dt>
                    <dd style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 2px;">
                        @forelse ($user->affiliations as $aff)
                            <span class="badge {{ $aff->affiliation_type === 'pegawai' ? 'badge-green' : 'badge-teal' }}">
                                {{ ucfirst($aff->affiliation_type) }}{{ $aff->sub_type ? ' (' . $aff->sub_type . ')' : '' }}
                            </span>
                        @empty
                            <span class="form-help">Belum ada afiliasi tercatat.</span>
                        @endforelse
                    </dd>
                </div>

                @php $primaryAff = $user->activeAffiliation('pegawai') ?? $user->affiliations->first(); @endphp
                @if ($primaryAff && ($primaryAff->unit_name || $primaryAff->position_title))
                    <div>
                        <dt>Jabatan dan Unit Kerja</dt>
                        <dd class="text-break">
                            {{ $primaryAff->position_title ?: '-' }}
                            @if ($primaryAff->unit_name)
                                <div class="form-help">{{ $primaryAff->unit_name }}</div>
                            @endif
                        </dd>
                    </div>
                @endif
            </dl>
        </div>
    </section>

    <section class="card" aria-labelledby="activityHeading">
        <div class="card-header">
            <h2 id="activityHeading" style="font-size: 0.98rem; font-weight: 800;">Aktivitas Terakhir</h2>
        </div>
        <div class="card-body">
            @if ($recentLogs->isEmpty())
                <p class="form-help">Belum ada catatan aktivitas masuk pada akun Anda.</p>
            @else
                <div class="form-stack" style="gap: 10px;">
                    @foreach ($recentLogs as $log)
                        <div style="padding-bottom: 10px; border-bottom: 1px solid #e7f0ea;">
                            <div style="display: flex; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
                                <strong style="font-size: 0.86rem; color: var(--saizu-navy);">
                                    {{ $log->eventLabel() }}
                                </strong>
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
@endsection
