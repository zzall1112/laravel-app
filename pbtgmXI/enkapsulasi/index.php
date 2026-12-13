<?php
class NilaiSiswa {
    // Atribut private
    private $nama;
    private $mapel;
    private $nilai;

    // Setter untuk nama
    public function setNama($nama) {
        $this->nama = $nama;
    }

    // Setter untuk mapel
    public function setMapel($mapel) {
        $this->mapel = $mapel;
    }

    // Setter untuk nilai dengan validasi (0-100)
    public function setNilai($nilai) {
        if ($nilai >= 0 && $nilai <= 100) {
            $this->nilai = $nilai;
        } else {
            echo "Nilai harus antara 0 sampai 100.<br>";
        }
    }

    // Method untuk menentukan predikat berdasarkan nilai
    public function getPredikat() {
        if ($this->nilai >= 85) {
            return "A";
        } elseif ($this->nilai >= 70) {
            return "B";
        } elseif ($this->nilai >= 55) {
            return "C";
        } else {
            return "D";
        }
    }

    // Method untuk menampilkan info data siswa
    public function infoNilai() {
        echo "Nama: " . $this->nama . "<br>";
        echo "Mapel: " . $this->mapel . "<br>";
        echo "Nilai: " . $this->nilai . "<br>";
        echo "Predikat: " . $this->getPredikat() . "<br><br>";
    }
}

// Membuat objek dan memasukkan data sesuai studi kasus

$siswa1 = new NilaiSiswa();
$siswa1->setNama("Latifah");
$siswa1->setMapel("PBTGM");
$siswa1->setNilai(50);

$siswa2 = new NilaiSiswa();
$siswa2->setNama("Hitto");
$siswa2->setMapel("Kewirausahaan");
$siswa2->setNilai(72);

// Menampilkan data siswa
$siswa1->infoNilai();
$siswa2->infoNilai();
?>