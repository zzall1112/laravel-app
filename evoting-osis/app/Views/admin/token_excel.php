<?php if (!isset($tokens)) exit; ?>
<table border="1">
    <thead>
        <tr><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Kode Token</th><th>Status</th></tr>
    </thead>
    <tbody>
        <?php foreach ($tokens as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['nis']) ?></td>
            <td><?= htmlspecialchars($item['nama_siswa']) ?></td>
            <td><?= htmlspecialchars($item['kelas']) ?></td>
            <td><?= htmlspecialchars($item['kode_token']) ?></td>
            <td><?= ucfirst($item['status_token']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
