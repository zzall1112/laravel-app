<?php
abstract class Tumbuhan {
    abstract public function deskripsi();
}

class Lumut extends Tumbuhan {
    public function deskripsi() {
        echo "Lumut adalah tumbuhan tidak berpembuluh.<br>";
    }
}

class Paku extends Tumbuhan {
    public function deskripsi() {
        echo "Paku adalah tumbuhan berpembuluh dan berspora.<br>";
    }
}

class Mangga extends Tumbuhan {
    public function deskripsi() {
        echo "Mangga adalah tumbuhan berpembuluh dan berbiji.<br>";
    }
}

$tumbuhan = [new Lumut(), new Paku(), new Mangga()];
foreach ($tumbuhan as $t) {
    $t->deskripsi();
}
?>