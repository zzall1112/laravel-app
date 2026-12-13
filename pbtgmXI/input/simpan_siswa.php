<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "db_siswa");

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data dari form
$nama   = $_POST['nama'];
$kelas  = $_POST['kelas'];
$alamat = $_POST['alamat'];
$jk     = $_POST['jk'];

// Karena hobi bisa lebih dari satu
if (isset($_POST['hobi'])) {
    $hobi = implode(", ", (array)$_POST['hobi']);
} else {
    $hobi = "";
}

// Simpan ke database
$sql = "INSERT INTO siswa (nama, kelas, alamat, jenis_kelamin, hobi)
        VALUES ('$nama', '$kelas', '$alamat', '$jk', '$hobi')";

if (mysqli_query($conn, $sql)) {
    // Jika berhasil, tampilkan pop-up dan halaman hasil
    echo "
    <script>
        alert('Data berhasil disimpan!');
    </script>
    ";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Data Siswa</title>
    <link rel='stylesheet' href='styleproses.css'>
</head>
<body>
    <div class='box'>
        <h1>DATA SISWA</h1>
        <p><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
        <p><strong>Kelas:</strong> <?= htmlspecialchars($kelas) ?></p>
        <p><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($jk) ?></p>
        <p><strong>Alamat:</strong> <?= htmlspecialchars($alamat) ?></p>
        <p><strong>Hobi:</strong> <?= htmlspecialchars($hobi) ?></p>

        <br>
        <a href="tampil_siswa.php">← Kembali ke Form</a>
    </div>
</body>
</html>
