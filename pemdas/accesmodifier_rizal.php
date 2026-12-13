 <?php

 // Definisikan kelas Mobil
 class Handphone {
 // Properti
 public $merk;

public $warna;

public $tahun;

// Konstruktor untuk inisialisasi properti

public function __construct($merk, $warna, $tahun) {

$this->merk = $merk;

$this->warna = $warna;

$this->tahun = $tahun;

}

// Metode untuk menampilkan info mobil

public function infoMobil() {

echo "Merk: {$this->merk} <br>";

echo "Warna: {$this->warna} <br>";

echo "Tahun: {$this->tahun} <br>";

}

}

// Membuat objek dari kelas Mobil

$mobilSaya = new Handphone("samsung", "hitam", 2021);

// Menampilkan informasi mobil

$mobilSaya->infoMobil();

// Mengubah warna mobil secara langsung

$mobilSaya->warna = "merah";

// Menampilkan informasi mobil setelah mengubah warna

echo "<br>Setelah mengubah warna:<br>";

$mobilSaya->infoMobil()

?>

