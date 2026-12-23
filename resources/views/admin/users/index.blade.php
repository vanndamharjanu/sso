@extends('layouts.app')

@section('title', 'Pengguna SSO')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pengguna SSO</h1>
        <p class="page-subtitle">Daftar identitas terpusat pegawai dan afiliasi lain yang tersimpan di SSO.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">Tambah Pengguna</a>
</div>

<section class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('admin.users.index') }}" class="toolbar-form">
            <div class="form-group toolbar-search">
                <label for="searchUser" class="sr-only">Cari nama, NIP, NIM, atau UUID</label>
                <input id="searchUser" type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama, NIP, NIM, email, atau UUID">
            </div>

            <div class="form-group toolbar-select">
                <label for="filterAffiliation" class="sr-only">Filter afiliasi</label>
                <select id="filterAffiliation" name="affiliation" class="form-select">
                    <option value="">Semua Afiliasi</option>
                    @foreach ($affiliationTypes as $type)
                        <option value="{{ $type }}" {{ request('affiliation') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group toolbar-select">
                <label for="filterStatus" class="sr-only">Filter status</label>
                <select id="filterStatus" name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Ditangguhkan</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="toolbar-actions">
                <button type="submit" class="btn btn-navy">Terapkan</button>
                @if (request()->hasAny(['search', 'affiliation', 'status']))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body">
        @if ($users->isEmpty())
            <div class="empty-state">
                <div class="empty-state-title">Data pengguna tidak ditemukan</div>
                <p style="font-size: 0.9rem;">Ubah kata kunci pencarian, atau jalankan sinkronisasi dari SIM-OKH dengan perintah <code>php artisan sso:sync-pegawai</code>.</p>
            </div>
        @else
            <div class="desktop-table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama &amp; Identitas</th>
                            <th>Afiliasi &amp; Unit</th>
                            <th>Status Akun</th>
                            <th>Login Terakhir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $item)
                            <tr>
                                <td>
                                    <div style="font-weight: 800; color: var(--saizu-navy);">
                                        {{ $item->name }}
                                        @if ($item->is_admin)
                                            <span class="badge badge-gold" style="margin-left: 4px;">Admin SSO</span>
                                        @endif
                                    </div>
                                    <div class="tabular-nums form-help">
                                        NIP: {{ $item->primaryNip() ?? '-' }}
                                        @if ($item->primaryNim())
                                            | NIM: {{ $item->primaryNim() }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 4px;">
                                        @foreach ($item->affiliations as $aff)
                                            <span class="badge {{ $aff->affiliation_type === 'pegawai' ? 'badge-green' : 'badge-teal' }}">
                                                {{ ucfirst($aff->affiliation_type) }}{{ $aff->sub_type ? ' ' . $aff->sub_type : '' }}
                                            </span>
                                        @endforeach
                                    </div>
                                    @php $unit = $item->affiliations->first()?->unit_name; @endphp
                                    @if ($unit)
                                        <div class="form-help text-break">{{ $unit }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $item->isActive() ? 'badge-green' : 'badge-danger' }}">
                                        {{ $item->isActive() ? 'Aktif' : ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="tabular-nums">
                                    {{ $item->last_login_at ? $item->last_login_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB' : 'Belum pernah' }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.users.show', $item) }}" class="btn btn-secondary btn-table">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mobile-list">
                @foreach ($users as $item)
                    <article class="mobile-item-card">
                        <div class="mobile-item-top">
                            <span class="tabular-nums form-help">{{ $item->primaryNip() ?? $item->primaryNim() ?? '-' }}</span>
                            <span class="badge {{ $item->isActive() ? 'badge-green' : 'badge-danger' }}">
                                {{ $item->isActive() ? 'Aktif' : ucfirst($item->status) }}
                            </span>
                        </div>
                        <div style="font-weight: 800; color: var(--saizu-navy);">{{ $item->name }}</div>
                        <div class="mobile-meta">
                            <div class="mobile-meta-row">
                                <span class="mobile-meta-label">Afiliasi</span>
                                <div>
                                    @foreach ($item->affiliations as $aff)
                                        <span class="badge {{ $aff->affiliation_type === 'pegawai' ? 'badge-green' : 'badge-teal' }}">
                                            {{ ucfirst($aff->affiliation_type) }}{{ $aff->sub_type ? ' ' . $aff->sub_type : '' }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mobile-meta-row">
                                <span class="mobile-meta-label">Login Terakhir</span>
                                <span class="tabular-nums">{{ $item->last_login_at ? $item->last_login_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB' : 'Belum pernah' }}</span>
                            </div>
                        </div>
                        <a href="{{ route('admin.users.show', $item) }}" class="btn btn-secondary btn-sm btn-block">Lihat Detail Akun</a>
                    </article>
                @endforeach
            </div>

            <div class="pagination-bar">
                <span>Menampilkan {{ $users->firstItem() }} sampai {{ $users->lastItem() }} dari {{ $users->total() }} pengguna</span>
                {{ $users->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
