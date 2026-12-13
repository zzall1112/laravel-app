<?php

require_once dirname(__DIR__) . '/Core/Controller.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/ModelAdmin.php';
require_once dirname(__DIR__) . '/Models/ModelKandidat.php';
require_once dirname(__DIR__) . '/Models/ModelPengaturan.php';
require_once dirname(__DIR__) . '/Models/ModelSiswa.php';
require_once dirname(__DIR__) . '/Models/ModelSuara.php';
require_once dirname(__DIR__) . '/Models/ModelToken.php';

class AdminController extends Controller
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

    public function dashboard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Pastikan hanya admin yang sudah login dapat membuka dashboard.
        if (
            !isset($_SESSION['admin_id']) ||
            !isset($_SESSION['role']) ||
            $_SESSION['role'] !== 'admin'
        ) {
            header('Location: index.php?route=/login_admin');
            exit;
        }

        try {
            $adminModel = new ModelAdmin($this->pdo);
            $kandidatModel = new ModelKandidat($this->pdo);
            $pengaturanModel = new ModelPengaturan($this->pdo);
            $siswaModel = new ModelSiswa($this->pdo);
            $suaraModel = new ModelSuara($this->pdo);
            $tokenModel = new ModelToken($this->pdo);

            $totalSiswa = $siswaModel->count();
            $totalKandidat = $kandidatModel->count();
            $totalSuara = $suaraModel->count();
            $siswaSudahMemilih = $siswaModel->countByStatus('sudah');
            $siswaBelumMemilih = $siswaModel->countByStatus('belum');
            $totalToken = $tokenModel->count();
            $totalTokenAktif = $tokenModel->countByStatus(['aktif']);
            $totalTokenTerpakai = $tokenModel->countByStatus(['terpakai', 'digunakan']);

            $statusVoting = $pengaturanModel->isVotingActive()
                ? 'aktif'
                : 'tidak aktif';

            $dataKandidat = $suaraModel->resultsByCandidate();
            foreach ($dataKandidat as &$kandidat) {
                $kandidat['jumlah_suara'] = (int) $kandidat['total_suara'];
            }
            unset($kandidat);

            // Hitung persentase partisipasi berdasarkan status siswa.
            $persentasePartisipasi = $totalSiswa > 0
                ? round(($siswaSudahMemilih / $totalSiswa) * 100, 1)
                : 0;

            // Persentase suara untuk setiap kandidat.
            foreach ($dataKandidat as &$kandidat) {
                $jumlahSuaraKandidat = (int) $kandidat['jumlah_suara'];

                $kandidat['jumlah_suara'] = $jumlahSuaraKandidat;
                $kandidat['persentase'] = $totalSuara > 0
                    ? round(($jumlahSuaraKandidat / $totalSuara) * 100, 1)
                    : 0;
            }
            unset($kandidat);

            // Nama admin yang sedang login.
            $admin = $adminModel->find((int) $_SESSION['admin_id']);
            $namaAdmin = $admin['nama']
                ?? $_SESSION['admin_nama']
                ?? $_SESSION['username']
                ?? 'Administrator';

        } catch (PDOException $e) {
            error_log('Dashboard database error: ' . $e->getMessage());

            http_response_code(500);
            echo 'Terjadi kesalahan saat mengambil data dashboard.';
            return;
        }

        // Muat tampilan dashboard.
        require dirname(__DIR__) . '/Views/admin/dashboard.php';
    }
}
