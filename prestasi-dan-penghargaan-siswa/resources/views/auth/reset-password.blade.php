<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi - SIPRESMA</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-sekolah.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/interactions.css') }}">
</head>

<body class="bg-light d-flex align-items-center min-vh-100 py-4">
    <main class="container" style="max-width: 480px;">
        <div class="text-center mb-4">
            <img src="{{ asset('logo-sekolah.png') }}" alt="Logo SMK Informatika Sumedang"
                style="width: 56px; height: 56px; object-fit: contain;">
            <h1 class="h5 fw-bold mt-2 mb-1">Atur Ulang Kata Sandi</h1>
            <p class="text-muted small mb-0">Buat kata sandi baru untuk akun Anda.</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger small" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $email) }}"
                            class="form-control @error('email') is-invalid @enderror" autocomplete="email" required
                            autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata sandi baru</label>
                        <input id="password" type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" autocomplete="new-password"
                            minlength="8" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi kata sandi baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            class="form-control" autocomplete="new-password" minlength="8" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Simpan kata sandi baru</button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="small text-decoration-none">Kembali ke halaman masuk</a>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
