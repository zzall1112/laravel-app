<?php
interface Kendaraan {
    public function jalankan();
}

class Mobil implements Kendaraan {
    public function jalankan() {
        return "Mobil sedang dijalankan.";
    }
}

$mobil = new Mobil();
echo $mobil->jalankan(); // Output: Mobil sedang dijalankan.
?>