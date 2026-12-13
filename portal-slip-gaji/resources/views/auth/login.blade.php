<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistem Slip Gaji</title>

  <!-- Bootstrap 5 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Font Google (Inter) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8fafc;
    }
    .login-card {
      border: 1px solid #f1f5f9;
      border-radius: 1.25rem;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
    }
    .brand-icon {
      width: 42px;
      height: 42px;
      background-color: #0d6efd;
      border-radius: 0.75rem;
      box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25);
    }
    .input-group-text {
      background-color: #f8fafc;
      border-right: none;
      color: #94a3b8;
    }
    .form-control {
      background-color: #f8fafc;
      border-left: none;
      font-size: 0.875rem;
    }
    .form-control:focus {
      background-color: #ffffff;
      box-shadow: none;
    }
    .input-group:focus-within .input-group-text,
    .input-group:focus-within .form-control,
    .input-group:focus-within .btn-toggle-password {
      border-color: #0d6efd;
    }
    .btn-toggle-password {
      background-color: #f8fafc;
      border-left: none;
      color: #94a3b8;
    }
    .btn-primary-custom {
      background-color: #0d6efd;
      border: none;
      border-radius: 0.75rem;
      padding: 0.75rem 1rem;
      font-weight: 600;
      box-shadow: 0 4px 14px rgba(13, 110, 253, 0.3);
      transition: all 0.2s ease;
    }
    .btn-primary-custom:hover {
      background-color: #0b5ed7;
      transform: translateY(-1px);
    }
  </style>
</head>
<body class="min-vh-100 d-flex flex-column justify-content-between p-3">

  
  <!-- Main Card Container -->
  <main class="container d-flex justify-content-center align-items-center my-auto py-4">
    <div class="card login-card bg-white p-4 p-md-5 w-100" style="max-width: 440px;">
      
      <!-- Brand Logo & Title -->
      <div class="d-flex align-items-center gap-3 mb-4">
        <div class="brand-icon d-flex align-items-center justify-content-center text-white">
          <i class="bi bi-wallet2 fs-5"></i>
        </div>
        <h1 class="h5 fw-bold text-dark mb-0"> Slip Gaji PT Sejahtera Abadi</h1>
      </div>

      <!-- Welcome Message -->
      <div class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">Selamat Datang Kembali</h2>
        <p class="text-muted small mb-0">
          Silakan masukkan kredensial Anda untuk mengakses Sistem Slip Gaji Karyawan.
        </p>
      </div>

      <!-- Form Login -->
      <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Input Email -->
        <div class="mb-3">
          <label for="email" class="form-label small fw-semibold text-secondary mb-1">Alamat Email</label>
          <div class="input-group">
            <span class="input-group-text rounded-start-3 pe-0"><i class="bi bi-envelope"></i></span>
            <input 
              id="email" 
              type="email" 
              class="form-control rounded-end-3 py-2 @error('email') is-invalid @enderror" 
              name="email" 
              value="{{ old('email') }}" 
              placeholder="nama@perusahaan.com"
              required 
              autocomplete="email" 
              autofocus
            >
          </div>
          @error('email')
            <div class="text-danger small mt-1" style="font-size: 0.75rem;">{{ $message }}</div>
          @enderror
        </div>

        <!-- Input Password -->
        <div class="mb-3">
          <label for="password" class="form-label small fw-semibold text-secondary mb-1">Kata Sandi</label>
          <div class="input-group">
            <span class="input-group-text rounded-start-3 pe-0"><i class="bi bi-lock"></i></span>
            <input 
              id="password" 
              type="password" 
              class="form-control py-2 @error('password') is-invalid @enderror" 
              name="password" 
              placeholder="••••••••"
              required 
              autocomplete="current-password"
            >
            <button class="btn btn-toggle-password border rounded-end-3 px-3" type="button" onclick="togglePassword()">
              <i class="bi bi-eye-slash" id="toggleIcon"></i>
            </button>
          </div>
          @error('password')
            <div class="text-danger small mt-1" style="font-size: 0.75rem;">{{ $message }}</div>
          @enderror
        </div>

        <!-- Checkbox Remember Me & Forgot Password -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label small fw-medium text-secondary" for="remember">
              Ingat Saya
            </label>
          </div>

          @if (Route::has('password.request'))
            <a class="small fw-semibold text-decoration-none text-primary" href="{{ route('password.request') }}">
              Lupa Password?
            </a>
          @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary-custom text-white w-100 d-flex justify-content-center align-items-center gap-2">
          <span>Login ke Sistem</span>
          <i class="bi bi-box-arrow-in-right"></i>
        </button>

      </form>
    </div>
  </main>

  <!-- Footer -->
  <footer class="text-center py-3 text-muted small">
    <p class="mb-0">© {{ date('Y') }} Sistem Slip Gaji Karyawan - Professional Payroll Management</p>
  </footer>

  <!-- Toggle Password JS -->
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const toggleIcon = document.getElementById('toggleIcon');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
      }
    }
  </script>
</body>
</html>