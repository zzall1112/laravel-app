<?php
declare(strict_types=1);

class ModelSiswa
{
    public function __construct(private PDO $db) {}

    private function tableColumns(string $table): array
    {
        $query = $this->db->query("SHOW COLUMNS FROM `{$table}`");

        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    private function tokenColumns(): array
    {
        $columns = $this->tableColumns('tokens');
        $token = in_array('kode_token', $columns, true) ? 'kode_token' : 'token';
        $student = in_array('siswa_id', $columns, true) ? 'siswa_id' : 'id_siswa';

        return [$token, $student];
    }

    public function all(): array
    {
        return $this->db
            ->query('SELECT id, nis, nama, kelas, status_memilih FROM siswa ORDER BY nama')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allWithToken(string $search = '', string $class = ''): array
    {
        [$tokenColumn, $studentColumn] = $this->tokenColumns();
        $sql = "
            SELECT s.id, s.nis, s.nama, s.kelas, s.status_memilih,
                   t.`{$tokenColumn}` AS token_siswa
            FROM siswa s
            LEFT JOIN tokens t ON t.`{$studentColumn}` = s.id
            WHERE 1 = 1
        ";
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (s.nama LIKE :search_name OR s.nis LIKE :search_nis)';
            $params[':search_name'] = '%' . $search . '%';
            $params[':search_nis'] = '%' . $search . '%';
        }
        if ($class !== '') {
            $sql .= ' AND s.kelas = :class';
            $params[':class'] = $class;
        }

        $sql .= ' ORDER BY s.kelas, s.nama';
        $query = $this->db->prepare($sql);
        $query->execute($params);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM siswa')->fetchColumn();
    }

    public function countByStatus(string $status): int
    {
        $query = $this->db->prepare('SELECT COUNT(*) FROM siswa WHERE status_memilih = ?');
        $query->execute([$status]);

        return (int) $query->fetchColumn();
    }

    public function find(int $id): array|false
    {
        $query = $this->db->prepare('SELECT * FROM siswa WHERE id = ? LIMIT 1');
        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function findByNis(string $nis): array|false
    {
        $query = $this->db->prepare('SELECT id FROM siswa WHERE nis = ? LIMIT 1');
        $query->execute([$nis]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteStudent(int $id): bool
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM suara WHERE siswa_id = ?')->execute([$id]);
            [, $studentColumn] = $this->tokenColumns();
            $this->db->prepare("DELETE FROM tokens WHERE `{$studentColumn}` = ?")->execute([$id]);
            $query = $this->db->prepare('DELETE FROM siswa WHERE id = ?');
            $query->execute([$id]);

            if ($query->rowCount() === 0) {
                throw new RuntimeException('Data siswa tidak ditemukan.');
            }

            $this->db->commit();

            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function createFromSpreadsheet(string $nis, string $nama, string $kelas): int
    {
        $columns = $this->tableColumns('siswa');
        $values = [
            'nis' => $nis,
            'nama' => $nama,
            'kelas' => $kelas,
        ];

        if (in_array('status_memilih', $columns, true)) {
            $values['status_memilih'] = 'belum';
        }
        if (in_array('username', $columns, true)) {
            $values['username'] = $nis;
        }
        if (in_array('password', $columns, true)) {
            $values['password'] = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        }

        $insertColumns = array_keys($values);
        $quotedColumns = array_map(static fn(string $column): string => "`{$column}`", $insertColumns);
        $placeholders = implode(', ', array_fill(0, count($insertColumns), '?'));
        $query = $this->db->prepare(
            'INSERT INTO siswa (' . implode(', ', $quotedColumns) . ') VALUES (' . $placeholders . ')'
        );
        $query->execute(array_values($values));

        return (int) $this->db->lastInsertId();
    }

    public function setVotingStatus(int $id, string $status): bool
    {
        $query = $this->db->prepare('UPDATE siswa SET status_memilih = :status WHERE id = :id');

        return $query->execute([':status' => $status, ':id' => $id]);
    }

    public function classes(): array
    {
        return $this->db
            ->query("SELECT DISTINCT kelas FROM siswa WHERE kelas IS NOT NULL AND kelas <> '' ORDER BY kelas")
            ->fetchAll(PDO::FETCH_COLUMN);
    }
}
