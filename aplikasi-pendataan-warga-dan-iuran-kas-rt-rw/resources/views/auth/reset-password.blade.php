<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Pendataan Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        .card-custom {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">

    <div class="card card-custom bg-white p-4 p-sm-5" style="max-width: 450px; width: 100%;">
        <div class="text-center mb-4">
            <div class="bg-primary text-white rounded-3 p-3 d-inline-flex mb-3">
                <i class="bi bi-shield-lock-fill fs-3"></i>
            </div>
            <h4 class="fw-bold">Buat Password Baru</h4>
            <p class="text-muted small">Silakan masukkan password baru Anda di bawah ini.</p>
        </div>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <!-- Token Reset Password -->
            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Email Address -->
            <div class="mb-3">
                <label class="form-label fw-semibold small text-secondary">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control bg-light border-start-0" value="{{ old('email', $email) }}" required placeholder="Masukkan email Anda">
                </div>
                @error('email')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <!-- Password Baru -->
            <div class="mb-3">
                <label class="form-label fw-semibold small text-secondary">Password Baru</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="Masukkan password baru" required autofocus>
                </div>
                @error('password')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-4">
                <label class="form-label fw-semibold small text-secondary">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-check-circle text-muted"></i></span>
                    <input type="password" name="password_confirmation" class="form-control bg-light border-start-0" placeholder="Ulangi password baru" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold mb-3">
                Reset Password
            </button>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-decoration-none small text-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Batal & Kembali ke Login
                </a>
            </div>
        </form>
    </div>

</body>

</html>