<?php
// Kelas dengan enkapsulasi
class Baju {
    // Variabel private (terkapsulasi)
    private $merk;
    private $ukuran;

    // Konstruktor untuk menginisialisasi nilai
    public function __construct($merk, $ukuran) {
        $this->merk = $merk;
        $this->tahun = $ukuran;
    }

    // Metode getter untuk mendapatkan nilai merk
    public function getMerk() {
        return $this->merk;
    }

    // Metode setter untuk mengubah nilai merk
    public function setMerk($merk) {
        $this->merk = $merk;
    }

    // Metode getter untuk mendapatkan nilai tahun
    public function getUkuran() {
        return $this->ukuran;
    }

    // Metode setter untuk mengubah nilai tahun
    public function setUkuran($ukuran) {
        $this->ukuran = $ukuran;
    }

    // Metode untuk menampilkan informasi mobil
    public function tampilkanInfo() {
        echo "Merk Baju: " . $this->merk . "<br>";
        echo "Ukuran Baju: " . $this->ukuran. "<br>";
    }
}

// Membuat objek dari kelas Mobil
$baju1 = new Baju("IAMMARS",l);

// Menampilkan informasi mobil menggunakan metode
$baju1->tampilkanInfo();

// Mengubah merk dan tahun mobil menggunakan setter
$baju1->setMerk("iammars");
$baju1->setUkuran(XL);

// Menampilkan informasi mobil yang telah diubah
echo "<br>Setelah diubah:<br>";
$baju1->tampilkanInfo();
?>