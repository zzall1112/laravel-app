<?php
// Memanggil koneksi database
include 'koneksi.php';

// Memastikan data dikirim melalui method POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Gunakan $conn sesuai yang ada di koneksi.php
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $ucapan = mysqli_real_escape_string($conn, $_POST['ucapan']);

    // Pastikan nama tabel adalah 'tamu' (sesuai dashboard)
    // Dan pastikan kolom 'status_checkin' memang ada di database kamu. 
    // Jika tidak ada kolom status, hapus bagian status_checkin di bawah ini.
    $query = "INSERT INTO tamu (nama, alamat, ucapan) 
          VALUES ('$nama', '$alamat', '$ucapan')";

    // Eksekusi query menggunakan $conn
    if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Terima kasih, data berhasil dikirim!');
            window.location.href='index.php';
          </script>";
    } else {
        // Ini akan membantu kamu melihat error jika nama tabel/kolom salah
        echo "Error: " . mysqli_error($conn);
    }
}
?>