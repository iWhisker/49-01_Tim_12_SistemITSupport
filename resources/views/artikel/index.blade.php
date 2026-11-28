@extends('layouts.app')

@section('title', 'Pengelolaan Artikel Solusi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h1 class="page-title h2">Pengelolaan Artikel Solusi</h1>
    <a href="{{ route('artikel.create') }}" class="btn btn-main">Tambah Artikel</a>
</div>

<hr class="section-divider">

@if (session('success'))
    <div class="alert-success-box">{{ session('success') }}</div>
@endif

<form method="GET" action="{{ route('artikel.index') }}" class="row g-2 mb-4">
    <div class="col-12 col-md-7">
        <input type="search" name="q" class="form-control" placeholder="Cari judul artikel..." value="{{ $cari ?? '' }}">
    </div>
    <div class="col-8 col-md-3">
        <select name="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach (['Jaringan & Wi-Fi', 'Hardware', 'Software'] as $opsi)
                <option value="{{ $opsi }}" @selected(($kategori ?? '') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-4 col-md-2">
        <button type="submit" class="btn btn-main w-100">Cari</button>
    </div>
</form>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Judul Masalah</th>
                <th class="text-center">Kategori</th>
                <th>Penulis</th>
                <th>Deskripsi &amp; Langkah-langkah</th>
                <th class="text-center" style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($artikels as $row)
                <tr>
                    <td><strong>{{ $row->judul }}</strong></td>
                    <td class="text-center">{{ $row->kategori }}</td>
                    <td>{{ $row->penulis }}</td>
                    <td>{{ $row->deskripsi }}</td>
                    <td class="text-center">
                        <a href="{{ route('artikel.edit', $row->id) }}" class="btn btn-edit btn-sm">Edit</a>
                        <form action="{{ route('artikel.destroy', $row->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada artikel panduan mandiri.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
