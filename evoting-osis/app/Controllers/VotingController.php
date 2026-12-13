<?php
declare(strict_types=1);

require_once __DIR__ . '/../Core/Controller.php';
require_once dirname(__DIR__) . '/Models/ModelKandidat.php';
require_once dirname(__DIR__) . '/Models/ModelSiswa.php';
require_once dirname(__DIR__) . '/Models/ModelSuara.php';
require_once dirname(__DIR__) . '/Models/ModelToken.php';
require_once dirname(__DIR__) . '/Models/ModelPengaturan.php';

// Pastikan file koneksi database dimuat jika belum
$configPath = dirname(__DIR__, 2) . '/config/database.php';
if (file_exists($configPath)) {
    require_once $configPath;
}

class VotingController extends Controller
{
    private $pdo;
    private ModelKandidat $kandidatModel;
    private ModelSiswa $siswaModel;
    private ModelSuara $suaraModel;
    private ModelToken $tokenModel;
    private ModelPengaturan $pengaturanModel;

    public function __construct()
    {
        global $pdo;

        if (!($pdo instanceof PDO)) {
            throw new RuntimeException('Koneksi database ($pdo) tidak ditemukan di config/database.php.');
        }

        $this->pdo = $pdo;
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->kandidatModel = new ModelKandidat($this->pdo);
        $this->siswaModel = new ModelSiswa($this->pdo);
        $this->suaraModel = new ModelSuara($this->pdo);
        $this->tokenModel = new ModelToken($this->pdo);
        $this->pengaturanModel = new ModelPengaturan($this->pdo);
    }

    /**
     * Tampilkan Halaman Surat Suara / Voting Pemilih
     */
    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Validasi Sesi Pemilih
        if (!isset($_SESSION['pemilih_id']) || ($_SESSION['role'] ?? '') !== 'pemilih') {
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        if (!$this->pengaturanModel->isVotingActive()) {
            $_SESSION['error'] = 'Pemungutan suara telah ditutup oleh administrator.';
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        $pemilihId = (int) $_SESSION['pemilih_id'];

        $siswa = $this->siswaModel->find($pemilihId);
        if (!$siswa) {
            throw new RuntimeException('Data pemilih tidak ditemukan.');
        }
        if ($siswa['status_memilih'] === 'sudah' || $this->suaraModel->hasVoted($pemilihId)) {
            $_SESSION['error'] = 'Anda sudah menggunakan hak pilih Anda.';
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        $dataKandidat = $this->kandidatModel->all();

        $viewPath = dirname(__DIR__) . '/Views/voter/voting.php';
        if (!file_exists($viewPath)) {
            die("File view tidak ditemukan di: " . $viewPath);
        }

        require $viewPath;
    }

    /**
     * Proses Simpan Suara Pemilih
     */
    public function submit(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['pemilih_id']) || ($_SESSION['role'] ?? '') !== 'pemilih') {
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=/voting');
            exit;
        }

        if (!$this->pengaturanModel->isVotingActive()) {
            $_SESSION['error'] = 'Pemungutan suara telah ditutup oleh administrator.';
            header('Location: index.php?route=/login_pemilih');
            exit;
        }

        $pemilihId  = (int) $_SESSION['pemilih_id'];
        $tokenId    = (int) ($_SESSION['token_id'] ?? 0);
        $kandidatId = (int) ($_POST['kandidat_id'] ?? 0);

        if ($kandidatId <= 0) {
            $_SESSION['error'] = 'Pilihan kandidat tidak valid.';
            header('Location: index.php?route=/voting');
            exit;
        }

        try {
            $siswa = $this->siswaModel->find($pemilihId);

            if (!$siswa || $siswa['status_memilih'] === 'sudah' || $this->suaraModel->hasVoted($pemilihId)) {
                $_SESSION['error'] = 'Anda telah menggunakan hak pilih.';
                header('Location: index.php?route=/login_pemilih');
                exit;
            }
            if (!$this->kandidatModel->find($kandidatId)) {
                $_SESSION['error'] = 'Pilihan kandidat tidak valid.';
                header('Location: index.php?route=/voting');
                exit;
            }

            $this->pdo->beginTransaction();

            $this->suaraModel->castVote($pemilihId, $kandidatId);
            $this->siswaModel->setVotingStatus($pemilihId, 'sudah');

            if ($tokenId > 0) {
                $this->tokenModel->markUsed($tokenId);
            }

            $this->pdo->commit();

            unset(
                $_SESSION['pemilih_id'], 
                $_SESSION['pemilih_nis'], 
                $_SESSION['pemilih_nama'], 
                $_SESSION['pemilih_kelas'], 
                $_SESSION['token_id'], 
                $_SESSION['role']
            );

            header('Location: index.php?route=/selesai');
            exit;

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            $_SESSION['error'] = 'Gagal menyimpan suara: ' . $e->getMessage();
            header('Location: index.php?route=/voting');
            exit;
        }
    }
}