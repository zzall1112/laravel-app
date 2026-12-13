<?php

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

$root = dirname(__DIR__);

if (!defined('EVOTING_PUBLIC_URL')) {
    $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    define(
        'EVOTING_PUBLIC_URL',
        $scriptDirectory === '/' || $scriptDirectory === '.'
            ? ''
            : rtrim($scriptDirectory, '/')
    );
}

if (version_compare(PHP_VERSION, '8.1.0', '<') || !extension_loaded('pdo_mysql')) {
    http_response_code(500);
    $phpVersionSupported = version_compare(PHP_VERSION, '8.1.0', '>=');
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#172554">
        <title>Konfigurasi Server | E-Voting OSIS</title>
        <style>
            * { box-sizing: border-box; }
            body { margin: 0; padding: 24px; background: #f1f5f9; color: #1e293b; font: 16px/1.6 system-ui, sans-serif; }
            main { max-width: 640px; margin: 8vh auto; padding: 28px; border: 1px solid #e2e8f0; border-radius: 20px; background: #fff; box-shadow: 0 12px 30px #0f172a12; }
            h1 { margin-top: 0; color: #172554; font-size: 1.5rem; }
            li { margin: 8px 0; }
            code { padding: 2px 6px; border-radius: 5px; background: #f1f5f9; }
        </style>
    </head>
    <body>
        <main>
            <h1>Server belum siap menjalankan E-Voting OSIS</h1>
            <p>Periksa pengaturan PHP pada AWebServer:</p>
            <ul>
                <?php if (!$phpVersionSupported) { ?>
                    <li>Gunakan PHP 8.1 atau lebih baru (server saat ini menjalankan PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?>).</li>
                <?php } ?>
                <?php if (!extension_loaded('pdo_mysql')) { ?>
                    <li>Aktifkan ekstensi <code>PDO MySQL</code> (<code>pdo_mysql</code>).</li>
                <?php } ?>
            </ul>
            <p>Setelah pengaturan diubah, mulai ulang server lalu muat ulang halaman ini.</p>
        </main>
    </body>
    </html>
    <?php
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once $root . '/app/Core/helpers.php';

$route = isset($_GET['route'])
    ? '/' . trim($_GET['route'], '/')
    : '/';

switch ($route) {

    // =========================
    // BERANDA
    // =========================
    case '/':
        require $root . '/app/Views/auth/beranda.php';
        break;

    // =========================
    // LOGIN PEMILIH
    // =========================
    case '/login_pemilih':
        require_once $root . '/app/Controllers/VoterController.php';

        $controller = new VoterController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->prosesLoginPemilih();
        } else {
            $controller->showLoginPemilih();
        }
        break;

    // =========================
    // LOGIN ADMIN
    // =========================
    case '/login_admin':
        require_once $root . '/app/Controllers/AuthController.php';

        $controller = new AuthController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->prosesLoginAdmin();
        } else {
            $controller->showLoginAdmin();
        }
        break;

    // =========================
    // DASHBOARD ADMIN
    // =========================
    case '/admin':
        if (
            !isset($_SESSION['admin_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        require_once $root . '/app/Controllers/AdminController.php';

        $controller = new AdminController();

        if (method_exists($controller, 'index')) {
            $controller->index();
        } elseif (method_exists($controller, 'dashboard')) {
            $controller->dashboard();
        } else {
            http_response_code(500);
            echo 'AdminController belum memiliki method index() atau dashboard().';
        }
        break;

    // =========================
    // DATA KANDIDAT
    // =========================
    case '/admin/kandidat':
        if (
            !isset($_SESSION['admin_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        require_once $root . '/app/Controllers/KandidatController.php';

        $controller = new KandidatController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $aksi = $_POST['aksi'] ?? '';

            if ($aksi === 'tambah') {
                $controller->store();
            } elseif ($aksi === 'edit') {
                $controller->update();
            } elseif ($aksi === 'hapus') {
                $controller->delete();
            } else {
                http_response_code(400);
                echo 'Aksi kandidat tidak valid.';
            }
        } else {
            $controller->index();
        }
        break;

    // =========================
    // FORM TAMBAH KANDIDAT
    // =========================
    case '/admin/kandidat/tambah':
        if (
            !isset($_SESSION['admin_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        require_once $root . '/app/Controllers/KandidatController.php';

        $controller = new KandidatController();
        $controller->create();
        break;

    // =========================
    // FORM EDIT KANDIDAT
    // =========================
    case '/admin/kandidat/edit':
        if (
            !isset($_SESSION['admin_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        require_once $root . '/app/Controllers/KandidatController.php';

        $controller = new KandidatController();
        $controller->edit();
        break;

    // =========================
    // DATA SISWA
    // =========================
    case '/admin/siswa':
        if (
            !isset($_SESSION['admin_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        require_once $root . '/app/Controllers/SiswaController.php';

        $controller = new SiswaController();
        $controller->index();
        break;

    // =========================
    // TOKEN VOTING
    // =========================
    case '/admin/token':
        if (
            !isset($_SESSION['admin_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        require_once $root . '/app/Controllers/TokenController.php';

        $controller = new TokenController();
        if (method_exists($controller, 'index')) {
            $controller->index();
        } else {
            require $root . '/app/Views/admin/token.php';
        }
        break;

    // =========================
    // HASIL VOTING
    // =========================
    case '/admin/hasil':
        if (
            !isset($_SESSION['admin_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        require_once $root . '/app/Controllers/HasilController.php';

        $controller = new HasilController();
        if (method_exists($controller, 'index')) {
            $controller->index();
        } else {
            require $root . '/app/Views/admin/hasil.php';
        }
        break;

    // =========================
    // PENGATURAN
    // =========================
    case '/admin/pengaturan':
        if (
            !isset($_SESSION['admin_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        require_once $root . '/app/Controllers/PengaturanController.php';

        $controller = new PengaturanController();
        if (method_exists($controller, 'index')) {
            $controller->index();
        } else {
            require $root . '/app/Views/admin/pengaturan.php';
        }
        break;

    // =========================
    // LOGOUT ADMIN
    // =========================
    case '/logout_admin':
        require_once $root . '/app/Controllers/AuthController.php';

        $controller = new AuthController();
        $controller->logoutAdmin();
        break;

    // =========================
    // HALAMAN VOTING SISWA
    // =========================
    case '/voting':
        require_once $root . '/app/Controllers/VotingController.php';

        $controller = new VotingController();
        $controller->index();
        break;

    // =========================
    // PROFIL PEMILIH
    // =========================
    case '/profil':
        require_once $root . '/app/Controllers/VoterController.php';

        $controller = new VoterController();
        $controller->showProfile();
        break;

    // =========================
    // PROSES SUBMIT VOTING SISWA
    // =========================
    case '/voter/submit':
        require_once $root . '/app/Controllers/VotingController.php';

        $controller = new VotingController();
        if (method_exists($controller, 'submit')) {
            $controller->submit();
        } else {
            http_response_code(500);
            echo 'Method submit() belum dibuat di VotingController.';
        }
        break;

    // =========================
    // HALAMAN SELESAI VOTING
    // =========================
    case '/selesai':
        require_once $root . '/app/Views/voter/selesai.php';
        break;

    // =========================
    // LOGOUT SISWA
    // =========================
    case '/logout':
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION['pemilih_id']);
        unset($_SESSION['pemilih_nis']);
        unset($_SESSION['pemilih_nama']);
        unset($_SESSION['pemilih_kelas']);
        unset($_SESSION['token_id']);
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'pemilih') {
            unset($_SESSION['role']);
        }

        header('Location: index.php?route=/login_pemilih');
        exit;
        break;

    default:
        http_response_code(404);
        echo 'Halaman tidak ditemukan.';
        break;
}