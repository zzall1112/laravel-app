<?php
// Aktifkan error reporting agar mudah mendeteksi error
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Koneksi ke database
include "../../config/koneksi.php";

// Pastikan form dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil data dari form
    $id_kelas = $_POST['id_kelas'];
    $nama_kelas = $_POST['nama_kelas'];
    $kompetensi_keahlian = $_POST['kompetensi_keahlian'];

    // Query update data kelas
    $query = "
        UPDATE kelas SET 
            nama_kelas = '$nama_kelas',
            kompetensi_keahlian = '$kompetensi_keahlian'
        WHERE id_kelas = '$id_kelas'
    ";

    // Eksekusi query dan beri notifikasi hasilnya
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data kelas berhasil diperbarui!');
                window.location='data_kelas.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memperbarui data kelas: " . mysqli_error($conn) . "');
                window.location='data_kelas.php';
              </script>";
    }

} else {
    // Jika file diakses langsung tanpa POST
    echo "<script>
            alert('Akses tidak valid!');
            window.location='data_kelas.php';
          </script>";
}
?>
