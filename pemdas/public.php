<?php
class Mobil {

    public $warna = "Merah";
    
    public function jalan() {
    
    echo "Mobil berjalan\n";
    
    }
    
    }
    
    $mobil = new Mobil();
    
    echo $mobil->warna;
    
    // Output: Merah
    
    $mobil->jalan();
?>