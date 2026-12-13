<?php

// Kelas induk
class Hewan {
    public function bersuara() {
        return "Suara hewan";
    }
}

// Kelas anak: Kucing
class Kucing extends Hewan {
    public function bersuara() {
        return "Meong";
    }
}

// Kelas anak: Anjing
class Anjing extends Hewan {
    public function bersuara() {
        return "Guk guk";
    }
}

// Fungsi untuk menampilkan suara hewan (polimorfisme terjadi di sini)
function cetakSuara(Hewan $hewan) {
    echo $hewan->bersuara() . "<br>";
}

// Buat objek
$kucing = new Kucing();
$anjing = new Anjing();
$hewan = new Hewan();

// Panggil fungsi dengan berbagai objek
cetakSuara($kucing); // Output: Meong
cetakSuara($anjing); // Output: Guk guk
cetakSuara($hewan);  // Output: Suara hewan

?>
