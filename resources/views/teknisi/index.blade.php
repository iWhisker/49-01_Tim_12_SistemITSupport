<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Teknisi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('teknisi.index') }}">Kontak Teknisi</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse mt-2 pt-2 border-top border-secondary" id="navbarMenu">
                <ul class="navbar-nav me-auto mb-2">
                    @if(in_array(Auth::user()->role, ['admin', 'kategori']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">Kategori Masalah</a>
                        </li>
                    @endif

                    @if(in_array(Auth::user()->role, ['admin', 'teknisi']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('teknisi.*') ? 'active' : '' }}" href="{{ route('teknisi.index') }}">Kontak Teknisi</a>
                        </li>
                    @endif

                    @if(in_array(Auth::user()->role, ['admin', 'kb']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kb.*') ? 'active' : '' }}" href="{{ route('kb.index') }}">Knowledge Base</a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top border-secondary">
                    <span class="text-white-50 small">
                        {{ Auth::user()->name }} ({{ strtoupper(Auth::user()->role) }})
                    </span>

                    <div class="d-flex align-items-center gap-2">
                        @if(in_array(Auth::user()->role, ['admin', 'teknisi']))
                            <a href="{{ route('teknisi.create') }}" class="btn btn-outline-light btn-sm">Tambah Data</a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <h2 class="mb-4">Kontak Teknisi</h2>

        @if (session('sukses'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('teknisi.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-12 col-md-6">
                <input type="search" name="q" class="form-control" placeholder="Cari nama teknisi..." value="{{ $cari }}">
            </div>
            <div class="col-6 col-md-3">
                <select name="keahlian" class="form-select">
                    <option value="">Semua</option>
                    @foreach (['Network', 'Database', 'Hardware'] as $opsi)
                        <option value="{{ $opsi }}" @selected($keahlian === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
                <a href="{{ route('teknisi.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="row g-3">
            @forelse ($daftarTeknisi as $teknisi)
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="card card-teknisi h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <img src="{{ asset('storage/' . $teknisi->foto) }}" alt="{{ $teknisi->nama }}" class="foto-teknisi rounded-circle object-fit-cover" style="width: 90px; height: 90px;">

                            <div class="flex-grow-1 small">
                                <p class="mb-1"><strong>Nama:</strong> {{ $teknisi->nama }}</p>
                                <p class="mb-1"><strong>NIK:</strong> {{ $teknisi->nik }}</p>
                                <p class="mb-1"><strong>Keahlian:</strong> {{ $teknisi->keahlian }}</p>
                                <p class="mb-2"><strong>Gmail:</strong> {{ $teknisi->email }}</p>

                                @if(in_array(Auth::user()->role, ['admin', 'teknisi']))
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('teknisi.edit', $teknisi->id) }}" class="btn btn-outline-primary btn-sm">Edit</a>

                                        <form action="{{ route('teknisi.destroy', $teknisi->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">Belum ada data teknisi.</p>
                </div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>