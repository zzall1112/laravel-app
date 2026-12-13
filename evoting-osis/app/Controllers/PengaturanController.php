<?php
declare(strict_types=1);

require_once __DIR__ . '/../Core/Controller.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/ModelAdmin.php';
require_once dirname(__DIR__) . '/Models/ModelPengaturan.php';

class PengaturanController extends Controller
{
    private $pdo;
    private ModelAdmin $adminModel;
    private ModelPengaturan $pengaturanModel;

    public function __construct()
    {
        global $pdo;

        if (!isset($pdo) || !($pdo instanceof PDO)) {
            throw new RuntimeException('Koneksi database PDO tidak tersedia.');
        }

        $this->pdo = $pdo;
        $this->adminModel = new ModelAdmin($this->pdo);
        $this->pengaturanModel = new ModelPengaturan($this->pdo);
    }

    public function index()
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

        $adminId = $_SESSION['admin_id'];
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        // Tangani Request POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $aksi = $_POST['aksi'] ?? '';

            if ($aksi === 'update_status_voting') {
                $status = $_POST['status_voting'] ?? '0';

                if (!in_array((string) $status, ['0', '1'], true)) {
                    $_SESSION['flash'] = [
                        'jenis' => 'danger',
                        'pesan' => 'Status pemungutan suara tidak valid.'
                    ];
                    header('Location: index.php?route=/admin/pengaturan');
                    exit;
                }

                try {
                    $this->pengaturanModel->setValue('status_voting', (string) $status);

                    $_SESSION['flash'] = [
                        'jenis' => 'success',
                        'pesan' => 'Status pemungutan suara berhasil diperbarui!'
                    ];
                } catch (PDOException $e) {
                    $_SESSION['flash'] = [
                        'jenis' => 'danger',
                        'pesan' => 'Gagal mengubah status voting: ' . $e->getMessage()
                    ];
                }

                header('Location: index.php?route=/admin/pengaturan');
                exit;
            }

            if ($aksi === 'update_profil_admin') {
                $nama = trim($_POST['nama'] ?? '');
                $username = trim($_POST['username'] ?? '');
                $passwordLama = $_POST['password_lama'] ?? '';
                $passwordBaru = $_POST['password_baru'] ?? '';

                if (empty($nama) || empty($username) || empty($passwordLama)) {
                    $_SESSION['flash'] = [
                        'jenis' => 'danger',
                        'pesan' => 'Nama, username, dan password lama wajib diisi.'
                    ];
                    header('Location: index.php?route=/admin/pengaturan');
                    exit;
                }

                try {
                    $admin = $this->adminModel->find((int) $adminId);

                    $passwordValid = false;
                    if ($admin) {
                        if (password_verify($passwordLama, $admin['password'])) {
                            $passwordValid = true;
                        } else if (hash_equals((string) $admin['password'], (string) $passwordLama)) {
                            $passwordValid = true;
                        }
                    }

                    if (!$admin || !$passwordValid) {
                        $_SESSION['flash'] = [
                            'jenis' => 'danger',
                            'pesan' => 'Password lama tidak sesuai.'
                        ];
                    } else {
                        $hashBaru = $passwordBaru !== ''
                            ? password_hash($passwordBaru, PASSWORD_BCRYPT)
                            : null;
                        $this->adminModel->updateProfile(
                            (int) $adminId,
                            $nama,
                            $username,
                            $hashBaru
                        );

                        // Update data di session
                        $_SESSION['admin_nama'] = $nama;
                        $_SESSION['username'] = $username;

                        $_SESSION['flash'] = [
                            'jenis' => 'success',
                            'pesan' => 'Profil dan akun administrator berhasil diperbarui!'
                        ];
                    }
                } catch (PDOException $e) {
                    $_SESSION['flash'] = [
                        'jenis' => 'danger',
                        'pesan' => 'Gagal memperbarui akun: ' . $e->getMessage()
                    ];
                }

                header('Location: index.php?route=/admin/pengaturan');
                exit;
            }
        }

        // Ambil data status voting dari DB
        $statusVoting = $this->pengaturanModel->isVotingActive() ? '1' : '0';

        // Ambil data admin terbaru secara langsung dari database
        $adminData = [
            'nama' => $_SESSION['admin_nama'] ?? $_SESSION['username'] ?? 'Administrator',
            'username' => $_SESSION['username'] ?? 'admin'
        ];

        $rowA = $this->adminModel->find((int) $adminId);
        if ($rowA) {
            $adminData['nama'] = $rowA['nama'] ?? $adminData['nama'];
            $adminData['username'] = $rowA['username'] ?? $adminData['username'];
        }

        $namaAdmin = $adminData['nama'];
        $inisialAdmin = strtoupper(substr((string) $namaAdmin, 0, 1));

        require dirname(__DIR__) . '/Views/admin/pengaturan.php';
    }
}
