<?php
declare(strict_types=1);

class ModelAdmin
{
    public function __construct(private PDO $db) {}

    private function nameColumn(): string
    {
        $columns = $this->db->query('SHOW COLUMNS FROM admin')->fetchAll(PDO::FETCH_COLUMN);

        return in_array('nama_lengkap', $columns, true) ? 'nama_lengkap' : 'nama';
    }

    public function find(int $id): array|false
    {
        $nameColumn = $this->nameColumn();
        $query = $this->db->prepare(
            "SELECT id, username, password, `{$nameColumn}` AS nama FROM admin WHERE id = ? LIMIT 1"
        );
        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function findByUsername(string $username): array|false
    {
        $nameColumn = $this->nameColumn();
        $query = $this->db->prepare(
            "SELECT id, username, password, `{$nameColumn}` AS nama FROM admin WHERE username = ? LIMIT 1"
        );
        $query->execute([$username]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile(int $id, string $name, string $username, ?string $passwordHash = null): bool
    {
        $nameColumn = $this->nameColumn();
        if ($passwordHash !== null) {
            $query = $this->db->prepare(
                "UPDATE admin SET `{$nameColumn}` = :name, username = :username, password = :password WHERE id = :id"
            );

            return $query->execute([
                ':name' => $name,
                ':username' => $username,
                ':password' => $passwordHash,
                ':id' => $id,
            ]);
        }

        $query = $this->db->prepare(
            "UPDATE admin SET `{$nameColumn}` = :name, username = :username WHERE id = :id"
        );

        return $query->execute([
            ':name' => $name,
            ':username' => $username,
            ':id' => $id,
        ]);
    }
}
