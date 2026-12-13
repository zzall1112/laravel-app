
<?php
$currentRoute = isset($_GET['route'])
    ? '/' . trim($_GET['route'], '/')
    : parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$menuItems = array(
    array('url' => '/admin', 'label' => 'Dashboard', 'icon' => '▦'),
    array('url' => '/admin/siswa', 'label' => 'Data Siswa / Pemilih', 'icon' => '♙'),
    array('url' => '/admin/kandidat', 'label' => 'Data Kandidat', 'icon' => '♟'),
    array('url' => '/admin/token', 'label' => 'Token Voting', 'icon' => '▤'),
    array('url' => '/admin/hasil', 'label' => 'Hasil Voting', 'icon' => '▥'),
    array('url' => '/admin/pengaturan', 'label' => 'Pengaturan', 'icon' => '⚙')
);

$namaAdmin = isset($_SESSION['admin_nama'])
    ? $_SESSION['admin_nama']
    : (isset($_SESSION['username']) ? $_SESSION['username'] : 'Administrator');
?>

<div id="sidebar-overlay"
     class="fixed inset-0 z-40 hidden bg-black/50 md:hidden"></div>

<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-blue-800 text-white shadow-xl transition-transform duration-300 md:translate-x-0">

    <div class="border-b border-white/10 p-6">
        <div class="flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-xl font-bold text-blue-800">
                OS
            </div>
            <div>
                <h1 class="font-extrabold">E-Voting OSIS</h1>
                <p class="text-xs text-blue-200">Panel Administrator</p>
            </div>
        </div>

        <button id="close-sidebar"
                type="button"
                class="absolute right-4 top-5 rounded-lg p-2 md:hidden"
                aria-label="Tutup menu">✕</button>
    </div>

    <nav class="flex-1 space-y-2 overflow-y-auto p-5">
        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-blue-200">
            Menu Utama
        </p>

        <?php foreach ($menuItems as $item) { ?>
            <?php
            $active = ($currentRoute === $item['url']);
            ?>

            <a href="index.php?route=<?php echo rawurlencode($item['url']); ?>"
               class="flex items-center gap-3 rounded-xl px-4 py-3 transition
               <?php echo $active
                   ? 'bg-white font-bold text-blue-800'
                   : 'text-blue-50 hover:bg-white/10'; ?>">

                <span class="text-lg"><?php echo $item['icon']; ?></span>
                <span><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
        <?php } ?>
    </nav>

    <div class="border-t border-white/10 p-5">
        <p class="mb-3 truncate text-sm font-semibold">
            <?php echo htmlspecialchars($namaAdmin, ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <a href="index.php?route=/logout_admin"
           class="block rounded-xl bg-yellow-400 px-4 py-3 text-center font-bold text-blue-950 hover:bg-yellow-300">
            ⇥ Keluar
        </a>
    </div>
</aside>

<script>
(function () {
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebar-overlay');
    var openButton = document.getElementById('open-sidebar');
    var closeButton = document.getElementById('close-sidebar');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
    }

    if (openButton) {
        openButton.addEventListener('click', openSidebar);
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) {
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
            sidebar.classList.remove('-translate-x-full');
        } else {
            sidebar.classList.add('-translate-x-full');
        }
    });
})();
</script>
