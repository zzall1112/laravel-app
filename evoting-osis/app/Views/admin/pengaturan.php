<?php
function pengaturanEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$namaAdmin = $namaAdmin ?? 'Administrator';
$inisialAdmin = strtoupper(substr((string) $namaAdmin, 0, 1));
$statusVoting = $statusVoting ?? '0';
$adminData = $adminData ?? ['nama' => $namaAdmin, 'username' => 'admin'];
$isVotingAktif = ($statusVoting === '1' || strtolower((string)$statusVoting) === 'aktif');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172554">
    <title>Pengaturan Sistem | E-Voting OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { opacity: 1; transition: opacity .25s ease; }
        body.page-ready { opacity: 1; }
        body.page-leaving { opacity: 0; }
        .sidebar-link { transition: background-color .2s ease, color .2s ease, transform .2s ease; }
        .sidebar-link:hover { transform: translateX(3px); }
    </style>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800">

<div class="min-h-screen">
    <!-- SIDEBAR FIXED -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex h-screen w-64 -translate-x-full flex-col bg-blue-950 text-white transition-transform duration-300 md:translate-x-0">
        <!-- LOGO BRAND -->
        <div class="flex shrink-0 items-center gap-3 border-b border-white/10 px-5 py-6">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-sm">
                <img src="<?= appAsset('assets/img/logo.png') ?>" alt="Logo Sekolah" class="h-full w-full object-contain" onerror="this.style.display='none'">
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
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="2" stroke-width="2"/>
                    <rect x="14" y="3" width="7" height="7" rx="2" stroke-width="2"/>
                    <rect x="14" y="14" width="7" height="7" rx="2" stroke-width="2"/>
                    <rect x="3" y="14" width="7" height="7" rx="2" stroke-width="2"/>
                </svg>
                Dashboard
            </a>
            <a href="index.php?route=/admin/kandidat" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                </svg>
                Data Kandidat
            </a>
            <a href="index.php?route=/admin/siswa" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                Data Siswa
            </a>
            <a href="index.php?route=/admin/token" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
                </svg>
                Token Voting
            </a>
            <a href="index.php?route=/admin/hasil" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                </svg>
                Hasil Voting
            </a>
            <a href="index.php?route=/admin/pengaturan" class="sidebar-link flex items-center gap-3 rounded-xl bg-yellow-400 px-4 py-3 font-bold text-blue-950">
                <svg class="w-5 h-5 shrink-0 text-blue-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Pengaturan
            </a>
        </nav>

        <!-- FOOTER SIDEBAR -->
        <div class="shrink-0 border-t border-white/10 p-4">
            <a href="index.php?route=/logout_admin" class="sidebar-link flex items-center justify-center gap-2 rounded-xl border border-red-300/30 px-4 py-3 text-center font-semibold text-red-200 hover:bg-red-500/20">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H2.25"/>
                </svg>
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
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path></svg>
                </button>
                <div>
                    <h2 class="text-xl font-extrabold text-blue-950 sm:text-2xl">Pengaturan Sistem</h2>
                    <p class="text-xs text-slate-500 sm:text-sm">Atur status pemilihan dan akun administrator.</p>
                </div>
            </div>
            <div class="hidden items-center gap-3 sm:flex">
                <div class="text-right">
                    <p class="text-sm font-bold text-blue-950"><?= pengaturanEscape($namaAdmin) ?></p>
                    <p class="text-xs text-slate-500">Administrator</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-400 font-extrabold text-blue-950">
                    <?= pengaturanEscape($inisialAdmin) ?>
                </div>
            </div>
        </header>

        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <!-- BANNER HERO -->
            <section class="relative overflow-hidden rounded-2xl bg-blue-900 p-6 text-white shadow-lg sm:p-8">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex rounded-full bg-yellow-400 px-3 py-1 text-xs font-extrabold text-blue-950">PANEL ADMIN</span>
                    <h3 class="mt-4 text-2xl font-extrabold sm:text-3xl">Konfigurasi E-Voting</h3>
                    <p class="mt-3 text-sm leading-6 text-blue-100 sm:text-base">Kelola sesi waktu pemungutan suara dan ganti kredensial login admin secara aman.</p>
                </div>
                <div class="pointer-events-none absolute -right-8 -top-12 h-48 w-48 rounded-full border-[24px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-yellow-400/10"></div>
            </section>

            <?php if (!empty($flash) && is_array($flash)) { ?>
                <div class="rounded-xl border p-4 <?= ($flash['jenis'] ?? '') === 'success' ? 'border-green-200 bg-green-50 text-green-800' : 'border-red-200 bg-red-50 text-red-800' ?>" role="status">
                    <?= pengaturanEscape($flash['pesan'] ?? '') ?>
                </div>
            <?php } ?>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- FORM STATUS VOTING -->
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-900">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-extrabold text-blue-950">Status Pemungutan Suara</h3>
                            <p class="text-xs text-slate-500">Buka atau tutup akses voting bagi pemilih.</p>
                        </div>
                    </div>

                    <form method="POST" action="index.php?route=/admin/pengaturan" class="space-y-5">
                        <input type="hidden" name="aksi" value="update_status_voting">

                        <div class="rounded-xl bg-slate-50 p-4 border border-slate-200/80">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                                Status Voting Saat Ini
                            </label>

                            <div class="flex items-center gap-3">
                                <?php if ($isVotingAktif) { ?>
                                    <span class="inline-flex items-center gap-2 rounded-full bg-green-100 px-4 py-1.5 text-xs font-extrabold text-green-800">
                                        <span class="h-2 w-2 rounded-full bg-green-500 animate-pulse"></span> VOKING AKTIF
                                    </span>
                                <?php } else { ?>
                                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-4 py-1.5 text-xs font-extrabold text-amber-800">
                                        <span class="h-2 w-2 rounded-full bg-amber-500"></span> VOTING TIDAK AKTIF
                                    </span>
                                <?php } ?>
                            </div>
                        </div>

                        <div>
                            <label for="status_voting" class="block text-sm font-bold text-slate-700 mb-2">Ubah Status Pemilihan</label>
                            <select id="status_voting" name="status_voting" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-800 focus:border-blue-900 focus:outline-none focus:ring-1 focus:ring-blue-900">
                                <option value="1" <?= $isVotingAktif ? 'selected' : '' ?>>Aktif (Buka Pemungutan Suara)</option>
                                <option value="0" <?= !$isVotingAktif ? 'selected' : '' ?>>Tidak Aktif (Tutup Pemungutan Suara)</option>
                            </select>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-950 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-900">
                            Simpan Perubahan Status
                        </button>
                    </form>
                </section>

                <!-- FORM PROFIL ADMIN -->
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-yellow-50 text-yellow-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-extrabold text-blue-950">Akun Administrator</h3>
                            <p class="text-xs text-slate-500">Ubah nama, username, atau password akun.</p>
                        </div>
                    </div>

                    <form method="POST" action="index.php?route=/admin/pengaturan" class="space-y-4">
                        <input type="hidden" name="aksi" value="update_profil_admin">

                        <div>
                            <label for="nama" class="block text-xs font-bold text-slate-700 mb-1">Nama Administrator</label>
                            <input type="text" id="nama" name="nama" value="<?= pengaturanEscape($adminData['nama'] ?? '') ?>" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold focus:border-blue-900 focus:outline-none">
                        </div>

                        <div>
                            <label for="username" class="block text-xs font-bold text-slate-700 mb-1">Username</label>
                            <input type="text" id="username" name="username" value="<?= pengaturanEscape($adminData['username'] ?? '') ?>" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold focus:border-blue-900 focus:outline-none">
                        </div>

                        <div class="border-t border-slate-100 pt-3">
                            <label for="password_lama" class="block text-xs font-bold text-slate-700 mb-1">Password Lama <span class="text-red-500">*</span></label>
                            <input type="password" id="password_lama" name="password_lama" required placeholder="Masukkan password saat ini" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-900 focus:outline-none">
                        </div>

                        <div>
                            <label for="password_baru" class="block text-xs font-bold text-slate-700 mb-1">Password Baru (Opsional)</label>
                            <input type="password" id="password_baru" name="password_baru" placeholder="Kosongkan jika tidak ingin merubah" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-900 focus:outline-none">
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-yellow-400 px-5 py-3 text-sm font-bold text-blue-950 transition hover:bg-yellow-300">
                            Perbarui Akun Admin
                        </button>
                    </form>
                </section>
            </div>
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
