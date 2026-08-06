<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card { border: none; border-radius: 1rem; }
        .card-body { padding: 2.5rem; }
        .card-body .bi-shield-lock { font-size: 3.5rem; color: #667eea; }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none; border-radius: 0.5rem; padding: 0.75rem; font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .brand-text { font-size: 1.5rem; font-weight: 700; color: #333; }
        .brand-sub { font-size: 0.9rem; color: #6c757d; }
        .alert { border-radius: 0.5rem; }
        .input-group-text { background: transparent; border-right: none; border-radius: 0.5rem 0 0 0.5rem; }
        .input-group .form-control { border-left: none; }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control { border-color: #667eea; }
        .password-toggle { cursor: pointer; border-left: none; background: transparent; border-radius: 0 0.5rem 0.5rem 0; }
        .password-toggle:hover { background: #f8f9fa; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5 col-lg-4">

            <div class="card shadow-lg">
                <div class="card-body">

                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock"></i>
                        <div class="brand-text mt-2">Sistem Penjualan</div>
                        <div class="brand-sub">Panel Admin</div>
                    </div>

                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Login untuk Super Admin, Admin Penjualan & Admin Produk
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div>{{ $errors->first('username') }}</div>
                        </div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill text-muted"></i></span>
                                <input type="text" class="form-control @error('username') is-invalid @enderror"
                                    name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill text-muted"></i></span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="Masukkan password" required>
                                <span class="input-group-text password-toggle" id="togglePassword">
                                    <i class="bi bi-eye-fill" id="toggleIcon"></i>
                                </span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                            </button>
                        </div>

                    </form>

                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('customer.login') }}" class="text-white opacity-75 text-decoration-none small">
                    <i class="bi bi-person"></i> Login Pelanggan
                </a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const p = document.getElementById('password');
        const i = document.getElementById('toggleIcon');
        if (p.type === 'password') { p.type = 'text'; i.classList.replace('bi-eye-fill', 'bi-eye-slash-fill'); }
        else { p.type = 'password'; i.classList.replace('bi-eye-slash-fill', 'bi-eye-fill'); }
    });
</script>
</body>
</html>
