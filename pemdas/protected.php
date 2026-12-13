<?php
class Orang {

    protected $nama = "Budi";
    
    protected function kenalan () {
    
    return "Halo, saya $this->nama";
    
    }
    
    }
    
    class Mahasiswa extends Orang {
    
    public function perkenalan () {
    
    return $this->kenalan();
    
    }
    
    }
    
    $mhs new Mahasiswa();
    
    echo $mhs->perkenalan();
    
    // Output: Halo, saya Budi
    
    // echo $mhs->kenalan();
    
    // ERROR! karena protected
?>