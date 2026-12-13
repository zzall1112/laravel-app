<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<link rel="stylesheet" href="assets/css/style.css">
<body class="bg-gray-100">

<div class="container mx-auto mt-10">
  <h2 class="text-2xl font-bold mb-4">📘 Data Siswa</h2>
  <a href="tambah_siswa.php" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow mb-4 inline-block">+ Tambah Siswa</a>

  <div class="overflow-x-auto bg-white rounded-xl shadow">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-blue-600 text-white">
          <th class="py-3 px-4">No</th>
          <th class="py-3 px-4">Nama</th>
          <th class="py-3 px-4">Kelas</th>
          <th class="py-3 px-4">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no=1;
        $query = mysqli_query($conn, "SELECT * FROM siswa");
        while($row = mysqli_fetch_assoc($query)) {
          echo "<tr class='border-b hover:bg-gray-50'>
                  <td class='py-2 px-4'>".$no++."</td>
                  <td class='py-2 px-4'>".$row['nama']."</td>
                  <td class='py-2 px-4'>".$row['kelas']."</td>
                  <td class='py-2 px-4'>
                    <a href='edit_siswa.php?id=".$row['id']."' class='bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md'>Edit</a>
                    <a href='hapus_siswa.php?id=".$row['id']."' onclick='return confirm(\"Yakin hapus?\")' class='bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md'>Hapus</a>
                  </td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>