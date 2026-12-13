<?php
// Interface
interface KendaraanInterface {
    public function nyalakanMesin();
}

// Abstract class
abstract class Kendaraan implements KendaraanInterface {
    protected $merk;
    protected $warna;

    public function __construct($merk, $warna) {
        $this->merk = $merk;
        $this->warna = $warna;
    }

    // Method abstract harus diimplementasi oleh kelas turunan
    abstract public function info();

    // Method umum
    protected function deskripsi() {
        return "Merk:$this->merk Warna:$this->warna";
    }
}

// Class turunan
class Motor extends Kendaraan {
    private $tipe;

    public function __construct($merk, $warna, $tipe) {
        parent::__construct($merk, $warna);
        $this->tipe = $tipe;
    }

    // Implementasi method abstract
    public function info() {
        return $this->deskripsi() . "Tipe:$this->tipe";
    }

    // Implementasi interface
    public function nyalakanMesin() {
      return "Mesin Yamaha dinyalakan.";
    }
}

// Pemakaian
$motor = new Motor(merk:"Yamaha<br>",warna:"Biru<br>",tipe: "Sport<br>");
echo $motor->info();            // Output: Merk: Yamaha, Warna: Biru, Tipe: Sport
echo "\n";
echo $motor->nyalakanMesin();   // Output: Mesin Yamaha dinyalakan.
?>