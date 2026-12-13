<?php
function kandidatFormEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$namaAdmin = isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : (isset($_SESSION['nama_admin']) ? $_SESSION['nama_admin'] : 'Administrator');
$inisialAdmin = strtoupper(substr((string) $namaAdmin, 0, 1));
$data = isset($data) && is_array($data) ? $data : [];
$isEdit = !empty($data['id']);
$actionUrl = 'index.php?route=/admin/kandidat';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172554">
    <title><?= $isEdit ? 'Edit Kandidat' : 'Tambah Kandidat' ?> | E-Voting OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { opacity: 1; transition: opacity .25s ease; }
        body.page-ready { opacity: 1; }
        body.page-leaving { opacity: 0; }
        .sidebar-link { transition: background-color .2s ease, color .2s ease, transform .2s ease; }
        .sidebar-link:hover { transform: translateX(3px); }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { transition-duration: .01ms !important; animation-duration: .01ms !important; } }
    </style>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800">
<div class="min-h-screen">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-blue-950 text-white transition-transform duration-300 md:translate-x-0">
        <div class="flex shrink-0 items-center gap-3 border-b border-white/10 px-5 py-6">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-sm">
                <img src="<?= appAsset('assets/img/logo.png') ?>" alt="Logo sekolah" class="h-full w-full object-contain" onerror="this.style.display='none'">
            </div>
            <div>
                <h1 class="text-lg font-extrabold">E-Voting OSIS</h1>
                <p class="text-xs text-blue-200">Panel Administrator</p>
            </div>
        </div>
        <div class="shrink-0 px-5 pb-2 pt-6">
            <p class="text-xs font-bold uppercase tracking-widest text-blue-300">Menu Utama</p>
        </div>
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
        <div class="border-t border-white/10 p-4">
            <a href="index.php?route=/logout_admin" class="sidebar-link flex items-center justify-center gap-2 rounded-xl border border-red-300/30 px-4 py-3 text-center font-semibold text-red-200 hover:bg-red-500/20">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar
            </a>
        </div>
    </aside>
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-slate-950/50 md:hidden" onclick="toggleSidebar()"></div>
    <main class="min-h-screen md:ml-64">
        <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white px-4 py-4 shadow-sm sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="rounded-lg border border-slate-200 p-2 text-slate-700 md:hidden" aria-label="Buka Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div>
                    <h2 class="text-xl font-extrabold text-blue-950 sm:text-2xl"><?= $isEdit ? 'Edit Kandidat' : 'Tambah Kandidat' ?></h2>
                    <p class="text-xs text-slate-500 sm:text-sm">Kelola pasangan calon ketua dan wakil ketua OSIS.</p>
                </div>
            </div>
            <div class="hidden items-center gap-3 sm:flex">
                <div class="text-right">
                    <p class="text-sm font-bold text-blue-950"><?= kandidatFormEscape($namaAdmin) ?></p>
                    <p class="text-xs text-slate-500">Administrator</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-400 font-extrabold text-blue-950">
                    <?= kandidatFormEscape($inisialAdmin) ?>
                </div>
            </div>
        </header>
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="relative overflow-hidden rounded-2xl bg-blue-900 p-6 text-white shadow-lg sm:p-8">
                <div class="relative z-10">
                    <span class="inline-flex rounded-full bg-yellow-400 px-3 py-1 text-xs font-extrabold text-blue-950">PANEL ADMIN</span>
                    <h3 class="mt-4 text-2xl font-extrabold sm:text-3xl"><?= $isEdit ? 'Perbarui Data Kandidat' : 'Tambah Pasangan Kandidat' ?></h3>
                    <p class="mt-3 text-sm leading-6 text-blue-100">Isi informasi pasangan calon, visi dan misi, serta foto kandidat.</p>
                </div>
                <div class="pointer-events-none absolute -right-8 -top-12 h-48 w-48 rounded-full border-[24px] border-white/10"></div>
            </section>
            
            <form method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <input type="hidden" name="aksi" value="<?= $isEdit ? 'edit' : 'tambah' ?>">
                <input type="hidden" name="csrf_token" value="<?= kandidatFormEscape($csrfToken ?? '') ?>">
                <?php if ($isEdit) { ?><input type="hidden" name="id" value="<?= (int) $data['id'] ?>"><?php } ?>
                
                <div class="border-b border-slate-100 p-5 sm:p-6">
                    <h3 class="text-lg font-extrabold text-blue-950">Informasi Kandidat</h3>
                    <p class="mt-1 text-sm text-slate-500">Kolom bertanda wajib harus diisi.</p>
                </div>
                
                <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">
                    <div>
                        <label for="nomor_urut" class="mb-2 block text-sm font-bold text-blue-950">Nomor urut <span class="text-red-600">*</span></label>
                        <input id="nomor_urut" name="nomor_urut" type="number" min="1" step="1" required value="<?= kandidatFormEscape($data['nomor_urut'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100" placeholder="Contoh: 1">
                    </div>
                    <div>
                        <label for="nama_ketua" class="mb-2 block text-sm font-bold text-blue-950">Nama calon ketua <span class="text-red-600">*</span></label>
                        <input id="nama_ketua" name="nama_ketua" type="text" maxlength="150" required value="<?= kandidatFormEscape($data['nama_ketua'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100" placeholder="Nama lengkap ketua">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="nama_wakil" class="mb-2 block text-sm font-bold text-blue-950">Nama calon wakil ketua <span class="text-red-600">*</span></label>
                        <input id="nama_wakil" name="nama_wakil" type="text" maxlength="150" required value="<?= kandidatFormEscape($data['nama_wakil'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100" placeholder="Nama lengkap wakil ketua">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="visi" class="mb-2 block text-sm font-bold text-blue-950">Visi</label>
                        <textarea id="visi" name="visi" rows="4" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100" placeholder="Tuliskan visi pasangan kandidat"><?= kandidatFormEscape($data['visi'] ?? '') ?></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="misi" class="mb-2 block text-sm font-bold text-blue-950">Misi</label>
                        <textarea id="misi" name="misi" rows="5" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100" placeholder="Tuliskan misi pasangan kandidat"><?= kandidatFormEscape($data['misi'] ?? '') ?></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="foto" class="mb-2 block text-sm font-bold text-blue-950">Foto kandidat</label>
                        <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-300 bg-white text-sm text-slate-700 file:mr-4 file:rounded-l-xl file:border-0 file:bg-blue-100 file:px-4 file:py-3 file:font-bold file:text-blue-950 hover:file:bg-blue-200">
                        <p class="mt-2 text-xs text-slate-500">Format JPG, PNG, atau WEBP. Ukuran maksimal 3 MB. <?= $isEdit ? 'Kosongkan jika tidak ingin mengganti foto.' : '' ?></p>
                        <?php if (!empty($data['foto'])) { ?>
                            <div class="mt-4">
                                <p class="mb-2 text-sm font-semibold text-slate-600">Foto saat ini</p>
                                <img src="<?= appAsset('assets/img/kandidat/' . rawurlencode(basename($data['foto']))) ?>" alt="Foto kandidat saat ini" class="h-40 w-40 rounded-2xl border border-slate-200 object-cover" onerror="this.style.display='none'">
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 p-5 sm:flex-row sm:justify-end sm:p-6">
                    <a href="index.php?route=/admin/kandidat" class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-center font-bold text-slate-700 transition hover:bg-slate-100">Batal</a>
                    <button type="submit" class="rounded-xl bg-blue-900 px-5 py-3 font-bold text-white transition hover:bg-blue-800"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Kandidat' ?></button>
                </div>
            </form>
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
            if (href && href.indexOf('javascript:') !== 0 && !link.target && !event.ctrlKey && !event.metaKey) document.body.classList.add('page-leaving');
        });
    });
});
</script>
</body>
</html>
