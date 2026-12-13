<?php
include "../../config/koneksi.php";

header('Content-Type: application/json');

$term = isset($_GET['term']) ? mysqli_real_escape_string($conn, $_GET['term']) : '';
$result = [];

$query = mysqli_query($conn, "
    SELECT id_siswa, nisn, nama 
    FROM siswa 
    WHERE nisn LIKE '%$term%' OR nama LIKE '%$term%' 
    LIMIT 10
");

if (!$query) {
    echo json_encode(["error" => mysqli_error($conn)]);
    exit;
}

while ($row = mysqli_fetch_assoc($query)) {
    $result[] = [
        'label' => $row['nisn'] . ' - ' . $row['nama'],
        'value' => $row['nama'],
        'id_siswa' => $row['id_siswa']
    ];
}

echo json_encode($result);
?>