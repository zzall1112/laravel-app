<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Web Kelas Modern</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<!-- Navbar -->
<nav class="bg-blue-600 text-white shadow">
  <div class="container mx-auto flex justify-between items-center p-4">
    <a href="index.php" class="text-xl font-bold">Web Kelas</a>
    <div>
      <a href="siswa.php" class="px-3 py-2 hover:bg-blue-700 rounded">Data Siswa</a>
      <a href="tambah_siswa.php" class="px-3 py-2 hover:bg-blue-700 rounded">Tambah Siswa</a>
    </div>
  </div>
</nav>

<!-- Hero -->
<div class="container mx-auto mt-10">
  <div class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white rounded-2xl shadow-lg p-10 text-center">
    <h1 class="text-4xl font-extrabold mb-4">Selamat Datang di Web Kelas</h1>
    <p class="text-lg mb-6">Kelola data siswa dengan tampilan modern berbasis Tailwind CSS.</p>
    <a href="siswa.php" class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-full shadow hover:scale-105 transition">Lihat Data Siswa</a>
  </div>
</div>

</body>
</html>