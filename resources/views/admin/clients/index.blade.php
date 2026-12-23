@extends('layouts.app')

@section('title', 'Aplikasi Klien OAuth')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Aplikasi Klien SSO</h1>
        <p class="page-subtitle">Kelola aplikasi kampus yang diizinkan memakai login terpusat OAuth 2.0 + PKCE.</p>
    </div>
    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg" aria-hidden="true"></i><span>Daftarkan Aplikasi</span></a>
</div>

@if (session('new_client_credentials'))
    @php $cred = session('new_client_credentials'); @endphp
    <section class="card" style="margin-bottom: 20px; border-color: var(--saizu-gold);" aria-label="Kredensial aplikasi baru">
        <div class="card-header" style="background-color: var(--saizu-gold-soft);">
            <div>
                <h2 style="font-size: 1rem; font-weight: 800; color: var(--saizu-gold-text);">Kredensial {{ $cred['name'] }} (Simpan Sekarang)</h2>
                <p class="form-help" style="color: var(--saizu-gold-text);">Client Secret hanya ditampilkan satu kali ini dan disimpan ter-hash di server.</p>
            </div>
        </div>
        <div class="card-body form-stack" style="gap: 12px;">
            <div>
                <div class="form-label">Client ID</div>
                <div style="display: flex; gap: 8px; align-items: center; margin-top: 4px; flex-wrap: wrap;">
                    <div id="newClientId" class="code-box tabular-nums" style="flex: 1; min-width: 200px;">{{ $cred['client_id'] }}</div>
                    <button type="button" class="btn btn-secondary btn-sm" data-copy-target="newClientId">Salin ID</button>
                </div>
            </div>
            @if (! empty($cred['client_secret']))
                <div>
                    <div class="form-label">Client Secret</div>
                    <div style="display: flex; gap: 8px; align-items: center; margin-top: 4px; flex-wrap: wrap;">
                        <div id="newClientSecret" class="code-box tabular-nums" style="flex: 1; min-width: 200px;">{{ $cred['client_secret'] }}</div>
                        <button type="button" class="btn btn-secondary btn-sm" data-copy-target="newClientSecret">Salin Secret</button>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif

<section class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('admin.clients.index') }}" class="toolbar-form">
            <div class="form-group toolbar-search">
                <label for="searchClient" class="sr-only">Cari aplikasi</label>
                <input id="searchClient" type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama, slug, atau Client ID">
            </div>
            <div class="form-group toolbar-select">
                <label for="statusClient" class="sr-only">Filter status</label>
                <select id="statusClient" name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="revoked" {{ request('status') === 'revoked' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="toolbar-actions">
                <button type="submit" class="btn btn-navy">Terapkan</button>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body">
        @if ($clients->isEmpty())
            <div class="empty-state">
                <div class="empty-state-title">Belum ada aplikasi klien terdaftar</div>
                <p style="font-size: 0.9rem;">Tambahkan aplikasi pertama untuk mendapatkan Client ID dan Client Secret OAuth 2.0.</p>
                <div style="margin-top: 14px;">
                    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg" aria-hidden="true"></i><span>Daftarkan Aplikasi</span></a>
                </div>
            </div>
        @else
            <div class="desktop-table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Aplikasi</th>
                            <th>Client ID &amp; Redirect URI</th>
                            <th>Afiliasi Diizinkan</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clients as $client)
                            <tr>
                                <td>
                                    <div style="font-weight: 800; color: var(--saizu-navy);">{{ $client->name }}</div>
                                    <div class="form-help">{{ $client->slug ?: '-' }} @if ($client->is_first_party) | Internal Resmi @endif</div>
                                    @if ($client->owner_contact)
                                        <div class="form-help">PIC: {{ $client->owner_contact }}</div>
                                    @endif
                                </td>
                                <td style="max-width: 340px;">
                                    <div class="code-box tabular-nums" style="margin-bottom: 6px;">{{ $client->id }}</div>
                                    @foreach ($client->redirect_uris ?? [] as $uri)
                                        <div class="form-help text-break">{{ $uri }}</div>
                                    @endforeach
                                </td>
                                <td>
                                    <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                        @forelse ($client->allowed_affiliations ?? [] as $aff)
                                            <span class="badge {{ $aff === 'pegawai' ? 'badge-green' : 'badge-teal' }}">{{ ucfirst($aff) }}</span>
                                        @empty
                                            <span class="badge badge-neutral">Semua</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $client->revoked ? 'badge-danger' : 'badge-green' }}">
                                        {{ $client->revoked ? 'Nonaktif' : 'Aktif' }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <div class="action-row justify-content-end">
                                        <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-warning btn-table">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i><span>Ubah</span>
                                        </a>
                                        @if ($client->confidential())
                                            <form method="POST" action="{{ route('admin.clients.rotate-secret', $client) }}" onsubmit="return confirm('Ganti Client Secret untuk {{ addslashes($client->name) }}? Secret lama langsung berhenti bekerja.')">
                                                @csrf
                                                <button type="submit" class="btn btn-secondary btn-table">
                                                    <i class="bi bi-key" aria-hidden="true"></i><span>Rotasi Secret</span>
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.clients.toggle', $client) }}">
                                            @csrf
                                            <button type="submit" class="btn {{ $client->revoked ? 'btn-primary' : 'btn-danger-outline' }} btn-table">
                                                <i class="bi {{ $client->revoked ? 'bi-check-lg' : 'bi-slash-circle' }}" aria-hidden="true"></i><span>{{ $client->revoked ? 'Aktifkan' : 'Nonaktifkan' }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mobile-list">
                @foreach ($clients as $client)
                    <article class="mobile-item-card">
                        <div class="mobile-item-top">
                            <span class="badge {{ $client->is_first_party ? 'badge-teal' : 'badge-neutral' }}">
                                {{ $client->is_first_party ? 'Internal Resmi' : 'Klien Standar' }}
                            </span>
                            <span class="badge {{ $client->revoked ? 'badge-danger' : 'badge-green' }}">
                                {{ $client->revoked ? 'Nonaktif' : 'Aktif' }}
                            </span>
                        </div>
                        <div style="font-weight: 800; color: var(--saizu-navy); font-size: 1rem;">{{ $client->name }}</div>
                        <div class="mobile-meta">
                            <div class="mobile-meta-row">
                                <span class="mobile-meta-label">Client ID</span>
                                <div class="code-box tabular-nums">{{ $client->id }}</div>
                            </div>
                            <div class="mobile-meta-row">
                                <span class="mobile-meta-label">Redirect URI</span>
                                <span class="text-break">{{ implode(', ', $client->redirect_uris ?? []) ?: '-' }}</span>
                            </div>
                            <div class="mobile-meta-row">
                                <span class="mobile-meta-label">Afiliasi Diizinkan</span>
                                <span>{{ ! empty($client->allowed_affiliations) ? implode(', ', $client->allowed_affiliations) : 'Semua afiliasi aktif' }}</span>
                            </div>
                        </div>
                        <div class="action-row">
                            <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square" aria-hidden="true"></i><span>Ubah</span></a>
                            <form method="POST" action="{{ route('admin.clients.toggle', $client) }}">
                                @csrf
                                <button type="submit" class="btn {{ $client->revoked ? 'btn-primary' : 'btn-danger-outline' }} btn-sm btn-block">
                                    <i class="bi {{ $client->revoked ? 'bi-check-lg' : 'bi-slash-circle' }}" aria-hidden="true"></i><span>{{ $client->revoked ? 'Aktifkan' : 'Nonaktifkan' }}</span>
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pagination-bar">
                <span>Menampilkan {{ $clients->firstItem() }} sampai {{ $clients->lastItem() }} dari {{ $clients->total() }} aplikasi</span>
                {{ $clients->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
