@extends('layouts.app')

@section('title', 'Edit Teknisi - IT Support System')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="page-title h2">Edit Data Teknisi</h1>
    <a href="{{ route('teknisi.index') }}" class="btn btn-sm btn-cancel">Kembali</a>
</div>
<hr class="section-divider">

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-box">
    <form action="{{ route('teknisi.update', $teknisi->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="text-center mb-4">
            @if ($teknisi->foto)
                <img src="{{ asset('storage/' . $teknisi->foto) }}" alt="Foto saat ini"
                     class="rounded-circle mb-2" style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #ffb3cc;">
            @endif
            <div class="mx-auto" style="max-width: 420px;">
                <label for="inputFoto" class="form-label small">Ubah Foto (kosongkan jika tidak diganti)</label>
                <input type="file" id="inputFoto" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="inputNama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="inputNama" name="nama" placeholder="Masukkan nama"
                       value="{{ old('nama', $teknisi->nama) }}" required>
            </div>
            <div class="col-md-6">
                <label for="inputNik" class="form-label">NIK (16 digit)</label>
                <input type="text" class="form-control" id="inputNik" name="nik" maxlength="16" pattern="[0-9]{16}"
                       value="{{ old('nik', $teknisi->nik) }}" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="inputEmail" class="form-label">Email (Gmail)</label>
                <input type="email" class="form-control" id="inputEmail" name="email" placeholder="contoh@gmail.com"
                       value="{{ old('email', $teknisi->email) }}" required>
            </div>
            <div class="col-md-6">
                <label for="inputNoHp" class="form-label">Nomor Kontak / HP</label>
                <input type="tel" class="form-control" id="inputNoHp" name="noHp" placeholder="08xxxxxxxxxx"
                       value="{{ old('noHp', $teknisi->no_hp) }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="inputAlamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="inputAlamat" name="alamat" rows="2" placeholder="Masukkan alamat">{{ old('alamat', $teknisi->alamat) }}</textarea>
        </div>

        <div class="mb-4">
            <label for="inputKeahlian" class="form-label">Keahlian / Kategori</label>
            <select class="form-select" id="inputKeahlian" name="keahlian" required>
                @foreach (['Network', 'Database', 'Hardware'] as $opsi)
                    <option value="{{ $opsi }}" @selected(old('keahlian', $teknisi->keahlian) === $opsi)>{{ $opsi }}</option>
                @endforeach
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-main px-4">Simpan Perubahan</button>
            <a href="{{ route('teknisi.index') }}" class="btn btn-cancel px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
