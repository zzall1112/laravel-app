<?php
class UserModel {
    private $conn;
    private $table = "user";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password, $role) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = :username AND password = :password AND role = :role";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $password);
        $stmt->bindParam(":role", $role);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function register($nama, $username, $password, $role) {
        $query = "INSERT INTO " . $this->table . " (nama, username, password, role) VALUES (:nama, :username, :password, :role)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $password);
        $stmt->bindParam(":role", $role);
        return $stmt->execute();
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Ambil data user berdasarkan ID
    public function readById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update data user
    public function update($id, $nama, $username, $password, $role) {
        if (!empty($password)) {
            $query = "UPDATE " . $this->table . " SET nama = :nama, username = :username, password = :password, role = :role WHERE id = :id";
        } else {
            $query = "UPDATE " . $this->table . " SET nama = :nama, username = :username, role = :role WHERE id = :id";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":username", $username);
        if (!empty($password)) {
            $stmt->bindParam(":password", $password);
        }
        $stmt->bindParam(":role", $role);
        return $stmt->execute();
    }

    // Hapus user berdasarkan ID
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>