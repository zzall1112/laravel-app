<?php
function kandidatEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$namaAdmin = isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : (isset($_SESSION['nama_admin']) ? $_SESSION['nama_admin'] : 'Administrator');
$inisialAdmin = strtoupper(substr((string) $namaAdmin, 0, 1));
$kandidat = isset($kandidat) && is_array($kandidat) ? $kandidat : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172554">
    <title>Data Kandidat | E-Voting OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { opacity: 1; transition: opacity .25s ease; }
        body.page-ready { opacity: 1; }
        body.page-leaving { opacity: 0; }
        .sidebar-link { transition: background-color .2s ease, color .2s ease, transform .2s ease; }
        .sidebar-link:hover { transform: translateX(3px); }
        .stat-card { transition: transform .2s ease, box-shadow .2s ease; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(15, 23, 42, .08); }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { transition-duration: .01ms !important; animation-duration: .01ms !important; } }
    </style>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800">
<div class="min-h-screen">
    <!-- SIDEBAR FIXED -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex h-screen w-64 -translate-x-full flex-col bg-blue-950 text-white transition-transform duration-300 md:translate-x-0">
        <!-- LOGO BRAND -->
        <div class="flex shrink-0 items-center gap-3 border-b border-white/10 px-5 py-6">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-sm">
                <img src="<?= appAsset('assets/img/logo.png') ?>" alt="Logo sekolah" class="h-full w-full object-contain" onerror="this.style.display='none'">
            </div>
            <div>
                <h1 class="text-lg font-extrabold">E-Voting OSIS</h1>
                <p class="text-xs text-blue-200">Panel Administrator</p>
            </div>
        </div>
        
        <!-- JUDUL MENU -->
        <div class="shrink-0 px-5 pb-2 pt-6">
            <p class="text-xs font-bold uppercase tracking-widest text-blue-300">Menu Utama</p>
        </div>

        <!-- NAVIGASI MENU -->
        <nav class="flex-1 space-y-2 overflow-y-auto px-3 py-3">
            <a href="index.php?route=/admin" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="index.php?route=/admin/kandidat" class="sidebar-link flex items-center gap-3 rounded-xl bg-yellow-400 px-4 py-3 font-bold text-blue-950">
                <svg class="w-5 h-5 shrink-0 text-blue-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Data Kandidat
            </a>
            <a href="index.php?route=/admin/siswa" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Data Siswa
            </a>
            <a href="index.php?route=/admin/token" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                Token Voting
            </a>
            <a href="index.php?route=/admin/hasil" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Hasil Voting
            </a>
            <a href="index.php?route=/admin/pengaturan" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Pengaturan
            </a>
        </nav>
        
        <!-- FOOTER SIDEBAR -->
        <div class="shrink-0 border-t border-white/10 p-4">
            <a href="index.php?route=/logout_admin" class="sidebar-link flex items-center justify-center gap-2 rounded-xl border border-red-300/30 px-4 py-3 text-center font-semibold text-red-200 hover:bg-red-500/20">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar
            </a>
        </div>
    </aside>

    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-slate-950/50 md:hidden" onclick="toggleSidebar()"></div>

    <main class="min-h-screen md:ml-64">
        <!-- HEADER STICKY -->
        <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white/95 backdrop-blur-sm px-4 py-4 shadow-sm sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="rounded-lg border border-slate-200 p-2 text-slate-700 md:hidden" aria-label="Buka Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div>
                    <h2 class="text-xl font-extrabold text-blue-950 sm:text-2xl">Data Kandidat</h2>
                    <p class="text-xs text-slate-500 sm:text-sm">Kelola pasangan calon ketua dan wakil ketua OSIS.</p>
                </div>
            </div>
            <div class="hidden items-center gap-3 sm:flex">
                <div class="text-right">
                    <p class="text-sm font-bold text-blue-950"><?= kandidatEscape($namaAdmin) ?></p>
                    <p class="text-xs text-slate-500">Administrator</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-400 font-extrabold text-blue-950">
                    <?= kandidatEscape($inisialAdmin) ?>
                </div>
            </div>
        </header>

        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <!-- BANNER HERO -->
            <section class="relative overflow-hidden rounded-2xl bg-blue-900 p-6 text-white shadow-lg sm:p-8">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex rounded-full bg-yellow-400 px-3 py-1 text-xs font-extrabold text-blue-950">PANEL ADMIN</span>
                    <h3 class="mt-4 text-2xl font-extrabold sm:text-3xl">Manajemen Kandidat</h3>
                    <p class="mt-3 text-sm leading-6 text-blue-100 sm:text-base">Kelola data pasangan calon, visi dan misi, serta foto kandidat.</p>
                    <a href="index.php?route=/admin/kandidat/tambah" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-yellow-400 px-5 py-3 font-bold text-blue-950 transition hover:bg-yellow-300">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tambah Kandidat
                    </a>
                </div>
                <div class="pointer-events-none absolute -right-8 -top-12 h-48 w-48 rounded-full border-[24px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-yellow-400/10"></div>
            </section>

            <?php if (!empty($flash) && is_array($flash)) { ?>
                <div class="rounded-xl border p-4 <?= ($flash['jenis'] ?? '') === 'success' ? 'border-green-200 bg-green-50 text-green-800' : 'border-red-200 bg-red-50 text-red-800' ?>" role="status">
                    <?= kandidatEscape($flash['pesan'] ?? '') ?>
                </div>
            <?php } ?>

            <!-- DAFTAR KANDIDAT -->
            <section>
                <div class="mb-4">
                    <h3 class="text-lg font-extrabold text-blue-950">Daftar Pasangan Kandidat</h3>
                    <p class="text-sm text-slate-500">Data kandidat yang tersimpan di database.</p>
                </div>

                <?php if (count($kandidat) > 0) { ?>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($kandidat as $item) { 
                            $foto = !empty($item['foto']) ? $item['foto'] : 'default.png'; 
                        ?>
                            <article class="stat-card flex flex-col h-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
                                <!-- FOTO KANDIDAT & BADGE NOMOR -->
                                <div class="relative w-full aspect-[4/3] bg-blue-950 overflow-hidden">
                                    <span class="absolute left-3 top-3 z-10 inline-flex items-center gap-1 rounded-full bg-yellow-400 px-3 py-1 text-xs font-black text-blue-950 shadow-md">
                                        Nomor <?= kandidatEscape($item['nomor_urut'] ?? '-') ?>
                                    </span>
                                    <img 
                                        src="<?= appAsset('assets/img/kandidat/' . rawurlencode(basename($foto))) ?>"
                                        alt="Foto kandidat <?= kandidatEscape($item['nama_ketua'] ?? '') ?>" 
                                        class="h-full w-full object-cover transition-transform duration-300 hover:scale-105" 
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="hidden h-full w-full items-center justify-center text-3xl font-extrabold text-blue-100">
                                        OSIS
                                    </div>
                                </div>

                                <!-- INFORMASI KANDIDAT -->
                                <div class="flex flex-col flex-1 p-5">
                                    <span class="inline-block w-fit rounded-md bg-blue-50 px-2.5 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-blue-900">
                                        PASANGAN CALON
                                    </span>

                                    <h4 class="mt-2 text-lg font-extrabold text-blue-950 leading-snug">
                                        <?= kandidatEscape($item['nama_ketua'] ?? '-') ?>
                                    </h4>
                                    <p class="mt-0.5 text-xs font-semibold text-slate-500">
                                        Wakil: <span class="text-slate-700"><?= kandidatEscape($item['nama_wakil'] ?? '-') ?></span>
                                    </p>

                                    <!-- VISI & MISI -->
                                    <div class="mt-4 flex-1 rounded-xl border border-slate-100 bg-slate-50 p-3.5 space-y-2.5">
                                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 border-b border-slate-200 pb-1.5">
                                            Visi &amp; Misi
                                        </p>
                                        
                                        <div>
                                            <span class="text-[11px] font-bold uppercase tracking-wide text-blue-900">Visi</span>
                                            <div class="mt-1 rounded-lg border border-slate-100 bg-white p-2.5 text-xs text-slate-700 leading-relaxed whitespace-pre-line">
                                                <?= !empty($item['visi']) ? kandidatEscape($item['visi']) : '-' ?>
                                            </div>
                                        </div>

                                        <div>
                                            <span class="text-[11px] font-bold uppercase tracking-wide text-blue-900">Misi</span>
                                            <div class="mt-1 rounded-lg border border-slate-100 bg-white p-2.5 text-xs text-slate-700 leading-relaxed whitespace-pre-line">
                                                <?= !empty($item['misi']) ? kandidatEscape($item['misi']) : '-' ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- TOMBOL AKSI -->
                                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-2.5">
                                        <a href="index.php?route=/admin/kandidat/edit&amp;id=<?= (int) $item['id'] ?>" 
                                           class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-xl bg-blue-50 px-4 py-2.5 text-xs font-bold text-blue-950 transition hover:bg-blue-100">
                                            <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            Edit
                                        </a>
                                        <form method="POST" action="index.php?route=/admin/kandidat" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus kandidat ini?')">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                            <input type="hidden" name="csrf_token" value="<?= kandidatEscape($csrfToken ?? '') ?>">
                                            <button type="submit" 
                                                    class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-red-50 px-4 py-2.5 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-yellow-100 text-blue-950">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <h4 class="mt-4 text-lg font-extrabold text-blue-950">Belum ada kandidat</h4>
                        <p class="mt-2 text-sm text-slate-500">Tambahkan pasangan calon untuk mulai mengelola data kandidat.</p>
                        <a href="index.php?route=/admin/kandidat/tambah" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-900 px-5 py-3 font-bold text-white transition hover:bg-blue-800">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            Tambah Kandidat
                        </a>
                    </div>
                <?php } ?>
            </section>
        </div>
    </main>
</div>
<script>
function toggleSidebar() {
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}
window.addEventListener('DOMContentLoaded', function () {
    document.body.classList.add('page-ready');
    document.querySelectorAll('a[href]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            var href = link.getAttribute('href');
            if (href && href.indexOf('javascript:') !== 0 && !link.target && !event.ctrlKey && !event.metaKey) {
                document.body.classList.add('page-leaving');
            }
        });
    });
});
</script>
</body>
</html>
