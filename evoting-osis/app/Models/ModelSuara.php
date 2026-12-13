<?php
declare(strict_types=1);

class ModelSuara
{
    public function __construct(private PDO $db) {}

    public function count(): int
    {
        return (int) $this->db->query('
            SELECT COUNT(*)
            FROM suara v
            INNER JOIN siswa s ON s.id = v.siswa_id
        ')->fetchColumn();
    }

    public function hasVoted(int $siswaId): bool
    {
        $query = $this->db->prepare('SELECT COUNT(*) FROM suara WHERE siswa_id = ?');
        $query->execute([$siswaId]);

        return (int) $query->fetchColumn() > 0;
    }

    public function castVote(int $siswaId, int $kandidatId): bool
    {
        $query = $this->db->prepare('INSERT INTO suara (siswa_id, kandidat_id) VALUES (?, ?)');

        return $query->execute([$siswaId, $kandidatId]);
    }

    public function resultsByCandidate(): array
    {
        $sql = "
            SELECT k.id, k.nomor_urut, k.nomor_urut AS no_urut,
                   k.nama_ketua, k.nama_ketua AS ketua,
                   k.nama_wakil, k.nama_wakil AS wakil,
                   k.foto, COUNT(p.id) AS total_suara
            FROM kandidat k
            LEFT JOIN suara v ON v.kandidat_id = k.id
            LEFT JOIN siswa p ON p.id = v.siswa_id
            GROUP BY k.id, k.nomor_urut, k.nama_ketua, k.nama_wakil, k.foto
            ORDER BY k.nomor_urut
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
