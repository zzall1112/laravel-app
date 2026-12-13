<?php

require_once dirname(__DIR__) . '/Core/Controller.php';
require_once dirname(__DIR__) . '/Core/XlsxSpreadsheet.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/ModelSiswa.php';
require_once dirname(__DIR__) . '/Models/ModelToken.php';

class TokenController extends Controller
{
    private $pdo;
    private ModelToken $model;
    private ModelSiswa $modelSiswa;

    public function __construct()
    {
        global $pdo;

        if (!isset($pdo) || !($pdo instanceof PDO)) {
            throw new RuntimeException('Koneksi database PDO tidak tersedia.');
        }

        $this->pdo = $pdo;
        $this->model = new ModelToken($this->pdo);
        $this->modelSiswa = new ModelSiswa($this->pdo);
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

    private function tokenCsrf()
    {
        if (empty($_SESSION['csrf_token_page'])) {
            $_SESSION['csrf_token_page'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token_page'];
    }

    private function validasiCsrf()
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token_page']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token_page'], $token)
        ) {
            return false;
        }

        return true;
    }

    private function flash($jenis, $pesan)
    {
        $_SESSION['flash_token'] = [
            'jenis' => $jenis,
            'pesan' => $pesan
        ];
    }

    public function prosesPostAction()
    {
        $this->pastikanAdmin();

        if (!$this->validasiCsrf()) {
            $this->flash('danger', 'Sesi tidak valid atau telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.');
            header('Location: index.php?route=/admin/token');
            exit;
        }

        $aksi = $_POST['aksi'] ?? '';
        try {
            if ($aksi === 'reset_token') {
                $tokenId = (int) ($_POST['token_id'] ?? 0);
                if ($tokenId <= 0) {
                    $this->flash('danger', 'ID Token tidak valid.');
                } else {
                    $newToken = $this->model->generateUniqueCode();
                    $this->model->reset($tokenId, $newToken);

                    $this->flash('success', "Kode token berhasil di-reset menjadi: <strong>{$newToken}</strong>");
                }

            } elseif ($aksi === 'hapus_token') {
                $tokenId = (int) ($_POST['token_id'] ?? 0);
                if ($tokenId <= 0) {
                    $this->flash('danger', 'ID Token tidak valid.');
                } else {
                    $this->model->delete($tokenId);

                    $this->flash('success', 'Data token berhasil dihapus.');
                }

            } elseif ($aksi === 'import_excel') {
                $this->importStudentsFromExcel();

            } else {
                $this->flash('danger', 'Aksi tidak dikenal.');
            }
        } catch (Throwable $e) {
            $this->flash('danger', 'Gagal memproses aksi token: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }

        header('Location: index.php?route=/admin/token');
        exit;
    }

    private function importStudentsFromExcel(): void
    {
        $file = $_FILES['file_excel'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Pilih file XLSX yang akan diimpor.');
        }
        if (!is_uploaded_file($file['tmp_name'] ?? '')) {
            throw new RuntimeException('File unggahan tidak valid.');
        }
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new RuntimeException('Ukuran file maksimal 5 MB.');
        }
        if (strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION)) !== 'xlsx') {
            throw new RuntimeException('Format file harus Excel XLSX (.xlsx).');
        }

        $rows = XlsxSpreadsheet::readRows($file['tmp_name']);
        if ($rows === []) {
            throw new RuntimeException('File Excel tidak berisi data.');
        }

        $normalizeHeader = static fn($value): string => strtolower(
            preg_replace('/[^a-z0-9]/i', '', trim((string) $value))
        );
        $classFromHeading = '';
        $headerIndex = null;
        $columns = [];
        foreach (array_slice($rows, 0, 20, true) as $rowIndex => $row) {
            foreach ($row as $columnIndex => $value) {
                if ($normalizeHeader($value) !== 'kelas') {
                    continue;
                }

                foreach ($row as $nextColumn => $nextValue) {
                    if ($nextColumn > $columnIndex && trim((string) $nextValue) !== '' && trim((string) $nextValue) !== ':') {
                        $classFromHeading = trim((string) $nextValue);
                        break;
                    }
                }
            }

            $header = array_map($normalizeHeader, $row);
            $detectedColumns = [];
            foreach ($header as $index => $name) {
                if ($name === 'nis') {
                    $detectedColumns['nis'] = $index;
                } elseif ($name === 'nama' || $name === 'namasiswa') {
                    $detectedColumns['nama'] = $index;
                } elseif ($name === 'kelas') {
                    $detectedColumns['kelas'] = $index;
                }
            }

            if (isset($detectedColumns['nis'], $detectedColumns['nama'])) {
                $headerIndex = $rowIndex;
                $columns = $detectedColumns;
                break;
            }
        }
        if ($headerIndex === null) {
            throw new RuntimeException('Header Excel harus memuat kolom NIS dan Nama.');
        }
        if (!isset($columns['kelas']) && $classFromHeading === '') {
            throw new RuntimeException('Kelas tidak ditemukan. Tambahkan kolom Kelas atau informasi Kelas di atas daftar siswa.');
        }

        $studentsToProcess = [];
        $seenNis = [];
        $alreadyHasToken = 0;
        $studentRowCount = 0;
        foreach (array_slice($rows, $headerIndex + 1, null, true) as $rowIndex => $row) {
            $excelRow = $rowIndex + 1;
            $nis = trim((string) ($row[$columns['nis']] ?? ''));
            $nama = trim((string) ($row[$columns['nama']] ?? ''));
            $rowClass = isset($columns['kelas'])
                ? trim((string) ($row[$columns['kelas']] ?? ''))
                : '';
            $kelas = $rowClass !== '' ? $rowClass : $classFromHeading;

            if ($nis === '' && $nama === '' && $rowClass === '') {
                continue;
            }
            $studentRowCount++;
            if ($studentRowCount > 1000) {
                throw new RuntimeException('Maksimal 1.000 baris siswa dapat diproses dalam satu file.');
            }
            if ($nis === '' || $nama === '' || $kelas === '') {
                throw new RuntimeException("Baris {$excelRow}: NIS, Nama, dan Kelas wajib diisi.");
            }
            $namaLength = function_exists('mb_strlen') ? mb_strlen($nama, 'UTF-8') : strlen($nama);
            $kelasLength = function_exists('mb_strlen') ? mb_strlen($kelas, 'UTF-8') : strlen($kelas);
            if (strlen($nis) > 20 || $namaLength > 100 || $kelasLength > 50) {
                throw new RuntimeException("Baris {$excelRow}: panjang NIS, Nama, atau Kelas melebihi batas.");
            }
            if (isset($seenNis[$nis])) {
                throw new RuntimeException("Baris {$excelRow}: NIS duplikat di dalam file.");
            }
            $seenNis[$nis] = true;

            $existingStudent = $this->modelSiswa->findByNis($nis);
            if ($existingStudent !== false) {
                $studentId = (int) $existingStudent['id'];
                if ($this->model->hasTokenForStudent($studentId)) {
                    $alreadyHasToken++;
                    continue;
                }
                $studentsToProcess[] = [$studentId, $nis, $nama, $kelas];
            } else {
                $studentsToProcess[] = [null, $nis, $nama, $kelas];
            }

            if (count($studentsToProcess) > 1000) {
                throw new RuntimeException('Maksimal 1.000 siswa dapat diimpor dalam satu file.');
            }
        }

        if ($studentsToProcess === [] && $alreadyHasToken === 0) {
            throw new RuntimeException('Tidak ada baris siswa yang dapat diimpor.');
        }

        $createdStudents = 0;
        $this->pdo->beginTransaction();
        try {
            foreach ($studentsToProcess as [$studentId, $nis, $nama, $kelas]) {
                if ($studentId === null) {
                    $studentId = $this->modelSiswa->createFromSpreadsheet($nis, $nama, $kelas);
                    $createdStudents++;
                }
                $this->model->createForStudent($studentId, $this->model->generateUniqueCode());
            }
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }

        $this->flash(
            'success',
            'Impor selesai: <strong>' . count($studentsToProcess) . '</strong> token dibuat dari Excel ('
                . $createdStudents . ' siswa baru); <strong>' . $alreadyHasToken . '</strong> siswa yang sudah memiliki token dilewati.'
        );
    }

    public function index()
    {
        $this->pastikanAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->prosesPostAction();
        }

        $search = trim($_GET['q'] ?? '');
        $kelasFilter = trim($_GET['kelas'] ?? '');
        $statusFilter = trim($_GET['status'] ?? '');
        $export = trim($_GET['export'] ?? '');

        $tokens = $this->model->all($search, $kelasFilter, $statusFilter);

        // Eksekusi Export Data (PDF & Excel)
        if ($export === 'excel') {
            $exportRows = array_map(static fn(array $token): array => [
                $token['nis'] ?? '',
                $token['nama_siswa'] ?? '',
                $token['kelas'] ?? '',
                $token['kode_token'] ?? '',
                $token['status_token'] ?? '',
            ], $tokens);
            XlsxSpreadsheet::download(
                'Data_Token_Voting_' . date('Ymd_His') . '.xlsx',
                ['NIS', 'Nama Siswa', 'Kelas', 'Kode Token', 'Status'],
                $exportRows
            );
            exit;
        } elseif ($export === 'pdf') {
            require dirname(__DIR__) . '/Views/admin/token_print.php';
            exit;
        }

        // Statistik
        $totalToken = $this->model->count();
        $totalAktif = $this->model->countByStatus(['aktif']);
        $totalTerpakai = $this->model->countByStatus(['terpakai', 'digunakan']);

        // MENGAMBIL DAFTAR KELAS UNTUK DROPDOWN
        $daftarKelas = $this->model->classes();

        $flash = $_SESSION['flash_token'] ?? null;
        unset($_SESSION['flash_token']);

        $csrfToken = $this->tokenCsrf();

        $namaAdmin = $_SESSION['admin_nama'] ?? $_SESSION['nama_admin'] ?? 'Administrator';
        $inisialAdmin = strtoupper(substr((string) $namaAdmin, 0, 1));

        require dirname(__DIR__) . '/Views/admin/token.php';
    }
}
