<?php

require_once 'config/Database.php';
require_once 'app/controllers/SiswaController.php';

// Koneksi ke database
$database = new Database();
$db = $database->getConnection();

// Inisialisasi controller
$controller = new SiswaController($db);

// Routing sederhana
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

switch ($action) {

    case 'create':
        // Menampilkan form tambah siswa
        $controller->create();
        break;

    case 'store':
        // Menyimpan data siswa
        $controller->store();
        break;

    case 'edit':
        // Menampilkan form edit siswa
        $id = $_GET['id'];
        $controller->edit($id);
        break;

    case 'update':
        // Memperbarui data siswa
        $id = $_GET['id'];
        $controller->update($id);
        break;

    case 'delete':
        // Menghapus data siswa
        $id = $_GET['id'];
        $controller->destroy($id);
        break;

    default:
        // Menampilkan daftar siswa
        $controller->index();
        break;
}

?>