<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan - Toko Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
        }
        .card { border: none; border-radius: 1rem; }
        .card-body { padding: 2.5rem; }
        .card-body .bi-shop { font-size: 3.5rem; color: #11998e; }
        .form-control:focus {
            border-color: #11998e;
            box-shadow: 0 0 0 0.2rem rgba(17, 153, 142, 0.25);
        }
        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(17, 153, 142, 0.4);
        }
        .brand-text { font-size: 1.5rem; font-weight: 700; color: #333; }
        .brand-sub { font-size: 0.9rem; color: #6c757d; }
        .alert { border-radius: 0.5rem; }
        .input-group-text { background: transparent; border-right: none; border-radius: 0.5rem 0 0 0.5rem; }
        .input-group .form-control { border-left: none; }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control { border-color: #11998e; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5 col-lg-4">

            <div class="text-center mb-4">
                <a href="{{ route('customer.login') }}" class="text-white text-decoration-none">
                    <h2 class="fw-bold"><i class="bi bi-shop"></i> Toko Kita</h2>
                    <p class="text-white opacity-75">Silakan masuk untuk berbelanja</p>
                </a>
            </div>

            <div class="card shadow-lg">
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div>{{ $errors->first('username') }}</div>
                        </div>
                    @endif

                    <form action="{{ route('customer.login.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill text-muted"></i></span>
                                <input type="text" class="form-control" name="username"
                                    value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill text-muted"></i></span>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Masukkan password" required>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                            </button>
                        </div>

                    </form>

                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-white opacity-75 text-decoration-none small">
                    <i class="bi bi-shield-lock"></i> Login Admin
                </a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
