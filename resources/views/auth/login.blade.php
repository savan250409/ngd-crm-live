<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CRM Lead Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e2a3a 0%, #2d3f55 50%, #0d6efd 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 1rem;
        }
        .login-card {
            width: 100%; max-width: 420px;
            background: #fff; border-radius: 1.25rem;
            padding: 2.5rem; box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }
        @media (max-width: 480px) {
            .login-card { padding: 1.5rem; border-radius: .75rem; }
        }
        [data-bs-theme="dark"] .login-card { background: #1f2937; }
        .login-logo {
            font-size: 2rem; font-weight: 800; color: #0d6efd; margin-bottom: .2rem;
        }
        .login-logo span { color: #1e2a3a; }
        [data-bs-theme="dark"] .login-logo span { color: #f9fafb; }
        .form-floating label { font-size: .875rem; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <div class="login-logo"><i class="bi bi-diagram-3-fill"></i> CRM<span>Lead</span></div>
        <p class="text-muted small">Lead Management System</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-floating mb-3">
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>
            <label for="email"><i class="bi bi-envelope me-1"></i>Email Address</label>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-floating mb-3">
            <input type="password" class="form-control @error('password') is-invalid @enderror"
                   id="password" name="password" placeholder="Password" required>
            <label for="password"><i class="bi bi-lock me-1"></i>Password</label>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Remember me</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </form>

    <div class="text-center mt-4 text-muted small">
        <i class="bi bi-shield-check me-1"></i>Secure Login &mdash; CRM Lead Management System
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
