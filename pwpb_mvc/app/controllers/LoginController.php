<?php
require_once 'app/models/UserModel.php';

class LoginController {
    private $model;

    public function __construct($db) {
        $this->model = new UserModel($db);
    }

    public function login() {
        require_once 'app/views/login.php';
    }

    public function cekLogin() {
        $user = $this->model->login(
            $_POST['username'],
            $_POST['password'],
            $_POST['role']
        );

        if($user) {
            $_SESSION['login'] = true;
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php?action=index");
            exit;
        } else {
            echo "<script>alert('Username, Password, atau Akses Salah'); window.location='index.php?action=login';</script>";
        }
    }

    public function register() {
        require_once 'app/views/register.php';
    }

    public function storeRegister() {
        if($_SERVER['REQUEST_METHOD'] == "POST") {
            $this->model->register(
                $_POST['nama'],
                $_POST['username'],
                $_POST['password'],
                $_POST['role']
            );
            echo "<script>alert('User berhasil ditambahkan!'); window.location='index.php?action=users';</script>";
            exit;
        }
    }

    public function indexUser() {
        $stmt = $this->model->read();
        $data_user = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once 'app/views/user_index.php';
    }

    // Tampilkan form edit user
    public function editUser($id) {
        $user = $this->model->readById($id);
        require_once 'app/views/user_edit.php';
    }

    // Simpan perubahan user
    public function updateUser($id) {
        if($_SERVER['REQUEST_METHOD'] == "POST") {
            $this->model->update(
                $id,
                $_POST['nama'],
                $_POST['username'],
                $_POST['password'],
                $_POST['role']
            );
            echo "<script>alert('Data user berhasil diperbarui!'); window.location='index.php?action=users';</script>";
            exit;
        }
    }

    // Hapus user
    public function deleteUser($id) {
        $this->model->delete($id);
        echo "<script>alert('User berhasil dihapus!'); window.location='index.php?action=users';</script>";
        exit;
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
?>