<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $slip->karyawan->nama }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #0d6efd; }
        .table-info { width: 100%; margin-bottom: 20px; }
        .table-info td { padding: 4px 0; }
        .table-data { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-data th, .table-data td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table-data th { background-color: #f8fafc; }
        .text-right { text-align: right; }
        .total-box { background-color: #eef2ff; padding: 10px; font-weight: bold; font-size: 14px; }
        .ttd-container { width: 100%; margin-top: 40px; }
        .ttd-box { width: 45%; float: left; text-align: center; }
        .ttd-box-right { width: 45%; float: right; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h2>PT. KARYAWAN SEJAHTERA ABADI</h2>
        <p style="margin: 3px 0;">SLIP GAJI KARYAWAN - PERIODE {{ $slip->periode }}</p>
    </div>

    <table class="table-info">
        <tr>
            <td width="15%"><strong>Nama</strong></td>
            <td width="35%">: {{ $slip->karyawan->nama }}</td>
            <td width="15%"><strong>NIK</strong></td>
            <td width="35%">: {{ $slip->karyawan->nik }}</td>
        </tr>
        <tr>
            <td><strong>Jabatan</strong></td>
            <td>: {{ $slip->karyawan->jabatan }}</td>
            <td><strong>Status</strong></td>
            <td>: {{ $slip->status }}</td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr>
                <th>PENGHASILAN</th>
                <th class="text-right">JUMLAH</th>
                <th>POTONGAN</th>
                <th class="text-right">JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Gaji Pokok</td>
                <td class="text-right">Rp {{ number_format($slip->gaji_pokok, 0, ',', '.') }}</td>
                <td>Pinjaman / Kasbon</td>
                <td class="text-right">Rp {{ number_format($slip->potongan_pinjaman, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Lembur</td>
                <td class="text-right">Rp {{ number_format($slip->lembur, 0, ',', '.') }}</td>
                <td>Lain-lain</td>
                <td class="text-right">Rp {{ number_format($slip->potongan_lain, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <table width="100%">
            <tr>
                <td>GAJI BERSIH (TAKE HOME PAY)</td>
                <td class="text-right" style="color: #0d6efd;">
                    Rp {{ number_format($slip->gaji_bersih, 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="ttd-container">
        <div class="ttd-box">
            <p>Penerima,</p>
            <br><br><br>
            <p>( {{ $slip->karyawan->nama }} )</p>
        </div>
        <div class="ttd-box-right">
            <p>Disetujui Oleh,</p>
            <br><br><br>
            <p><strong>HRD Manager</strong></p>
        </div>
    </div>

</body>
</html>