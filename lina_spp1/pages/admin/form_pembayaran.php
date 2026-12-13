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
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembayaran</title>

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
    <h2>Tambah Data Pembayaran</h2>

    <form method="post" action="simpan_pembayaran.php">
        <!-- Petugas otomatis -->
        <label>Petugas:</label><br>
        <input type="hidden" name="id_petugas" value="<?= $id_petugas; ?>">
        <input type="text" value="<?= $nama_petugas; ?>" readonly class="readonly"><br><br>

        <!-- Cari siswa -->
        <label>Siswa (Cari Nama atau NISN):</label><br>
        <input type="text" id="cari_siswa" placeholder="Ketik nama atau NISN..." required>
        <input type="hidden" name="id_siswa" id="id_siswa_terpilih"><br><br>

        <!-- Tahun dan nominal otomatis -->
        <label>Tahun (otomatis dari SPP):</label><br>
        <select name="tahun_dibayar" id="tahun_dibayar" required>
            <option value="">-- Pilih Siswa Terlebih Dahulu --</option>
        </select><br><br>

        <label>Nominal SPP (Rp):</label><br>
        <input type="text" id="nominal_spp" name="nominal_spp" readonly><br><br>

        <label>Tanggal Bayar:</label><br>
        <input type="date" name="tgl_bayar" value="<?= date('Y-m-d'); ?>" required><br><br>

        <label>Bulan Dibayar:</label><br>
        <select name="bulan_dibayar" required>
            <option value="">-- Pilih Bulan --</option>
            <?php
            $bulan = [
                'Januari',
                'Februari',
                'Maret',
                'April',
                'Mei',
                'Juni',
                'Juli',
                'Agustus',
                'September',
                'Oktober',
                'November',
                'Desember'
            ];
            foreach ($bulan as $b) {
                echo "<option value='$b'>$b</option>";
            }
            ?>
        </select><br><br>

        <!-- Jumlah dan sisa bayar -->
        <label>Jumlah Bayar (Rp):</label><br>
        <input type="text" name="jumlah_bayar" id="jumlah_bayar" placeholder="Masukkan jumlah bayar" required><br><br>

        <label>Sisa Bayar (Rp):</label><br>
        <input type="text" id="sisa_bayar" name="sisa_bayar" readonly><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <script>
        $(function () {
            // Autocomplete siswa
            $("#cari_siswa").autocomplete({
                source: function (request, response) {
                    $.ajax({
                        url: "cari_data_siswa.php",
                        type: "GET",
                        dataType: "json",
                        data: { term: request.term },
                        success: function (data) { response(data); }
                    });
                },
                select: function (event, ui) {
                    $("#cari_siswa").val(ui.item.label);
                    $("#id_siswa_terpilih").val(ui.item.id_siswa); // ✅ ambil id_siswa, bukan nisn

                    // Ambil tahun dan nominal dari siswa terpilih
                    $.ajax({
                        url: "ambil_spp_siswa.php",
                        type: "GET",
                        dataType: "json",
                        data: { id_siswa: ui.item.id_siswa }, // ✅ kirim id_siswa ke server
                        success: function (res) {
                            if (res.success) {
                                let cleanNominal = res.nominal.toString().replace(/\./g, '');
                                let nominalFormatted = parseInt(cleanNominal).toLocaleString('id-ID');

                                // isi tahun & nominal
                                $("#tahun_dibayar").html('<option value="' + res.tahun + '">' + res.tahun + '</option>');
                                $("#nominal_spp").val(nominalFormatted);
                                $("#sisa_bayar").val(nominalFormatted);

                                // isi ulang dropdown bulan
                                let bulanOptions = "";
                                if (res.bulan_tersisa && res.bulan_tersisa.length > 0) {
                                    res.bulan_tersisa.forEach(function (bulan) {
                                        bulanOptions += `<option value="${bulan}">${bulan}</option>`;
                                    });
                                } else {
                                    bulanOptions = `<option value="">Semua bulan sudah dibayar</option>`;
                                }
                                $("select[name='bulan_dibayar']").html(bulanOptions);
                            } else {
                                $("#tahun_dibayar").html('<option value="">Data SPP tidak ditemukan</option>');
                                $("#nominal_spp").val('');
                                $("#sisa_bayar").val('');
                            }
                        }

                    });
                    return false;
                }
            });

            // Fungsi ubah string "150.000" jadi angka 150000
            function toNumber(str) {
                return parseInt(str.replace(/\./g, '')) || 0;
            }

            // Format otomatis input jumlah bayar
            $("#jumlah_bayar").on("keyup", function () {
                let raw = $(this).val().replace(/\./g, '');
                if (raw === "") {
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
                if (sisa < 0) sisa = 0;

                $("#sisa_bayar").val(sisa.toLocaleString('id-ID'));
            });
        });
    </script>

</body>

</html>