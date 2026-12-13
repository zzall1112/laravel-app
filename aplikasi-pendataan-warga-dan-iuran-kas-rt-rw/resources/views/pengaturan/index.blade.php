@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    {{-- Header Section --}}
    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-1">Pengaturan Profil</h4>
        <p class="text-muted small mb-0">Kelola informasi akun dan preferensi keamanan Anda.</p>
    </div>

    {{-- Alert Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi kesalahan saat memperbarui data. Silakan periksa kembali form di bawah.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        
        {{-- Left Column: Avatar & Info Sistem --}}
        <div class="col-lg-4">
            <div class="d-flex flex-column gap-4">
                
                <!-- Card Profil Avatar -->
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white text-center">
                    <form action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                        @csrf
                        @method('PATCH')
                        
                        <div class="position-relative d-inline-block mx-auto mb-3" style="width: 112px; height: 112px;">
                            <img class="rounded-circle object-fit-cover border border-2 border-light shadow-sm w-100 h-100" 
                                 src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=300' }}" 
                                 alt="Profile Picture" id="avatarPreview">
                            
                            <label for="avatarInput" class="btn btn-primary rounded-circle position-absolute bottom-0 end-0 p-0 d-flex align-items-center justify-content-center border border-2 border-white shadow-sm" style="width: 34px; height: 34px; background-color: #1e3a8a; border-color: #1e3a8a; cursor: pointer;">
                                <i class="bi bi-camera-fill small"></i>
                            </label>
                            <input type="file" id="avatarInput" name="avatar" class="d-none" accept="image/*" onchange="previewAndSubmitAvatar(this);">
                        </div>
                    </form>

                    <h5 class="fw-bold text-dark mb-1">{{ auth()->user()->name ?? 'Admin Utama' }}</h5>
                    <p class="text-muted small mb-3">{{ auth()->user()->email ?? 'admin@example.com' }}</p>

                    <div class="d-flex justify-content-center align-items-center gap-2 mb-4">
                        <span class="badge bg-primary-subtle text-primary fw-semibold rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                            {{ ucfirst(auth()->user()->role ?? 'Administrator') }}
                        </span>
                        @if(auth()->user()->email_verified_at)
                            <span class="badge bg-primary-subtle text-primary fw-semibold rounded-pill px-3 py-1 border border-primary-subtle" style="font-size: 0.7rem;">Verified</span>
                        @endif
                    </div>

                    <div class="border-top pt-3 small text-muted d-flex flex-column gap-2" style="font-size: 0.75rem;">
                        <div class="d-flex justify-content-between">
                            <span>Akun dibuat pada</span>
                            <span class="fw-medium text-dark">{{ auth()->user()->created_at ? auth()->user()->created_at->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Login terakhir</span>
                            <span class="fw-medium text-dark">{{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : 'Hari ini' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card Informasi Sistem -->
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                    <h6 class="fw-bold text-dark mb-3">Informasi Sistem</h6>
                    
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                            <div class="p-2 bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="bi bi-shield-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0 style-subheading">Keamanan</h6>
                                <span class="text-muted style-caption">
                                    {{ auth()->user()->two_factor_secret ? 'Autentikasi 2-Faktor aktif' : 'Autentikasi Standar' }}
                                </span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                            <div class="p-2 bg-secondary-subtle text-secondary rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="bi bi-hdd-stack fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0 style-subheading">Penyimpanan</h6>
                                <span class="text-muted style-caption">{{ $storageUsed ?? '0 MB' }} dari 10 GB digunakan</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Right Column: Forms & Settings --}}
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-4">
                
                <!-- Form Informasi Pribadi -->
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h6 class="fw-bold text-dark mb-1 fs-6">Informasi Pribadi</h6>
                            <p class="text-muted small mb-0">Perbarui detail identitas publik Anda.</p>
                        </div>
                        <div class="p-2 bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-person fs-5"></i>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="d-flex flex-column gap-3">
                        @csrf
                        @method('PATCH')
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small mb-1">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-bg-input form-control form-control-sm text-dark @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small mb-1">Email</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-bg-input form-control form-control-sm text-dark @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small mb-1">Nomor Telepon</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="form-bg-input form-control form-control-sm text-dark @error('phone') is-invalid @enderror">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small mb-1">Jabatan</label>
                                <select name="position" class="form-bg-input form-select form-select-sm text-dark">
                                    <option value="Ketua RT" {{ old('position', auth()->user()->position) == 'Ketua RT' ? 'selected' : '' }}>Ketua RT</option>
                                    <option value="Sekretaris" {{ old('position', auth()->user()->position) == 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                                    <option value="Bendahara" {{ old('position', auth()->user()->position) == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-bold text-dark small mb-1">Alamat Domisili</label>
                            <textarea name="address" rows="2" class="form-bg-input form-control form-control-sm text-dark @error('address') is-invalid @enderror">{{ old('address', auth()->user()->address) }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-end pt-2">
                            <button type="submit" class="btn btn-primary fw-bold text-white px-4 py-2 rounded-3 btn-sm shadow-sm" style="background-color: #1e3a8a; border-color: #1e3a8a;">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Form Ganti Kata Sandi -->
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h6 class="fw-bold text-dark mb-1 fs-6">Ganti Kata Sandi</h6>
                            <p class="text-muted small mb-0">Pastikan Anda menggunakan kata sandi yang kuat.</p>
                        </div>
                        <div class="p-2 bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-lock fs-5"></i>
                        </div>
                    </div>

                    <form action="{{ route('profile.password.update') }}" method="POST" class="d-flex flex-column gap-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="form-label fw-bold text-dark small mb-1">Kata Sandi Saat Ini</label>
                            <div class="position-relative">
                                <input type="password" id="currentPassword" name="current_password" class="form-bg-input form-control form-control-sm text-dark pe-5 @error('current_password') is-invalid @enderror" required>
                                <button type="button" onclick="togglePassword('currentPassword', 'eyeIcon1')" class="btn btn-link text-muted p-0 position-absolute end-0 top-50 translate-middle-y me-3 shadow-none">
                                    <i class="bi bi-eye" id="eyeIcon1"></i>
                                </button>
                            </div>
                            @error('current_password') <div class="text-danger style-caption mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small mb-1">Kata Sandi Baru</label>
                                <div class="position-relative">
                                    <input type="password" id="newPassword" name="password" placeholder="Min. 8 karakter" class="form-bg-input form-control form-control-sm text-dark pe-5 @error('password') is-invalid @enderror" required>
                                    <button type="button" onclick="togglePassword('newPassword', 'eyeIcon2')" class="btn btn-link text-muted p-0 position-absolute end-0 top-50 translate-middle-y me-3 shadow-none">
                                        <i class="bi bi-eye" id="eyeIcon2"></i>
                                    </button>
                                </div>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small mb-1">Konfirmasi Kata Sandi Baru</label>
                                <div class="position-relative">
                                    <input type="password" id="confirmPassword" name="password_confirmation" placeholder="Ulangi kata sandi" class="form-bg-input form-control form-control-sm text-dark pe-5" required>
                                    <button type="button" onclick="togglePassword('confirmPassword', 'eyeIcon3')" class="btn btn-link text-muted p-0 position-absolute end-0 top-50 translate-middle-y me-3 shadow-none">
                                        <i class="bi bi-eye" id="eyeIcon3"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-primary border-0 bg-primary-subtle text-primary-emphasis p-3 rounded-3 d-flex align-items-start gap-2 mb-0" role="alert">
                            <i class="bi bi-info-circle-fill fs-6 flex-shrink-0 mt-0"></i>
                            <div class="style-caption leading-relaxed">
                                Kata sandi harus terdiri dari minimal 8 karakter, mencakup huruf besar, huruf kecil, angka, dan simbol khusus.
                            </div>
                        </div>

                        <div class="d-flex justify-content-end pt-2">
                            <button type="submit" class="btn btn-primary fw-bold text-white px-4 py-2 rounded-3 btn-sm shadow-sm" style="background-color: #1e3a8a; border-color: #1e3a8a;">
                                Perbarui Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Preferensi Akun -->
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                    <h6 class="fw-bold text-dark mb-4 fs-6">Preferensi Akun</h6>

                    <div class="d-flex flex-column gap-3">
                        <!-- Notifikasi Email -->
                        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom">
                            <div>
                                <h6 class="fw-bold text-dark mb-0 style-subheading">Notifikasi Email</h6>
                                <p class="text-muted mb-0 style-caption">Terima laporan iuran bulanan via email.</p>
                            </div>
                            <div class="form-check form-switch p-0 m-0 min-h-0">
                                <input class="form-check-input custom-switch" type="checkbox" role="switch" id="notifEmail" {{ auth()->user()->email_notifications ? 'checked' : '' }} onchange="updatePreference('email_notifications', this.checked)">
                            </div>
                        </div>

                        <!-- Mode Gelap -->
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="fw-bold text-dark mb-0 style-subheading">Mode Gelap (Beta)</h6>
                                <p class="text-muted mb-0 style-caption">Aktifkan tema gelap untuk kenyamanan mata.</p>
                            </div>
                            <div class="form-check form-switch p-0 m-0 min-h-0">
                                <input class="form-check-input custom-switch" type="checkbox" role="switch" id="darkMode" {{ auth()->user()->dark_mode ? 'checked' : '' }} onchange="updatePreference('dark_mode', this.checked)">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Zona Berbahaya -->
                <div class="card border-danger-subtle bg-danger-subtle bg-opacity-25 rounded-4 p-4">
                    <div class="d-flex align-items-center gap-2 mb-2 text-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <h6 class="fw-bold text-uppercase tracking-wider mb-0 style-subheading">Zona Berbahaya</h6>
                    </div>
                    <p class="text-muted small mb-3 leading-relaxed" style="font-size: 0.75rem;">
                        Menonaktifkan akun akan menghentikan akses Anda ke seluruh sistem pendataan. Tindakan ini tidak dapat dibatalkan.
                    </p>
                    <div>
                        <form action="{{ route('profile.deactivate') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan akun ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm bg-white fw-bold px-3 py-2 rounded-3 shadow-sm">
                                Nonaktifkan Akun Saya
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<style>
    .form-bg-input {
        background-color: #f8fafc;
        border-color: #e2e8f0;
    }
    .form-bg-input:focus {
        background-color: #ffffff;
        border-color: #1e3a8a;
        box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.15);
    }
    .style-subheading {
        font-size: 0.8rem;
    }
    .style-caption {
        font-size: 0.7rem;
    }
    .custom-switch {
        width: 2.25em !important;
        height: 1.25em !important;
        cursor: pointer;
    }
    .custom-switch:checked {
        background-color: #1e3a8a;
        border-color: #1e3a8a;
    }
</style>

<script>
    // Preview Avatar Image & Submit Form
    function previewAndSubmitAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('avatarPreview').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
            
            // Submit form setelah file dipilih
            document.getElementById('avatarForm').submit();
        }
    }

    // Show / Hide Password Toggle
    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    // Ajax Preference Update (Notif Email & Dark Mode)
    function updatePreference(key, value) {
        // Ambil data terkini dari preference yang tersisa
        const notifEmail = document.getElementById('notifEmail') ? document.getElementById('notifEmail').checked : false;
        const darkMode = document.getElementById('darkMode') ? document.getElementById('darkMode').checked : false;

        const payload = {
            email_notifications: notifEmail,
            dark_mode: darkMode
        };

        // Override key yang baru saja diganti
        payload[key] = value;

        fetch("{{ route('profile.preference.update') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                // Terapkan Mode Gelap secara instan jika diswitch
                if (key === 'dark_mode') {
                    if (data.dark_mode) {
                        document.documentElement.setAttribute('data-bs-theme', 'dark');
                    } else {
                        document.documentElement.setAttribute('data-bs-theme', 'light');
                    }
                }
            }
        })
        .catch(err => console.error('Error updating preference:', err));
    }
</script>
@endsection