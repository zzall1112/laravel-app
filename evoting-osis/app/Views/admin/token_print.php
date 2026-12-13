<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Data Token</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
    <h2>Data Kode Token Pemilih</h2>
    <p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
    <table>
        <thead>
            <tr><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Kode Token</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php foreach ($tokens as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['nis']) ?></td>
                <td><?= htmlspecialchars($item['nama_siswa']) ?></td>
                <td><?= htmlspecialchars($item['kelas']) ?></td>
                <td style="font-family: monospace; font-weight: bold;"><?= htmlspecialchars($item['kode_token']) ?></td>
                <td><?= ucfirst($item['status_token']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
