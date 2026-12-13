<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pendataan Warga</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        .login-card {
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            background: #ffffff;
        }

        .bg-blue-gradient {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        }

        .form-control-custom {
            background-color: #e2e8f0;
            border: 1px solid transparent;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            background-color: #ffffff;
            border-color: #0284c7;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.15);
        }

        .input-group-text-custom {
            background-color: #e2e8f0;
            border: none;
            border-radius: 12px 0 0 12px;
            color: #64748b;
        }

        .btn-primary-custom {
            background-color: #0369a1;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .btn-primary-custom:hover {
            background-color: #0284c7;
            transform: translateY(-1px);
        }

        .preview-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100 p-3 p-md-4">

    <div class="container" style="max-width: 1100px;">
        <div class="row login-card g-0">

            <!-- Kolom Kiri: Form Login -->
            <div class="col-lg-6 p-4 p-sm-5 d-flex flex-column justify-content-between bg-white">
                <div>
                    <!-- Brand Logo -->
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-buildings-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Pendataan Warga</h6>
                            <small class="text-muted fs-7">ADMIN RT/RW DASHBOARD</small>
                        </div>
                    </div>

                    <!-- Header Text -->
                    <div class="mb-4">
                        <h2 class="fw-bold text-dark mb-1">Selamat Datang</h2>
                        <p class="text-muted small">Silakan masuk untuk mengelola data warga secara efisien.</p>
                    </div>

                    <!-- Alert Error Global -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ $errors->first() }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Form Login -->
                    <form action="{{ url('/login') }}" method="POST" id="loginForm">
                        @csrf

                        <!-- Email Input -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-secondary">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text input-group-text-custom"><i
                                        class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="email"
                                    class="form-control form-control-custom @error('email') is-invalid @enderror"
                                    placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                            </div>
                        </div>

                        <!-- Password Input dengan Toggle Show/Hide -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password"
                                    class="form-label fw-semibold small text-secondary mb-0">Password</label>
                                <a href="{{ route('password.request') }}"
                                    class="text-decoration-none small text-primary fw-semibold">Lupa Password?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text input-group-text-custom"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="password"
                                    class="form-control form-control-custom" placeholder="••••••••" required>
                                <button
                                    class="btn btn-outline-secondary border-0 bg-transparent text-secondary position-absolute end-0 top-50 translate-middle-y me-2"
                                    type="button" id="togglePassword" style="z-index: 10;">
                                    <i class="bi bi-eye-slash" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me Checkbox -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-secondary" for="remember">
                                Ingat saya di perangkat ini
                            </label>
                        </div>

                        <!-- Submit Button dengan Loading UX -->
                        <button type="submit"
                            class="btn btn-primary-custom text-white w-100 d-flex align-items-center justify-content-center gap-2 mb-4"
                            id="btnSubmit">
                            <span>Masuk</span> <i class="bi bi-arrow-right-short fs-4"></i>
                        </button>
                    </form>

                    <!-- Help / Support -->
                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <span class="small text-muted">Butuh bantuan akses?</span>
                        <a href="https://wa.me/087835107357" target="_blank"
                            class="btn btn-sm btn-outline-secondary rounded-pill px-3">Hubungi IT Support</a>
                    </div>
                </div>

                <!-- Footer Version -->
                <div class="mt-4">
                    <small class="text-muted" style="font-size: 0.75rem;">© 2026 Portal Warga Digital. Versi
                        2.4.0</small>
                </div>
            </div>

            <!-- Kolom Kanan: Visual Banner -->
            <div
                class="col-lg-6 bg-blue-gradient p-5 d-none d-lg-flex flex-column justify-content-between position-relative text-white">
                <div class="preview-box p-4 my-auto text-center">
                    <i class="bi bi-shield-check display-1 mb-3 text-white-50"></i>
                    <h3 class="fw-bold mb-3">Membangun Komunitas Digital</h3>
                    <p class="text-white-50 small mb-4">Satu platform terintegrasi untuk pengelolaan administrasi RT dan
                        RW yang lebih transparan, cepat, dan modern.</p>

                    <div
                        class="badge bg-white text-dark p-2 px-3 rounded-pill shadow-sm d-inline-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span class="fw-semibold small">100% Data Terenkripsi</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- JavaScript Bootstrap & Interactive UX -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // 1. Toggle Show/Hide Password
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const toggleIcon = document.querySelector('#toggleIcon');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            toggleIcon.classList.toggle('bi-eye');
            toggleIcon.classList.toggle('bi-eye-slash');
        });

        // 2. Loading State pada Tombol Submit
        const loginForm = document.querySelector('#loginForm');
        const btnSubmit = document.querySelector('#btnSubmit');

        loginForm.addEventListener('submit', function () {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memproses...`;
        });
    </script>
</body>

</html>