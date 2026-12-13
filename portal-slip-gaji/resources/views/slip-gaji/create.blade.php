<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Slip Gaji - Payroll Admin</title>

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            color: #334155;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
        }

        .sidebar .nav-link {
            color: #64748b;
            font-weight: 500;
            border-radius: 0.75rem;
            padding: 0.65rem 1rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar .nav-link:hover {
            color: #0d6efd;
            background-color: #f1f5f9;
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: #0d6efd;
            font-weight: 600;
        }

        /* Custom Cards */
        .card-custom {
            border: 1px solid #f1f5f9;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            background-color: #ffffff;
        }

        /* Captcha Box Perkalian */
        .captcha-box {
            background: #e2e8f0;
            font-weight: 700;
            font-size: 1.1rem;
            color: #1e293b;
            padding: 6px 16px;
            border-radius: 8px;
            user-select: none;
        }

        /* CSS KHUSUS PRINT BROWSER (CTRL + P / Tombol Print) */
        @media print {
            body * {
                visibility: hidden;
            }

            #cetakArea,
            #cetakArea * {
                visibility: visible;
            }

            #cetakArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100% !important;
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
            }

            .no-print {
                display: none !important;
            }
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>

    <div class="d-flex">
        <!-- SIDEBAR -->
        <aside class="sidebar d-flex flex-column justify-content-between p-3 position-fixed no-print">
            <div>
                <div class="mb-4 ps-2 pt-2">
                    <h5 class="fw-bold text-primary mb-0">Payroll Admin</h5>
                    <small class="text-muted" style="font-size: 0.75rem;">HR Department</small>
                </div>

                <nav class="nav flex-column">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i> <span>Dashboard</span>
                    </a>
                    <a href="{{ route('karyawan.index') }}"
                        class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> <span>Data Karyawan</span>
                    </a>
                    <a href="{{ route('slip-gaji.create') }}"
                        class="nav-link {{ request()->routeIs('slip-gaji.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i> <span>Slip Gaji</span>
                    </a>
                </nav>
            </div>

            <div class="pt-3 border-top">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link text-secondary border-0 bg-transparent w-100 text-start">
                        <i class="bi bi-box-arrow-left"></i> <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-grow-1 p-4" style="margin-left: 250px;">

            <!-- Header Title -->
            <div class="mb-4 no-print">
                <h3 class="fw-bold text-dark mb-1">Input Slip Gaji</h3>
                <p class="text-muted small mb-0">Buat dan tinjau slip gaji karyawan untuk periode tertentu.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row g-4">
                <!-- FORM INPUT (KIRI) -->
                <div class="col-lg-7 no-print">
                    <form action="{{ route('slip-gaji.store') }}" method="POST" id="slipForm">
                        @csrf
                        <div class="card card-custom p-4 mb-4">

                            <!-- Data Utama -->
                            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-calendar-event me-2"></i>Data Utama
                            </h6>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-secondary">Periode Penggajian</label>
                                    <input type="month" name="periode" id="inputPeriode" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-secondary">Pilih Karyawan</label>
                                    <select name="karyawan_id" id="inputKaryawan" class="form-select" required>
                                        <option value="" selected disabled>Pilih...</option>
                                        @foreach($karyawans as $k)
                                            <option value="{{ $k->id }}" data-nik="{{ $k->nik }}"
                                                data-jabatan="{{ $k->jabatan }}">{{ $k->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Detail Karyawan Auto-Fill -->
                            <div class="bg-light p-3 rounded-3 d-flex justify-content-between mb-4 small">
                                <div><span class="text-muted">Nama:</span> <strong id="infoNama">-</strong></div>
                                <div><span class="text-muted">NIK:</span> <strong id="infoNIK">-</strong></div>
                                <div><span class="text-muted">Jabatan:</span> <strong id="infoJabatan">-</strong></div>
                            </div>

                            <!-- Rincian Penghasilan & Potongan -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-success mb-2"><i
                                            class="bi bi-plus-circle me-1"></i>Penghasilan</h6>
                                    <div class="mb-2">
                                        <label class="form-label small text-muted">Gaji Pokok (Rp)</label>
                                        <input type="number" name="gaji_pokok" id="gajiPokok"
                                            class="form-control hitung" value="0" min="0">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small text-muted">Lembur (Rp)</label>
                                        <input type="number" name="lembur" id="lembur" class="form-control hitung"
                                            value="0" min="0">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h6 class="fw-bold text-danger mb-2"><i class="bi bi-dash-circle me-1"></i>Potongan
                                    </h6>
                                    <div class="mb-2">
                                        <label class="form-label small text-muted">Pinjaman / Kasbon (Rp)</label>
                                        <input type="number" name="potongan_pinjaman" id="potPinjaman"
                                            class="form-control hitung" value="0" min="0">
                                    </div>
                                    <!-- Potongan Lain-lain diubah jadi PPH 12% -->
                                    <div class="mb-3">
                                        <label class="form-label">PPH 12% (Rp)</label>
                                        <input type="number" name="potongan_lain" id="potLain"
                                            class="form-control hitung" value="0" readonly>
                                        <small class="text-muted" style="font-size: 0.75rem;">*Otomatis 12% dari Gaji
                                            Pokok</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Ringkasan Total -->
                            <div
                                class="bg-primary-subtle p-3 rounded-3 mt-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block">Total Penghasilan: <strong
                                            id="txtTotalPenghasilan" class="text-success">Rp 0</strong></small>
                                    <small class="text-muted d-block">Total Potongan: <strong id="txtTotalPotongan"
                                            class="text-danger">Rp 0</strong></small>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted fw-semibold">GAJI BERSIH</small>
                                    <h4 class="fw-bold text-primary mb-0" id="txtGajiBersih">Rp 0</h4>
                                </div>
                            </div>

                            <!-- Keamanan (Captcha Perkalian Random) -->
                            <div class="mt-4 pt-3 border-top">
                                <label class="form-label small fw-semibold">Keamanan (Captcha)</label>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="captcha-box" id="captchaBox">{{ $num1 ?? 1 }} &times; {{ $num2 ?? 1 }}
                                        = ?</span>
                                    <button type="button" class="btn btn-sm btn-light border" onclick="refreshCaptcha()"
                                        title="Refresh Soal">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                    <input type="number" name="captcha_input" class="form-control w-50"
                                        placeholder="Hasil perkalian" required>
                                </div>
                                @error('captcha')
                                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="mt-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan Data</button>
                            </div>

                        </div>
                    </form>
                </div>

                <!-- PREVIEW DOKUMEN (KANAN) -->
                <div class="col-lg-5">
                    <div class="d-flex justify-content-between align-items-center mb-2 no-print">
                        <h6 class="fw-bold text-dark mb-0">Preview Dokumen</h6>
                        <div class="d-flex gap-2">
                            <!-- Tombol Cetak -->
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="triggerPrint()"
                                title="Cetak Dokumen">
                                <i class="bi bi-printer"></i>
                            </button>
                            <!-- Tombol Export PDF -->
                            <button type="button" class="btn btn-sm btn-success" onclick="exportToPDF()"
                                title="Export ke PDF">
                                <i class="bi bi-file-earmark-pdf"></i> PDF
                            </button>
                        </div>
                    </div>

                    <!-- Hidden input menyimpan ID slip gaji dari session -->
                    <input type="hidden" id="slip_id_hidden" value="{{ session('last_slip_id') }}">

                    <!-- WADAH UTAMA PREVIEW & PDF -->
                    <div id="cetakArea"
                        style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; font-family: 'Inter', sans-serif; color: #334155; font-size: 13px;">

                        <!-- Header -->
                        <div style="text-align: center; margin-bottom: 20px;">
                            <h3
                                style="margin: 0; font-weight: 700; color: #0d6efd; font-size: 18px; letter-spacing: 0.5px;">
                                SISTEM SLIP GAJI</h3>
                            <div style="font-size: 12px; color: #64748b; margin-top: 2px;">PT. Karyawan Sejahtera Abadi
                            </div>
                            <div style="margin-top: 8px;">
                                <span id="prvPeriode"
                                    style="background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 4px; padding: 3px 10px; font-size: 11px; font-weight: 600; color: #334155;">SLIP
                                    GAJI - [PERIODE]</span>
                            </div>
                        </div>

                        <!-- Data Karyawan -->
                        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 12px;">
                            <tr>
                                <td style="width: 25%; color: #64748b; padding: 3px 0;">Nama</td>
                                <td style="padding: 3px 0;">: <strong id="prvNama" style="color: #0f172a;">[Nama
                                        Karyawan]</strong></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; padding: 3px 0;">NIK</td>
                                <td style="padding: 3px 0;">: <span id="prvNIK" style="color: #334155;">[NIK]</span>
                                </td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; padding: 3px 0;">Jabatan</td>
                                <td style="padding: 3px 0;">: <span id="prvJabatan"
                                        style="color: #334155;">[Jabatan]</span></td>
                            </tr>
                        </table>

                        <!-- Rincian Penghasilan -->
                        <div style="border-top: 1px solid #e2e8f0; padding-top: 10px; margin-top: 10px;">
                            <div
                                style="font-weight: 700; font-size: 11px; color: #16a34a; margin-bottom: 6px; letter-spacing: 0.5px;">
                                PENGHASILAN</div>
                            <table style="width: 100%; font-size: 12px; margin-bottom: 4px;">
                                <tr>
                                    <td style="color: #334155;">Gaji Pokok</td>
                                    <td style="text-align: right; font-weight: 500;" id="prvGajiPokok">Rp 0</td>
                                </tr>
                                <tr>
                                    <td style="color: #334155;">Lembur</td>
                                    <td style="text-align: right; font-weight: 500;" id="prvLembur">Rp 0</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Rincian Potongan -->
                        <div style="border-top: 1px solid #e2e8f0; padding-top: 10px; margin-top: 10px;">
                            <div
                                style="font-weight: 700; font-size: 11px; color: #dc2626; margin-bottom: 6px; letter-spacing: 0.5px;">
                                POTONGAN</div>
                            <table style="width: 100%; font-size: 12px; margin-bottom: 4px;">
                                <tr>
                                    <td style="color: #dc2626;">Pinjaman</td>
                                    <td style="text-align: right; font-weight: 500; color: #dc2626;"
                                        id="prvPotPinjaman">- Rp 0</td>
                                </tr>
                                <tr>
                                    <td style="color: #dc2626;">PPH 12%</td>
                                    <td style="text-align: right; font-weight: 500; color: #dc2626;" id="prvPotLain">-
                                        Rp 0</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Gaji Bersih Box -->
                        <div
                            style="background-color: #f1f5f9; border-radius: 8px; padding: 10px 12px; margin-top: 15px;">
                            <table style="width: 100%; font-weight: 700;">
                                <tr>
                                    <td style="color: #1e293b; font-size: 13px;">Penerimaan Bersih</td>
                                    <td style="text-align: right; color: #0d6efd; font-size: 15px;" id="prvGajiBersih">
                                        Rp 0</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Tanda Tangan -->
                        <table style="width: 100%; text-align: center; margin-top: 35px; font-size: 12px;">
                            <tr>
                                <td style="width: 50%; color: #64748b;">Penerima</td>
                                <td style="width: 50%; color: #64748b;">Disetujui Oleh</td>
                            </tr>
                            <tr>
                                <td style="height: 50px;"></td>
                                <td style="height: 50px;"></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b;">( Karyawan )</td>
                                <td><strong style="color: #1e293b;">HRD Manager</strong></td>
                            </tr>
                        </table>

                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- Library html2pdf.js untuk Export PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <!-- JavaScript Interaktif -->
    <script>
    function formatRupiah(angka) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka || 0);
    }

    // Live Update Detail Karyawan
    document.getElementById('inputKaryawan').addEventListener('change', function () {
        let opt = this.options[this.selectedIndex];
        let nama = opt.text;
        let nik = opt.getAttribute('data-nik') || '-';
        let jabatan = opt.getAttribute('data-jabatan') || '-';

        document.getElementById('infoNama').innerText = nama;
        document.getElementById('infoNIK').innerText = nik;
        document.getElementById('infoJabatan').innerText = jabatan;

        document.getElementById('prvNama').innerText = nama;
        document.getElementById('prvNIK').innerText = nik;
        document.getElementById('prvJabatan').innerText = jabatan;
    });

    // Live Update Periode
    document.getElementById('inputPeriode').addEventListener('change', function () {
        let val = this.value ? this.value : '[PERIODE]';
        document.getElementById('prvPeriode').innerText = 'SLIP GAJI - ' + val;
    });

    // Otomatis Hitung PPN 12% dari Gaji Pokok saat Gaji Pokok diketik
    document.getElementById('gajiPokok').addEventListener('input', function () {
        let gp = parseFloat(this.value) || 0;
        let ppn12 = Math.round(gp * 0.12);

        // Masukkan nilai PPN ke input "potLain" (PPN 12%)
        document.getElementById('potLain').value = ppn12;

        calculate();
    });

    // Kalkulasi Otomatis (Penghasilan, Potongan, & Gaji Bersih)
    document.querySelectorAll('.hitung').forEach(item => {
        item.addEventListener('input', calculate);
    });

    // Auto-select angka 0 saat diklik agar langsung tertimpa saat diketik
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('focus', function () {
            this.select();
        });

        input.addEventListener('blur', function () {
            if (this.value === '' || isNaN(this.value)) {
                this.value = '0';
                calculate();
            }
        });
    });

    function calculate() {
        let gp = parseFloat(document.getElementById('gajiPokok').value) || 0;
        let lembur = parseFloat(document.getElementById('lembur').value) || 0;
        let pPinjaman = parseFloat(document.getElementById('potPinjaman').value) || 0;
        let pLain = parseFloat(document.getElementById('potLain').value) || 0;

        let totalPenghasilan = gp + lembur;
        let totalPotongan = pPinjaman + pLain;
        let gajiBersih = totalPenghasilan - totalPotongan;

        // Update Ringkasan Form Kiri
        document.getElementById('txtTotalPenghasilan').innerText = formatRupiah(totalPenghasilan);
        document.getElementById('txtTotalPotongan').innerText = formatRupiah(totalPotongan);
        document.getElementById('txtGajiBersih').innerText = formatRupiah(gajiBersih);

        // Update Live Preview Kertas Kanan
        document.getElementById('prvGajiPokok').innerText = formatRupiah(gp);
        document.getElementById('prvLembur').innerText = formatRupiah(lembur);
        document.getElementById('prvPotPinjaman').innerText = '- ' + formatRupiah(pPinjaman);
        document.getElementById('prvPotLain').innerText = '- ' + formatRupiah(pLain);
        document.getElementById('prvGajiBersih').innerText = formatRupiah(gajiBersih);
    }

    // Send AJAX Request untuk tandai status printed di DB
    function markAsPrintedOnServer() {
        let slipId = document.getElementById('slip_id_hidden')?.value;

        if (!slipId) {
            console.warn('ID Slip tidak ditemukan. Simpan data terlebih dahulu.');
            return Promise.resolve();
        }

        return fetch(`/slip-gaji/${slipId}/mark-as-printed`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
            .then(res => res.json())
            .then(data => console.log('Status update:', data))
            .catch(err => console.error('Gagal update status cetak:', err));
    }

    // Eksekusi Print Browser
    function triggerPrint() {
        window.print();
        markAsPrintedOnServer().then(() => {
            setTimeout(() => {
                window.location.reload();
            }, 500);
        });
    }

    // Eksekusi Export PDF
    function exportToPDF() {
        const element = document.getElementById('cetakArea');
        const rawNama = document.getElementById('prvNama').innerText;
        const namaKaryawan = rawNama.replace(/[^a-zA-Z0-9]/g, '_');

        const opt = {
            margin: [10, 10, 10, 10],
            filename: `Slip_Gaji_${namaKaryawan}.pdf`,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, useCORS: true, logging: false },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(element).save().then(() => {
            markAsPrintedOnServer().then(() => {
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            });
        });
    }

    // Refresh Captcha Perkalian via AJAX
    function refreshCaptcha() {
        fetch("{{ route('slip-gaji.refresh-captcha') }}")
            .then(res => res.json())
            .then(data => {
                document.getElementById('captchaBox').innerHTML = data.question;
            })
            .catch(err => console.log(err));
    }

    // Jalankan kalkulasi pertama kali halaman diproses
    document.addEventListener('DOMContentLoaded', calculate);
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>