<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IT Support')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    @php
        $user = Auth::user();
        $role = $user?->role;
        $bisaGangguan = in_array($role, ['admin', 'kategori']);
        $bisaTeknisi  = in_array($role, ['admin', 'teknisi']);
        $bisaArtikel  = in_array($role, ['admin', 'kb']);
    @endphp

    <nav class="navbar navbar-expand-lg navbar-light main-navbar">
        <div class="container" style="max-width: 1200px;">
            <a class="navbar-brand" href="{{ route('dashboard') }}">IT Support</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    @if ($bisaGangguan)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('gangguan.*', 'kategori.*') ? 'active' : '' }}"
                               href="{{ route('gangguan.index') }}">Gangguan</a>
                        </li>
                    @endif
                    @if ($bisaTeknisi)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('teknisi.*') ? 'active' : '' }}"
                               href="{{ route('teknisi.index') }}">Teknisi</a>
                        </li>
                    @endif
                    @if ($bisaArtikel)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('artikel.*', 'kb.*') ? 'active' : '' }}"
                               href="{{ route('artikel.index') }}">Knowledge Base</a>
                        </li>
                    @endif
                </ul>

                @if ($user)
                    <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
                        <span class="small text-muted">{{ $user->name }} ({{ $role }})</span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-main-outline">Logout</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <main class="container px-2 px-md-3">
        <div class="main-container">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
