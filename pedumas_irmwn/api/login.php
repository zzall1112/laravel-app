<?php
// Izinkan akses API (CORS) & format JSON
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// Hubungkan ke Config & Controller
require_once '../config/database.php';
require_once '../controllers/AuthController.php';

// Inisialisasi Controller
$authController = new AuthController();

// Ambil data yang dikirim dari Postman (Body -> raw -> JSON)
$data = json_decode(file_get_contents("php://input"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->login($data);
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan. Gunakan POST."]);
}