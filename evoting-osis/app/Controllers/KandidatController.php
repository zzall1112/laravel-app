<?php

require_once dirname(__DIR__) . '/Core/Controller.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/ModelKandidat.php';

class KandidatController extends Controller
{
    private $pdo;
    private ModelKandidat $model;
    private $uploadDir;

    public function __construct()
    {
        global $pdo;

        if (!isset($pdo) || !($pdo instanceof PDO)) {
            throw new RuntimeException(
                'Koneksi database PDO tidak tersedia.'
            );
        }

        $this->pdo = $pdo;
        $this->model = new ModelKandidat($this->pdo);

        $this->uploadDir = dirname(__DIR__, 2)
            . '/public/assets/img/kandidat/';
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
        if (empty($_SESSION['csrf_kandidat'])) {
            $_SESSION['csrf_kandidat'] = bin2hex(
                random_bytes(32)
            );
        }

        return $_SESSION['csrf_kandidat'];
    }

    private function validasiCsrf()
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf_kandidat']) ||
            !hash_equals(
                $_SESSION['csrf_kandidat'],
                $token
            )
        ) {
            http_response_code(403);
            exit('Permintaan tidak valid. Muat ulang halaman.');
        }
    }

    private function flash($jenis, $pesan)
    {
        $_SESSION['flash_kandidat'] = [
            'jenis' => $jenis,
            'pesan' => $pesan
        ];
    }

    private function kembaliKeDaftar()
    {
        header('Location: index.php?route=/admin/kandidat');
        exit;
    }

    private function simpanFoto()
    {
        if (
            !isset($_FILES['foto']) ||
            $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $file = $_FILES['foto'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                'Foto gagal diunggah.'
            );
        }

        if ($file['size'] > 3 * 1024 * 1024) {
            throw new RuntimeException(
                'Ukuran foto maksimal 3 MB.'
            );
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException(
                'Berkas unggahan tidak valid.'
            );
        }

        $info = @getimagesize($file['tmp_name']);

        if ($info === false) {
            throw new RuntimeException(
                'Berkas harus berupa gambar.'
            );
        }

        $ekstensi = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        $mime = $info['mime'] ?? '';

        if (!isset($ekstensi[$mime])) {
            throw new RuntimeException(
                'Format foto hanya boleh JPG, PNG, atau WEBP.'
            );
        }

        if (
            !is_dir($this->uploadDir) &&
            !mkdir($this->uploadDir, 0755, true)
        ) {
            throw new RuntimeException(
                'Folder foto gagal dibuat.'
            );
        }

        if (!is_writable($this->uploadDir)) {
            throw new RuntimeException(
                'Folder foto tidak memiliki izin tulis.'
            );
        }

        $nama = 'kandidat_'
            . bin2hex(random_bytes(8))
            . '.'
            . $ekstensi[$mime];

        if (
            !move_uploaded_file(
                $file['tmp_name'],
                $this->uploadDir . $nama
            )
        ) {
            throw new RuntimeException(
                'Foto gagal disimpan.'
            );
        }

        return $nama;
    }

    private function hapusFileFoto($nama)
    {
        if (!$nama || $nama === 'default.png') {
            return;
        }

        if (
            basename($nama) === $nama &&
            is_file($this->uploadDir . $nama)
        ) {
            @unlink($this->uploadDir . $nama);
        }
    }

    /**
     * Menampilkan daftar kandidat.
     */
    public function index()
    {
        $this->pastikanAdmin();

        $kandidat = $this->model->allWithVoteCounts();

        $flash = $_SESSION['flash_kandidat'] ?? null;
        unset($_SESSION['flash_kandidat']);

        $csrfToken = $this->tokenCsrf();

        require dirname(__DIR__)
            . '/Views/admin/kandidat.php';
    }

    /**
     * Alias untuk method tambah agar mendukung route /admin/kandidat/create
     */
    public function create()
    {
        $this->tambah();
    }

    /**
     * Menampilkan formulir tambah kandidat.
     */
    public function tambah()
    {
        $this->pastikanAdmin();

        $data = [
            'nomor_urut' => '',
            'nama_ketua' => '',
            'nama_wakil' => '',
            'visi' => '',
            'misi' => '',
            'foto' => 'default.png'
        ];

        $csrfToken = $this->tokenCsrf();

        require dirname(__DIR__)
            . '/Views/admin/kandidat_form.php';
    }

    /**
     * Alias untuk method simpan agar mendukung route store
     */
    public function store()
    {
        $this->simpan();
    }

    /**
     * Menyimpan kandidat baru.
     */
    public function simpan()
    {
        $this->pastikanAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $this->validasiCsrf();

        $nomor = filter_var(
            $_POST['nomor_urut'] ?? '',
            FILTER_VALIDATE_INT
        );

        $ketua = trim($_POST['nama_ketua'] ?? '');
        $wakil = trim($_POST['nama_wakil'] ?? '');
        $visi = trim($_POST['visi'] ?? '');
        $misi = trim($_POST['misi'] ?? '');

        if (
            $nomor === false ||
            $nomor === null ||
            $nomor < 1 ||
            $ketua === '' ||
            $wakil === ''
        ) {
            $this->flash(
                'error',
                'Nomor urut, nama ketua, dan nama wakil wajib diisi.'
            );

            header(
                'Location: index.php?route=/admin/kandidat/tambah'
            );
            exit;
        }

        $foto = null;

        try {
            if ($this->model->numberExists($nomor)) {
                throw new RuntimeException(
                    'Nomor urut tersebut sudah digunakan.'
                );
            }

            $foto = $this->simpanFoto();

            $this->model->create([
                'nomor_urut' => $nomor,
                'nama_ketua' => $ketua,
                'nama_wakil' => $wakil,
                'visi' => $visi,
                'misi' => $misi,
                'foto' => $foto ?: 'default.png',
            ]);

            $this->flash(
                'success',
                'Kandidat berhasil ditambahkan.'
            );
        } catch (Throwable $e) {
            if ($foto) {
                $this->hapusFileFoto($foto);
            }

            $this->flash(
                'error',
                $e instanceof RuntimeException
                    ? $e->getMessage()
                    : 'Kandidat gagal disimpan.'
            );
        }

        $this->kembaliKeDaftar();
    }

    /**
     * Menampilkan formulir edit kandidat.
     */
    public function edit()
    {
        $this->pastikanAdmin();

        $id = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('ID kandidat tidak valid.');
        }

        $data = $this->model->find((int) $id);

        if (!$data) {
            http_response_code(404);
            exit('Kandidat tidak ditemukan.');
        }

        $csrfToken = $this->tokenCsrf();

        require dirname(__DIR__)
            . '/Views/admin/kandidat_form.php';
    }

    /**
     * Alias untuk method perbarui agar mendukung route update
     */
    public function update()
    {
        $this->perbarui();
    }

    /**
     * Memperbarui kandidat.
     */
    public function perbarui()
    {
        $this->pastikanAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $this->validasiCsrf();

        $id = filter_var(
            $_POST['id'] ?? '',
            FILTER_VALIDATE_INT
        );

        $nomor = filter_var(
            $_POST['nomor_urut'] ?? '',
            FILTER_VALIDATE_INT
        );

        $ketua = trim($_POST['nama_ketua'] ?? '');
        $wakil = trim($_POST['nama_wakil'] ?? '');
        $visi = trim($_POST['visi'] ?? '');
        $misi = trim($_POST['misi'] ?? '');

        if (
            !$id ||
            $id < 1 ||
            $nomor === false ||
            $nomor === null ||
            $nomor < 1 ||
            $ketua === '' ||
            $wakil === ''
        ) {
            $this->flash(
                'error',
                'Periksa kembali data kandidat.'
            );

            $this->kembaliKeDaftar();
        }

        $lama = $this->model->find((int) $id);

        if (!$lama) {
            $this->flash(
                'error',
                'Kandidat tidak ditemukan.'
            );

            $this->kembaliKeDaftar();
        }

        $fotoBaru = null;

        try {
            if ($this->model->numberExists($nomor, (int) $id)) {
                throw new RuntimeException(
                    'Nomor urut sudah digunakan kandidat lain.'
                );
            }

            $fotoBaru = $this->simpanFoto();

            $fotoSimpan = $fotoBaru
                ?: ($lama['foto'] ?: 'default.png');

            $this->model->update((int) $id, [
                'nomor_urut' => $nomor,
                'nama_ketua' => $ketua,
                'nama_wakil' => $wakil,
                'visi' => $visi,
                'misi' => $misi,
                'foto' => $fotoSimpan,
            ]);

            if ($fotoBaru) {
                $this->hapusFileFoto($lama['foto']);
            }

            $this->flash(
                'success',
                'Kandidat berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            if ($fotoBaru) {
                $this->hapusFileFoto($fotoBaru);
            }

            $this->flash(
                'error',
                $e instanceof RuntimeException
                    ? $e->getMessage()
                    : 'Kandidat gagal diperbarui.'
            );
        }

        $this->kembaliKeDaftar();
    }

    /**
     * Menghapus kandidat yang belum memiliki suara.
     */
    public function hapus()
    {
        $this->pastikanAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $this->validasiCsrf();

        $id = filter_var(
            $_POST['id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            $this->flash(
                'error',
                'ID kandidat tidak valid.'
            );

            $this->kembaliKeDaftar();
        }

        try {
            $kandidat = $this->model->find((int) $id);

            if (!$kandidat) {
                throw new RuntimeException(
                    'Kandidat tidak ditemukan.'
                );
            }

            if ($this->model->voteCount((int) $id) > 0) {
                throw new RuntimeException(
                    'Kandidat sudah memiliki suara sehingga tidak dapat dihapus.'
                );
            }

            $this->model->delete((int) $id);

            $this->hapusFileFoto($kandidat['foto']);

            $this->flash(
                'success',
                'Kandidat berhasil dihapus.'
            );
        } catch (Throwable $e) {
            $this->flash(
                'error',
                $e instanceof RuntimeException
                    ? $e->getMessage()
                    : 'Kandidat gagal dihapus.'
            );
        }

        $this->kembaliKeDaftar();
    }

    /**
     * Alias untuk method hapus agar mendukung route delete / destroy
     */
    public function delete()
    {
        $this->hapus();
    }

    public function destroy()
    {
        $this->hapus();
    }
}