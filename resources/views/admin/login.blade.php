<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Login Admin - PTSP Guest Form' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-body">

    <div class="login-header text-center py-4">
        <a href="{{ route('landing') }}" class="brand-login">
            <img src="{{ asset('images/logo-ptsp.png') }}" alt="PTSP Guest Form" class="brand-login-logo">
            PTSP Guest Form
        </a>
    </div>

    <div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="login-card">
            <div class="login-icon mx-auto"><i class="bi bi-shield-lock-fill"></i></div>
            <h4 class="text-center fw-bold mt-3 mb-0">Login Admin</h4>
            <p class="text-center text-muted small">PTSP GUEST FORM</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf

                <label class="form-label"><i class="bi bi-person"></i> Username</label>
                <input type="text" name="username" class="form-control mb-3"
                       placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>

                <label class="form-label"><i class="bi bi-lock"></i> Password</label>
                <div class="input-group mb-2">
                    <input type="password" name="password" id="passwordInput" class="form-control"
                           placeholder="Masukkan password" required>
                    <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>

                <button type="submit" class="btn btn-primary-ptsp w-100 py-2 mt-2">
                    Masuk <i class="bi bi-arrow-right"></i>
                </button>

                <a href="{{ route('landing') }}" class="btn btn-back-home w-100 py-2 mt-2">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </form>
        </div>
    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('passwordInput');
            const icon  = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
</body>
</html>