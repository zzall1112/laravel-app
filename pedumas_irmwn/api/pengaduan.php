<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';
require_once '../controllers/PengaduanController.php';

$pengaduanController = new PengaduanController();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $pengaduanController->getAll();
        break;
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        $pengaduanController->create($data);
        break;
    default:
        http_response_code(405);
        echo json_encode(["message" => "Method tidak diizinkan."]);
        break;
}