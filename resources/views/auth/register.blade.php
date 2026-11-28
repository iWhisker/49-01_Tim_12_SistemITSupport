<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - IT Support System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <h1 class="page-title h3 mb-1">Buat Akun Baru</h1>
                <p class="text-muted small mb-0">Daftar untuk mengakses sistem IT Support</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-box">
                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label small">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                               value="{{ old('email') }}" placeholder="nama@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label small">Role / Bagian Modul</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" @selected(old('role') === 'admin')>Admin (Semua Modul)</option>
                            <option value="kategori" @selected(old('role') === 'kategori')>Kategori Masalah IT</option>
                            <option value="teknisi" @selected(old('role') === 'teknisi')>Teknisi / Support Staff</option>
                            <option value="kb" @selected(old('role') === 'kb')>Knowledge Base / FAQ</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small">Password</label>
                        <input type="password" name="password" id="password" class="form-control"
                               placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                               placeholder="Ulangi password" required>
                    </div>

                    <button type="submit" class="btn btn-main w-100 py-2">Daftar</button>
                </form>
            </div>

            <div class="text-center mt-3">
                <span class="text-muted small">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="small fw-semibold text-decoration-none" style="color: #e91e4d;">
                    Masuk di sini
                </a>
            </div>
        </div>
    </div>
</body>
</html>
