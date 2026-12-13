<?php

$host = getenv('EVOTING_DB_HOST') ?: '127.0.0.1';
$port = getenv('EVOTING_DB_PORT') ?: '3306';
$dbname = getenv('EVOTING_DB_NAME') ?: 'evoting_osis';
$username = getenv('EVOTING_DB_USER') ?: 'root';
$password = getenv('EVOTING_DB_PASSWORD');
$password = $password === false ? '' : $password;

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    die('Koneksi database gagal. Pastikan server MySQL aktif, database sudah diimpor, dan pengaturan koneksi pada config/database.php atau variabel EVOTING_DB_* sudah benar.');
}