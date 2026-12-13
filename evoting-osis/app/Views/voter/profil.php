<?php
function profilPemilihEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$sudahMemilih = ($pemilih['status_memilih'] ?? '') === 'sudah';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172554">
    <title>Profil Pemilih | E-Voting OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800">
    <nav class="bg-blue-950 px-4 py-4 text-white shadow-md sm:px-6">
        <div class="mx-auto flex max-w-4xl items-center justify-between">
            <div>
                <h1 class="font-extrabold">E-Voting OSIS</h1>
                <p class="text-xs text-blue-200">Profil Pemilih</p>
            </div>
            <a href="index.php?route=/logout" class="rounded-xl bg-white/10 px-4 py-2 text-sm font-bold transition hover:bg-red-500">
                Keluar
            </a>
        </div>
    </nav>

    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        <a href="index.php?route=/voting" class="inline-flex items-center gap-2 text-sm font-bold text-blue-900 hover:text-blue-700">
            <span aria-hidden="true">&larr;</span>
            Kembali ke surat suara
        </a>

        <section class="mt-5 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="bg-blue-900 px-6 py-7 text-white sm:px-8">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-400 text-xl font-black text-blue-950">
                    <?= profilPemilihEscape(strtoupper(substr((string) $pemilih['nama'], 0, 1))) ?>
                </div>
                <h2 class="mt-4 text-2xl font-extrabold">Profil Pemilih</h2>
                <p class="mt-1 text-sm text-blue-100">Informasi akun pemilih yang terdaftar pada sistem.</p>
            </div>

            <dl class="grid gap-5 px-6 py-7 sm:grid-cols-2 sm:px-8">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Nama</dt>
                    <dd class="mt-1 font-bold text-blue-950"><?= profilPemilihEscape($pemilih['nama']) ?></dd>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">NIS</dt>
                    <dd class="mt-1 font-mono font-bold text-blue-950"><?= profilPemilihEscape($pemilih['nis']) ?></dd>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Kelas</dt>
                    <dd class="mt-1 font-bold text-blue-950"><?= profilPemilihEscape($pemilih['kelas']) ?></dd>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Status Hak Pilih</dt>
                    <dd class="mt-2">
                        <?php if ($sudahMemilih) { ?>
                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">Sudah memilih</span>
                        <?php } else { ?>
                            <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">Belum memilih</span>
                        <?php } ?>
                    </dd>
                </div>
            </dl>

            <?php if (!$sudahMemilih) { ?>
                <div class="border-t border-slate-100 px-6 py-5 sm:px-8">
                    <a href="index.php?route=/voting" class="inline-flex w-full items-center justify-center rounded-xl bg-yellow-400 px-5 py-3 font-extrabold text-blue-950 transition hover:bg-yellow-300 sm:w-auto">
                        Lanjutkan ke Surat Suara
                    </a>
                </div>
            <?php } ?>
        </section>
    </main>
</body>
</html>
