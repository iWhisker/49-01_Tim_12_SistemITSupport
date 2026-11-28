@extends('layouts.app')

@section('title', 'Tambah Artikel Solusi - IT Support System')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="page-title h2">Tambah Artikel Baru</h1>
    <a href="{{ route('artikel.index') }}" class="btn btn-sm btn-cancel">Kembali</a>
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
    <form action="{{ route('artikel.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Masalah</label>
            <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul') }}" required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="kategori" class="form-label">Kategori</label>
                <select id="kategori" name="kategori" class="form-select" required>
                    @foreach (['Jaringan & Wi-Fi', 'Hardware', 'Software'] as $opsi)
                        <option value="{{ $opsi }}" @selected(old('kategori') === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="penulis" class="form-label">Penulis</label>
                <input type="text" id="penulis" name="penulis" class="form-control" value="{{ old('penulis') }}" required>
            </div>
        </div>
        <div class="mb-4">
            <label for="deskripsi" class="form-label">Deskripsi &amp; Langkah-langkah</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi') }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-main px-4">Simpan</button>
            <a href="{{ route('artikel.index') }}" class="btn btn-cancel px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
