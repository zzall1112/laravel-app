

<?php

$nama=$_POST['nama'];
$kelas=$_POST['kelas'];
$jk=$_POST['jk'];
$alamat=$_POST['alamat'];
$hobi=$_POST['hobi'];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<link rel="stylesheet" href="styleproses.css">
<a></a>

<body>
    <div class="box">
        <h1>DATA SISWA</h1>
        <td>Nama:</td>
        <tr><?=$nama?></tr><br>
        <td>Kelas:</td>
        <tr><?=$kelas?></tr><br>
        <td>Jenis Kelamin:</td>
        <tr><?=$jk?></tr><br>
        <td>Alamat:</td>
        <tr><?=$alamat?></tr><br>
        <td>Hobby:</td>
        <tr><?=$hobi?></tr>


    </div>
    
</body>
</html>
