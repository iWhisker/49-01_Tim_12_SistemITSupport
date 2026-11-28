@extends('layouts.app')

@section('title', 'Kontak Teknisi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h1 class="page-title h2">Kontak Teknisi</h1>
    <a href="{{ route('teknisi.create') }}" class="btn btn-main">Tambah Data</a>
</div>

<hr class="section-divider">

@if (session('sukses'))
    <div class="alert-success-box">{{ session('sukses') }}</div>
@endif

<form method="GET" action="{{ route('teknisi.index') }}" class="row g-2 mb-4">
    <div class="col-12 col-md-7">
        <input type="search" name="q" class="form-control" placeholder="Cari nama teknisi..." value="{{ $cari }}">
    </div>
    <div class="col-8 col-md-3">
        <select name="keahlian" class="form-select">
            <option value="">Semua</option>
            @foreach (['Network', 'Database', 'Hardware'] as $opsi)
                <option value="{{ $opsi }}" @selected($keahlian === $opsi)>{{ $opsi }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-4 col-md-2">
        <button type="submit" class="btn btn-main w-100">Cari</button>
    </div>
</form>

<div class="Grid">
    @forelse ($daftarTeknisi as $teknisi)
        <div class="item">
            <div class="profile">
                <div class="foto" style="background-image: url('{{ asset('storage/' . $teknisi->foto) }}'); background-size: cover; background-position: center;"></div>
            </div>
            <div class="info">
                <div class="info-row">
                    <span class="info-label">Nama:</span>
                    <span class="info-value">{{ $teknisi->nama }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">NIK:</span>
                    <span class="info-value">{{ $teknisi->nik }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Keahlian:</span>
                    <span class="info-value">{{ $teknisi->keahlian }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $teknisi->email }}</span>
                </div>

                <div class="d-flex gap-2 mt-2">
                    <a href="{{ route('teknisi.edit', $teknisi) }}" class="btn btn-sm btn-edit">Edit</a>
                    <button type="button" class="btn btn-sm btn-danger"
                        data-bs-toggle="modal" data-bs-target="#modalHapus"
                        data-url="{{ route('teknisi.destroy', $teknisi) }}"
                        data-nama="{{ $teknisi->nama }}">Hapus</button>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Data teknisi tidak ditemukan.</p>
    @endforelse
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formHapus" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title page-title h5">Hapus Teknisi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus <strong id="namaHapus"></strong>? Data tidak dapat dikembalikan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    var modalHapus = document.getElementById('modalHapus');
    modalHapus.addEventListener('show.bs.modal', function (event) {
        var tombol = event.relatedTarget;
        document.getElementById('formHapus').setAttribute('action', tombol.getAttribute('data-url'));
        document.getElementById('namaHapus').textContent = tombol.getAttribute('data-nama');
    });
</script>
@endpush
