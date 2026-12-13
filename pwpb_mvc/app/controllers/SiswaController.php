<?php

require_once 'app/models/SiswaModel.php';

class SiswaController{

    private $model;


    public function __construct($db){
        $this->model = new SiswaModel($db);
    }


    // Menampilkan semua data
    public function index(){

        $stmt = $this->model->read();

        $data_siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once 'app/views/siswa/index.php';
    }


    // Menampilkan form tambah
    public function create(){

        require_once 'app/views/siswa/create.php';
    }


    // Menyimpan data
    public function store(){

        if($_SERVER['REQUEST_METHOD'] == "POST"){

            $this->model->create(
                $_POST['nis'],
                $_POST['nama'],
                $_POST['alamat']
            );

            header("Location: index.php?action=index");
            exit;
        }

    }


    // Menampilkan form edit
    public function edit($id){

        $siswa = $this->model->readById($id);

        require_once 'app/views/siswa/edit.php';
    }


    // Mengubah data
    public function update($id){

        if($_SERVER['REQUEST_METHOD'] == "POST"){

            $this->model->update(
                $id,
                $_POST['nis'],
                $_POST['nama'],
                $_POST['alamat']
            );

            header("Location: index.php?action=index");
            exit;
        }

    }


    // Menghapus data
    public function destroy($id){

        $this->model->delete($id);

        header("Location: index.php?action=index");
        exit;

    }

}