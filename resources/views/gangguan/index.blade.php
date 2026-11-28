@extends('layouts.app')

@section('title', 'Pengelolaan Master Jenis Gangguan IT')

@section('content')
<h1 class="page-title h2">Pengelolaan Master Jenis Gangguan &amp; Prioritas IT</h1>
<hr class="section-divider">

<h2 class="section-title h5 mb-3">{{ isset($item) ? 'Form Edit Gangguan' : 'Form Tambah Gangguan' }}</h2>

@if (session('success'))
    <div class="alert-success-box">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="text-danger mb-3">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-box mb-4">
    <form action="{{ isset($item) ? route('gangguan.update', $item->id) : route('gangguan.store') }}" method="POST">
        @csrf
        @if (isset($item))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="jenis_gangguan" class="form-label">Jenis Gangguan:</label>
            <input
                type="text"
                id="jenis_gangguan"
                name="jenis_gangguan"
                class="form-control"
                placeholder="Contoh: Koneksi LAN Putus"
                value="{{ old('jenis_gangguan', $item->jenis_gangguan ?? '') }}"
                required
            >
        </div>

        <div class="mb-3">
            <label for="kategori" class="form-label">Kategori:</label>
            <select id="kategori" name="kategori" class="form-select" required>
                <option value="" disabled {{ old('kategori', $item->kategori ?? '') == '' ? 'selected' : '' }}>
                    Pilih Kategori Gangguan
                </option>
                @foreach (['Hardware', 'Software', 'Network'] as $opsiKategori)
                    <option value="{{ $opsiKategori }}" @selected(old('kategori', $item->kategori ?? '') === $opsiKategori)>
                        {{ $opsiKategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="tingkat_prioritas" class="form-label">Tingkat Prioritas:</label>
            <select id="tingkat_prioritas" name="tingkat_prioritas" class="form-select" required>
                <option value="" disabled {{ old('tingkat_prioritas', $item->tingkat_prioritas ?? '') == '' ? 'selected' : '' }}>
                    Pilih Tingkat Prioritas
                </option>
                @foreach (['High', 'Medium', 'Low'] as $opsiPrioritas)
                    <option value="{{ $opsiPrioritas }}" @selected(old('tingkat_prioritas', $item->tingkat_prioritas ?? '') === $opsiPrioritas)>
                        {{ $opsiPrioritas }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-main">
            {{ isset($item) ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
        @if (isset($item))
            <a href="{{ route('gangguan.index') }}" class="btn btn-cancel">Batal</a>
        @endif
    </form>
</div>

<hr class="section-divider">

<h2 class="section-title h5 mb-3">Daftar Master Gangguan &amp; Tingkat Prioritas</h2>

<form method="GET" action="{{ route('gangguan.index') }}" class="row g-2 mb-3">
    <div class="col-12 col-md-6">
        <input type="search" name="q" class="form-control" placeholder="Cari jenis gangguan..." value="{{ $cari }}">
    </div>
    <div class="col-6 col-md-2">
        <select name="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach (['Hardware', 'Software', 'Network'] as $opsi)
                <option value="{{ $opsi }}" @selected($kategori === $opsi)>{{ $opsi }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select name="prioritas" class="form-select">
            <option value="">Semua Prioritas</option>
            @foreach (['High', 'Medium', 'Low'] as $opsi)
                <option value="{{ $opsi }}" @selected($prioritas === $opsi)>{{ $opsi }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-2">
        <button type="submit" class="btn btn-main w-100">Cari</button>
    </div>
</form>

<div class="table-responsive">
    <table class="data-table text-center">
        <thead>
            <tr>
                <th>ID</th>
                <th>Jenis Gangguan</th>
                <th>Kategori</th>
                <th>Tingkat Prioritas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($gangguan as $data)
                <tr>
                    <td>{{ $data->id }}</td>
                    <td>{{ $data->jenis_gangguan }}</td>
                    <td>{{ $data->kategori }}</td>
                    <td>{{ $data->tingkat_prioritas }}</td>
                    <td>
                        <a href="{{ route('gangguan.edit', $data->id) }}" class="btn btn-sm btn-edit">Edit</a>
                        <form action="{{ route('gangguan.destroy', $data->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data gangguan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
