<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 py-4">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-dark text-white text-center py-3 rounded-top-3">
                        <h5 class="mb-0 fw-semibold">Welcome</h5>
                        <small class="text-white-50">Daftar dan pilih bagian akses Anda</small>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label small fw-semibold">Pilih Bagian</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="" disabled selected>-- Pilih Bagian --</option>
                                    <option value="kategori" {{ old('role') == 'kategori' ? 'selected' : '' }}>Kategori Masalah IT</option>
                                    <option value="teknisi" {{ old('role') == 'teknisi' ? 'selected' : '' }}>Teknisi / Support Staff</option>
                                    <option value="kb" {{ old('role') == 'kb' ? 'selected' : '' }}>Knowledge Base / FAQ</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-success fw-semibold">Daftar Sekarang</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-white text-center py-3 border-top-0">
                        <small class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Masuk di sini</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>