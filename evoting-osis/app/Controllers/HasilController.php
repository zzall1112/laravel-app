<?php
require_once dirname(__DIR__) . '/Core/Controller.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/ModelSiswa.php';
require_once dirname(__DIR__) . '/Models/ModelSuara.php';

class HasilController extends Controller
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        if (!isset($pdo) || !($pdo instanceof PDO)) {
            throw new RuntimeException('Koneksi database PDO tidak tersedia.');
        }
        $this->pdo = $pdo;
    }

    private function pastikanAdmin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
            header('Location: index.php?route=/login_admin');
            exit;
        }
    }

    public function index()
    {
        $this->pastikanAdmin();

        $namaAdmin = $_SESSION['admin_nama'] ?? $_SESSION['nama_admin'] ?? 'Administrator';
        $inisialAdmin = strtoupper(substr((string) $namaAdmin, 0, 1));

        $siswaModel = new ModelSiswa($this->pdo);
        $suaraModel = new ModelSuara($this->pdo);

        $totalSiswa = $siswaModel->count();
        $suaraMasuk = $suaraModel->count();

        $belumMemilih = $totalSiswa - $suaraMasuk;
        if ($belumMemilih < 0) $belumMemilih = 0;

        $partisipasi = $totalSiswa > 0 ? round(($suaraMasuk / $totalSiswa) * 100, 1) : 0;

        // Mengambil Daftar Kandidat & Jumlah Suara
        $kandidatList = $suaraModel->resultsByCandidate();

        // Tentukan Kandidat Teratas Sementara
        $kandidatTeratas = null;
        $maxSuara = -1;
        $isSeri = false;

        if (count($kandidatList) > 0) {
            foreach ($kandidatList as &$k) {
                $suara = (int) $k['total_suara'];
                $k['persentase'] = $suaraMasuk > 0 ? round(($suara / $suaraMasuk) * 100, 1) : 0;
                
                if ($suara > $maxSuara) {
                    $maxSuara = $suara;
                    $kandidatTeratas = $k;
                    $isSeri = false;
                } elseif ($suara === $maxSuara && $suara > 0) {
                    $isSeri = true;
                }
            }
            unset($k);
        }

        require dirname(__DIR__) . '/Views/admin/hasil.php';
    }
}
