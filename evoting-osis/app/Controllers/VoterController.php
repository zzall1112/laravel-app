<?php
declare(strict_types=1);

require_once __DIR__ . '/../Core/Controller.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/ModelAuth.php';
require_once dirname(__DIR__) . '/Models/ModelPengaturan.php';

class VoterController extends Controller
{
    private $pdo;
    private ModelAuth $authModel;
    private ModelPengaturan $pengaturanModel;

    public function __construct()
    {
        global $pdo;

        if (!($pdo instanceof PDO)) {
            throw new RuntimeException('Koneksi database tidak tersedia.');
        }

        $this->pdo = $pdo;
        $this->authModel = new ModelAuth($this->pdo);
        $this->pengaturanModel = new ModelPengaturan($this->pdo);
    }

    public function showLoginPemilih(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->view('auth/login_pemilih', [
            'votingAktif' => $this->pengaturanModel->isVotingActive(),
        ]);
    }

    public function showProfile(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['pemilih_id']) || ($_SESSION['role'] ?? '') !== 'pemilih') {
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        $pemilih = $this->authModel->findVoterByNis((string) ($_SESSION['pemilih_nis'] ?? ''));
        if (!$pemilih || (int) $pemilih['id'] !== (int) $_SESSION['pemilih_id']) {
            unset(
                $_SESSION['pemilih_id'],
                $_SESSION['pemilih_nis'],
                $_SESSION['pemilih_nama'],
                $_SESSION['pemilih_kelas'],
                $_SESSION['token_id'],
                $_SESSION['role']
            );
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        require dirname(__DIR__) . '/Views/voter/profil.php';
    }

    public function prosesLoginPemilih(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        if (!$this->pengaturanModel->isVotingActive()) {
            $_SESSION['error'] = 'Pemungutan suara saat ini ditutup oleh administrator.';
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        $nis = trim($_POST['nis'] ?? '');
        $token = trim($_POST['token'] ?? '');

        if ($nis === '' || $token === '') {
            $_SESSION['error'] = 'NIS dan kode token wajib diisi.';
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        try {
            $pemilih = $this->authModel->findVoterByNis($nis);

            if (!$pemilih) {
                $_SESSION['error'] = 'NIS tidak terdaftar atau belum memiliki token.';
                header('Location: index.php?route=/login_pemilih');
                exit;
            }

            if (!hash_equals((string) $pemilih['kode_token'], $token)) {
                $_SESSION['error'] = 'Kode Token tidak cocok. Silakan periksa kembali.';
                header('Location: index.php?route=/login_pemilih');
                exit;
            }

            if ($pemilih['status_token'] !== 'aktif') {
                $_SESSION['error'] = 'Token sudah tidak aktif atau telah digunakan.';
                header('Location: index.php?route=/login_pemilih');
                exit;
            }

            if ($pemilih['status_memilih'] === 'sudah') {
                $_SESSION['error'] = 'Anda sudah menggunakan hak pilih sebelumnya.';
                header('Location: index.php?route=/login_pemilih');
                exit;
            }

            // LOGIN BERHASIL - Set Session
            $_SESSION['pemilih_id'] = (int) $pemilih['id'];
            $_SESSION['pemilih_nis'] = $pemilih['nis'];
            $_SESSION['pemilih_nama'] = $pemilih['nama'];
            $_SESSION['pemilih_kelas'] = $pemilih['kelas'];
            $_SESSION['token_id'] = (int) $pemilih['token_id'];
            $_SESSION['role'] = 'pemilih';

            unset($_SESSION['error']);

            // Langsung arahkan ke halaman surat suara
            header('Location: index.php?route=/voting');
            exit;

        } catch (PDOException $e) {
            $_SESSION['error'] = 'Terjadi kesalahan sistem database.';
            header('Location: index.php?route=/login_pemilih');
            exit;
        }
    }
}
