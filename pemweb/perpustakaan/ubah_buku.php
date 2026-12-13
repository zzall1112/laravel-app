<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="vimport" content="width=device-width,initial-scale=1.0" />

  <style>
    /* Reset dasar */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    /* Header dan Navugasi */
    header {
      background-color: #ff00bfcd;
      color: white;
      padding: 20px 0;
      text-align: center;
    }

    header h1 {
      margin-bottom: 5px;
    }

    nav ul {
      list-style: none;
      display: flex;
      justify-content: center;
      background-color: #ca7ebb;
      align-items: center;
      height: 50px;
    }

    nav ul li {
      margin: 0 30px;
    }

    nav ul li a {
      color: black;
      text-decoration: none;
      padding: 10px;
      display: black;
    }

    nav ul li a:hover {
      background-color: #ff00bf;
      border-radius: 5px;
    }

    /* Konten Utama */
    main {
      max-width: 1000px;
      margin: auto;
      padding: 20px;
    }

    /* Kontainer Flex untuk dua box */
    #row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: space-between;
    }

    .konten1,
    .profil {
      flex: 1;
      min-width: 300px;
      background-color: #fc00ce76;
      padding: 30px;
      text-align: center;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    .program {
      background-color: #fc00ce76;
      padding: 30px;
      text-align: center;
      list-style: none;
      margin-top: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    ul {
      list-style-type: none;
      padding-left: 20px;
    }

    /* Footer */
    footer {
      background-color: #ff00bfcd;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 200px;
    }

    /* Input form */
    input[type="text"],
    input[type="password"],
    select,
    textarea {
      width: 100%;
      padding: 12px;
      border: 2px solid #ff99cc;
      border-radius: 8px;
      background-color: #fff0f8;
      margin-bottom: 18px;
      transition: all 0.3s ease;
      font-size: 16px;
    }

    .container {
      background-color: #fff7fa;
      padding: 40px 50px;
      border-radius: 16px;
      box-shadow: 0 6px 12px rgba(255, 0, 127, 0.15);
      width: 360px;
      border: 2px dashed #ff99cc;
      margin: auto;
    }

    /* Tombol */
    input[type="submit"],
    input[type="reset"] {
      width: 48%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      background-color: pink;
      color: white;
      font-size: 16px;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }
  </style>
</head>

<body>
  <header>
    <h1>Selamat Datang di Website Kami</h1>
    <nav>
      <ul>
        <li><a href="beranda.html">Beranda</a></li>
        <li><a href="data_buku.php">Data Buku</a></li>
        <li><a href="data_petugas.php">Data petugas</a></li>
        <li><a href="">Data Siswa</a></li>
        <li><a href="data_peminjaman">Data Peminjaman</a></li>
        <li><a href="katalog_buku.html">Katalog Buku</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>
  <h2 align="center">FORM UBAH BUKU</h2>
  <div class="container">
    <?php
    $id = $_GET['id_buku'];
    $query = mysqli_query($koneksi, "SELECT * FROM data_buku WHERE id_buku = '$id'");
    while ($data = mysqli_fetch_assoc($query)) {
      ?>
      <form action="crud_data-buku.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_buku" value="<?php echo $data['id_buku']; ?>">
        <div class="row">
        <div class="col-25">
          <label>Judul Buku </label>
        </div>
        <div class="col-75">
          <input type="text" name="judul_buku"  value="<?php echo $data['judul_buku']; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-25">
          <label>Nama Rak </label>
        </div>
        <div class="col-75">
          <select name="nama_rak"  value="<?php echo $data['nama_rak']; ?>">
            <option value="A-001">A-001</option>
            <option value="A-002">A-002</option>
            <option value="A-003">A-003</option>
            <option value="A-004">A-004</option>
            <option value="A-005">A-005</option>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-25">
          <label>Nama Kategori </label>
        </div>
        <div class="col-75">
          <select name="nama_kategori"  value="<?php echo $data['nama_kategori']; ?>">
            <option value="fiksi">Fiksi</option>
            <option value="non-fiksi">Non-Fiksi</option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="col-25">
          <label>Penulis </label>
        </div>
        <div class="col-75">
          <input type="text" name="penulis"  value="<?php echo $data['penulis']; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-25">
          <label>Penerbit </label>
        </div>
        <div class="col-75">
          <input type="text" name="penerbit"  value="<?php echo $data['penerbit']; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-25">
          <label for="Cover Buku">Cover Buku</label>
        </div>
        <div class="col-75">
          <input type="file" name="gambar" acept="image/*" value="">
        </div>
      </div>

      <br>
      <div class="row">
        <br>
        <div class="row">
          <input type="submit" class="tombol" value="SIMPAN" name="btnUbah">
          <input type="reset" value="Reset">
        </div>
      </form>
    <?php } ?>
  </div>
  <footer>
    <p> &copy; 2025 SMK INFORMARIKA SUMEDANG </p>
  </footer>

  
</body>

</html>