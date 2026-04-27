<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JatimPrivateStay</title>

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
                    <div class="login-logo-box mx-auto mb-4">
                        <img class="login-logo-img" src="{{ asset('images/logo-jatimprivatestay.png') }}" alt="JatimPrivateStay logo">
                    </div>
                    <h1 class="fw-bold mb-3">JatimPrivateStay</h1>
                    <p class="mb-0 fw-light">Temukan Villa &amp; Homestay Impian Anda di Jawa Timur</p>
                    <a href="{{ route('home') }}" class="login-back-home login-back-hero">
                        <i class="bi bi-arrow-left"></i>Kembali ke Home
                    </a>
                </div>
            </div>

            <div class="col-lg-6 login-form-wrap d-flex align-items-center justify-content-center p-3 p-md-4">
                <div class="card border-0 shadow-sm login-card w-100">
                    <div class="card-body p-3 p-md-4">
                        <a href="{{ route('home') }}" class="login-mobile-back d-lg-none">
                            <i class="bi bi-arrow-left"></i>Kembali ke Home
                        </a>
                        <h2 class="fw-bold mb-2">Selamat Datang!</h2>
                        <p class="text-secondary login-subtitle mb-3">Masuk ke akun Anda untuk melanjutkan</p>

                        {{-- ERROR VALIDASI --}}
                        @if ($errors->any())
                            <div class="alert alert-danger py-2 px-3 mb-3">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        {{-- ERROR GOOGLE --}}
                        @if (session('error'))
                            <div class="alert alert-danger py-2 px-3 mb-3">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.process') }}" class="mt-2" id="loginForm">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <div class="input-group login-input">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" id="email" name="email"
                                        class="form-control border-start-0"
                                        placeholder="nama@email.com"
                                        value="{{ old('email') }}" required>
                                </div>
                            </div>

                            <div class="mb-2">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <div class="input-group login-input">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" id="password" name="password"
                                        class="form-control border-start-0"
                                        placeholder="........" required>
                                </div>
                            </div>

                            <div class="text-end mb-3">
                                <a href="#" class="text-success text-decoration-none fw-medium">Lupa Password?</a>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold login-submit" id="loginBtn">
                                Masuk
                            </button>

                            <div class="d-flex align-items-center my-3 text-secondary">
                                <hr class="flex-grow-1">
                                <span class="px-3">atau</span>
                                <hr class="flex-grow-1">
                            </div>

                            {{-- 🔥 GOOGLE LOGIN FIX --}}
                            <a href="{{ route('google.login') }}"
                               class="btn btn-outline-secondary w-100 py-2 fw-semibold google-btn">
                                <svg class="google-logo me-2" viewBox="0 0 48 48">
                                    <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3 0 5.7 1.1 7.8 3l5.7-5.7C34.1 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.2-.1-2.4-.4-3.5z"/>
                                    <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15 18.9 12 24 12c3 0 5.7 1.1 7.8 3l5.7-5.7C34.1 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                                    <path fill="#4CAF50" d="M24 44c5.2 0 10-2 13.6-5.2l-6.3-5.3c-2.1 1.6-4.7 2.5-7.3 2.5-5.3 0-9.8-3.3-11.4-8l-6.6 5.1C9.4 39.6 16.2 44 24 44z"/>
                                    <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.4-2.3 4.4-4.4 5.8l6.3 5.3C36.7 39.5 44 34 44 24c0-1.2-.1-2.4-.4-3.5z"/>
                                </svg>
                                Masuk dengan Google
                            </a>

                            <div class="text-center mt-3 login-links">
                                <div class="mb-1">
                                    Belum punya akun?
                                    <a href="{{ route('register.customer') }}"
                                       class="text-success fw-semibold text-decoration-none">
                                        Daftar sebagai Customer
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔥 SCRIPT UX --}}
    <script>
        document.getElementById('loginForm').addEventListener('submit', function() {
            document.getElementById('loginBtn').disabled = true;
            document.getElementById('loginBtn').innerText = 'Loading...';
        });
    </script>

</body>
</html>
