<?php
// Pastikan sesi sudah berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function voterEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Hanya ambil NIS
$nisPemilih = $_SESSION['pemilih_nis'] ?? '-';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172554">
    <title>Surat Suara | E-Voting OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { opacity: 1; transition: opacity .4s ease-in-out; }
        body.page-ready { opacity: 1; }
        
        /* Animasi Modal Umum */
        .modal { transition: opacity 0.3s ease, visibility 0.3s ease; }
        .modal-content { transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); transform: scale(0.95) translateY(10px); }
        .modal.active { opacity: 1; visibility: visible; }
        .modal.active .modal-content { transform: scale(1) translateY(0); }
        
        /* Menyembunyikan scrollbar untuk fitur Slider (geser) tapi tetap bisa digeser */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; -webkit-overflow-scrolling: touch; overscroll-behavior-x: contain; }

        /* Custom Scrollbar untuk area detail di dalam pop-up */
        .scroll-custom::-webkit-scrollbar { width: 5px; }
        .scroll-custom::-webkit-scrollbar-track { background: #f8fafc; border-radius: 10px; }
        .scroll-custom::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        .candidate-card { scroll-margin-inline: 1rem; }
        .candidate-card.is-selected { border-color: #facc15; box-shadow: 0 0 0 3px rgb(250 204 21 / 25%), 0 20px 25px -5px rgb(15 23 42 / 15%); }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 selection:bg-yellow-400 selection:text-blue-950">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-40 bg-blue-950 px-4 py-4 text-white shadow-md sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-7xl items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white p-1 shadow-inner">
                    <img src="<?= appAsset('assets/img/logo.png') ?>" alt="Logo" class="h-full w-full object-contain" onerror="this.style.display='none'">
                </div>
                <div>
                    <h1 class="text-base font-extrabold tracking-wide sm:text-lg">E-Voting OSIS</h1>
                    <p class="text-[10px] font-medium text-blue-200 sm:text-xs">Bilik Suara Digital</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="index.php?route=/profil" class="rounded-xl bg-white/10 px-3 py-2 text-sm font-bold text-white transition hover:bg-white/20">
                    Profil
                </a>
                <a href="index.php?route=/logout" class="group flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2 text-sm font-bold text-white transition-all hover:bg-red-500 hover:shadow-lg">
                    <svg class="h-4 w-4 shrink-0 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="hidden sm:inline">Keluar</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-0 py-6 sm:p-6 lg:p-8">
        
        <!-- PROFIL PEMILIH (Hanya menampilkan NIS & Status Token) -->
        <div class="mx-4 mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:mx-0">
            <h2 class="mb-4 flex items-center gap-2 text-xs font-extrabold uppercase tracking-widest text-slate-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                Profil Pemilih
            </h2>
            
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nomor Induk Siswa (NIS)</p>
                    <p class="text-2xl font-black tracking-wide text-blue-950"><?= voterEscape($nisPemilih) ?></p>
                </div>
                
                <div class="flex w-fit items-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-4 py-2.5">
                    <span class="relative flex h-2.5 w-2.5">
                      <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-blue-400 opacity-75"></span>
                      <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                    </span>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-blue-900">Status Token Aktif</span>
                </div>
            </div>
        </div>

        <section class="relative mx-4 mb-7 overflow-hidden rounded-[2rem] bg-blue-950 px-6 py-7 text-white shadow-lg sm:mx-0 sm:px-8 sm:py-9">
            <div class="absolute -right-10 -top-14 h-48 w-48 rounded-full border-[22px] border-white/5"></div>
            <div class="absolute -bottom-20 right-24 h-40 w-40 rounded-full bg-blue-800/50 blur-2xl"></div>
            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-yellow-300/30 bg-yellow-300/10 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.18em] text-yellow-300">
                        <span class="h-2 w-2 rounded-full bg-yellow-300"></span>
                        Suaramu, Masa Depan Kita
                    </span>
                    <h2 class="mt-4 text-2xl font-black leading-tight sm:text-3xl">Kenali kandidatmu sebelum memilih</h2>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100 sm:text-base">Lihat visi dan misi setiap pasangan calon, tentukan pilihanmu, lalu periksa kembali sebelum suara disimpan.</p>
                </div>
            </div>
        </section>

        <!-- INDIKATOR SLIDER -->
        <?php if (!empty($dataKandidat)): ?>
        <div class="mx-4 mb-3 flex items-center justify-between sm:mx-0">
            <div>
                <h3 class="text-lg font-black text-blue-950">Daftar Kandidat</h3>
                <p class="mt-0.5 text-xs font-medium text-slate-500"><?= count($dataKandidat) ?> pasangan calon · Pilih untuk melihat detail</p>
            </div>
            <?php if (count($dataKandidat) > 1): ?>
            <div class="hidden items-center gap-2 text-xs font-bold text-slate-500 md:flex">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-blue-800">←</span>
                Geser untuk membandingkan
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-blue-800">→</span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- FITUR SLIDER KANDIDAT -->
        <!-- snap-x snap-mandatory agar otomatis tersentak pas di tengah layar saat digeser -->
        <div id="candidateSlider" class="hide-scrollbar flex w-full snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-8 pt-2 sm:px-0 md:grid md:grid-cols-2 md:gap-6 md:overflow-visible md:px-0 xl:grid-cols-3" style="scroll-padding-left: 1rem;">
            
            <?php if (!empty($dataKandidat)): ?>
                <?php foreach ($dataKandidat as $kandidat): ?>
                
                <!-- KARTU KANDIDAT KECIL & RAPI (SLIDER) -->
                <div class="candidate-card group flex w-[85vw] shrink-0 snap-center flex-col overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-md transition-all duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl sm:w-[350px] md:w-full md:min-w-0">
                    
                    <div class="relative p-3 pb-0">
                        <div class="relative h-56 w-full overflow-hidden rounded-[1.5rem] bg-slate-100 sm:h-64">
                            <!-- BADGE NOMOR URUT -->
                            <div class="absolute left-3 top-3 z-10 flex h-11 w-11 items-center justify-center rounded-2xl bg-yellow-400 text-lg font-extrabold text-blue-950 shadow-lg ring-4 ring-white/30">
                                <?= voterEscape(str_pad((string) $kandidat['nomor_urut'], 2, '0', STR_PAD_LEFT)) ?>
                            </div>
                            
                            <?php 
                                $fotoDB = $kandidat['foto'] ?? '';
                                $pathFoto = '';
                                if (!empty($fotoDB)) {
                                    if (strpos($fotoDB, '/') === false) {
                                        $pathFoto = 'assets/img/kandidat/' . $fotoDB;
                                    } else {
                                        $pathFoto = $fotoDB; 
                                    }
                                }
                            ?>
                            
                            <img src="<?= voterEscape($pathFoto) ?>" 
                                 alt="Foto Paslon <?= voterEscape($kandidat['nomor_urut']) ?>" 
                                 class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
                                 onerror="this.src='https://ui-avatars.com/api/?name=Paslon+<?= $kandidat['nomor_urut'] ?>&background=0D162F&color=fff&size=512&font-size=0.4'">
                            <div class="absolute inset-0 bg-gradient-to-t from-blue-950/60 via-transparent to-transparent"></div>
                            <div class="absolute bottom-3 left-4 text-xs font-extrabold uppercase tracking-[.18em] text-white/90">Pasangan calon</div>
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="mb-5 text-center">
                            <h3 class="text-xl font-black text-blue-950 line-clamp-1"><?= voterEscape($kandidat['nama_ketua']) ?></h3>
                            <p class="mt-1 text-sm font-bold text-slate-500">
                                <span class="block text-[10px] font-medium uppercase tracking-widest text-slate-400">Calon Wakil</span>
                                <?= voterEscape($kandidat['nama_wakil']) ?>
                            </p>
                        </div>
                        
                        <!-- TOMBOL AKSI -->
                        <div class="mt-auto space-y-3">
                            
                            <!-- Tombol Lihat Detail Visi Misi -->
                            <button type="button" 
                                    data-id="<?= $kandidat['id'] ?>"
                                    data-foto="<?= appAsset($pathFoto) ?>"
                                    data-nourut="<?= voterEscape($kandidat['nomor_urut']) ?>"
                                    data-ketua="<?= voterEscape($kandidat['nama_ketua']) ?>"
                                    data-wakil="<?= voterEscape($kandidat['nama_wakil']) ?>"
                                    data-visi="<?= voterEscape($kandidat['visi']) ?>"
                                    data-misi="<?= voterEscape($kandidat['misi']) ?>"
                                    onclick="bukaModalDetail(this)"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl border-2 border-blue-50 bg-blue-50/50 py-3.5 text-sm font-bold text-blue-700 transition-all hover:bg-blue-100 focus:outline-none focus:ring-4 focus:ring-blue-100">
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Detail Visi & Misi
                            </button>

                            <!-- Tombol Pilih Utama -->
                            <button type="button"
                                    data-id="<?= voterEscape($kandidat['id']) ?>"
                                    data-nourut="<?= voterEscape($kandidat['nomor_urut']) ?>"
                                    data-nama="<?= voterEscape($kandidat['nama_ketua'] . ' & ' . $kandidat['nama_wakil']) ?>"
                                    onclick="bukaModalKonfirmasiDariTombol(this)"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-950 py-3.5 text-sm font-extrabold text-white shadow-md transition-all hover:bg-blue-800 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-900/30">
                                Pilih Paslon No. <?= voterEscape(str_pad((string) $kandidat['nomor_urut'], 2, '0', STR_PAD_LEFT)) ?>
                            </button>
                        </div>
                    </div>
                </div>
                
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mx-4 w-full rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm sm:mx-0 md:col-span-2 xl:col-span-3">
                    <p class="text-lg font-bold text-slate-500">Belum ada data kandidat yang terdaftar.</p>
                </div>
            <?php endif; ?>

        </div>
        <?php if (!empty($dataKandidat) && count($dataKandidat) > 1): ?>
        <div class="mx-4 -mt-3 mb-6 flex items-center justify-between sm:mx-0 md:hidden">
            <button type="button" id="previousCandidate" aria-label="Kandidat sebelumnya" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-blue-950 shadow-sm transition hover:border-blue-300 hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <div class="flex flex-col items-center gap-2">
                <div id="candidateDots" class="flex items-center gap-1.5" aria-label="Navigasi kandidat"></div>
                <p id="candidatePosition" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500" aria-live="polite">Kandidat 1 dari <?= count($dataKandidat) ?></p>
            </div>
            <button type="button" id="nextCandidate" aria-label="Kandidat berikutnya" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-blue-950 shadow-sm transition hover:border-blue-300 hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
        <?php endif; ?>
    </main>

    <!-- 1. MODAL DETAIL KANDIDAT (VISI & MISI) -->
    <div id="modalDetail" class="modal invisible fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 sm:items-center sm:p-4 opacity-0 backdrop-blur-sm">
        <div class="modal-content flex w-full max-h-[90vh] max-h-[90dvh] flex-col overflow-hidden rounded-t-[2rem] bg-white shadow-2xl sm:max-w-lg sm:rounded-3xl">
            
            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-6 py-4">
                <h3 class="font-extrabold text-slate-800">Detail Visi & Misi</h3>
                <button onclick="tutupModalDetail()" class="rounded-full bg-slate-200 p-1.5 text-slate-500 transition hover:bg-red-100 hover:text-red-600 focus:outline-none">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <div class="scroll-custom overflow-y-auto p-6">
                <!-- Info Header Detail -->
                <div class="mb-6 flex items-center gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-3">
                    <div class="relative h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-slate-200">
                        <div class="absolute left-0 top-0 z-10 flex h-6 w-6 items-center justify-center rounded-br-lg bg-yellow-400 text-xs font-black text-blue-950">
                            <span id="detailNoUrut"></span>
                        </div>
                        <img id="detailFoto" src="" class="h-full w-full object-cover object-top">
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Calon Ketua</p>
                        <h4 id="detailKetua" class="break-words text-base font-black leading-tight text-blue-950"></h4>
                        <div class="my-1.5 h-px w-8 bg-slate-300"></div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Calon Wakil</p>
                        <h4 id="detailWakil" class="break-words text-xs font-bold text-slate-600"></h4>
                    </div>
                </div>

                <!-- Detail Visi -->
                <div class="mb-5">
                    <div class="rounded-2xl border border-blue-50 bg-blue-50/50 p-4">
                        <h4 class="mb-2 flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-widest text-blue-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            VISI
                        </h4>
                        <p id="detailVisi" class="text-sm font-medium italic text-slate-700"></p>
                    </div>
                </div>

                <!-- Detail Misi -->
                <div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <h4 class="mb-2 flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-widest text-slate-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            MISI
                        </h4>
                        <p id="detailMisi" class="whitespace-pre-line text-sm leading-relaxed text-slate-600"></p>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Aksi di Modal Detail -->
            <div class="flex flex-col gap-3 border-t border-slate-100 bg-white p-4 sm:flex-row sm:p-5">
                 <button type="button" onclick="tutupModalDetail()" class="min-w-0 flex-1 rounded-xl border-2 border-slate-100 bg-white py-3.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50 focus:outline-none">
                     Tutup
                 </button>
                 <button type="button" onclick="lanjutPilihDariDetail()" class="min-w-0 flex-1 rounded-xl bg-blue-950 py-3.5 text-sm font-extrabold text-white shadow-md transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-900/30">
                     Pilih Kandidat Ini
                 </button>
            </div>
        </div>
    </div>

    <!-- 2. MODAL KONFIRMASI SUARA -->
    <div id="modalKonfirmasi" class="modal invisible fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/70 p-4 opacity-0 backdrop-blur-sm">
        <div class="modal-content max-h-[calc(100vh-2rem)] max-h-[calc(100dvh-2rem)] w-full max-w-md overflow-y-auto rounded-3xl bg-white shadow-2xl">
            
            <div class="relative bg-blue-950 p-6 text-center text-white">
                <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/5"></div>
                <div class="absolute -bottom-4 -left-4 h-16 w-16 rounded-full bg-white/5"></div>
                <div class="relative mx-auto mb-3 flex h-16 w-16 -rotate-3 items-center justify-center rounded-2xl bg-yellow-400 text-blue-950 shadow-inner">
                    <svg class="h-8 w-8 -rotate-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-extrabold tracking-wide">Konfirmasi Suara</h3>
            </div>
            
            <div class="p-6 text-center">
                <p class="mb-4 text-sm font-medium text-slate-500">Anda akan memberikan suara untuk:</p>
                <div class="mb-5 rounded-2xl border border-blue-100 bg-blue-50/50 p-5 shadow-inner">
                    <span class="block text-xs font-extrabold uppercase tracking-widest text-blue-800">Pasangan Calon No.</span>
                    <span id="teksNoUrut" class="my-1 block text-5xl font-black text-blue-950"></span>
                    <span id="teksNamaKandidat" class="mt-2 block text-sm font-bold text-slate-700"></span>
                </div>
                <div class="flex items-center justify-center gap-2 rounded-lg bg-red-50 p-2.5 text-xs font-bold text-red-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Pilihan tidak dapat diubah setelah disimpan!
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50 p-4 sm:flex-row sm:p-5">
                <button type="button" onclick="tutupModalKonfirmasi()" class="min-w-0 flex-1 rounded-xl border-2 border-slate-200 bg-white py-3.5 text-sm font-bold text-slate-600 transition hover:bg-slate-100 hover:text-slate-800 focus:outline-none">
                    Batal
                </button>
                <form action="index.php?route=/voter/submit" method="POST" class="min-w-0 flex-1">
                    <input type="hidden" name="kandidat_id" id="inputKandidatId" value="">
                    <button type="submit" class="w-full rounded-xl bg-yellow-400 py-3.5 text-sm font-extrabold text-blue-950 shadow-md transition hover:bg-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-400/40">
                        Ya, Simpan Suara
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            requestAnimationFrame(() => {
                document.body.classList.add('page-ready');
            });

            const candidateSlider = document.getElementById('candidateSlider');
            const candidateCards = Array.from(document.querySelectorAll('.candidate-card'));
            const candidateDots = document.getElementById('candidateDots');
            const candidatePosition = document.getElementById('candidatePosition');
            const previousCandidate = document.getElementById('previousCandidate');
            const nextCandidate = document.getElementById('nextCandidate');
            let activeSlide = 0;
            let scrollFrame = null;

            if (candidateSlider && candidateCards.length > 1 && candidateDots) {
                const dots = candidateCards.map((card, index) => {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'h-2 rounded-full bg-slate-300 transition-all duration-300';
                    dot.setAttribute('aria-label', 'Lihat kandidat ' + (index + 1));
                    dot.addEventListener('click', () => tampilkanKandidat(index));
                    candidateDots.appendChild(dot);
                    return dot;
                });

                function perbaruiNavigasi() {
                    const sliderCenter = candidateSlider.getBoundingClientRect().left + candidateSlider.clientWidth / 2;
                    activeSlide = candidateCards.reduce((closestIndex, card, index) => {
                        const cardCenter = card.getBoundingClientRect().left + card.getBoundingClientRect().width / 2;
                        const closestCenter = candidateCards[closestIndex].getBoundingClientRect().left + candidateCards[closestIndex].getBoundingClientRect().width / 2;
                        return Math.abs(cardCenter - sliderCenter) < Math.abs(closestCenter - sliderCenter) ? index : closestIndex;
                    }, 0);

                    dots.forEach((dot, index) => {
                        dot.classList.toggle('w-6', index === activeSlide);
                        dot.classList.toggle('w-2', index !== activeSlide);
                        dot.classList.toggle('bg-blue-950', index === activeSlide);
                        dot.classList.toggle('bg-slate-300', index !== activeSlide);
                        dot.setAttribute('aria-current', index === activeSlide ? 'true' : 'false');
                    });

                    candidatePosition.textContent = 'Kandidat ' + (activeSlide + 1) + ' dari ' + candidateCards.length;
                    previousCandidate.disabled = activeSlide === 0;
                    nextCandidate.disabled = activeSlide === candidateCards.length - 1;
                    previousCandidate.classList.toggle('opacity-40', previousCandidate.disabled);
                    nextCandidate.classList.toggle('opacity-40', nextCandidate.disabled);
                }

                function tampilkanKandidat(index) {
                    const card = candidateCards[index];
                    candidateSlider.scrollTo({
                        left: candidateSlider.scrollLeft + card.getBoundingClientRect().left - candidateSlider.getBoundingClientRect().left,
                        behavior: 'smooth'
                    });
                }

                previousCandidate.addEventListener('click', () => tampilkanKandidat(Math.max(0, activeSlide - 1)));
                nextCandidate.addEventListener('click', () => tampilkanKandidat(Math.min(candidateCards.length - 1, activeSlide + 1)));
                candidateSlider.addEventListener('scroll', () => {
                    if (scrollFrame !== null) cancelAnimationFrame(scrollFrame);
                    scrollFrame = requestAnimationFrame(perbaruiNavigasi);
                }, { passive: true });
                window.addEventListener('resize', perbaruiNavigasi);
                perbaruiNavigasi();
            }
        });

        // Variabel untuk modal
        const modalDetail = document.getElementById('modalDetail');
        const modalKonfirmasi = document.getElementById('modalKonfirmasi');
        
        // Simpan data kandidat yang sedang dilihat di detail
        let aktifKandidatId = null;
        let aktifKandidatNo = null;
        let aktifKandidatNama = null;

        function tandaiKandidat(id) {
            document.querySelectorAll('.candidate-card').forEach(card => {
                const tombolPilih = card.querySelector('button[data-id]');
                card.classList.toggle('is-selected', Boolean(tombolPilih && tombolPilih.dataset.id === String(id)));
            });
        }

        // BUKA MODAL DETAIL VISI MISI
        function bukaModalDetail(btnElement) {
            const id = btnElement.dataset.id;
            const foto = btnElement.dataset.foto;
            const noUrut = btnElement.dataset.nourut;
            const ketua = btnElement.dataset.ketua;
            const wakil = btnElement.dataset.wakil;
            const visi = btnElement.dataset.visi;
            const misi = btnElement.dataset.misi;

            document.getElementById('detailFoto').src = foto;
            document.getElementById('detailNoUrut').innerText = String(noUrut).padStart(2, '0');
            document.getElementById('detailKetua').innerText = ketua;
            document.getElementById('detailWakil').innerText = wakil;
            document.getElementById('detailVisi').innerText = '"' + visi + '"';
            document.getElementById('detailMisi').innerText = misi;

            aktifKandidatId = id;
            aktifKandidatNo = noUrut;
            aktifKandidatNama = ketua + ' & ' + wakil;
            tandaiKandidat(id);

            modalDetail.classList.remove('invisible');
            modalDetail.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // TUTUP MODAL DETAIL
        function tutupModalDetail() {
            modalDetail.classList.remove('active');
            setTimeout(() => { modalDetail.classList.add('invisible'); }, 300);
            document.body.style.overflow = '';
            document.querySelectorAll('.candidate-card.is-selected').forEach(card => card.classList.remove('is-selected'));
        }

        // LANJUT PILIH DARI MODAL DETAIL
        function lanjutPilihDariDetail() {
            tutupModalDetail();
            setTimeout(() => {
                bukaModalKonfirmasi(aktifKandidatId, aktifKandidatNo, aktifKandidatNama);
            }, 350);
        }

        // BUKA MODAL KONFIRMASI SUARA
        function bukaModalKonfirmasi(id, noUrut, namaKandidat) {
            document.getElementById('inputKandidatId').value = id;
            document.getElementById('teksNoUrut').innerText = String(noUrut).padStart(2, '0');
            document.getElementById('teksNamaKandidat').innerText = namaKandidat;
            tandaiKandidat(id);
            
            modalKonfirmasi.classList.remove('invisible');
            modalKonfirmasi.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function bukaModalKonfirmasiDariTombol(btnElement) {
            bukaModalKonfirmasi(
                btnElement.dataset.id,
                btnElement.dataset.nourut,
                btnElement.dataset.nama
            );
        }

        // TUTUP MODAL KONFIRMASI
        function tutupModalKonfirmasi() {
            modalKonfirmasi.classList.remove('active');
            setTimeout(() => { modalKonfirmasi.classList.add('invisible'); }, 300);
            document.body.style.overflow = '';
            document.querySelectorAll('.candidate-card.is-selected').forEach(card => card.classList.remove('is-selected'));
        }

        // Tutup modal jika area luar diklik
        window.addEventListener('click', function(e) {
            if (e.target === modalDetail) tutupModalDetail();
            if (e.target === modalKonfirmasi) tutupModalKonfirmasi();
        });

        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (modalKonfirmasi.classList.contains('active')) tutupModalKonfirmasi();
                else if (modalDetail.classList.contains('active')) tutupModalDetail();
            }
        });
    </script>
</body>
</html>
