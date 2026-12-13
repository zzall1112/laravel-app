<div class="sidebar">
    <div class="sidebar-brand">npc-rizal</div>
    <ul class="sidebar-menu">
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="siswa.php" class="<?= basename($_SERVER['PHP_SELF']) == 'siswa.php' ? 'active' : '' ?>">Data Siswa</a></li>
            <li><a href="guru.php" class="<?= basename($_SERVER['PHP_SELF']) == 'guru.php' ? 'active' : '' ?>">Data Guru</a></li>
        <?php else: ?>
            <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="siswa.php" class="<?= basename($_SERVER['PHP_SELF']) == 'siswa.php' ? 'active' : '' ?>">Data Siswa</a></li>
            <li><a href="profil.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : '' ?>">Profil</a></li>
        <?php endif; ?>
         <li><a href="#" onclick="konfirmasiLogout('../../auth/logout.php'); return false;">Logout</a></li>
    </ul>
</div>
    
<div class="main-content">
    <div class="topbar">
        <h3>Dashboard Utama</h3>
        <span>Halo, <b><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></b> (<?= ucfirst($_SESSION['role']); ?>)</span>
    </div>
    <div class="content-body">