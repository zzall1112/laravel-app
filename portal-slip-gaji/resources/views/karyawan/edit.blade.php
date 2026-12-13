<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Karyawan - Payroll System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; color: #334155; }
    .card-custom { border: 1px solid #f1f5f9; border-radius: 1rem; background-color: #ffffff; }
  </style>
</head>
<body class="py-5">

<div class="container" style="max-width: 600px;">
  <div class="card card-custom p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
      <h4 class="fw-bold text-dark mb-0">Edit Data Karyawan</h4>
      <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary btn-sm rounded-2">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger mb-4">
        <ul class="mb-0 small">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label fw-semibold small">NIK</label>
        <input type="text" name="nik" class="form-control" value="{{ old('nik', $karyawan->nik) }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold small">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $karyawan->nama) }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold small">Jabatan</label>
        <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $karyawan->jabatan) }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold small">Email / Kontak</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $karyawan->email) }}" required>
      </div>

      <div class="mb-4">
        <label class="form-label fw-semibold small">Status</label>
        <select name="status" class="form-select" required>
          <option value="Aktif" {{ old('status', $karyawan->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
          <option value="Nonaktif" {{ old('status', $karyawan->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
      </div>

      <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('karyawan.index') }}" class="btn btn-light border px-4">Batal</a>
        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>