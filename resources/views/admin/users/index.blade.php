@extends('layouts.app')

@section('title', 'Pengguna SSO')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pengguna SSO</h1>
        <p class="page-subtitle">Daftar identitas terpusat pegawai dan afiliasi lain yang tersimpan di SSO.</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahUser"><i class="bi bi-plus-lg" aria-hidden="true"></i><span>Tambah Pengguna</span></button>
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
                <p style="font-size: 0.9rem;">Ubah kata kunci pencarian, jalankan sinkronisasi dari sistem data induk kampus, atau tambahkan pengguna secara manual.</p>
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
                            <th style="text-align: right;">Aksi</th>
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
                                <td style="text-align: right;">
                                    <div class="action-row justify-content-end">
                                        <a href="{{ route('admin.users.show', $item) }}" class="btn btn-navy btn-table">
                                            <i class="bi bi-eye" aria-hidden="true"></i><span>Detail</span>
                                        </a>
                                    </div>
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
                        <a href="{{ route('admin.users.show', $item) }}" class="btn btn-navy btn-sm btn-block"><i class="bi bi-eye" aria-hidden="true"></i><span>Lihat Detail Akun</span></a>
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

{{-- Modal Tambah Pengguna SSO --}}
@php $createErrors = isset($errors) ? $errors->getBag('createUser') : null; @endphp
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-6 fw-bold" id="modalTambahUserLabel">Tambah Pengguna SSO</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}" data-submit-lock>
                @csrf
                <div class="modal-body form-stack" style="gap: 14px;">
                    @if ($createErrors && $createErrors->any())
                        <div class="alert alert-danger mb-0" role="alert">
                            @foreach ($createErrors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    @endif

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="create_name" class="form-label">Nama Lengkap</label>
                            <input id="create_name" type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="create_identifier_code" class="form-label">NIP / NIM</label>
                            <input id="create_identifier_code" type="text" name="identifier_code" value="{{ old('identifier_code') }}" class="form-control tabular-nums" placeholder="Tanpa spasi" required>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="create_affiliation_type" class="form-label">Jenis Afiliasi</label>
                            <select id="create_affiliation_type" name="affiliation_type" class="form-select" required>
                                @foreach ($affiliationTypes as $type)
                                    <option value="{{ $type }}" {{ old('affiliation_type', 'pegawai') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="create_sub_type" class="form-label">Status / Jenjang</label>
                            <input id="create_sub_type" type="text" name="sub_type" value="{{ old('sub_type', 'PNS') }}" class="form-control" placeholder="PNS, PPPK, Tetap BLU, S1, S2">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="create_unit_name" class="form-label">Unit Kerja / Fakultas</label>
                            <input id="create_unit_name" type="text" name="unit_name" value="{{ old('unit_name') }}" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="create_position_title" class="form-label">Jabatan / Prodi</label>
                            <input id="create_position_title" type="text" name="position_title" value="{{ old('position_title') }}" class="form-control">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="create_email" class="form-label">Email (Opsional untuk Login Google)</label>
                            <input id="create_email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@uinsaizu.ac.id">
                        </div>

                        <div class="form-group">
                            <label for="create_password" class="form-label">Kata Sandi Awal</label>
                            <input id="create_password" type="password" name="password" class="form-control" minlength="8" required>
                        </div>
                    </div>

                    <label class="check-row" for="create_is_admin">
                        <input id="create_is_admin" type="checkbox" name="is_admin" value="1" {{ old('is_admin') ? 'checked' : '' }}>
                        <span>Berikan hak Administrator SSO</span>
                    </label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" data-loading-text="Menyimpan...">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@if (($createErrors && $createErrors->any()) || session('open_create_user_modal'))
@push('scripts')
<script>
window.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('modalTambahUser');
    if (el && window.bootstrap) {
        new bootstrap.Modal(el).show();
    }
});
</script>
@endpush
@endif
