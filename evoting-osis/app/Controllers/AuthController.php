<?php

require_once __DIR__ . '/../../config/database.php';
require_once dirname(__DIR__) . '/Models/ModelAuth.php';

class AuthController
{
    private $pdo;
    private ModelAuth $model;

    public function __construct()
    {
        global $pdo;

        if (!isset($pdo) || !($pdo instanceof PDO)) {
            throw new RuntimeException(
                'Koneksi PDO tidak tersedia dari config/database.php.'
            );
        }

        $this->pdo = $pdo;
        $this->model = new ModelAuth($this->pdo);
    }

    public function showLoginAdmin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require __DIR__ . '/../Views/auth/login_admin.php';
    }

    public function prosesLoginAdmin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $_SESSION['error'] = 'Username dan password wajib diisi.';
            header('Location: index.php?route=/login_admin');
            exit;
        }

        try {
            $admin = $this->model->login($username, $password);

            if (!$admin || ($admin['role'] ?? '') !== 'admin') {
                $_SESSION['error'] = 'Username atau password salah.';
                header('Location: index.php?route=/login_admin');
                exit;
            }

            // Regenerasi ID session setelah login berhasil.
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['admin_nama'] = $admin['nama'];
            $_SESSION['role'] = 'admin';

            unset($_SESSION['error']);

            header('Location: index.php?route=/admin');
            exit;

        } catch (PDOException $e) {
            error_log('Login admin gagal: ' . $e->getMessage());

            $_SESSION['error'] =
                'Login gagal karena terjadi masalah database.';

            header('Location: index.php?route=/login_admin');
            exit;
        }
    }

    public function logoutAdmin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: index.php?route=/login_admin');
        exit;
    }
}