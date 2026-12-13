<?php
class siswa{
    public $nama, $kelas;

    public function __construct($nama, $kelas)
    {
        $this->nama = $nama;
        $this->kelas = $kelas;
    }

    public function tampilkanData()
    {
        echo "<h3>Data Siswa</h3>";
        echo "Nama: $this->nama<br>";
        echo "Kelas: $this->kelas<br>";
    }
}


class Absensi extends siswa
{
    public $kehadiran;

    public function __construct($nama, $kelas, $kehadiran)
    {
        parent::__construct($nama, $kelas);
        $this->kehadiran = $kehadiran;
    }

    public function tampilkanData()
    {
        echo "<h3>Data Absensi</h3>";
        echo "Nama: $this->nama<br>";
        echo "Kelas: $this->kelas<br>";
        echo "Kehadiran: $this->kehadiran<br>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Form Absensi</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <h2>Form Absensi Siswa</h2>
    <form action="" method="post">
        <table>
            <tr>
                <td>Nama: <input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Kelas: <input type="text" name="kelas" required></td>
            </tr>
            <tr>
                <td>Kehadiran:
                    <select name="kehadiran" class="opsi">
                        <option value="hadir">HADIR</option>
                        <option value="izin">IZIN</option>
                        <option value="sakit">SAKIT</option>
                        <option value="alfa">ALFA</option>
                    </select>
                </td>
            </tr>
        </table>
        <input type="submit" name="absen" value="Absen" />
    </form>
    <?php
    if (isset($_POST['kirim'])) {
        $absen = new Absensi($_POST['nama'], $_POST['kelas'], $_POST['kehadiran']);
        $absen->tampilkanData();
    }
    ?>
</body>

</html>