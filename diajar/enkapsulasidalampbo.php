<?php
class Mobil {
    private $kecepatan;

    // Setter untuk mengatur kecepatan
    public function setKecepatan($kecepatan) {
        $this->kecepatan = $kecepatan;
    }

    // Getter untuk mendapatkan kecepatan
    public function getKecepatan() {
        return "Kecepatan mobil : " . $this->kecepatan . "100 km/jam";
    }
}

// Membuat objek
$mobil = new Mobil();
$mobil->setKecepatan(100);
echo $mobil->getKecepatan(); // Output: Kecepatan mobil : 100 km/jam
?>