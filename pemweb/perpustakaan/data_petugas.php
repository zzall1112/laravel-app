<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8"/>
    <meta name="vimport" content="width=device-width,initial-scale=1.0"/>

 <style>
   /* Reset dasar */
   * { 
     margin: 0;
     padding: 0;
     box-sizing: border-box;
   }
   body {
     font-family: 'Segoe UI',sans-serif;
     background-color:#f9f9f9 ;
     color:#333;
   }
   /* Header dan Navugasi */
   header {
     background-color: #ff00bfcd;
     color:white;
     padding:20px 0;
     text-align: center;
   }
   header h1 {
     margin-bottom:5px;
   }
   nav ul {
     list-style:none;
     display: flex;
     justify-content:center;
     background-color: #ca7ebb;
    align-items: center;
    height: 50px;
   }
   nav ul li {
     margin:0 30px;
   }
   nav ul li a {
     color: black;
     text-decoration: none;
     padding:10px;
     display: black;
   }
   nav ul li a:hover {
     background-color: #ff00bf;
     border-radius: 5px;
   }
   /* Konten Utama */
   main {
     max-width:1000px;
     margin:auto;
     padding:20px;
   }
   /* Kontainer Flex untuk dua box */
   #row {
     display:flex;
     flex-wrap: wrap;
     gap:20px;
     justify-content: space-between;
   }
   .konten1,
   .profil {
     flex:1;
     min-width:300px;
     background-color: #fc00ce76;
     padding:30px;
     text-align:center;
     border-radius:10px;
     box-shadow:0 0 10px rgba(0,0,0,0.05);
   }
   .program {
     background-color: #fc00ce76;
     padding:30px;
     text-align:center;
     list-style:none;
     margin-top:30px;
     border-radius:10px;
     box-shadow:0 0 10px rgba(0, 0, 0,0.05);
   }
   ul {
     list-style-type:none;
     padding-left:20px;
   }
   /* Footer */
   footer {
     background-color: #ff00bfcd;
     color:white;
     text-align: center;
     padding:20px;
     margin-top:190px;
   }

   /* ====== Gaya Umum ====== */


/* ====== Gaya Tabel ====== */
table {
  width: 100%;
  border-collapse: collapse;
  background-color: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(255, 105, 180, 0.2);
}

/* ====== Header Tabel ====== */
thead {
  background-color: #ff99cc;
  color: white;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

th, td {
  padding: 14px 18px;
  text-align: left;
}

/* ====== Baris Data ====== */
tbody tr:nth-child(even) {
  background-color: #ffe6f2;
}

tbody tr:nth-child(odd) {
  background-color: #fff;
}

/* ====== Efek Hover ====== */
tbody tr:hover {
  background-color: #ffb6d9;
  transition: background-color 0.3s ease;
}

/* ====== Border ====== */
th, td {
  border-bottom: 1px solid #f5b6d5;
}

/* ====== Kolom Gambar & Aksi ====== */
td:nth-child(7), td:nth-child(8) {
  text-align: center;
}

/* ====== Judul Halaman ====== */
h2 {
  text-align: center;
  color: #ff66b2;
  margin-bottom: 20px;
}

input[type=submit] {
margin: 10px;
background-color: pink;
color: white;
border-radius: 3px;
border: pink;
padding: 10px;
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
          <li><a href="galeri.html">Data Siswa</a></li>
          <li><a href="data_peminjaman">Data Peminjaman</a></li>
           <li><a href="katalog_buku.html">Katalog Buku</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </nav>
    </header>
    <h2 align="center">DATA PETUGAS</h2>
     <a href="input_petugas.php"><input type="submit" value="TAMBAH"></a>
     <a href="cetak_laporan_petugas.php"><input type="submit" value="PRINT"></a>
     <a href="unduh_laporan_petugas.php"><input type="submit" value="DOWNLOAD"></a>
     
       <table>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Petugas</th>
      <th>Alamat</th>
      <th>Username</th>
      <th>Password</th>
      <th>Level</th>
      <th>Aksi</th>
    </tr>
  </thead>

  <tbody>
    <?php
    $no = 1;
    $tampil = mysqli_query($koneksi, "SELECT * FROM petugas ORDER BY id DESC");
    while ($data = mysqli_fetch_assoc($tampil)) :
    ?>

      <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['nama_petugas']; ?></td>
        <td><?php echo $data['alamat']; ?></td>
        <td><?php echo $data['username']; ?></td>
        <td><?php echo $data['password']; ?></td>
        <td><?php echo $data['level']; ?></td>
        <td>
          <a href="images/<?php echo $data ['foto'];?>">
            <img src="images/<?php echo $data ['foto'];?> " width="200px" height="200px"alt="">
          </a>
        <a href="ubah_petugas.php?id=<?php echo $data['id']; ?> " class="tombol">Ubah</a>
        <a class="tombol" href="hapus_petugas.php?id=<?php echo $data['id']; ?>"
        onclick="return confirm('Yakin akan menghapus Data?')"> Hapus</a>
    </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<footer>
      <p> &copy; 2025 SMK INFORMARIKA SUMEDANG </p>
    </footer>
  </body>
</html>
