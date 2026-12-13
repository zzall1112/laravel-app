<!DOCTYPE html>
<html>
<head>
  <title>Form Siswa</title>
  <link rel="stylesheet" href="style.css">
  <script>
    // Fungsi JavaScript untuk pop-up
    function konfirmasiSimpan(event) {
      // Tampilkan pop-up konfirmasi
      const konfirmasi = confirm("Apakah data sudah benar dan ingin disimpan?");
      if (!konfirmasi) {
        // Jika pengguna menekan 'Batal', hentikan pengiriman form
        event.preventDefault();
      } 
      
    }
  </script>
</head>

<body>
  <h2>FORMULIR DATA SISWA</h2>
  <form action="simpan_siswa.php" method="post" onsubmit="konfirmasiSimpan(event)">
    <table>
      <tr>
        <td><label>Nama:</label></td>
        <td><input type="text" name="nama" required></td>
      </tr>
      <tr>
        <td><label>Kelas:</label></td>
        <td>
          <select name="kelas" class="kelas" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="XI-RPL 1">XI-RPL 1</option>
            <option value="XI-RPL 2">XI-RPL 2</option>
            <option value="XI-RPL 3">XI-RPL 3</option>
            <option value="XI-RPL 4">XI-RPL 4</option>
            <option value="XI-RPL 5">XI-RPL 5</option>
            <option value="XI-RPL 6">XI-RPL 6</option>
            <option value="XI-RPL 7">XI-RPL 7</option>
            <option value="XI-RPL 8">XI-RPL 8</option>
            <option value="XI-RPL 9">XI-RPL 9</option>
          </select>
        </td>
      </tr>
      <tr>
        <td><label>Alamat:</label></td>
        <td><input type="text" name="alamat" required></td>
      </tr>
      <tr>
        <td><label>Jenis Kelamin:</label></td>
        <td>
          <input type="radio" name="jk" value="laki-laki" required> Laki-laki
          <input type="radio" name="jk" value="perempuan"> Perempuan
        </td>
      </tr>
      <tr>
        <td><label>Hobi:</label></td>
        <td>
          <input type="checkbox" name="hobi[]" value="badminton"> Badminton
          <input type="checkbox" name="hobi[]" value="olahraga"> Olahraga
        </td>
      </tr>
    </table>
    
    <input class="room" type="submit" value="Simpan">
  </form>

  <div>
    <h1 class="video">Contoh Video</h1>
    <video width="300" height="300" controls autoplay>
      <source src="media/izul.mp4" type="video/mp4">
    </video><br>

    <h1 class="poster">Poster</h1>
    <img src="media/pemrograman.jpg" alt="Poster Pemrograman" width="300">
  </div>
</body>
</html>
