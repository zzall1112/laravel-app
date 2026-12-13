<?php
require_once __DIR__ . '/../models/Pengaduan.php';
class PengaduanController {
    private $model;
    public function __construct() { $this->model = new Pengaduan(); }
    public function handleRequest() {
        echo json_encode(["success" => true, "data" => $this->model->getAll()]);
    }
}