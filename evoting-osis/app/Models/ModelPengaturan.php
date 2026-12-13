<?php
declare(strict_types=1);

class ModelPengaturan
{
    public function __construct(private PDO $db) {}

    private function keyColumn(): string
    {
        $columns = $this->db->query('SHOW COLUMNS FROM pengaturan')->fetchAll(PDO::FETCH_COLUMN);

        if (in_array('kunci', $columns, true)) {
            return 'kunci';
        }
        if (in_array('nama', $columns, true)) {
            return 'nama';
        }

        throw new RuntimeException('Kolom kunci pengaturan tidak ditemukan.');
    }

    public function get(): array
    {
        return $this->db->query('SELECT * FROM pengaturan ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getValue(string $key, ?string $default = null): ?string
    {
        $keyColumn = $this->keyColumn();
        $query = $this->db->prepare(
            "SELECT nilai FROM pengaturan WHERE `{$keyColumn}` = ? LIMIT 1"
        );
        $query->execute([$key]);
        $value = $query->fetchColumn();

        return $value === false ? $default : (string) $value;
    }

    public function isVotingActive(): bool
    {
        $status = strtolower(trim($this->getValue('status_voting', '0') ?? '0'));

        return in_array($status, ['1', 'aktif', 'active', 'buka', 'dibuka'], true);
    }

    public function setValue(string $key, string $value): bool
    {
        $keyColumn = $this->keyColumn();
        $query = $this->db->prepare(
            "UPDATE pengaturan SET nilai = :value WHERE `{$keyColumn}` = :setting_key"
        );
        $query->execute([':value' => $value, ':setting_key' => $key]);

        if ($query->rowCount() > 0) {
            return true;
        }

        $check = $this->db->prepare(
            "SELECT COUNT(*) FROM pengaturan WHERE `{$keyColumn}` = ?"
        );
        $check->execute([$key]);
        if ((int) $check->fetchColumn() > 0) {
            return true;
        }

        $insert = $this->db->prepare(
            "INSERT INTO pengaturan (`{$keyColumn}`, nilai) VALUES (?, ?)"
        );

        return $insert->execute([$key, $value]);
    }
}
