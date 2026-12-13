<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "../config/database.php";

try {
    $result = mysqli_query($conn, "SELECT * FROM siswa");
    $dataSiswa = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $dataSiswa[] = $row;
    }

    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "message" => "Data siswa berhasil diambil",
        "data" => $dataSiswa
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>