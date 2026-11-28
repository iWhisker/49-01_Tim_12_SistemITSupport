<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IT Support System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <h1 class="page-title h3 mb-1">IT Support System</h1>
                <p class="text-muted small mb-0">Silakan masuk ke akun Anda</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('sukses'))
                <div class="alert-success-box small">
                    {{ session('sukses') }}
                </div>
            @endif

            <div class="form-box">
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                               value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small">Password</label>
                        <input type="password" name="password" id="password" class="form-control"
                               placeholder="Masukkan password" required>
                    </div>

                    <button type="submit" class="btn btn-main w-100 py-2">Masuk</button>
                </form>
            </div>

            <div class="text-center mt-3">
                <span class="text-muted small">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="small fw-semibold text-decoration-none" style="color: #e91e4d;">
                    Daftar di sini
                </a>
            </div>
        </div>
    </div>
</body>
</html>
