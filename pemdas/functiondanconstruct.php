<?php



class Mobil {

 public $merk;

public $warna;

// Konstruktor

public function __construct($merk, $warna) {

$this->merk = $merk;

$this->warna = $warna;

}

}

$mobilSaya = new Mobil("Toyota", "Merah");

echo $mobilSaya->warna;

?>