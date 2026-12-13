<?php
declare(strict_types=1);

class ModelToken
{
    public function __construct(private PDO $db) {}

    private function columns(string $table): array
    {
        return $this->db->query("SHOW COLUMNS FROM `{$table}`")->fetchAll(PDO::FETCH_COLUMN);
    }

    private function tokenColumn(): string
    {
        $columns = $this->columns('tokens');

        return in_array('kode_token', $columns, true) ? 'kode_token' : 'token';
    }

    private function studentColumn(): string
    {
        $columns = $this->columns('tokens');

        return in_array('siswa_id', $columns, true) ? 'siswa_id' : 'id_siswa';
    }

    public function all(string $search = '', string $class = '', string $status = ''): array
    {
        return $this->search($search, $class, $status);
    }

    public function search(string $search = '', string $class = '', string $status = ''): array
    {
        $tokenColumn = $this->tokenColumn();
        $studentColumn = $this->studentColumn();
        $tokenColumns = $this->columns('tokens');
        $usedAt = in_array('used_at', $tokenColumns, true) ? 't.used_at' : 'NULL AS used_at';
        $sql = "
            SELECT t.id AS token_id, t.`{$tokenColumn}` AS kode_token,
                   t.status AS status_token, {$usedAt},
                   s.id AS siswa_id, s.nis, s.nama AS nama_siswa, s.kelas
            FROM tokens t
            INNER JOIN siswa s ON s.id = t.`{$studentColumn}`
            WHERE 1 = 1
        ";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (s.nama LIKE :search_name OR s.nis LIKE :search_nis OR t.`{$tokenColumn}` LIKE :search_token)";
            $params[':search_name'] = '%' . $search . '%';
            $params[':search_nis'] = '%' . $search . '%';
            $params[':search_token'] = '%' . $search . '%';
        }
        if ($class !== '') {
            $sql .= ' AND s.kelas = :class';
            $params[':class'] = $class;
        }
        if ($status !== '') {
            $sql .= ' AND t.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY s.kelas, s.nama';
        $query = $this->db->prepare($sql);
        $query->execute($params);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM tokens')->fetchColumn();
    }

    public function countByStatus(array $statuses): int
    {
        if ($statuses === []) {
            return 0;
        }

        $placeholders = implode(',', array_fill(0, count($statuses), '?'));
        $query = $this->db->prepare("SELECT COUNT(*) FROM tokens WHERE status IN ({$placeholders})");
        $query->execute(array_values($statuses));

        return (int) $query->fetchColumn();
    }

    public function classes(): array
    {
        return $this->db
            ->query("SELECT DISTINCT kelas FROM siswa WHERE kelas IS NOT NULL AND kelas <> '' ORDER BY kelas")
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function studentsWithoutToken(): array
    {
        $studentColumn = $this->studentColumn();
        $query = $this->db->query("
            SELECT s.id
            FROM siswa s
            LEFT JOIN tokens t ON t.`{$studentColumn}` = s.id
            WHERE t.id IS NULL
            ORDER BY s.id
        ");

        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    public function countStudentsWithoutToken(): int
    {
        $studentColumn = $this->studentColumn();
        $query = $this->db->query("
            SELECT COUNT(*)
            FROM siswa s
            LEFT JOIN tokens t ON t.`{$studentColumn}` = s.id
            WHERE t.id IS NULL
        ");

        return (int) $query->fetchColumn();
    }

    public function generateUniqueCode(): string
    {
        $tokenColumn = $this->tokenColumn();
        do {
            $token = 'TKN' . strtoupper(bin2hex(random_bytes(3)));
            $query = $this->db->prepare("SELECT COUNT(*) FROM tokens WHERE `{$tokenColumn}` = ?");
            $query->execute([$token]);
        } while ((int) $query->fetchColumn() > 0);

        return $token;
    }

    public function createForStudent(int $studentId, string $token): bool
    {
        $tokenColumn = $this->tokenColumn();
        $studentColumn = $this->studentColumn();
        $query = $this->db->prepare(
            "INSERT INTO tokens (`{$studentColumn}`, `{$tokenColumn}`, status) VALUES (?, ?, 'aktif')"
        );

        return $query->execute([$studentId, $token]);
    }

    public function hasTokenForStudent(int $studentId): bool
    {
        $studentColumn = $this->studentColumn();
        $query = $this->db->prepare("SELECT COUNT(*) FROM tokens WHERE `{$studentColumn}` = ?");
        $query->execute([$studentId]);

        return (int) $query->fetchColumn() > 0;
    }

    public function reset(int $id, string $token): bool
    {
        $tokenColumn = $this->tokenColumn();
        $columns = $this->columns('tokens');
        $usedAt = in_array('used_at', $columns, true) ? ', used_at = NULL' : '';
        $query = $this->db->prepare(
            "UPDATE tokens SET `{$tokenColumn}` = ?, status = 'aktif'{$usedAt} WHERE id = ?"
        );

        return $query->execute([$token, $id]);
    }

    public function markUsed(int $id): bool
    {
        $typeQuery = $this->db->prepare("
            SELECT COLUMN_TYPE
            FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'tokens'
              AND COLUMN_NAME = 'status'
            LIMIT 1
        ");
        $typeQuery->execute();
        $type = (string) $typeQuery->fetchColumn();

        if (strpos($type, "'terpakai'") !== false) {
            $status = 'terpakai';
        } elseif (strpos($type, "'digunakan'") !== false) {
            $status = 'digunakan';
        } else {
            throw new RuntimeException('Nilai status token untuk kondisi terpakai tidak ditemukan.');
        }

        $columns = $this->columns('tokens');
        $usedAt = in_array('used_at', $columns, true) ? ', used_at = NOW()' : '';
        $query = $this->db->prepare(
            "UPDATE tokens SET status = :status{$usedAt} WHERE id = :id"
        );

        return $query->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $query = $this->db->prepare('DELETE FROM tokens WHERE id = ?');

        return $query->execute([$id]);
    }
}
