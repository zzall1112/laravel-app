<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172554">
    <title>Beranda - E-Voting OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            opacity: 0;
            animation: fadeIn .4s ease forwards;
        }

        body.fade-out {
            animation: fadeOut .25s ease forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeOut {
            to { opacity: 0; }
        }

        .home-card {
            animation: cardIn .5s ease both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .step-number {
            box-shadow: 0 3px 8px rgba(30, 64, 175, .12);
        }

        .enter-button {
            transition: transform .2s ease, box-shadow .2s ease,
                        background-color .2s ease;
        }

        .enter-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(245, 158, 11, .22);
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-700">

    <!-- Background -->
    <div
        class="pointer-events-none fixed inset-0 opacity-60"
        style="background-image:radial-gradient(#cbd5e1 1.3px,transparent 1.3px);background-size:22px 22px">
    </div>

    <div class="pointer-events-none fixed -right-20 -top-20 h-64 w-64 rounded-full bg-blue-200/30 blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-24 -left-20 h-64 w-64 rounded-full bg-indigo-200/30 blur-3xl"></div>

    <!-- Konten utama -->
    <main class="relative flex min-h-screen flex-col items-center justify-center px-3 py-5">

        <div class="home-card my-auto w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-xl shadow-slate-300/50">

            <!-- Header -->
            <header class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-indigo-900 px-4 pb-9 pt-6 text-center text-white">

                <div class="pointer-events-none absolute -right-8 -top-12 h-36 w-36 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-2 -top-6 h-24 w-24 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-12 -left-8 h-28 w-28 rounded-full bg-blue-400/10"></div>

                <!-- Logo -->
                <div class="relative mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-white p-2 shadow-lg shadow-black/10 ring-1 ring-white/50">
                    <img
                        src="<?= appAsset('assets/img/logo.png') ?>"
                        alt="Logo Sekolah"
                        class="h-full w-full object-contain"
                        onerror="this.style.display='none'"
                    >
                </div>

                <p class="relative mb-1 text-[9px] font-bold uppercase tracking-[.22em] text-blue-200">
                    Sistem Pemilihan Digital
                </p>

                <h1 class="relative text-xl font-extrabold tracking-wide">
                    E-VOTING OSIS
                </h1>

                <p class="relative mt-1.5 text-xs leading-5 text-blue-100">
                    Pemilihan Ketua &amp; Wakil Ketua OSIS<br>
                    SMK Informatika Sumedang
                </p>

                <div class="relative mx-auto mt-4 h-1 w-12 rounded-full bg-amber-400"></div>
            </header>

            <!-- Isi kartu -->
            <section class="-mt-5 rounded-t-3xl bg-white px-4 pb-5 pt-5">

                <div class="text-center">

                    <!-- Label BILIK SUARA DIGITAL -->
                    <!-- pt-2 menurunkan label sedikit -->
                    <div class="flex w-full justify-center pt-2">
                        <span class="inline-flex min-h-8 items-center justify-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-[10px] font-extrabold leading-none tracking-wider text-blue-800 sm:text-xs">

                            <svg
                                class="h-3.5 w-3.5 shrink-0"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M12 3 4 7v5c0 5 3.5 8 8 10 4.5-2 8-5 8-10V7l-8-4Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>

                            <span>BILIK SUARA DIGITAL</span>
                        </span>
                    </div>

                    <h2 class="mt-3 text-lg font-extrabold text-slate-800">
                        Selamat Datang, Pemilih!
                    </h2>

                    <p class="mx-auto mt-2 max-w-sm text-xs leading-5 text-slate-500 sm:text-sm">
                        Gunakan hak pilih Anda secara jujur, adil, dan rahasia demi kemajuan OSIS.
                    </p>

                </div>

                <!-- Panduan pemilihan -->
                <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-3">

                    <div class="mb-3 flex items-center gap-2">
                        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-100 text-blue-800">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M8 6h13M8 12h13M8 18h13"/>
                                <path d="m3 6 1 1 2-2m-3 7 1 1 2-2m-3 7 1 1 2-2"/>
                            </svg>
                        </div>

                        <h3 class="text-xs font-extrabold text-slate-700">
                            Panduan Pemilihan
                        </h3>
                    </div>

                    <div class="space-y-3">

                        <div class="flex items-start gap-2.5">
                            <span class="step-number flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-900 text-xs font-bold text-white">1</span>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold leading-5 text-slate-700">
                                    Siapkan data pemilih
                                </p>
                                <p class="text-xs leading-5 text-slate-500">
                                    Siapkan NIS dan kode token dari panitia atau wali kelas.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5">
                            <span class="step-number flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-900 text-xs font-bold text-white">2</span>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold leading-5 text-slate-700">
                                    Masuk ke bilik suara
                                </p>
                                <p class="text-xs leading-5 text-slate-500">
                                    Masukkan data login untuk membuka surat suara.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5">
                            <span class="step-number flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-900 text-xs font-bold text-white">3</span>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold leading-5 text-slate-700">
                                    Tentukan pilihanmu
                                </p>
                                <p class="text-xs leading-5 text-slate-500">
                                    Pilih pasangan calon sesuai pilihanmu dan ikuti petunjuk hingga selesai.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Tombol masuk -->
                <a
                    href="index.php?route=/login_pemilih"
                    class="enter-button mt-5 flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-400 to-amber-300 px-3 py-3 text-center text-xs font-extrabold tracking-wide text-blue-950 shadow-md shadow-amber-200/60 active:scale-[0.99] sm:text-sm"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>

                    MASUK KE BILIK SUARA
                </a>

                <p class="mt-3 text-center text-[10px] leading-4 text-slate-400">
                    Satu suara menentukan masa depan bersama.
                </p>

            </section>
        </div>

        <!-- Footer -->
        <footer class="relative mt-4 w-full px-3 pb-1 text-center text-[10px] leading-4 text-slate-400">
            © <?= date('Y') ?> Panitia Pemilihan OSIS<br>
            SMK Informatika Sumedang
        </footer>

    </main>

    <!-- Animasi perpindahan halaman -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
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

                const tujuan = new URL(href, window.location.href);

                if (tujuan.origin !== window.location.origin) {
                    return;
                }

                event.preventDefault();
                document.body.classList.add('fade-out');

                setTimeout(function () {
                    window.location.href = tujuan.href;
                }, 250);
            });
        });
    });
    </script>

</body>
</html>