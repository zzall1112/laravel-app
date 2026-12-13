<?php
declare(strict_types=1);

class ModelKandidat
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db
            ->query('SELECT * FROM kandidat ORDER BY nomor_urut')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allWithVoteCounts(): array
    {
        $sql = "
            SELECT
                k.id,
                k.nomor_urut,
                k.nama_ketua,
                k.nama_wakil,
                k.visi,
                k.misi,
                k.foto,
                COUNT(s.id) AS jumlah_suara
            FROM kandidat k
            LEFT JOIN suara s ON s.kandidat_id = k.id
            GROUP BY k.id, k.nomor_urut, k.nama_ketua, k.nama_wakil, k.visi, k.misi, k.foto
            ORDER BY k.nomor_urut
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM kandidat')->fetchColumn();
    }

    public function find(int $id): array|false
    {
        $query = $this->db->prepare('SELECT * FROM kandidat WHERE id = ? LIMIT 1');
        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function numberExists(int $number, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM kandidat WHERE nomor_urut = :number';
        $params = [':number' => $number];

        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $exceptId;
        }

        $query = $this->db->prepare($sql);
        $query->execute($params);

        return (int) $query->fetchColumn() > 0;
    }

    public function create(array $data): bool
    {
        $query = $this->db->prepare("
            INSERT INTO kandidat (nomor_urut, nama_ketua, nama_wakil, visi, misi, foto)
            VALUES (:number, :leader, :deputy, :vision, :mission, :photo)
        ");

        return $query->execute([
            ':number' => $data['nomor_urut'],
            ':leader' => $data['nama_ketua'],
            ':deputy' => $data['nama_wakil'],
            ':vision' => $data['visi'],
            ':mission' => $data['misi'],
            ':photo' => $data['foto'] ?? 'default.png',
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $query = $this->db->prepare("
            UPDATE kandidat
            SET nomor_urut = :number,
                nama_ketua = :leader,
                nama_wakil = :deputy,
                visi = :vision,
                misi = :mission,
                foto = :photo
            WHERE id = :id
        ");

        return $query->execute([
            ':number' => $data['nomor_urut'],
            ':leader' => $data['nama_ketua'],
            ':deputy' => $data['nama_wakil'],
            ':vision' => $data['visi'],
            ':mission' => $data['misi'],
            ':photo' => $data['foto'] ?? 'default.png',
            ':id' => $id,
        ]);
    }

    public function voteCount(int $id): int
    {
        $query = $this->db->prepare('SELECT COUNT(*) FROM suara WHERE kandidat_id = ?');
        $query->execute([$id]);

        return (int) $query->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $query = $this->db->prepare('DELETE FROM kandidat WHERE id = ?');

        return $query->execute([$id]);
    }
}
