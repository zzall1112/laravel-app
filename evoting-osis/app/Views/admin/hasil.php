<?php
/**
 * View: Hasil Voting (Admin Panel)
 * Rekap hasil voting admin dengan diagram suara dan foto kandidat
 */

function hasilEscape($val) {
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}

$namaAdmin = $namaAdmin ?? 'Administrator';
$inisialAdmin = $inisialAdmin ?? strtoupper(substr($namaAdmin, 0, 1));
$totalSiswa = $totalSiswa ?? 0;
$suaraMasuk = $suaraMasuk ?? 0;
$belumMemilih = $belumMemilih ?? 0;
$partisipasi = $partisipasi ?? 0;
$kandidatList = $kandidatList ?? [];

// Urutkan kandidat berdasarkan suara terbanyak untuk Leaderboard / Podium
$sortedKandidat = $kandidatList;
usort($sortedKandidat, function($a, $b) {
    return ((int)$b['total_suara']) <=> ((int)$a['total_suara']);
});

$chartCandidatesByNumber = $kandidatList;
usort($chartCandidatesByNumber, function($a, $b) {
    return ((int)($a['no_urut'] ?? 0)) <=> ((int)($b['no_urut'] ?? 0));
});

$chartKandidatList = array_map(function($p) use ($suaraMasuk) {
    $fotoDB = $p['foto'] ?? '';
    $fotoPath = '';
    if (!empty($fotoDB)) {
        $fotoPath = (strpos($fotoDB, '/') === false) ? 'assets/img/kandidat/' . $fotoDB : $fotoDB;
    }

    $suara = (int)($p['total_suara'] ?? 0);

    return [
        'no_urut' => $p['no_urut'] ?? '',
        'ketua' => $p['ketua'] ?? '',
        'foto' => $fotoPath,
        'suara' => $suara,
        'persentase' => $suaraMasuk > 0 ? round(($suara / $suaraMasuk) * 100, 2) : 0,
    ];
}, $chartCandidatesByNumber);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172554">
    <title>Hasil Voting Admin | E-Voting OSIS</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Plugin Chartjs Plugin Datalabels agar persentase tampil langsung di dalam grafik -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

    <style>
        body { opacity: 1; transition: opacity .25s ease; }
        body.page-ready { opacity: 1; }
        body.page-leaving { opacity: 0; }

        .sidebar-link {
            transition: background-color .2s ease, color .2s ease, transform .2s ease;
        }
        .sidebar-link:hover { transform: translateX(3px); }

        .stat-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, .08);
        }

        @keyframes pulse-yellow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(250, 204, 21, 0.6); }
            50% { box-shadow: 0 0 0 10px rgba(250, 204, 21, 0); }
        }
        .rank-1-ring { animation: pulse-yellow 2.5s infinite; }
    </style>
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-800">

<div class="min-h-screen">

    <!-- SIDEBAR FIXED -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex h-screen w-64 -translate-x-full flex-col bg-blue-950 text-white transition-transform duration-300 md:translate-x-0">
        <div class="flex shrink-0 items-center gap-3 border-b border-white/10 px-5 py-6">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-sm">
                <img src="<?= appAsset('assets/img/logo.png') ?>" alt="Logo Sekolah" class="h-full w-full object-contain" loading="eager" onerror="this.onerror=null; this.src='<?= appAsset('assets/img/logo.png') ?>';">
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
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="2" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="2" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="2" stroke-width="2"/></svg>
                Dashboard
            </a>
            <a href="index.php?route=/admin/kandidat" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                Data Kandidat
            </a>
            <a href="index.php?route=/admin/siswa" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                Data Siswa
            </a>
            <a href="index.php?route=/admin/token" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/></svg>
                Token Voting
            </a>
            
            <a href="index.php?route=/admin/hasil" class="sidebar-link flex items-center gap-3 rounded-xl bg-yellow-400 px-4 py-3 font-bold text-blue-950">
                <svg class="w-5 h-5 shrink-0 text-blue-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                Hasil Voting
            </a>
            
            <a href="index.php?route=/admin/pengaturan" class="sidebar-link flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 hover:bg-white/10">
                <svg class="w-5 h-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pengaturan
            </a>
        </nav>

        <div class="shrink-0 border-t border-white/10 p-4">
            <a href="index.php?route=/logout_admin" class="sidebar-link flex items-center justify-center gap-2 rounded-xl border border-red-300/30 px-4 py-3 text-center font-semibold text-red-200 hover:bg-red-500/20">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H2.25"/></svg>
                Keluar
            </a>
        </div>
    </aside>

    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-slate-950/50 md:hidden" onclick="toggleSidebar()"></div>

    <!-- KONTEN UTAMA -->
    <main class="min-h-screen md:ml-64">

        <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white/95 backdrop-blur-sm px-4 py-4 shadow-sm sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="rounded-lg border border-slate-200 p-2 text-slate-700 md:hidden" aria-label="Buka Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path></svg>
                </button>
                <div>
                    <h2 class="text-xl font-extrabold text-blue-950 sm:text-2xl">Hasil Voting</h2>
                    <p class="text-xs text-slate-500 sm:text-sm">Pantau hasil pemungutan suara secara real-time.</p>
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <div class="text-right">
                    <p class="text-sm font-bold text-blue-950"><?= hasilEscape($namaAdmin) ?></p>
                    <p class="text-xs text-slate-500">Administrator</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-400 font-extrabold text-blue-950">
                    <?= hasilEscape($inisialAdmin) ?>
                </div>
            </div>
        </header>

        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            <!-- STATISTIK SINGKAT -->
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Partisipasi Kehadiran</p>
                            <p class="mt-1 text-3xl font-extrabold text-blue-700"><?= number_format($partisipasi, 1, ',', '.') ?>%</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                    </div>
                </div>

                <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Golput / Belum Memilih</p>
                            <p class="mt-1 text-3xl font-extrabold text-amber-600"><?= number_format($belumMemilih, 0, ',', '.') ?></p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                </div>
            </section>

            <!-- PODIUM KANDIDAT -->
            <section class="relative overflow-hidden rounded-2xl bg-blue-900 p-6 text-white shadow-lg sm:p-8">
                <div class="relative z-10 max-w-2xl flex items-center justify-between mb-8">
                    <div>
                        <span class="inline-flex rounded-full bg-yellow-400 px-3 py-1 text-xs font-extrabold text-blue-950 mb-3">
                            LEADERBOARD SEMENTARA
                        </span>
                        <h3 class="text-2xl font-extrabold sm:text-3xl tracking-tight">Peringkat Kandidat</h3>
                    </div>
                    <button onclick="window.location.reload()" class="p-3 bg-white/10 hover:bg-white/20 rounded-xl backdrop-blur-md transition shadow-md hidden sm:block">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                </div>

                <div class="grid grid-cols-3 gap-3 sm:gap-6 items-end pt-2 pb-2 relative z-10">
                    <?php
                    if (!empty($sortedKandidat)):
                        $rank1 = $sortedKandidat[0] ?? null;
                        $rank2 = $sortedKandidat[1] ?? null;
                        $rank3 = $sortedKandidat[2] ?? null;

                        $podiumList = [
                            ['data' => $rank2, 'rank' => 2, 'badge' => 'bg-slate-200 text-slate-800', 'border' => 'border-slate-300', 'avatar' => 'w-20 h-20 sm:w-28 sm:h-28', 'bg' => 'bg-white/10 border-white/10'],
                            ['data' => $rank1, 'rank' => 1, 'badge' => 'bg-yellow-400 text-blue-950', 'border' => 'border-yellow-400 rank-1-ring', 'avatar' => 'w-28 h-28 sm:w-40 sm:h-40', 'bg' => 'bg-yellow-400/10 border-yellow-400/50'],
                            ['data' => $rank3, 'rank' => 3, 'badge' => 'bg-amber-700 text-amber-100', 'border' => 'border-amber-600', 'avatar' => 'w-20 h-20 sm:w-28 sm:h-28', 'bg' => 'bg-white/10 border-white/10'],
                        ];

                        foreach ($podiumList as $item):
                            $p = $item['data'];
                            if (!$p) continue;

                            $fotoDB = $p['foto'] ?? '';
                            $fotoPath = '';
                            if (!empty($fotoDB)) {
                                $fotoPath = (strpos($fotoDB, '/') === false) ? 'assets/img/kandidat/' . $fotoDB : $fotoDB;
                            }

                            $suara = (int)($p['total_suara'] ?? 0);
                            $persen = $suaraMasuk > 0 ? round(($suara / $suaraMasuk) * 100, 1) : 0;
                    ?>
                    <div class="flex flex-col items-center stat-card cursor-pointer rounded-2xl focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-300/70"
                         role="button"
                         tabindex="0"
                         aria-haspopup="dialog"
                         aria-label="Lihat rincian suara Paslon <?= hasilEscape($p['no_urut']) ?>, peringkat <?= $item['rank'] ?>"
                         data-candidate-number="<?= hasilEscape($p['no_urut']) ?>"
                         data-candidate-name="<?= hasilEscape($p['ketua']) ?>"
                         data-rank="<?= $item['rank'] ?>"
                         data-votes="<?= $suara ?>"
                         data-percentage="<?= number_format($persen, 1, '.', '') ?>">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider mb-3 shadow-lg <?= $item['badge'] ?>">
                            RANK <?= $item['rank'] ?>
                        </span>
                        <div class="relative <?= $item['avatar'] ?> rounded-full border-4 <?= $item['border'] ?> overflow-hidden shadow-2xl mb-4 bg-blue-950">
                            <img src="<?= hasilEscape($fotoPath) ?>" alt="Paslon <?= hasilEscape($p['no_urut']) ?>" 
                                 class="w-full h-full object-cover object-top"
                                 onerror="this.src='https://ui-avatars.com/api/?name=Paslon+<?= $p['no_urut'] ?>&background=0D162F&color=fff&size=256'">
                        </div>
                        <div class="w-full rounded-2xl p-3 sm:p-4 border backdrop-blur-sm text-center shadow-lg transition-colors <?= $item['bg'] ?>">
                            <span class="text-[9px] sm:text-[10px] font-extrabold text-yellow-400 uppercase tracking-widest block mb-1">
                                PASLON <?= sprintf('%02d', $p['no_urut']) ?>
                            </span>
                            <h3 class="text-xs sm:text-sm font-black text-white truncate"><?= hasilEscape($p['ketua']) ?></h3>
                            <div class="mt-3 sm:mt-4 <?= $item['rank'] === 1 ? 'bg-yellow-400 text-blue-950' : 'bg-white/10 text-white' ?> rounded-xl p-2 border border-white/10">
                                <span class="text-sm sm:text-xl font-black block leading-tight"><?= number_format($persen, 1, ',', '.') ?>%</span>
                                <span class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider opacity-90"><?= number_format($suara, 0, ',', '.') ?> SUARA</span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; else: ?>
                        <div class="col-span-3 text-center py-10 bg-white/5 rounded-2xl border border-white/10">
                            <p class="text-sm font-bold text-blue-200">Belum ada data kandidat yang terdaftar.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="pointer-events-none absolute -right-8 -top-12 h-48 w-48 rounded-full border-[24px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-yellow-400/10"></div>
            </section>

            <!-- GRAFIK PEROLEHAN SUARA -->
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-4">
                    <h3 class="text-lg font-extrabold text-blue-950">Grafik Perolehan Suara</h3>
                    <p class="text-sm text-slate-500">Persentase suara, nomor urut, dan foto setiap pasangan calon.</p>
                </div>
                <div class="mx-auto grid min-h-[300px] w-full max-w-5xl grid-cols-[3.5rem_minmax(0,1fr)_3.5rem] items-center gap-1 sm:min-h-[440px] sm:grid-cols-[minmax(5rem,1fr)_minmax(0,420px)_minmax(5rem,1fr)] sm:gap-4">
                    <?php foreach ([0, 1] as $side): ?>
                        <div class="<?= $side === 0 ? 'order-1' : 'order-3' ?> flex h-full flex-col items-center justify-around gap-3 sm:gap-5">
                            <?php foreach ($chartKandidatList as $index => $candidate): ?>
                                <?php if ($index % 2 === $side): ?>
                                    <div class="flex min-w-0 flex-col items-center text-center">
                                        <div class="relative">
                                            <img src="<?= appAsset($candidate['foto']) ?>"
                                                 alt="Foto Paslon <?= hasilEscape($candidate['no_urut']) ?>"
                                                 class="h-12 w-12 rounded-lg border border-slate-200 bg-white object-cover shadow-sm sm:h-20 sm:w-16"
                                                 onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Paslon+<?= rawurlencode((string)$candidate['no_urut']) ?>&background=0D162F&color=fff&size=256'">
                                            <span class="absolute -right-2 -top-2 flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-white text-xs font-black text-slate-900 shadow">
                                                <?= hasilEscape($candidate['no_urut']) ?>
                                            </span>
                                        </div>
                                        <span class="mt-1 hidden max-w-28 truncate text-[10px] font-bold text-slate-600 sm:block">
                                            Paslon <?= hasilEscape($candidate['no_urut']) ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                    <div class="relative order-2 mx-auto aspect-square w-full max-w-[420px]">
                        <canvas id="adminPieChart"></canvas>
                    </div>
                </div>
                <p id="chartEmptyMessage" class="mt-4 hidden rounded-xl bg-slate-50 px-4 py-6 text-center text-sm font-semibold text-slate-500">
                    Belum ada suara untuk ditampilkan.
                </p>

            </section>

        </div>
    </main>
</div>

<div id="candidateDetailModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm"
     role="dialog" aria-modal="true" aria-labelledby="candidateDetailTitle" aria-hidden="true">
    <div class="w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl">
        <div class="bg-gradient-to-r from-blue-950 to-blue-800 px-6 py-6 text-white">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span id="candidateDetailRank" class="inline-flex rounded-full bg-yellow-400 px-3 py-1 text-xs font-black text-blue-950"></span>
                    <h2 id="candidateDetailTitle" class="mt-3 text-xl font-extrabold">Rincian perolehan suara</h2>
                    <p id="candidateDetailName" class="mt-1 text-sm text-blue-100"></p>
                </div>
                <button id="closeCandidateDetail" type="button" class="rounded-xl p-2 text-blue-100 transition hover:bg-white/10 hover:text-white"
                        aria-label="Tutup rincian">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
        <div class="space-y-5 p-6">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Persentase suara masuk</p>
                    <p id="candidateDetailPercentage" class="mt-1 text-4xl font-black tracking-tight text-blue-950"></p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold text-slate-500">Jumlah suara</p>
                    <p id="candidateDetailVotes" class="mt-1 text-xl font-extrabold text-slate-800"></p>
                </div>
            </div>
            <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                <div id="candidateDetailProgress" class="h-full rounded-full bg-yellow-400 transition-all duration-500" style="width: 0%"></div>
            </div>
            <p class="rounded-xl bg-blue-50 px-4 py-3 text-sm leading-relaxed text-blue-900">
                Persentase dihitung dari total suara yang sudah masuk: <strong id="candidateDetailTotalVotes"></strong> suara.
            </p>
        </div>
    </div>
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

        const candidateModal = document.getElementById('candidateDetailModal');
        const closeCandidateDetail = document.getElementById('closeCandidateDetail');
        let activeCandidateCard = null;

        function closeCandidateModal() {
            candidateModal.classList.add('hidden');
            candidateModal.classList.remove('flex');
            candidateModal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
            if (activeCandidateCard) activeCandidateCard.focus();
        }

        function openCandidateModal(card) {
            const percentage = Number(card.dataset.percentage) || 0;
            activeCandidateCard = card;
            document.getElementById('candidateDetailRank').textContent = 'PERINGKAT ' + card.dataset.rank;
            document.getElementById('candidateDetailName').textContent =
                'Paslon ' + String(card.dataset.candidateNumber).padStart(2, '0') + ' - ' + card.dataset.candidateName;
            document.getElementById('candidateDetailPercentage').textContent =
                percentage.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + '%';
            document.getElementById('candidateDetailVotes').textContent =
                (Number(card.dataset.votes) || 0).toLocaleString('id-ID') + ' suara';
            document.getElementById('candidateDetailTotalVotes').textContent =
                (Number(<?= (int)$suaraMasuk ?>) || 0).toLocaleString('id-ID');
            document.getElementById('candidateDetailProgress').style.width = Math.min(percentage, 100) + '%';
            candidateModal.classList.remove('hidden');
            candidateModal.classList.add('flex');
            candidateModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
            closeCandidateDetail.focus();
        }

        document.querySelectorAll('.stat-card[role="button"]').forEach(function (card) {
            card.addEventListener('click', function () {
                openCandidateModal(card);
            });
            card.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openCandidateModal(card);
                }
            });
        });

        closeCandidateDetail.addEventListener('click', closeCandidateModal);
        candidateModal.addEventListener('click', function (event) {
            if (event.target === candidateModal) closeCandidateModal();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !candidateModal.classList.contains('hidden')) {
                closeCandidateModal();
            }
        });

        // Inisialisasi diagram suara dengan nomor urut dan persentase pada irisan.
        const ctx = document.getElementById('adminPieChart');
        if (ctx) {
            const chartCandidates = <?= json_encode($chartKandidatList, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
            const chartColors = ['#1683ed', '#ffb400', '#ef3340', '#10b981', '#8b5cf6', '#f97316', '#06b6d4', '#ec4899'];
            const emptyMessage = document.getElementById('chartEmptyMessage');

            if (chartCandidates.length === 0 || chartCandidates.every(function (candidate) {
                return Number(candidate.suara) === 0;
            })) {
                emptyMessage.classList.remove('hidden');
            }

            const candidateNumberBadges = {
                id: 'candidateNumberBadges',
                afterDatasetsDraw: function (chart) {
                    const arcs = chart.getDatasetMeta(0).data;
                    const context = chart.ctx;

                    context.save();
                    arcs.forEach(function (arc, index) {
                        if (!Number(chartCandidates[index].suara)) return;

                        const angle = (arc.startAngle + arc.endAngle) / 2;
                        const radius = arc.outerRadius * 0.78;
                        const x = arc.x + Math.cos(angle) * radius;
                        const y = arc.y + Math.sin(angle) * radius;

                        context.beginPath();
                        context.arc(x, y, 14, 0, Math.PI * 2);
                        context.fillStyle = '#ffffff';
                        context.fill();
                        context.lineWidth = 2;
                        context.strokeStyle = '#1e293b';
                        context.stroke();
                        context.fillStyle = '#0f172a';
                        context.font = 'bold 13px sans-serif';
                        context.textAlign = 'center';
                        context.textBaseline = 'middle';
                        context.fillText(String(chartCandidates[index].no_urut), x, y);
                    });
                    context.restore();
                }
            };

            new Chart(ctx.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: chartCandidates.map(function (candidate) {
                        return 'Paslon ' + String(candidate.no_urut).padStart(2, '0') + ' - ' + candidate.ketua;
                    }),
                    datasets: [{
                        data: chartCandidates.map(function (candidate) {
                            return Number(candidate.suara);
                        }),
                        backgroundColor: chartCandidates.map(function (_, index) {
                            return chartColors[index % chartColors.length];
                        }),
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        datalabels: {
                            color: '#0f172a',
                            textStrokeColor: '#ffffff',
                            textStrokeWidth: 3,
                            font: {
                                weight: 'bold',
                                size: 14
                            },
                            formatter: function (value, context) {
                                const candidate = chartCandidates[context.dataIndex];
                                if (!candidate || !Number(value)) return '';
                                return Number(candidate.persentase).toLocaleString('id-ID', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + '%';
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const candidate = chartCandidates[context.dataIndex];
                                    return ' ' + context.label + ': ' +
                                        Number(candidate.suara).toLocaleString('id-ID') + ' suara (' +
                                        Number(candidate.persentase).toLocaleString('id-ID', {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }) + '%)';
                                }
                            }
                        }
                    }
                },
                plugins: [ChartDataLabels, candidateNumberBadges]
            });
        }
    });

    document.querySelectorAll('.sidebar-link').forEach(function (link) {
        link.addEventListener('click', function (event) {
            const href = link.getAttribute('href');
            if (!href || href.charAt(0) === '#' || link.target === '_blank' || event.ctrlKey) return;
            if (href.indexOf('index.php?route=') !== 0) return;
            
            event.preventDefault();
            document.body.classList.remove('page-ready');
            document.body.classList.add('page-leaving');
            window.setTimeout(function () { window.location.href = href; }, 180);
        });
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
