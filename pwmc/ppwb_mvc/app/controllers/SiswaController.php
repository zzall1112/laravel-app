<?php

require_once 'app/models/SiswaModel.php';

class SiswaController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new SiswaModel($db);
    }

    // Menampilkan daftar siswa
    public function index()
    {
        $stmt = $this->model->read();
        $data_siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once 'app/views/siswa/index.php';
    }

    // Menampilkan form tambah siswa
    public function create()
    {
        require_once 'app/views/siswa/create.php';
    }

    // Menyimpan data siswa baru
    public function store()
    {
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];

        $this->model->create($nis, $nama, $alamat);

        header("Location: index.php");
        exit;
    }

    // Menampilkan form edit siswa
    public function edit($id)
    {
        $siswa = $this->model->readById($id);

        require_once 'app/views/siswa/edit.php';
    }

    // Memperbarui data siswa
    public function update($id)
    {
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];

        $this->model->update($id, $nis, $nama, $alamat);

        header("Location: index.php");
        exit;
    }

    // Menghapus data siswa
    public function destroy($id)
    {
        $this->model->delete($id);

        header("Location: index.php");
        exit;
    }
}

?>