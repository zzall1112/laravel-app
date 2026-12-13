<?php
$Nama="Rizal agung nugraha";
$nama="ivan";
$kontak = [
    "Rizal" => ["email" => "rizalagungnugraha@gmail.com", "phone" => "+6287835107357"],
    "vann" => ["email"=> "vann@gmail.com","phone"=>"+62823129914357"]
];
echo "Nama:$Nama<br>";
echo $kontak["Rizal"]["email"];
echo "<br>";
echo $kontak["Rizal"]["phone"];
echo "<br>";
echo "Nama:$nama<br>";
echo $kontak["vann"]["email"];
echo "<br>";
echo $kontak["vann"]["phone"];  
?>
