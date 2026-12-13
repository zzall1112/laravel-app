<?php
class Manusia {

    public $nama;
    
    public function _construct($nama) {
    
    $this->nama = $nama;
    
    }
    
    public function sapa() {
    
    echo "Halo, saya $this->nama";
    
    }
    
    }
    
    Sorang new Manusia ("Rina"); 
    
    Sorang->sapa(); 
?>