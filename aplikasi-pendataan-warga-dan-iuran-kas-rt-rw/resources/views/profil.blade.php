@extends('layouts.app') {{-- Sesuaikan 'layouts.app' dengan nama layout utama di project kamu --}}

@section('content')
<div class="container-fluid p-0">
    {{-- Header Section --}}
    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-1">Pengaturan Profil</h4>
        <p class="text-muted small mb-0">Kelola informasi akun dan preferensi keamanan Anda.</p>
    </div>

    {{-- Alert Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Alert Notifikasi Error --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Mohon periksa kembali inputan Anda.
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
                        @method('PUT')
                        <input type="file" id="avatarInput" name="avatar" class="d-none" accept="image/*">
                        
                        <div class="position-relative d-inline-block mx-auto mb-3" style="width: 112px; height: 112px;">
                            <img id="avatarPreview" class="rounded-circle object-fit-cover border border-2 border-light shadow-sm w-100 h-100" 
                                 src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=1e3a8a&color=fff' }}" 
                                 alt="{{ auth()->user()->name }}">
                            <button type="button" onclick="document.getElementById('avatarInput').click()" class="btn btn-primary rounded-circle position-absolute bottom-0 end-0 p-0 d-flex align-items-center justify-content-center border border-2 border-white shadow-sm" style="width: 34px; height: 34px; background-color: #1e3a8a; border-color: #1e3a8a;">
                                <i class="bi bi-camera-fill small"></i>
                            </button>
                        </div>
                    </form>

                    <h5 class="fw-bold text-dark mb-1">{{ auth()->user()->name }}</h5>
                    <p class="text-muted small mb-3">{{ auth()->user()->email }}</p>

                    <div class="d-flex justify-content-center align-items-center gap-2 mb-4">
                        <span class="badge bg-primary-subtle text-primary fw-semibold rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                            {{ ucfirst(auth()->user()->role ?? 'Pengguna') }}
                        </span>
                        <span class="badge bg-success-subtle text-success fw-semibold rounded-pill px-3 py-1" style="font-size: 0.7rem;">Aktif</span>
                    </div>

                    <div class="border-top pt-3 small text-muted d-flex flex-column gap-2" style="font-size: 0.75rem;">
                        <div class="d-flex justify-content-between">
                            <span>Akun dibuat pada</span>
                            <span class="fw-medium text-dark">{{ auth()->user()->created_at ? auth()->user()->created_at->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Status Login</span>
                            <span class="fw-medium text-dark">Sedang Login</span>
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
                                <h6 class="fw-bold text-dark mb-0 style-subheading">Status Akun</h6>
                                <span class="text-muted style-caption">Terverifikasi Sistem</span>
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
                            <p class="text-muted small mb-0">Perbarui detail identitas profil Anda.</p>
                        </div>
                        <div class="p-2 bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-person fs-5"></i>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="d-flex flex-column gap-3">
                        @csrf
                        @method('PUT')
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
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" class="form-bg-input form-control form-control-sm text-dark">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small mb-1">Jabatan / Role</label>
                                <input type="text" class="form-bg-input form-control form-control-sm text-dark bg-light" value="{{ ucfirst(auth()->user()->role ?? 'User') }}" readonly>
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-bold text-dark small mb-1">Alamat Domisili</label>
                            <textarea name="address" rows="2" class="form-bg-input form-control form-control-sm text-dark">{{ old('address', auth()->user()->address ?? '') }}</textarea>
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
                                <input type="password" name="current_password" class="form-bg-input form-control form-control-sm text-dark pe-5 @error('current_password') is-invalid @enderror" required>
                                <button type="button" class="btn-toggle-password btn btn-link text-muted p-0 position-absolute end-0 top-50 translate-middle-y me-3 shadow-none">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('current_password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small mb-1">Kata Sandi Baru</label>
                                <input type="password" name="password" placeholder="Min. 8 karakter" class="form-bg-input form-control form-control-sm text-dark @error('password') is-invalid @enderror" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small mb-1">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" class="form-bg-input form-control form-control-sm text-dark" required>
                            </div>
                        </div>

                        <div class="alert alert-primary border-0 bg-primary-subtle text-primary-emphasis p-3 rounded-3 d-flex align-items-start gap-2 mb-0" role="alert">
                            <i class="bi bi-info-circle-fill fs-6 flex-shrink-0 mt-0"></i>
                            <div class="style-caption leading-relaxed">
                                Kata sandi harus terdiri dari minimal 8 karakter.
                            </div>
                        </div>

                        <div class="d-flex justify-content-end pt-2">
                            <button type="submit" class="btn btn-primary fw-bold text-white px-4 py-2 rounded-3 btn-sm shadow-sm" style="background-color: #1e3a8a; border-color: #1e3a8a;">
                                Perbarui Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

<style>
    .form-bg-input { background-color: #f8fafc; border-color: #e2e8f0; }
    .form-bg-input:focus { background-color: #ffffff; border-color: #1e3a8a; box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.15); }
    .style-subheading { font-size: 0.8rem; }
    .style-caption { font-size: 0.7rem; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle Lihat/Sembunyikan Password
        document.querySelectorAll('.btn-toggle-password').forEach(button => {
            button.addEventListener('click', function () {
                const input = this.previousElementSibling;
                const icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            });
        });

        // Preview dan upload foto otomatis
        const avatarInput = document.getElementById('avatarInput');
        if (avatarInput) {
            avatarInput.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        document.getElementById('avatarPreview').src = evt.target.result;
                    }
                    reader.readAsDataURL(e.target.files[0]);
                    document.getElementById('avatarForm').submit();
                }
            });
        }
    });
</script>
@endsection