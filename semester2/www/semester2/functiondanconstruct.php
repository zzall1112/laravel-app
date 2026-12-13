<?php



class Mobil {

 public $merk;

public $warna;

// Konstruktor

public function _ const($merk, $warna) {

$this->merk = $merk;

$this->warna = $warna;

}

}

$mobilSaya = new Mobil("Toyota", "Merah");

echo $mobilSaya->warna;

?>