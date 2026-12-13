<?php
class Siswa {
    // atribut dibuat private
    private $nama;
    private $kelas;
    private $kehadiran;

    // constructor
    public function __construct($nama, $kelas, $kehadiran){
        $this->setNama($nama);
        $this->setKelas($kelas);
        $this->setKehadiran($kehadiran);
    }

    // Setter & Getter untuk nama
    public function setNama($nama){
        $this->nama = htmlspecialchars($nama); // mencegah script injection
    }
    public function getNama(){
        return $this->nama;
    }

    // Setter & Getter untuk kelas
    public function setKelas($kelas){
        $this->kelas = htmlspecialchars($kelas);
    }
    public function getKelas(){
        return $this->kelas;
    }

    // Setter & Getter untuk kehadiran
    public function setKehadiran($kehadiran){
        $opsi = ["hadir","izin","sakit","alfa"];
        if(in_array(strtolower($kehadiran), $opsi)){
            $this->kehadiran = $kehadiran;
        } else {
            $this->kehadiran = "tidak valid";
        }
    }
    public function getKehadiran(){
        return $this->kehadiran;
    }

    // method tampilkan absensi
    public function tampilkanAbsensi(){
        echo "<h3>DATA ABSENSI</h3>";
        echo "Nama: " . $this->getNama() . "<br>";
        echo "Kelas: " . $this->getKelas() . "<br>";
        echo "Kehadiran: " . strtoupper($this->getKehadiran()) . "<br>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Absensi</title>
</head>
<link rel="stylesheet" href="style.css">
 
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
        <input type="submit" name="absen" value="Absen">
    </form>
    <div class="otput">
    <?php
    if (isset($_POST['absen'])) {
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $kehadiran = $_POST['kehadiran'];

        $absen = new Siswa($nama, $kelas, $kehadiran);
        $absen->tampilkanAbsensi();
    }
    ?>

    </div>
</body>
</html>
