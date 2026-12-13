<!DOCTYPE html>
<html>
<head>
<title>Data Siswa</title>
</head>
<body>
<h1>Data Siswa</h1>
<a href="index.php?action=create">Tambah Siswa</a>
<table border="1">
<thead>
<tr>
<th>NIS</th>
<th>Nama</th>
<th>Alamat</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php foreach ($data_siswa as $siswa): ?>
<tr>
<td><?php echo htmlspecialchars($siswa['nis']);
?></td>
<td><?php echo htmlspecialchars($siswa['nama']);
?></td>
<td><?php echo htmlspecialchars($siswa['alamat']);
?></td>
<td>
<a href="index.php?action=edit&id=<?php echo
$siswa['id']; ?>">Edit</a>
<a href="index.php?action=delete&id=<?php echo
$siswa['id']; ?>" onclick="return confirm('Yakin hapus
data?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody> </table>
</body>
</html>