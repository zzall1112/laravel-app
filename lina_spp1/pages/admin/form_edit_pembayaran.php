<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../../config/koneksi.php";

// Ambil data petugas login
$username = $_SESSION['username'];
$query_petugas = mysqli_query($conn, "SELECT * FROM petugas WHERE username='$username'");
$petugas = mysqli_fetch_assoc($query_petugas);
$id_petugas = $petugas['id_petugas'];
$nama_petugas = $petugas['nama_petugas'];

// Ambil data pembayaran yang akan diedit
if (!isset($_GET['id_pembayaran'])) {
    echo "<script>alert('ID pembayaran tidak ditemukan'); window.location='?page=data_pembayaran';</script>";
    exit;
}

$id_pembayaran = $_GET['id_pembayaran'];
$query = mysqli_query($conn, "
    SELECT p.*, s.nama, s.nisn, spp.nominal, spp.tahun, s.id_siswa
    FROM pembayaran p
    JOIN siswa s ON p.id_siswa = s.id_siswa
    JOIN spp ON p.id_spp = spp.id_spp
    WHERE p.id_pembayaran = '$id_pembayaran'
");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data pembayaran tidak ditemukan'); window.location='?page=data_pembayaran';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pembayaran</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
    <style>
        

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 25px;
        }

        form {
            background: #ffffff;
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-top: 6px solid #cddc39;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #33691e;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            border: 1px solid #c5e1a5;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
            transition: 0.3s;
            background-color: #f9fff9;
        }

        input:focus {
            border-color: #8bc34a;
            outline: none;
            box-shadow: 0 0 6px rgba(139, 195, 74, 0.5);
        }

        button {
            background: linear-gradient(135deg, #4caf50, #cddc39);
            color: #1b5e20;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            cursor: pointer;
            transition: 0.3s ease;
            width: 100%;
        }

        button:hover {
            background: linear-gradient(135deg, #388e3c, #afb42b);
            color: white;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px;
            }

            form {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
<h2>Edit Data Pembayaran</h2>

<form method="post" action="edit_pembayaran.php">
    <input type="hidden" name="id_pembayaran" value="<?= $data['id_pembayaran']; ?>">

    <!-- Petugas otomatis -->
    <label>Petugas:</label><br>
    <input type="hidden" name="id_petugas" value="<?= $id_petugas; ?>">
    <input type="text" value="<?= $nama_petugas; ?>" readonly><br><br>

    <!-- Siswa -->
    <label>Siswa:</label><br>
    <input type="text" value="<?= $data['nisn'] . ' - ' . $data['nama']; ?>" readonly><br><br>
    <input type="hidden" name="id_siswa" value="<?= $data['id_siswa']; ?>">

    <!-- Tahun -->
    <label>Tahun (otomatis dari SPP):</label><br>
    <select name="tahun_dibayar" required>
        <option value="<?= $data['tahun']; ?>"><?= $data['tahun']; ?></option>
    </select><br><br>

    <!-- Nominal -->
    <label>Nominal SPP (Rp):</label><br>
    <input type="text" id="nominal_spp" value="<?= number_format($data['nominal'], 0, ',', '.'); ?>" readonly><br><br>

    <!-- Tanggal -->
    <label>Tanggal Bayar:</label><br>
    <input type="date" name="tgl_bayar" value="<?= $data['tgl_bayar']; ?>" required><br><br>

    <!-- Bulan -->
    <label>Bulan Dibayar:</label><br>
    <select name="bulan_dibayar" required>
        <?php
        $bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        foreach ($bulan as $b) {
            $sel = ($b == $data['bulan_dibayar']) ? "selected" : "";
            echo "<option value='$b' $sel>$b</option>";
        }
        ?>
    </select><br><br>

    <!-- Jumlah & sisa -->
    <label>Jumlah Bayar (Rp):</label><br>
    <input type="text" name="jumlah_bayar" id="jumlah_bayar"
           value="<?= number_format($data['jumlah_bayar'], 0, ',', '.'); ?>" required><br><br>

    <label>Sisa Bayar (Rp):</label><br>
    <?php
    $sisa = $data['nominal'] - $data['jumlah_bayar'];
    if ($sisa < 0) $sisa = 0;
    ?>
    <input type="text" id="sisa_bayar" name="sisa_bayar"
           value="<?= number_format($sisa, 0, ',', '.'); ?>" readonly><br><br>

    <input type="hidden" name="id_spp" value="<?= $data['id_spp']; ?>">

    <button type="submit" name="update">Simpan Perubahan</button>
</form>

<script>
// Fungsi ubah string "150.000" jadi angka 150000
function toNumber(str) {
    return parseInt(str.replace(/\./g, '')) || 0;
}

// Format otomatis input jumlah bayar
$("#jumlah_bayar").on("keyup", function(){
    let raw = $(this).val().replace(/\./g, '');
    if(raw === "") {
        $(this).val("");
        $("#sisa_bayar").val($("#nominal_spp").val());
        return;
    }

    let formatted = parseInt(raw).toLocaleString('id-ID');
    $(this).val(formatted);

    // Hitung sisa bayar
    let nominal = toNumber($("#nominal_spp").val());
    let bayar = toNumber($(this).val());
    let sisa = nominal - bayar;
    if(sisa < 0) sisa = 0;

    $("#sisa_bayar").val(sisa.toLocaleString('id-ID'));
});
</script>
</body>
</html>
