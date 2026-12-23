@extends('layouts.app')

@section('title', 'Tambah Pengguna SSO')

@section('content')
<div class="page-header">
        <div>
            <h1 class="page-title">Tambah Pengguna SSO</h1>
            <p class="page-subtitle">Gunakan formulir ini untuk menambah akun secara manual di luar sinkronisasi otomatis.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <section class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.store') }}" class="form-stack" data-submit-lock>
                @csrf

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="identifier_code" class="form-label">NIP / NIM</label>
                        <input id="identifier_code" type="text" name="identifier_code" value="{{ old('identifier_code') }}" class="form-control tabular-nums" placeholder="Tanpa spasi" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="affiliation_type" class="form-label">Jenis Afiliasi</label>
                        <select id="affiliation_type" name="affiliation_type" class="form-select" required>
                            @foreach ($affiliationTypes as $type)
                                <option value="{{ $type }}" {{ old('affiliation_type', 'pegawai') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="sub_type" class="form-label">Status / Jenjang</label>
                        <input id="sub_type" type="text" name="sub_type" value="{{ old('sub_type', 'PNS') }}" class="form-control" placeholder="PNS, PPPK, Tetap BLU, S1, S2">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="unit_name" class="form-label">Unit Kerja / Fakultas</label>
                        <input id="unit_name" type="text" name="unit_name" value="{{ old('unit_name') }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="position_title" class="form-label">Jabatan / Prodi</label>
                        <input id="position_title" type="text" name="position_title" value="{{ old('position_title') }}" class="form-control">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="email" class="form-label">Email (Opsional untuk Login Google)</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@uinsaizu.ac.id">
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi Awal</label>
                        <input id="password" type="password" name="password" class="form-control" minlength="8" required>
                    </div>
                </div>

                <label class="check-row" for="is_admin">
                    <input id="is_admin" type="checkbox" name="is_admin" value="1" {{ old('is_admin') ? 'checked' : '' }}>
                    <span>Berikan hak Administrator SSO</span>
                </label>

                <div class="action-row">
                    <button type="submit" class="btn btn-primary btn-sm" data-loading-text="Menyimpan...">Simpan Pengguna</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
