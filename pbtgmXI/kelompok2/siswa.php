<?php
class siswa {
    public $nama, $kelas;

    public function __construct($nama, $kelas){
        $this->nama = $nama;
        $this->kelas = $kelas;
    }

    public function infoSiswa() {
        return "Nama: $this->nama <br> Kelas: $this->kelas<br>";
    }
}

class Absensi extends siswa {
    public $kehadiran; 

    public function __construct($nama, $kelas, $kehadiran){
        parent::__construct($nama, $kelas);
        $this->kehadiran = $kehadiran;
    }

    public function tampilkanAbsensi() {
        echo "<h3>Data Absensi:</h3>";
        echo $this->infoSiswa();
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

    <div class="output">
        <?php
        if (isset($_POST['absen'])) {
            
            $absen = new Absensi($_POST['nama'], $_POST['kelas'], $_POST['kehadiran']);
            $absen->tampilkanAbsensi();
        }
        ?>
    </div>
</body>
</html>
