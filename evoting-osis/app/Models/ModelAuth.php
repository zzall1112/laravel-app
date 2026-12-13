<?php
declare(strict_types=1);

require_once __DIR__ . '/ModelAdmin.php';

class ModelAuth
{
    public function __construct(private PDO $db) {}

    public function login(string $username, string $password): ?array
    {
        $admin = (new ModelAdmin($this->db))->findByUsername($username);
        if ($admin && $this->passwordMatches($password, (string) $admin['password'])) {
            unset($admin['password']);
            $admin['role'] = 'admin';

            return $admin;
        }

        $columns = $this->db->query('SHOW COLUMNS FROM siswa')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('username', $columns, true) || !in_array('password', $columns, true)) {
            return null;
        }

        $query = $this->db->prepare(
            "SELECT id, username, password FROM siswa WHERE username = ? LIMIT 1"
        );
        $query->execute([$username]);
        $voter = $query->fetch(PDO::FETCH_ASSOC);

        if (!$voter || !$this->passwordMatches($password, (string) $voter['password'])) {
            return null;
        }

        unset($voter['password']);
        $voter['role'] = 'pemilih';

        return $voter;
    }

    public function findVoterByNis(string $nis): array|false
    {
        $columns = $this->db->query('SHOW COLUMNS FROM tokens')->fetchAll(PDO::FETCH_COLUMN);
        $tokenColumn = in_array('kode_token', $columns, true) ? 'kode_token' : 'token';
        $studentColumn = in_array('siswa_id', $columns, true) ? 'siswa_id' : 'id_siswa';

        $query = $this->db->prepare("
            SELECT s.id, s.nis, s.nama, s.kelas, s.status_memilih,
                   t.id AS token_id, t.`{$tokenColumn}` AS kode_token, t.status AS status_token
            FROM siswa s
            INNER JOIN tokens t ON t.`{$studentColumn}` = s.id
            WHERE s.nis = ?
            LIMIT 1
        ");
        $query->execute([$nis]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function passwordMatches(string $password, string $storedPassword): bool
    {
        return password_verify($password, $storedPassword)
            || hash_equals($storedPassword, $password);
    }
}
