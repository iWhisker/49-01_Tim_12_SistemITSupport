@extends('layouts.app')

@section('title', 'Dashboard - IT Support')

@section('content')
@php
    $role = $user->role;
    $bisaGangguan = in_array($role, ['admin', 'kategori']);
    $bisaTeknisi  = in_array($role, ['admin', 'teknisi']);
    $bisaArtikel  = in_array($role, ['admin', 'kb']);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h1 class="page-title h2">Dashboard IT Support</h1>
        <p class="text-muted small mb-0">Halo, {{ $user->name }} ({{ $role }})</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @if ($bisaGangguan)
            <a href="{{ route('gangguan.index') }}" class="btn btn-main btn-sm">Tambah Gangguan</a>
        @endif
        @if ($bisaTeknisi)
            <a href="{{ route('teknisi.create') }}" class="btn btn-main-outline btn-sm">Tambah Teknisi</a>
        @endif
        @if ($bisaArtikel)
            <a href="{{ route('artikel.create') }}" class="btn btn-main-outline btn-sm">Tambah Artikel</a>
        @endif
    </div>
</div>

<hr class="section-divider">

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card d-flex flex-column justify-content-between">
            <div>
                <div class="stat-label">Jenis Gangguan</div>
                <div class="stat-number my-1">{{ $stats['total_gangguan'] }}</div>
                <div class="small text-muted">Prioritas High: {{ $stats['gangguan_high'] }}</div>
            </div>
            @if ($bisaGangguan)
                <div class="mt-3">
                    <a href="{{ route('gangguan.index') }}" class="btn btn-sm btn-main">Kelola Gangguan</a>
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card d-flex flex-column justify-content-between">
            <div>
                <div class="stat-label">Kontak Teknisi</div>
                <div class="stat-number my-1">{{ $stats['total_teknisi'] }}</div>
                <div class="small text-muted">
                    Network: {{ $stats['teknisi_net'] }}, Database: {{ $stats['teknisi_db'] }}, Hardware: {{ $stats['teknisi_hw'] }}
                </div>
            </div>
            @if ($bisaTeknisi)
                <div class="mt-3">
                    <a href="{{ route('teknisi.index') }}" class="btn btn-sm btn-main">Kelola Teknisi</a>
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card d-flex flex-column justify-content-between">
            <div>
                <div class="stat-label">Artikel Solusi</div>
                <div class="stat-number my-1">{{ $stats['total_artikel'] }}</div>
                <div class="small text-muted">Panduan Knowledge Base</div>
            </div>
            @if ($bisaArtikel)
                <div class="mt-3">
                    <a href="{{ route('artikel.index') }}" class="btn btn-sm btn-main">Kelola Artikel</a>
                </div>
            @endif
        </div>
    </div>
</div>

<h2 class="section-title h5 mb-3">Ringkasan Gangguan &amp; Penanganan</h2>

<div class="table-responsive mb-4">
    <table class="data-table">
        <thead>
            <tr>
                <th>Jenis Gangguan</th>
                <th class="text-center">Kategori</th>
                <th class="text-center">Prioritas</th>
                <th>Teknisi Terkait</th>
                <th>Artikel Solusi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($korelasiGangguan as $row)
                <tr>
                    <td>{{ $row->gangguan->jenis_gangguan }}</td>
                    <td class="text-center">{{ $row->gangguan->kategori }}</td>
                    <td class="text-center">{{ $row->gangguan->tingkat_prioritas }}</td>
                    <td>
                        @if ($row->teknisi_cocok->isNotEmpty())
                            @foreach ($row->teknisi_cocok->take(2) as $tek)
                                <div class="small">{{ $tek->nama }} ({{ $tek->keahlian }})</div>
                            @endforeach
                            @if ($bisaTeknisi)
                                <a href="{{ route('teknisi.index', ['keahlian' => $row->keahlian_terkait]) }}"
                                   class="small" style="color: #e91e4d;">Lihat semua</a>
                            @endif
                        @else
                            <span class="small text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($row->artikel_cocok->isNotEmpty())
                            @foreach ($row->artikel_cocok->take(2) as $art)
                                <div class="small">{{ $art->judul }}</div>
                            @endforeach
                            @if ($bisaArtikel)
                                <a href="{{ route('artikel.index', ['kategori' => $row->kategori_artikel]) }}"
                                   class="small" style="color: #e91e4d;">Lihat semua</a>
                            @endif
                        @else
                            <span class="small text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data gangguan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="form-box h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="section-title h6 mb-0">Teknisi Terbaru</h2>
                @if ($bisaTeknisi)
                    <a href="{{ route('teknisi.index') }}" class="small" style="color: #e91e4d;">Semua</a>
                @endif
            </div>
            @forelse ($teknisiTerbaru as $tek)
                <div class="d-flex justify-content-between bg-white rounded px-3 py-2 mb-2">
                    <span class="small">{{ $tek->nama }}</span>
                    <span class="small text-muted">{{ $tek->keahlian }}</span>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada data teknisi.</p>
            @endforelse
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-box h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="section-title h6 mb-0">Artikel Terbaru</h2>
                @if ($bisaArtikel)
                    <a href="{{ route('artikel.index') }}" class="small" style="color: #e91e4d;">Semua</a>
                @endif
            </div>
            @forelse ($artikelTerbaru as $art)
                <div class="d-flex justify-content-between bg-white rounded px-3 py-2 mb-2">
                    <span class="small">{{ $art->judul }}</span>
                    <span class="small text-muted">{{ $art->kategori }}</span>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada artikel.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
