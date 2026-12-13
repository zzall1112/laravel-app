<?php
function tokenEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$namaAdmin = isset($namaAdmin) ? $namaAdmin : (isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : 'Administrator');
$inisialAdmin = strtoupper(substr((string) $namaAdmin, 0, 1));
$tokens = isset($tokens) && is_array($tokens) ? $tokens : [];
$daftarKelas = isset($daftarKelas) && is_array($daftarKelas) ? $daftarKelas : [];
$search = isset($search) ? $search : '';
$kelasFilter = isset($kelasFilter) ? $kelasFilter : '';
$statusFilter = isset($statusFilter) ? $statusFilter : '';
$totalTokenCount = isset($totalToken) ? (int) $totalToken : count($tokens);
$totalAktifCount = isset($totalAktif) ? (int) $totalAktif : 0;
$totalTerpakaiCount = isset($totalTerpakai) ? (int) $totalTerpakai : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172554">
    <title>Token Voting | E-Voting OSIS</title>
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
    <aside
        id="sidebar"
        class="fixed inset-y-0 left-0 z-50 flex h-screen w-64 -translate-x-full flex-col bg-blue-950 text-white transition-transform duration-300 md:translate-x-0">

        <!-- LOGO BRAND -->
        <div class="flex shrink-0 items-center gap-3 border-b border-white/10 px-5 py-6">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-sm">
                <img
                    src="<?= appAsset('assets/img/logo.png') ?>"
                    alt="Logo Sekolah"
                    class="h-full w-full object-contain"
                    loading="eager"
                    onerror="this.onerror=null; this.src='<?= appAsset('assets/img/logo.png') ?>';">
            </div>

            <div>
                <h1 class="text-lg font-extrabold">E-Voting OSIS</h1>
                <p class="text-xs text-blue-200">Panel Administrator</p>
            </div>
        </div>

        <!-- JUDUL MENU -->
        <div class="shrink-0 px-5 pb-2 pt-6">
            <p class="text-xs font-bold uppercase tracking-widest text-blue-300">
                Menu Utama
            </p>
        </div>

        <!-- NAVIGASI MENU -->
        <nav class="flex-1 space-y-2 overflow-y-auto px-3 py-3">

            <a href="index.php?route=/admin"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            <a href="index.php?route=/admin/kandidat"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Data Kandidat
            </a>

            <a href="index.php?route=/admin/siswa"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Data Siswa
            </a>

            <a href="index.php?route=/admin/token"
                class="sidebar-link flex items-center gap-3 rounded-xl bg-yellow-400 px-4 py-3 font-bold text-blue-950">
                <svg class="w-5 h-5 shrink-0 text-blue-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                Token Voting
            </a>

            <a href="index.php?route=/admin/hasil"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Hasil Voting
            </a>

            <a href="index.php?route=/admin/pengaturan"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Pengaturan
            </a>

        </nav>

        <!-- FOOTER SIDEBAR -->
        <div class="shrink-0 border-t border-white/10 p-4">

            <a href="index.php?route=/logout_admin"
                class="sidebar-link flex items-center justify-center gap-2 rounded-xl border border-red-300/30 px-4 py-3 text-center font-semibold text-red-200 hover:bg-red-500/20">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar
            </a>
        </div>
    </aside>

    <!-- OVERLAY MOBILE -->
    <div
        id="sidebarOverlay"
        class="fixed inset-0 z-40 hidden bg-slate-950/50 md:hidden"
        onclick="toggleSidebar()">
    </div>

    <!-- KONTEN UTAMA -->
    <main class="min-h-screen md:ml-64">

        <!-- HEADER STICKY -->
        <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white/95 backdrop-blur-sm px-4 py-4 shadow-sm sm:px-6 lg:px-8">

            <div class="flex items-center gap-3">
                <button
                    type="button"
                    onclick="toggleSidebar()"
                    class="rounded-lg border border-slate-200 p-2 text-slate-700 md:hidden"
                    aria-label="Buka Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <div>
                    <h2 class="text-xl font-extrabold text-blue-950 sm:text-2xl">
                        Token Voting
                    </h2>
                    <p class="text-xs text-slate-500 sm:text-sm">
                        Kelola kode akses token pemilih untuk voting OSIS.
                    </p>
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <div class="text-right">
                    <p class="text-sm font-bold text-blue-950">
                        <?= tokenEscape($namaAdmin) ?>
                    </p>
                    <p class="text-xs text-slate-500">Administrator</p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-400 font-extrabold text-blue-950">
                    <?= tokenEscape($inisialAdmin) ?>
                </div>
            </div>
        </header>

        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            <!-- BANNER HERO -->
            <section class="relative overflow-hidden rounded-2xl bg-blue-900 p-6 text-white shadow-lg sm:p-8">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex rounded-full bg-yellow-400 px-3 py-1 text-xs font-extrabold text-blue-950">
                        PANEL ADMIN
                    </span>

                    <h3 class="mt-4 text-2xl font-extrabold sm:text-3xl">
                        Manajemen Token Voting
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-blue-100 sm:text-base">
                        Unggah file Excel siswa untuk membuat token secara massal. Siswa yang sudah memiliki token akan dilewati.
                    </p>

<?php
// Siapkan URL Export dengan mempertahankan state pencarian & filter saat ini
$exportParams = $_GET;
$exportParams['export'] = 'excel';
$urlExcel = 'index.php?' . http_build_query($exportParams);

$exportParams['export'] = 'pdf';
$urlPdf = 'index.php?' . http_build_query($exportParams);
?>
                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <form method="POST" action="index.php?route=/admin/token" enctype="multipart/form-data" class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                            <input type="hidden" name="aksi" value="import_excel">
                            <input type="hidden" name="csrf_token" value="<?= tokenEscape($csrfToken ?? '') ?>">
                            <input
                                type="file"
                                name="file_excel"
                                accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                                required
                                class="block w-full max-w-md rounded-xl border border-white/30 bg-white/10 text-sm text-white file:mr-4 file:border-0 file:bg-white file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-blue-950">
                            <button type="submit"
                                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-yellow-400 px-5 py-2.5 text-sm font-bold text-blue-950 shadow-md transition hover:bg-yellow-300">
                                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Upload &amp; Generate Token
                            </button>
                        </form>
                        
                        <a href="<?= tokenEscape($urlPdf) ?>" target="_blank"
                            class="inline-flex items-center gap-2 rounded-xl bg-red-500 px-5 py-2.5 text-sm sm:text-base font-bold text-white transition hover:bg-red-600 shadow-md">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Unduh PDF
                        </a>

                        <a href="<?= tokenEscape($urlExcel) ?>"
                            class="inline-flex items-center gap-2 rounded-xl bg-green-500 px-5 py-2.5 text-sm sm:text-base font-bold text-white transition hover:bg-green-600 shadow-md">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Unduh Excel
                        </a>
                    </div>
                </div>

                <div class="pointer-events-none absolute -right-8 -top-12 h-48 w-48 rounded-full border-[24px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-yellow-400/10"></div>
            </section>

            <?php if (!empty($flash) && is_array($flash)) { ?>
                <div class="rounded-xl border p-4 <?= ($flash['jenis'] ?? '') === 'success' ? 'border-green-200 bg-green-50 text-green-800' : 'border-red-200 bg-red-50 text-red-800' ?>" role="status">
                    <?= $flash['pesan'] ?? '' ?>
                </div>
            <?php } ?>

            <!-- KARTU RINGKASAN TOKEN -->
            <section class="grid grid-cols-1 gap-3 sm:gap-4 sm:grid-cols-3">
                <div class="stat-card rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">TOTAL TOKEN</span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-blue-950">
                        <?= number_format($totalTokenCount, 0, ',', '.') ?>
                    </p>
                    <p class="mt-1 text-[11px] sm:text-xs text-slate-500">Token terdaftar</p>
                </div>

                <div class="stat-card rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">TOKEN AKTIF</span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-green-700">
                        <?= number_format($totalAktifCount, 0, ',', '.') ?>
                    </p>
                    <p class="mt-1 text-[11px] sm:text-xs text-slate-500">Siap digunakan pemilih</p>
                </div>

                <div class="stat-card rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">TOKEN TERPAKAI</span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-600">
                        <?= number_format($totalTerpakaiCount, 0, ',', '.') ?>
                    </p>
                    <p class="mt-1 text-[11px] sm:text-xs text-slate-500">Telah digunakan voting</p>
                </div>
            </section>

            <!-- TABEL DAN FILTER TOKEN -->
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <!-- BARIS CARI & FILTER -->
                <div class="border-b border-slate-100 p-5 sm:p-6">
                    <form method="GET" action="index.php" class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <input type="hidden" name="route" value="/admin/token">

                        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
                            <!-- Input Pencarian -->
                            <div class="relative flex-1">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </span>
                                <input
                                    type="text"
                                    name="q"
                                    value="<?= tokenEscape($search) ?>"
                                    placeholder="Cari NIS, Nama Siswa, atau Kode Token..."
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-blue-700 focus:bg-white focus:ring-2 focus:ring-blue-100">
                            </div>

                            <!-- Filter Status -->
                            <div class="w-full sm:w-40">
                                <select
                                    name="status"
                                    onchange="this.form.submit()"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none transition focus:border-blue-700 focus:bg-white focus:ring-2 focus:ring-blue-100">
                                    <option value="">Semua Status</option>
                                    <option value="aktif" <?= $statusFilter === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="terpakai" <?= ($statusFilter === 'terpakai' || $statusFilter === 'digunakan') ? 'selected' : '' ?>>Terpakai</option>
                                </select>
                            </div>

                            <!-- Filter Kelas -->
                            <div class="w-full sm:w-44">
                                <select
                                    name="kelas"
                                    onchange="this.form.submit()"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none transition focus:border-blue-700 focus:bg-white focus:ring-2 focus:ring-blue-100">
                                    <option value="">Semua Kelas</option>
                                    <?php foreach ($daftarKelas as $k) { ?>
                                        <option value="<?= tokenEscape($k) ?>" <?= $kelasFilter === $k ? 'selected' : '' ?>>
                                            Kelas <?= tokenEscape($k) ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="submit"
                                class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">
                                Cari
                            </button>
                            <?php if ($search !== '' || $kelasFilter !== '' || $statusFilter !== '') { ?>
                                <a
                                    href="index.php?route=/admin/token"
                                    class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                                    Reset
                                </a>
                            <?php } ?>
                        </div>
                    </form>
                </div>

                <!-- TABEL DATA TOKEN -->
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[750px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4">NIS</th>
                                <th class="px-6 py-4">Nama Siswa</th>
                                <th class="px-6 py-4">Kelas</th>
                                <th class="px-6 py-4 text-center">Kode Token</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (count($tokens) > 0) { ?>
                                <?php $no = 1; foreach ($tokens as $item) {
                                    $isAktif = strtolower($item['status_token'] ?? '') === 'aktif';
                                ?>
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-6 py-4 text-slate-400 font-medium">
                                            <?= $no++ ?>
                                        </td>
                                        <td class="px-6 py-4 font-mono font-semibold text-slate-700">
                                            <?= tokenEscape($item['nis'] ?? '-') ?>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-blue-950">
                                            <?= tokenEscape($item['nama_siswa'] ?? '-') ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                                <?= tokenEscape($item['kelas'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-block font-mono font-bold text-blue-900 bg-blue-50 border border-blue-200 rounded-lg px-3 py-1.5 tracking-wider text-sm shadow-xs select-all">
                                                <?= tokenEscape($item['kode_token'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <?php if ($isAktif) { ?>
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                                    Aktif
                                                </span>
                                            <?php } else { ?>
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                    Terpakai
                                                </span>
                                            <?php } ?>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <!-- Reset Kode Token -->
                                                <form method="POST" action="index.php?route=/admin/token" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin mereset kode token ini?')">
                                                    <input type="hidden" name="aksi" value="reset_token">
                                                    <input type="hidden" name="token_id" value="<?= (int) $item['token_id'] ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= tokenEscape($csrfToken ?? '') ?>">
                                                    <button type="submit" class="rounded-lg bg-blue-100 px-2.5 py-1.5 text-xs font-bold text-blue-900 transition hover:bg-blue-200">
                                                        Reset Kode
                                                    </button>
                                                </form>

                                                <!-- Hapus Token -->
                                                <form method="POST" action="index.php?route=/admin/token" class="inline" onsubmit="return confirm('Yakin ingin menghapus data token ini?')">
                                                    <input type="hidden" name="aksi" value="hapus_token">
                                                    <input type="hidden" name="token_id" value="<?= (int) $item['token_id'] ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= tokenEscape($csrfToken ?? '') ?>">
                                                    <button type="submit" class="rounded-lg bg-red-100 px-2.5 py-1.5 text-xs font-bold text-red-700 transition hover:bg-red-200">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                        <p class="font-semibold text-slate-700">Tidak ada data token yang ditemukan.</p>
                                        <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Generate Token Massal" untuk membuat token bagi siswa yang belum memiliki token.</p>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- FOOTER TABEL -->
                <div class="flex flex-col gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4 text-sm sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-slate-500">
                        Menampilkan <strong class="text-slate-700"><?= count($tokens) ?></strong> data token.
                    </p>
                </div>

            </section>

        </div>
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        const isClosed = sidebar.classList.contains('-translate-x-full');

        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        requestAnimationFrame(function () {
            document.body.classList.add('page-ready');
        });
    });

    document.querySelectorAll('a[href]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            const href = link.getAttribute('href');

            if (
                !href ||
                href.charAt(0) === '#' ||
                link.target === '_blank' ||
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            if (href.indexOf('index.php?route=') !== 0) {
                return;
            }

            event.preventDefault();
            document.body.classList.remove('page-ready');
            document.body.classList.add('page-leaving');

            window.setTimeout(function () {
                window.location.href = href;
            }, 180);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (!sidebar.classList.contains('-translate-x-full')) {
                toggleSidebar();
            }
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) {
            sidebarOverlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            sidebar.classList.remove('-translate-x-full');
        } else {
            sidebar.classList.add('-translate-x-full');
        }
    });
</script>

</body>
</html>
