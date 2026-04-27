<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Customer - JatimPrivateStay</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="login-page">
    <div class="container-fluid min-vh-100 px-0">
        <div class="row g-0 min-vh-100">
            <div class="col-lg-6 d-none d-lg-flex login-hero">
                <div class="login-hero-overlay"></div>
                <div class="login-hero-content text-center text-white px-4">
                    <div class="login-logo-box mx-auto mb-4"><img class="login-logo-img" src="{{ asset('images/logo-jatimprivatestay.png') }}" alt="JatimPrivateStay logo"></div>
                    <h1 class="fw-bold mb-3">Bergabung Sekarang</h1>
                    <p class="mb-0 fw-light">Mulai perjalanan Anda bersama JatimPrivateStay</p>
                    <a href="{{ route('home') }}" class="login-back-home login-back-hero"><i class="bi bi-arrow-left"></i>Kembali ke Home</a>
                </div>
            </div>

            <div class="col-lg-6 login-form-wrap d-flex align-items-center justify-content-center p-3 p-md-4">
                <div class="card border-0 shadow-sm login-card w-100">
                    <div class="card-body p-3 p-md-4">
                        <a href="{{ route('home') }}" class="login-mobile-back d-lg-none">
                            <i class="bi bi-arrow-left"></i>Kembali ke Home
                        </a>
                        <h2 class="fw-bold mb-2">Daftar Akun Customer</h2>
                        <p class="text-secondary login-subtitle mb-3">Buat akun untuk mulai booking properti</p>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 px-3 mb-3">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('register.customer.store') }}" class="mt-2">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                <div class="input-group login-input">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-person"></i></span>
                                    <input type="text" id="name" name="name" class="form-control border-start-0" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <div class="input-group login-input">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope"></i></span>
                                    <input type="email" id="email" name="email" class="form-control border-start-0" placeholder="nama@email.com" value="{{ old('email') }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label fw-semibold">No. Telepon</label>
                                <div class="input-group login-input">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-telephone"></i></span>
                                    <input type="text" id="phone" name="phone" class="form-control border-start-0" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <div class="input-group login-input">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock"></i></span>
                                    <input type="password" id="password" name="password" class="form-control border-start-0" placeholder="Minimal 8 karakter" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                                <div class="input-group login-input">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock"></i></span>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control border-start-0" placeholder="Ulangi password" required>
                                </div>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" value="1" id="terms" name="terms" {{ old('terms') ? 'checked' : '' }}>
                                <label class="form-check-label" for="terms">
                                    Saya setuju dengan <a href="#" class="text-success text-decoration-none fw-semibold">Syarat &amp; Ketentuan</a> dan <a href="#" class="text-success text-decoration-none fw-semibold">Kebijakan Privasi</a>
                                </label>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold login-submit">Daftar Sekarang</button>

                            <div class="text-center mt-3 login-links">
                                <div>Sudah punya akun? <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">Masuk di sini</a></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

