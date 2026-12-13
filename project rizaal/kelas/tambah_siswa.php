<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto mt-10">
  <div class="bg-white shadow rounded-xl p-8 max-w-lg mx-auto">
    <h2 class="text-2xl font-bold mb-6">Tambah Siswa</h2>
    <form action="" method="post" class="space-y-4">
      <div>
        <label class="block font-semibold">Nama Siswa</label>
        <input type="text" name="nama" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
      </div>
      <div>
        <label class="block font-semibold">Kelas</label>
        <input type="text" name="kelas" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
      </div>
      <button type="submit" name="simpan" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">Simpan</button>
    </form>

    <?php
    if(isset($_POST['simpan'])){
      $nama = $_POST['nama'];
      $kelas = $_POST['kelas'];
      mysqli_query($conn, "INSERT INTO siswa (nama,kelas) VALUES ('$nama','$kelas')");
      echo "<script>alert('Data berhasil disimpan');window.location='siswa.php';</script>";
    }
    ?>
  </div>
</div>

</body>
</html>