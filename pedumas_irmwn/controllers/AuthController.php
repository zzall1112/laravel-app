<?php
require_once '../models/User.php';

class AuthController {
    public function login($data) {
        // Ambil data dari db_pedumas.json atau database
        $dbData = file_get_contents('../db_pedumas.json');
        $users = json_decode($dbData, true)['users'] ?? [];

        // Logika autentikasi...
        // Jika berhasil, kirim response JSON
        echo json_encode(["message" => "Login berhasil"]);
    }
}