@extends('layouts.app')

@section('title', 'Tambah Teknisi Support - IT Support System')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="page-title h2">Tambah Data Teknisi Support</h1>
    <a href="{{ route('teknisi.index') }}" class="btn btn-sm btn-cancel">Kembali</a>
</div>
<hr class="section-divider">

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $pesanError)
                <li>{{ $pesanError }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-box">
    <form action="{{ route('teknisi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="inputNama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="inputNama" name="nama" placeholder="Nama Lengkap"
                       value="{{ old('nama') }}" required>
            </div>
            <div class="col-md-6">
                <label for="inputNik" class="form-label">ID / NIK Teknisi (16 digit)</label>
                <input type="text" class="form-control" id="inputNik" name="nik" placeholder="16 digit angka" maxlength="16"
                       pattern="[0-9]{16}" title="NIK terdiri dari 16 digit angka"
                       value="{{ old('nik') }}" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="inputEmail" class="form-label">Email Perusahaan</label>
                <input type="email" class="form-control" id="inputEmail" name="email" placeholder="name@example.com"
                       value="{{ old('email') }}" required>
            </div>
            <div class="col-md-6">
                <label for="inputNoHp" class="form-label">Nomor HP (opsional)</label>
                <input type="tel" class="form-control" id="inputNoHp" name="noHp" placeholder="08xxxxxxxxxx"
                       value="{{ old('noHp') }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="inputAlamat" class="form-label">Alamat (opsional)</label>
            <textarea class="form-control" id="inputAlamat" name="alamat" rows="3" placeholder="Alamat">{{ old('alamat') }}</textarea>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="inputKeahlian" class="form-label">Keahlian Khusus</label>
                <select class="form-select" id="inputKeahlian" name="keahlian" required>
                    <option value="">Pilih spesialisasi...</option>
                    @foreach (['Network', 'Database', 'Hardware'] as $opsi)
                        <option value="{{ $opsi }}" @selected(old('keahlian') === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="inputFoto" class="form-label">Upload Foto Profil (maks. 2 MB)</label>
                <input class="form-control" type="file" id="inputFoto" name="foto" accept="image/jpeg,image/png,image/webp" required>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-main px-4">Simpan Data</button>
            <a href="{{ route('teknisi.index') }}" class="btn btn-cancel px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
