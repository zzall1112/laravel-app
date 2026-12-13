<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']); // Hapus pesan error setelah disimpan di variabel $error
$votingAktif = $votingAktif ?? false;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172554">
    <title>Login Pemilih - E-Voting OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen overflow-x-hidden bg-slate-100 font-sans text-slate-700 transition-opacity duration-300">

    <!-- Background -->
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(#cbd5e1_1.3px,transparent_1.3px)] bg-[size:22px_22px] opacity-60"></div>
    <div class="pointer-events-none fixed -right-20 -top-20 h-64 w-64 rounded-full bg-blue-200/30 blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-24 -left-20 h-64 w-64 rounded-full bg-indigo-200/30 blur-3xl"></div>

    <!-- Konten utama -->
    <main id="pageContent" class="relative flex min-h-screen flex-col items-center justify-center px-3 py-5 transition-all duration-500 ease-out">

        <!-- Kartu login -->
        <div class="my-auto w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-xl shadow-slate-300/50">

            <!-- Header -->
            <header class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-indigo-900 px-5 pb-9 pt-7 text-center text-white">

                <div class="pointer-events-none absolute -right-8 -top-12 h-36 w-36 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-2 -top-6 h-24 w-24 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-12 -left-8 h-28 w-28 rounded-full bg-blue-400/10"></div>

                <!-- Logo -->
                <div class="relative mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white p-2.5 shadow-lg shadow-black/10 ring-1 ring-white/50">
                    <img
                        src="<?= appAsset('assets/img/logo.png') ?>"
                        alt="Logo Sekolah"
                        class="h-full w-full object-contain"
                        onerror="this.style.display='none'"
                    >
                </div>

                <p class="relative mb-1 text-[10px] font-bold uppercase tracking-[.22em] text-blue-200">
                    Sistem Pemilihan Digital
                </p>

                <h1 class="relative text-2xl font-extrabold tracking-wide">
                    E-VOTING OSIS
                </h1>

                <p class="relative mt-2 text-sm leading-6 text-blue-100">
                    Pemilihan Ketua &amp; Wakil Ketua OSIS<br>
                    SMK Informatika Sumedang
                </p>

                <div class="relative mx-auto mt-4 h-1 w-12 rounded-full bg-amber-400"></div>
            </header>

            <!-- Form -->
            <section class="-mt-5 rounded-t-3xl bg-white px-5 pb-6 pt-6 sm:px-7">

                <!-- Judul -->
                <div class="text-center">
                    <div class="flex justify-center pt-2">
                        <span class="inline-flex min-h-9 items-center justify-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-[10px] font-extrabold tracking-wider text-blue-800 sm:text-xs">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3 4 7v5c0 5 3.5 8 8 10 4.5-2 8-5 8-10V7l-8-4Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                            BILIK SUARA DIGITAL
                        </span>
                    </div>

                    <h2 class="mt-4 text-xl font-extrabold text-slate-800">
                        Login Pemilih
                    </h2>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
                        Masukkan NIS dan kode token resmi Anda untuk melanjutkan.
                    </p>
                </div>

                <!-- PESAN ERROR (Terintegrasi) -->
                <?php if ($error !== ''): ?>
                    <div role="alert" class="mt-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm leading-6 text-red-800 shadow-inner">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4m0 4h.01"/>
                        </svg>

                        <!-- Menampilkan pesan error dari VoterController -->
                        <span class="font-medium"><?= $error ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($votingAktif): ?>
                <form
                    action="index.php?route=/login_pemilih"
                    method="POST"
                    class="mt-6 space-y-5"
                    id="loginForm"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <!-- NIS -->
                    <div>
                        <label for="nis" class="mb-2 block text-xs font-extrabold tracking-wide text-slate-700">
                            NOMOR INDUK SISWA (NIS)
                        </label>

                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 transition-all duration-200 focus-within:border-blue-600 focus-within:bg-white focus-within:ring-4 focus-within:ring-blue-100">
                            <svg class="h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                            </svg>

                            <input
                                id="nis"
                                name="nis"
                                type="text"
                                maxlength="20"
                                required
                                autocomplete="username"
                                placeholder="Masukkan NIS"
                                class="min-w-0 w-full bg-transparent py-3.5 text-sm font-semibold text-slate-800 outline-none placeholder:font-normal placeholder:text-slate-400"
                            >
                        </div>
                    </div>

                    <!-- Token terlihat -->
                    <div>
                        <label for="token" class="mb-2 block text-xs font-extrabold tracking-wide text-slate-700">
                            KODE TOKEN PEMILIH
                        </label>

                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 transition-all duration-200 focus-within:border-blue-600 focus-within:bg-white focus-within:ring-4 focus-within:ring-blue-100">
                            <svg class="h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="10" width="18" height="11" rx="2"/>
                                <path d="M7 10V7a5 5 0 0 1 10 0v3"/>
                            </svg>

                            <input
                                id="token"
                                name="token"
                                type="text"
                                maxlength="20"
                                required
                                autocomplete="off"
                                autocapitalize="characters"
                                spellcheck="false"
                                placeholder="Masukkan kode token"
                                class="min-w-0 w-full bg-transparent py-3.5 text-sm font-semibold text-slate-800 outline-none placeholder:font-normal placeholder:text-slate-400"
                            >
                        </div>

                        <p class="mt-2 text-xs leading-5 text-slate-400">
                            Gunakan token yang diberikan oleh panitia.
                        </p>
                    </div>

                    <!-- Tombol masuk -->
                    <button
                        type="submit"
                        id="loginButton"
                        class="group flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-400 to-amber-300 px-4 py-3.5 text-sm font-extrabold tracking-wide text-blue-950 shadow-md shadow-amber-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-200/70 active:translate-y-0 disabled:cursor-wait disabled:opacity-70"
                    >
                        <svg id="loginIcon" class="h-5 w-5 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>

                        <span id="loginButtonText">MASUK KE BILIK SUARA</span>
                    </button>

                </form>
                <?php else: ?>
                    <div role="status" class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                        <p class="font-extrabold">Pemungutan suara belum dibuka atau sudah ditutup.</p>
                        <p class="mt-1">Silakan kembali lagi setelah administrator mengaktifkan voting.</p>
                    </div>
                <?php endif; ?>

                <!-- Kembali ke beranda -->
                <div class="mt-5 border-t border-slate-100 pt-4 text-center">
                    <a
                        href="index.php?route=/"
                        class="page-link inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-bold text-slate-400 transition-all duration-200 hover:bg-slate-50 hover:text-blue-800"
                    >
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6"/>
                            <path d="M9 12h12"/>
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>

            </section>
        </div>

        <!-- Footer -->
        <footer class="relative mt-5 w-full px-3 pb-1 text-center text-xs leading-5 text-slate-400">
            <p>© <?= date('Y') ?> Panitia Pemilihan OSIS</p>
            <p>SMK Informatika Sumedang</p>
        </footer>

    </main>

    <!-- Animasi masuk, keluar, dan perpindahan halaman -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const pageContent = document.getElementById('pageContent');
        const form = document.getElementById('loginForm');
        const button = document.getElementById('loginButton');
        const buttonText = document.getElementById('loginButtonText');
        const icon = document.getElementById('loginIcon');

        // Animasi masuk halaman
        requestAnimationFrame(function () {
            document.body.classList.remove('opacity-0');
            document.body.classList.add('opacity-100');

            pageContent.classList.remove('opacity-0', 'translate-y-3');
            pageContent.classList.add('opacity-100', 'translate-y-0');
        });

        // Animasi saat pindah halaman melalui tautan internal
        document.querySelectorAll('a[href]').forEach(function (link) {
            link.addEventListener('click', function (event) {
                const href = link.getAttribute('href');

                if (
                    !href ||
                    href.startsWith('#') ||
                    href.startsWith('javascript:') ||
                    link.target === '_blank' ||
                    link.hasAttribute('download') ||
                    event.ctrlKey ||
                    event.metaKey ||
                    event.shiftKey ||
                    event.altKey ||
                    event.button !== 0
                ) {
                    return;
                }

                const destination = new URL(href, window.location.href);

                if (destination.origin !== window.location.origin) {
                    return;
                }

                event.preventDefault();

                document.body.classList.remove('opacity-100');
                document.body.classList.add('opacity-0');

                pageContent.classList.remove('opacity-100', 'translate-y-0');
                pageContent.classList.add('opacity-0', 'translate-y-3');

                window.setTimeout(function () {
                    window.location.href = destination.href;
                }, 300);
            });
        });

        // Animasi saat form dikirim
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                return;
            }

            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';
            button.disabled = true;
            buttonText.textContent = 'MEMPROSES LOGIN...';
            icon.classList.add('animate-pulse');

            // Jangan cegah submit normal; browser mengirim form ke PHP.
        });

        // Hormati pengaturan pengurangan animasi perangkat
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.body.classList.remove('transition-opacity', 'duration-300');
            pageContent.classList.remove('transition-all', 'duration-500');
        }
    });
    </script>

</body>
</html>
