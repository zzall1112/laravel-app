<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPRESMA - Masuk ke Akun Anda</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-sekolah.png') }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f1f5f9;
            font-size: 0.8125rem;
        }

        .bg-blue-primary {
            background-color: #0052cc;
        }

        .bg-blue-dark {
            background-color: rgba(0, 0, 0, 0.15);
        }

        .bg-blue-soft {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .card-custom {
            border-radius: 1rem;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus {
            border-color: #0052cc;
            box-shadow: 0 0 0 0.2rem rgba(0, 82, 204, 0.2);
        }

        .fs-7 {
            font-size: 0.75rem;
        }

        .fs-8 {
            font-size: 0.65rem;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/interactions.css') }}">
</head>

<body class="d-flex flex-column min-vh-100 justify-content-between p-3 p-md-4 text-secondary">

    <div class="container max-w-6xl mx-auto my-auto">
        <!-- Header Top -->
        <div class="d-flex justify-content-between align-items-center mb-3 px-1">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('logo-sekolah.png') }}" alt="Logo SMK Informatika Sumedang"
                    style="width: 34px; height: 34px; object-fit: contain;">
                <div>
                    <h6 class="fw-bold mb-0 text-dark fs-7">SIPRESMA</h6>
                    <small class="text-muted d-block fs-8 fw-semibold">SISTEM PRESTASI & PENGHARGAAN SISWA</small>
                </div>
            </div>
            <div
                class="bg-white border rounded-2 px-2.5 py-1 shadow-sm fs-7 text-secondary fw-medium d-flex align-items-center gap-1.5">
                <i class="fa-solid fa-lock text-muted fs-8"></i>
                <span>Portal Terverifikasi Resmi</span>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card card-custom shadow-lg border-0">
            <div class="row g-0">
                <!-- Left Section Banner -->
                <div class="col-lg-5 bg-blue-primary text-white p-4 p-md-5 d-flex flex-column justify-content-between">
                    <div>
                        <div
                            class="bg-blue-soft border border-white-25 rounded-3 p-3 mb-4 d-flex align-items-center gap-3">
                            <img src="{{ asset('logo-sekolah.png') }}" alt="Logo SMK Informatika Sumedang"
                                class="flex-shrink-0" style="width: 48px; height: 48px; object-fit: contain;">
                            <div>
                                <h6 class="fw-bold mb-0 text-white tracking-wide">SMK INFORMATIKA SUMEDANG</h6>
                                <small class="text-white-50 fs-8 fw-semibold">PORTAL RESMI INFORMASI PRESTASI</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <span class="badge bg-white text-primary rounded-pill px-2.5 py-1 mb-3 fs-8 fw-bold">
                                <i class="fa-solid fa-circle me-1" style="font-size: 5px;"></i> TTE & Puspresnas
                                Terintegrasi
                            </span>
                            <h4 class="fw-bold text-white leading-snug">
                                Mewujudkan Generasi Berprestasi, Berkarakter & Berdaya Saing
                            </h4>
                            <p class="text-white-50 fs-7 mt-2 leading-relaxed">
                                Sistem satu pintu pencatatan portofolio, verifikasi capaian kompetisi, dan penerbitan
                                Surat Keterangan Pendamping Ijazah (SKPI) terakreditasi resmi.
                            </p>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <div
                                class="bg-blue-soft border border-white-25 rounded-3 p-2.5 d-flex align-items-start gap-2.5">
                                <div class="bg-primary rounded p-1.5 flex-shrink-0 mt-0.5">
                                    <i class="fa-solid fa-file-lines text-white fs-7"></i>
                                </div>
                                <div>
                                    <strong class="d-block text-white fs-7">Validasi TTE & Keaslian Dokumen</strong>
                                    <span class="text-white-50 fs-8">Sertifikat digital tervalidasi tanda tangan
                                        elektronik kepala sekolah & terhubung Dapodik.</span>
                                </div>
                            </div>
                            <div
                                class="bg-blue-soft border border-white-25 rounded-3 p-2.5 d-flex align-items-start gap-2.5">
                                <div class="bg-primary rounded p-1.5 flex-shrink-0 mt-0.5">
                                    <i class="fa-solid fa-sitemap text-white fs-7"></i>
                                </div>
                                <div>
                                    <strong class="d-block text-white fs-7">Sinkronisasi Mandiri Puspresnas</strong>
                                    <span class="text-white-50 fs-8">Otomatisasi kurasi prestasi talenta
                                        Kemendikbudristek berstandar nasional.</span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 mt-3">
                            <div class="col-6">
                                <div class="bg-blue-dark rounded-3 p-2 text-center border border-white-25">
                                    <strong class="h6 fw-bold text-white mb-0 d-block">1.280+</strong>
                                    <span class="text-white-50 fs-8 fw-semibold">SISWA TERDAFTAR</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-blue-dark rounded-3 p-2 text-center border border-white-25">
                                    <strong class="h6 fw-bold text-warning mb-0 d-block">342</strong>
                                    <span class="text-white-50 fs-8 fw-semibold">PRESTASI TERVALIDASI</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="pt-4 mt-4 border-top border-white-25 d-flex justify-content-between align-items-center text-white-50 fs-8">
                        <span><i class="fa-solid fa-headset me-1"></i> Helpdesk: TIK SMK Informatika Sumedang</span>
                        <span><i class="fa-solid fa-envelope me-1"></i> sipresma@smkinformatikasumedang.sch.id</span>
                    </div>
                </div>

                <!-- Right Section Form -->
                <div class="col-lg-7 bg-white p-4 p-md-5 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span
                                class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fs-8">
                                <i class="fa-solid fa-shield-halved me-1"></i> SIPRESMA SSO Authentication
                            </span>
                            <span class="badge bg-light text-secondary border font-monospace fs-8">
                                <i class="fa-solid fa-server me-1"></i> Node: SRV-PROD-01
                            </span>
                        </div>

                        <h4 class="fw-bold text-dark mb-1">Masuk ke Akun Anda</h4>
                        <p class="text-muted fs-7 mb-3">
                            Silakan masukkan username atau email dan kata sandi akun administrator.
                        </p>

                        @if (session('status'))
                            <div class="alert alert-success alert-dismissible fade show p-2.5 rounded-3 mb-3 fs-7"
                                role="status">
                                {{ session('status') }}
                                <button type="button" class="btn-close p-2" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Error Alert -->
                        @if ($errors->any() || session('error'))
                            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2 p-2.5 rounded-3 mb-3"
                                role="alert">
                                <i class="fa-solid fa-circle-exclamation fs-6 mt-0.5"></i>
                                <div>
                                    <strong class="d-block fs-7">Autentikasi Gagal</strong>
                                    <span class="fs-8">
                                        {{ $errors->first('identity') ?? session('error') ?? 'Email/username atau password tidak sesuai.' }}
                                    </span>
                                </div>
                                <button type="button" class="btn-close p-2" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Admin Credentials Helper -->
                        <div class="bg-light p-2 rounded-3 border mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted fw-bold fs-8">KREDENSIAL DEMO ADMIN:</span>
                                <span class="badge bg-primary fs-8" id="roleBadge">Peran: Admin</span>
                            </div>
                            <div class="btn-group w-100" role="group">
                                <button type="button" class="btn btn-primary btn-sm fw-semibold fs-7 role-btn"
                                    data-identity="admin" data-role="Admin">
                                    <i class="fa-solid fa-user-shield me-1"></i> Isi Username Admin
                                </button>
                            </div>
                        </div>

                        <!-- Login Form -->
                        <form action="{{ route('login') }}" method="POST" class="d-flex flex-column gap-3">
                            @csrf
                            <div>
                                <label for="identity" class="form-label fw-bold text-dark fs-7 mb-1">Username /
                                    Alamat Surel</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0">
                                        <i class="fa-solid fa-user fs-7"></i>
                                    </span>
                                    <input type="text" name="identity" id="identity"
                                        class="form-control bg-light border-start-0 text-dark fs-7"
                                        value="{{ old('identity', 'admin') }}" required
                                        placeholder="Masukkan username / email">
                                </div>
                                <small class="text-muted d-block mt-1 fs-8">
                                    Hanya akun dengan role administrator yang dapat masuk.
                                </small>
                            </div>

                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label fw-bold text-dark fs-7 mb-0">Kata
                                        Sandi</label>
                                    <a href="{{ route('password.request') }}"
                                        class="text-primary text-decoration-none fs-8 fw-semibold">Lupa Kata Sandi?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0">
                                        <i class="fa-solid fa-key fs-7"></i>
                                    </span>
                                    <input type="password" name="password" id="password"
                                        class="form-control bg-light border-start-0 border-end-0 text-dark fs-7"
                                        required placeholder="••••••••">
                                    <button type="button" class="input-group-text bg-light text-muted border-start-0"
                                        id="togglePassword">
                                        <i class="fa-regular fa-eye-slash fs-7" id="eyeIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between pt-1">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember"
                                        checked>
                                    <label class="form-check-label text-secondary fs-7" for="remember">
                                        Ingat perangkat ini selama 30 hari
                                    </label>
                                </div>
                                <span class="badge bg-light text-secondary border d-flex align-items-center gap-1 fs-8">
                                    <i class="fa-solid fa-shield text-muted"></i> TLS 1.3
                                </span>
                            </div>

                            <button type="submit"
                                class="btn btn-primary w-100 py-2.5 fw-semibold mt-1 shadow-sm d-flex align-items-center justify-content-center gap-2 fs-7">
                                <span>Masuk ke Sistem</span>
                                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            </button>
                        </form>

                        <!-- RBAC Accordion -->
                        <div class="accordion mt-3" id="rbacAccordion">
                            <div class="accordion-item border rounded-3 overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed py-2 text-secondary bg-light fs-7"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#collapseRbac">
                                        <i class="fa-regular fa-circle-question text-primary me-2"></i>
                                        Panduan Hak Akses Role (RBAC Matrix)
                                    </button>
                                </h2>
                                <div id="collapseRbac" class="accordion-collapse collapse"
                                    data-bs-parent="#rbacAccordion">
                                    <div class="accordion-body text-muted fs-8">
                                        <ul>
                                            <li><strong>Admin:</strong> Mengelola data siswa, prestasi, profil, dan
                                                verifikasi sertifikat.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center text-muted mt-4 pt-1 fs-8">
                        <p class="mb-0"><i class="fa-solid fa-lock me-1"></i> Dilindungi oleh Laravel CSRF Protection &
                            Middleware Enforced RBAC</p>
                        <p class="mb-0">Hak Cipta ©2024 SIPRESMA SMK Informatika Sumedang. Terintegrasi Dapodikdasmen
                            Kemendikbudristek.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container max-w-6xl mx-auto flex-shrink-0 mt-3">
        <div class="d-flex flex-column flex-md-row justify-content-between text-muted fs-8 px-1">
            <span>Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi RI</span>
            <span>©2025 SIPRESMA. Hak Cipta Dilindungi Undang-Undang.</span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Show/Hide Password
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.classList.toggle('fa-eye-slash', !isPassword);
            eyeIcon.classList.toggle('fa-eye', isPassword);
        });

        // Toggle Demo Credentials Tabs
        document.querySelectorAll('.role-btn').forEach(button => {
            button.addEventListener('click', function () {
                document.querySelectorAll('.role-btn').forEach(btn => {
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-outline-secondary');
                });
                this.classList.remove('btn-outline-secondary');
                this.classList.add('btn-primary');

                document.getElementById('identity').value = this.dataset.identity;
            });
        });
    </script>
</body>

</html>