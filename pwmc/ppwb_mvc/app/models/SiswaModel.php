<?php

class SiswaModel
{
    private $table_name = "siswa";
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Menampilkan semua data siswa
    public function read()
    {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Menambahkan data siswa
    public function create($nis, $nama, $alamat)
    {
        $query = "INSERT INTO " . $this->table_name . "
                  (nis, nama, alamat)
                  VALUES (:nis, :nama, :alamat)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':nis', $nis);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':alamat', $alamat);

        return $stmt->execute();
    }

    // Mengambil data siswa berdasarkan ID
    public function readById($id)
    {
        $query = "SELECT * FROM " . $this->table_name . "
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengubah data siswa
    public function update($id, $nis, $nama, $alamat)
    {
        $query = "UPDATE " . $this->table_name . "
                  SET nis = :nis,
                      nama = :nama,
                      alamat = :alamat
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':nis', $nis);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    // Menghapus data siswa
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table_name . "
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}

?>