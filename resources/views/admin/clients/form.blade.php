@extends('layouts.app')

@section('title', $isEdit ? 'Ubah Aplikasi Klien' : 'Daftarkan Aplikasi Klien')

@section('content')
<div class="page-header">
        <div>
            <h1 class="page-title">{{ $isEdit ? 'Ubah Aplikasi Klien' : 'Daftarkan Aplikasi Klien' }}</h1>
            <p class="page-subtitle">Tentukan alamat callback OAuth 2.0 dan afiliasi yang boleh mengakses aplikasi ini.</p>
        </div>
        <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <section class="card">
        <div class="card-body">
            <form method="POST" action="{{ $isEdit ? route('admin.clients.update', $client) : route('admin.clients.store') }}" enctype="multipart/form-data" class="form-stack" data-submit-lock>
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="name" class="form-label">Nama Aplikasi</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $client->name) }}" class="form-control" placeholder="Contoh: Portal Layanan UIN SAIZU" required>
                    </div>

                    <div class="form-group">
                        <label for="slug" class="form-label">Slug Aplikasi</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $client->slug) }}" class="form-control" placeholder="portal-layanan">
                        <span class="form-help">Opsional, huruf kecil dan tanda hubung.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi Singkat</label>
                    <input id="description" type="text" name="description" value="{{ old('description', $client->description) }}" class="form-control" placeholder="Fungsi singkat aplikasi untuk ditampilkan di Portal Aplikasi">
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="home_url" class="form-label">URL Beranda Aplikasi</label>
                        <input id="home_url" type="url" name="home_url" value="{{ old('home_url', $client->home_url) }}" class="form-control" placeholder="https://aplikasi.uinsaizu.ac.id">
                        <span class="form-help">Diisi agar aplikasi muncul sebagai kartu di Portal Aplikasi.</span>
                    </div>

                    <div class="form-group">
                        <label for="owner_contact" class="form-label">Kontak PIC / Developer</label>
                        <input id="owner_contact" type="text" name="owner_contact" value="{{ old('owner_contact', $client->owner_contact) }}" class="form-control" placeholder="Nama unit atau kontak pengelola">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="logo_file" class="form-label">Upload Logo Aplikasi (PNG/JPG/WebP, maks. 1 MB)</label>
                        <input id="logo_file" type="file" name="logo_file" accept="image/png,image/jpeg,image/webp" class="form-control">
                        @if ($isEdit && ! empty($client->logo_url))
                            <div style="display: flex; align-items: center; gap: 10px; margin-top: 6px;">
                                <img src="{{ $client->logo_url }}" alt="Logo {{ $client->name }}" width="36" height="36" class="app-logo-img">
                                <label class="check-row" for="remove_logo" style="min-height: 32px;">
                                    <input id="remove_logo" type="checkbox" name="remove_logo" value="1">
                                    <span>Hapus logo saat ini</span>
                                </label>
                            </div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="logo_url" class="form-label">Atau URL Logo Aplikasi (Opsional)</label>
                        <input id="logo_url" type="text" name="logo_url" value="{{ old('logo_url', $client->logo_url) }}" class="form-control" placeholder="https://aplikasi.uinsaizu.ac.id/img/logo.png">
                        <span class="form-help">Dipakai jika tidak mengunggah file logo.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="redirect_uris" class="form-label">Redirect URI (Callback OAuth 2.0)</label>
                    <textarea id="redirect_uris" name="redirect_uris" class="form-control tabular-nums" required placeholder="https://aplikasi.uinsaizu.ac.id/auth/sso/callback">{{ old('redirect_uris', implode("\n", $client->redirect_uris ?? [])) }}</textarea>
                    <span class="form-help">Satu URL per baris. Wajib diawali http:// atau https://.</span>
                </div>

                <div class="form-group">
                    <label for="post_logout_redirect_uris" class="form-label">Post-Logout Redirect URI (Opsional)</label>
                    <textarea id="post_logout_redirect_uris" name="post_logout_redirect_uris" class="form-control tabular-nums" placeholder="https://aplikasi.uinsaizu.ac.id/login">{{ old('post_logout_redirect_uris', implode("\n", $client->post_logout_redirect_uris ?? [])) }}</textarea>
                    <span class="form-help">Daftar alamat tujuan aman setelah keluar lewat /sso/logout.</span>
                </div>

                <div class="form-group">
                    <span class="form-label">Afiliasi yang Diizinkan Masuk</span>
                    @php $selectedAff = old('allowed_affiliations', $client->allowed_affiliations ?? ['pegawai']); @endphp
                    <div class="checkbox-grid" style="margin-top: 4px;">
                        @foreach ($affiliationTypes as $type)
                            <label class="check-row" for="aff_{{ $type }}">
                                <input id="aff_{{ $type }}" type="checkbox" name="allowed_affiliations[]" value="{{ $type }}" {{ in_array($type, $selectedAff, true) ? 'checked' : '' }}>
                                <span>{{ ucfirst($type) }}</span>
                            </label>
                        @endforeach
                    </div>
                    <span class="form-help">Kosongkan seluruh centang hanya jika semua afiliasi aktif boleh masuk.</span>
                </div>

                <div class="form-stack" style="gap: 4px;">
                    <label class="check-row" for="is_first_party">
                        <input id="is_first_party" type="checkbox" name="is_first_party" value="1" {{ old('is_first_party', $client->is_first_party) ? 'checked' : '' }}>
                        <span>Aplikasi internal resmi UIN SAIZU (lewati layar persetujuan izin)</span>
                    </label>

                    @if (! $isEdit)
                        <label class="check-row" for="is_public">
                            <input id="is_public" type="checkbox" name="is_public" value="1" {{ old('is_public') ? 'checked' : '' }}>
                            <span>Klien publik PKCE tanpa Client Secret (untuk SPA / Mobile App)</span>
                        </label>
                    @endif
                </div>

                <div class="action-row" style="margin-top: 6px;">
                    <button type="submit" class="btn btn-primary btn-sm" data-loading-text="Menyimpan...">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Daftarkan Aplikasi' }}
                    </button>
                    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
