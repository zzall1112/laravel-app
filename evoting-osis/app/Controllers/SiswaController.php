<?php

require_once dirname(__DIR__) . '/Core/Controller.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/ModelSiswa.php';

class SiswaController extends Controller
{
    private $pdo;
    private ModelSiswa $model;

    public function __construct()
    {
        global $pdo;

        if (!isset($pdo) || !($pdo instanceof PDO)) {
            throw new RuntimeException('Koneksi database PDO tidak tersedia.');
        }

        $this->pdo = $pdo;
        $this->model = new ModelSiswa($this->pdo);
    }

    private function pastikanAdmin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['admin_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf_siswa'])) {
            $_SESSION['csrf_siswa'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_siswa'];
    }

    private function prosesAksi(): void
    {
        $csrf = $_POST['csrf_token'] ?? '';
        if (
            !is_string($csrf) ||
            empty($_SESSION['csrf_siswa']) ||
            !hash_equals($_SESSION['csrf_siswa'], $csrf)
        ) {
            $_SESSION['flash_siswa'] = [
                'jenis' => 'danger',
                'pesan' => 'Sesi tidak valid atau telah kedaluwarsa. Muat ulang halaman dan coba lagi.',
            ];
            header('Location: index.php?route=/admin/siswa');
            exit;
        }

        try {
            if (($_POST['aksi'] ?? '') === 'hapus_siswa') {
                $id = filter_var($_POST['siswa_id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || $id < 1) {
                    throw new RuntimeException('ID siswa tidak valid.');
                }

                $this->model->deleteStudent((int) $id);
                $message = 'Data siswa dan token terkait berhasil dihapus. Jika siswa sudah memilih, suaranya juga dihapus dari hasil voting.';
                $type = 'success';
            } else {
                throw new RuntimeException('Aksi siswa tidak dikenal.');
            }
        } catch (Throwable $e) {
            $message = $e->getMessage();
            $type = 'danger';
        }

        $_SESSION['flash_siswa'] = ['jenis' => $type, 'pesan' => $message];
        header('Location: index.php?route=/admin/siswa');
        exit;
    }

    public function index()
    {
        $this->pastikanAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->prosesAksi();
        }

        $search = trim($_GET['q'] ?? '');
        $kelasFilter = trim($_GET['kelas'] ?? '');
        
        $siswa = $this->model->allWithToken($search, $kelasFilter);
        $daftarKelas = $this->model->classes();

        $namaAdmin = $_SESSION['admin_nama'] ?? $_SESSION['nama_admin'] ?? 'Administrator';
        $inisialAdmin = strtoupper(substr((string) $namaAdmin, 0, 1));
        $csrfToken = $this->csrfToken();
        $flash = $_SESSION['flash_siswa'] ?? null;
        unset($_SESSION['flash_siswa']);

        require dirname(__DIR__) . '/Views/admin/siswa.php';
    }
}
