<?php
interface Kendaraan {

public function nyalakan();

public function matikan();

}

class Motor implements Kendaraan {

public function nyalakan() {

echo "Motor dinyalakan\n";

}

public function matikan() {

echo "Motor dimatikan\n";

}

}

$vario = new Motor();

$vario->nyalakan();

// Output: Motor dinyalakan

$vario->matikan();

// Output: Motor dimatikan
?>