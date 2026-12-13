<?php
function dashboardEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$namaAdmin = isset($namaAdmin) ? $namaAdmin : 'Administrator';
$totalSiswa = isset($totalSiswa) ? (int) $totalSiswa : 0;
$totalKandidat = isset($totalKandidat) ? (int) $totalKandidat : 0;
$totalSuara = isset($totalSuara) ? (int) $totalSuara : 0;
$totalToken = isset($totalToken) ? (int) $totalToken : 0;
$totalTokenAktif = isset($totalTokenAktif) ? (int) $totalTokenAktif : 0;
$totalTokenTerpakai = isset($totalTokenTerpakai) ? (int) $totalTokenTerpakai : 0;
$siswaSudahMemilih = isset($siswaSudahMemilih) ? (int) $siswaSudahMemilih : 0;
$siswaBelumMemilih = isset($siswaBelumMemilih) ? (int) $siswaBelumMemilih : 0;
$persentasePartisipasi = isset($persentasePartisipasi)
    ? (float) $persentasePartisipasi
    : 0;
$statusVoting = isset($statusVoting) ? $statusVoting : 'tidak aktif';
$dataKandidat = isset($dataKandidat) && is_array($dataKandidat)
    ? $dataKandidat
    : [];

$statusAktif = $statusVoting === 'aktif';
$inisialAdmin = strtoupper(substr((string) $namaAdmin, 0, 1));

$totalSuaraKandidat = 0;
foreach ($dataKandidat as $item) {
    $totalSuaraKandidat += (int) $item['jumlah_suara'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172554">
    <title>Dashboard Admin | E-Voting OSIS</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { opacity: 1; transition: opacity .25s ease; }
        body.page-ready { opacity: 1; }
        body.page-leaving { opacity: 0; }

        .sidebar-link {
            transition: background-color .2s ease, color .2s ease,
                        transform .2s ease;
        }

        .sidebar-link:hover {
            transform: translateX(3px);
        }

        .stat-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, .08);
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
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
                class="sidebar-link flex items-center gap-3 rounded-xl bg-yellow-400 px-4 py-3 font-bold text-blue-950">
                <svg class="w-5 h-5 shrink-0 text-blue-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="2" stroke-width="2"/>
                    <rect x="14" y="3" width="7" height="7" rx="2" stroke-width="2"/>
                    <rect x="14" y="14" width="7" height="7" rx="2" stroke-width="2"/>
                    <rect x="3" y="14" width="7" height="7" rx="2" stroke-width="2"/>
                </svg>
                Dashboard
            </a>

            <a href="index.php?route=/admin/kandidat"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                </svg>
                Data Kandidat
            </a>

            <a href="index.php?route=/admin/siswa"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                Data Siswa
            </a>

            <a href="index.php?route=/admin/token"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
                </svg>
                Token Voting
            </a>

            <a href="index.php?route=/admin/hasil"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                </svg>
                Hasil Voting
            </a>

            <a href="index.php?route=/admin/pengaturan"
                class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Pengaturan
            </a>

        </nav>

        <!-- FOOTER SIDEBAR -->
        <div class="shrink-0 border-t border-white/10 p-4">

            <a href="index.php?route=/logout_admin"
                class="sidebar-link flex items-center justify-center gap-2 rounded-xl border border-red-300/30 px-4 py-3 text-center font-semibold text-red-200 hover:bg-red-500/20">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H2.25"/>
                </svg>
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
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path></svg>
                </button>

                <div>
                    <h2 class="text-xl font-extrabold text-blue-950 sm:text-2xl">
                        Dashboard
                    </h2>
                    <p class="text-xs text-slate-500 sm:text-sm">
                        Ringkasan sistem pemilihan OSIS
                    </p>
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <div class="text-right">
                    <p class="text-sm font-bold text-blue-950">
                        <?= dashboardEscape($namaAdmin) ?>
                    </p>
                    <p class="text-xs text-slate-500">Administrator</p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-400 font-extrabold text-blue-950">
                    <?= dashboardEscape($inisialAdmin) ?>
                </div>
            </div>
        </header>

        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            <!-- BANNER SELAMAT DATANG -->
            <section class="relative overflow-hidden rounded-2xl bg-blue-900 p-6 text-white shadow-lg sm:p-8">

                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex rounded-full bg-yellow-400 px-3 py-1 text-xs font-extrabold text-blue-950">
                        PANEL ADMIN
                    </span>

                    <h3 class="mt-4 text-2xl font-extrabold sm:text-3xl">
                        Selamat datang, <?= dashboardEscape($namaAdmin) ?>!
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-blue-100 sm:text-base">
                        Kelola pemilih, kandidat, token, dan pantau hasil
                        pemungutan suara OSIS melalui dashboard ini.
                    </p>

                    <a href="index.php?route=/admin/hasil"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-yellow-400 px-5 py-3 font-bold text-blue-950 transition hover:bg-yellow-300">
                        Lihat Hasil Voting
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path></svg>
                    </a>
                </div>

                <div class="pointer-events-none absolute -right-8 -top-12 h-48 w-48 rounded-full border-[24px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-yellow-400/10"></div>
            </section>

            <!-- STATUS VOTING -->
            <section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="font-extrabold text-blue-950">
                        Status Pemungutan Suara
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Status saat ini berdasarkan pengaturan sistem.
                    </p>
                </div>

                <?php if ($statusAktif) { ?>
                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-green-100 px-4 py-2 text-sm font-bold text-green-800">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        Voting Aktif
                    </span>
                <?php } else { ?>
                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-800">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Voting Tidak Aktif
                    </span>
                <?php } ?>
            </section>

            <!-- KARTU STATISTIK -->
            <section>
                <div class="mb-4">
                    <h3 class="text-lg font-extrabold text-blue-950">
                        Statistik Sistem
                    </h3>
                    <p class="text-sm text-slate-500">
                        Data aktual dari database.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-5.25 6.557c0 1.516.306 2.96.862 4.275"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">SISWA</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-500">Total Siswa</p>
                        <p class="mt-1 text-3xl font-extrabold text-blue-950">
                            <?= number_format($totalSiswa, 0, ',', '.') ?>
                        </p>
                        <a href="index.php?route=/admin/siswa" class="mt-3 inline-flex items-center gap-1 text-sm font-bold text-blue-700 hover:underline">
                            Lihat data <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path></svg>
                        </a>
                    </div>

                    <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-50 text-yellow-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">KANDIDAT</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-500">Total Kandidat</p>
                        <p class="mt-1 text-3xl font-extrabold text-blue-950">
                            <?= number_format($totalKandidat, 0, ',', '.') ?>
                        </p>
                        <a href="index.php?route=/admin/kandidat" class="mt-3 inline-flex items-center gap-1 text-sm font-bold text-blue-700 hover:underline">
                            Lihat data <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path></svg>
                        </a>
                    </div>

                    <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">SUARA</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-500">Suara Masuk</p>
                        <p class="mt-1 text-3xl font-extrabold text-blue-950">
                            <?= number_format($totalSuara, 0, ',', '.') ?>
                        </p>
                        <a href="index.php?route=/admin/hasil" class="mt-3 inline-flex items-center gap-1 text-sm font-bold text-blue-700 hover:underline">
                            Lihat hasil <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path></svg>
                        </a>
                    </div>

                    <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">TOKEN</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-500">Total Token</p>
                        <p class="mt-1 text-3xl font-extrabold text-blue-950">
                            <?= number_format($totalToken, 0, ',', '.') ?>
                        </p>
                        <p class="mt-3 text-sm font-semibold text-purple-700">
                            <?= number_format($totalTokenAktif, 0, ',', '.') ?> token aktif
                        </p>
                    </div>

                </div>
            </section>

            <!-- RINGKASAN PEMILIH -->
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Sudah Memilih</p>
                            <p class="mt-1 text-2xl font-extrabold text-green-700">
                                <?= number_format($siswaSudahMemilih, 0, ',', '.') ?>
                            </p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Belum Memilih</p>
                            <p class="mt-1 text-2xl font-extrabold text-amber-700">
                                <?= number_format($siswaBelumMemilih, 0, ',', '.') ?>
                            </p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </section>

            <!-- GRAFIK SUARA DAN PARTISIPASI -->
            <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                <!-- PEROLEHAN SUARA -->
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2 sm:p-6">

                    <div class="mb-6">
                        <h3 class="text-lg font-extrabold text-blue-950">
                            Perolehan Suara Kandidat
                        </h3>
                        <p class="text-sm text-slate-500">
                            Perbandingan jumlah suara setiap pasangan.
                        </p>
                    </div>

                    <?php if (count($dataKandidat) > 0) { ?>

                        <div class="space-y-6">
                            <?php foreach ($dataKandidat as $kandidat) {
                                $jumlahSuara = (int) $kandidat['jumlah_suara'];

                                $persentase = $totalSuara > 0
                                    ? round(($jumlahSuara / $totalSuara) * 100)
                                    : 0;
                            ?>

                                <div>
                                    <div class="mb-2 flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800">
                                                Kandidat <?= dashboardEscape($kandidat['nomor_urut']) ?>
                                            </p>
                                            <p class="truncate text-sm text-slate-500">
                                                <?= dashboardEscape($kandidat['nama_ketua']) ?>
                                                &amp;
                                                <?= dashboardEscape($kandidat['nama_wakil']) ?>
                                            </p>
                                        </div>

                                        <div class="shrink-0 text-right">
                                            <p class="font-extrabold text-blue-950">
                                                <?= number_format($jumlahSuara, 0, ',', '.') ?>
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                <?= $persentase ?>%
                                            </p>
                                        </div>
                                    </div>

                                    <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                                        <div
                                            class="h-full rounded-full bg-blue-700 transition-all duration-700"
                                            style="width: <?= $persentase ?>%">
                                        </div>
                                    </div>
                                </div>

                            <?php } ?>
                        </div>

                    <?php } else { ?>

                        <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="font-semibold text-slate-600">
                                Belum ada kandidat.
                            </p>
                            <a href="index.php?route=/admin/kandidat"
                                class="mt-3 inline-block font-bold text-blue-700 hover:underline">
                                Tambahkan kandidat &rarr;
                            </a>
                        </div>

                    <?php } ?>

                </div>

                <!-- PARTISIPASI -->
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                    <h3 class="text-lg font-extrabold text-blue-950">
                        Partisipasi Pemilih
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Berdasarkan status memilih siswa.
                    </p>

                    <div class="my-8 flex justify-center">
                        <div
                            class="relative flex h-40 w-40 items-center justify-center rounded-full"
                            style="background: conic-gradient(#1d4ed8 <?= max(0, min(100, $persentasePartisipasi)) ?>%, #e2e8f0 0)">

                            <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white">
                                <span class="text-3xl font-extrabold text-blue-950">
                                    <?= number_format($persentasePartisipasi, 1, ',', '.') ?>%
                                </span>
                                <span class="text-xs text-slate-500">Partisipasi</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-slate-500">Sudah memilih</span>
                            <span class="font-bold text-blue-950">
                                <?= number_format($siswaSudahMemilih, 0, ',', '.') ?>
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-slate-500">Belum memilih</span>
                            <span class="font-bold text-blue-950">
                                <?= number_format($siswaBelumMemilih, 0, ',', '.') ?>
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-slate-500">Total siswa</span>
                            <span class="font-bold text-blue-950">
                                <?= number_format($totalSiswa, 0, ',', '.') ?>
                            </span>
                        </div>

                        <div class="border-t border-slate-100 pt-4">
                            <p class="text-xs leading-5 text-slate-500">
                                Persentase dihitung dari jumlah siswa berstatus
                                sudah memilih dibandingkan total siswa.
                            </p>
                        </div>
                    </div>
                </div>

            </section>

            <!-- TABEL KANDIDAT -->
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                    <div>
                        <h3 class="text-lg font-extrabold text-blue-950">
                            Ringkasan Kandidat
                        </h3>
                        <p class="text-sm text-slate-500">
                            Daftar pasangan kandidat dan hasil suara.
                        </p>
                    </div>

                    <a href="index.php?route=/admin/kandidat"
                        class="inline-flex w-fit rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">
                        Kelola Kandidat &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4">No. Urut</th>
                                <th class="px-6 py-4">Ketua</th>
                                <th class="px-6 py-4">Wakil</th>
                                <th class="px-6 py-4 text-right">Suara</th>
                                <th class="px-6 py-4 text-right">Persentase</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            <?php if (count($dataKandidat) > 0) { ?>

                                <?php foreach ($dataKandidat as $kandidat) {
                                    $jumlahSuara = (int) $kandidat['jumlah_suara'];

                                    $persentase = $totalSuara > 0
                                        ? round(($jumlahSuara / $totalSuara) * 100, 1)
                                        : 0;
                                ?>

                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100 font-extrabold text-blue-900">
                                                <?= dashboardEscape($kandidat['nomor_urut']) ?>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 font-semibold text-slate-800">
                                            <?= dashboardEscape($kandidat['nama_ketua']) ?>
                                        </td>

                                        <td class="px-6 py-4 text-slate-600">
                                            <?= dashboardEscape($kandidat['nama_wakil']) ?>
                                        </td>

                                        <td class="px-6 py-4 text-right font-bold text-blue-950">
                                            <?= number_format($jumlahSuara, 0, ',', '.') ?>
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <span class="rounded-full bg-blue-50 px-3 py-1 font-bold text-blue-700">
                                                <?= number_format($persentase, 1, ',', '.') ?>%
                                            </span>
                                        </td>
                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                        Belum ada data kandidat.
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4 text-sm sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-slate-500">
                        Total kandidat:
                        <strong class="text-slate-700">
                            <?= number_format($totalKandidat, 0, ',', '.') ?>
                        </strong>
                    </p>

                    <p class="text-slate-500">
                        Total suara:
                        <strong class="text-slate-700">
                            <?= number_format($totalSuara, 0, ',', '.') ?>
                        </strong>
                    </p>
                </div>

            </section>

            <!-- RINGKASAN TOKEN -->
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-extrabold text-blue-950">
                            Ringkasan Token
                        </h3>
                        <p class="text-sm text-slate-500">
                            Kondisi token pemilih di dalam sistem.
                        </p>
                    </div>

                    <a href="index.php?route=/admin/token"
                        class="inline-flex w-fit rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-blue-900 transition hover:bg-slate-50">
                        Kelola Token &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-sm text-slate-500">Total Token</p>
                        <p class="mt-1 text-2xl font-extrabold text-blue-950">
                            <?= number_format($totalToken, 0, ',', '.') ?>
                        </p>
                    </div>

                    <div class="rounded-xl bg-green-50 p-4">
                        <p class="text-sm text-green-700">Token Aktif</p>
                        <p class="mt-1 text-2xl font-extrabold text-green-800">
                            <?= number_format($totalTokenAktif, 0, ',', '.') ?>
                        </p>
                    </div>

                    <div class="rounded-xl bg-purple-50 p-4">
                        <p class="text-sm text-purple-700">Token Terpakai</p>
                        <p class="mt-1 text-2xl font-extrabold text-purple-800">
                            <?= number_format($totalTokenTerpakai, 0, ',', '.') ?>
                        </p>
                    </div>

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

            if (
                href.indexOf('index.php?route=') !== 0
            ) {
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
