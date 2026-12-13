<?php
session_start();
include "../../config/koneksi.php";

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    echo "<script>
        alert('Anda harus login terlebih dahulu!');
        window.location='../../login.php';
    </script>";
    exit;
}

// Jika tombol simpan ditekan
if (isset($_POST['simpan'])) {
    // Ambil data dari form
    $nama_kelas = $_POST['nama_kelas'];
    $kompetensi_keahlian = $_POST['kompetensi_keahlian'];

    // Cek apakah nama kelas sudah ada (hindari duplikasi)
    $cek_kelas = mysqli_query($conn, "SELECT * FROM kelas WHERE nama_kelas='$nama_kelas'");
    if (mysqli_num_rows($cek_kelas) > 0) {
        echo "<script>
            alert('Nama kelas sudah terdaftar!');
            window.location='data_kelas.php';
        </script>";
        exit;
    }

    // Simpan ke tabel kelas
    $query = "INSERT INTO kelas (nama_kelas, kompetensi_keahlian)
              VALUES ('$nama_kelas', '$kompetensi_keahlian')";

    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        echo "<script>
            alert('Data kelas berhasil disimpan!');
            window.location='data_kelas.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menyimpan data kelas! " . mysqli_error($conn) . "');
            window.location='data_kelas.php';
        </script>";
    }
}
?>
