<?php

// Kelas Induk (Parent Class)

class Hewan {

public $nama;

public function __construct($nama) {

$this->nama;

}

public function makan() {

echo "{$this->nama} arya ingin makan.<br>";

}

// Kelas Anak (Child Class) mewarisi dari Hewan class Kucing extends Hewan {

public function bersuara() {

echo "{$this->nama} berkata: wukwuk!<br>";

}

}

// Membuat objek dari kelas Kucing

$kucing1 = new Hewan("arya");

// Memanggil method dari kelas induk dan kelas anak

$kucing1->makan();

// Dipanggil dari class Hewan

$kucing1->bersuara();

?>