<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<h2>Profil Pengguna</h2>
<hr class="mb-3" style="border:0; border-top:1px solid #e5e7eb; margin-bottom:16px;">

<div class="table-container" style="padding: 24px; max-width: 500px;">
    <p><strong>Username:</strong> <?= htmlspecialchars($_SESSION['username']); ?></p>
    <p style="margin-top: 10px;"><strong>Nama Lengkap:</strong> <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></p>
    <p style="margin-top: 10px;"><strong>Role Akses:</strong> <span style="text-transform: uppercase; font-weight: bold; color: var(--primary);"><?= htmlspecialchars($_SESSION['role']); ?></span></p>
</div>

<?php require_once '../../includes/footer.php'; ?>