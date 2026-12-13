<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $id = isset($_GET['id']) ? intval($_GET['id']) : null;

        if ($method === 'GET') {
            $users = $this->userModel->getAll();
            $this->response(200, true, 'Data user berhasil diambil', $users);
        } else if ($method === 'DELETE') {
            if (!$id) $this->response(400, false, 'ID user dibutuhkan pada parameter URL');
            $deleted = $this->userModel->delete($id);
            if ($deleted) {
                $this->response(200, true, 'User berhasil dihapus', $deleted);
            } else {
                $this->response(404, false, 'User tidak ditemukan');
            }
        } else {
            $this->response(405, false, 'Method tidak diizinkan');
        }
    }

    private function response($code, $success, $message, $data = null) {
        http_response_code($code);
        $res = ['success' => $success, 'status' => $code, 'message' => $message];
        if ($data !== null) $res['data'] = $data;
        echo json_encode($res);
        exit();
    }
}