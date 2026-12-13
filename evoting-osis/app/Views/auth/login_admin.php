<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172554">
    <title>Login Admin - E-Voting OSIS</title>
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

        .login-card {
            animation: cardIn .5s ease both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .input-wrap:focus-within {
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(59,130,246,.10);
        }

        .input-wrap input:focus {
            outline: none;
        }

        .login-button {
            transition: transform .2s ease, box-shadow .2s ease,
                        background-color .2s ease;
        }

        .login-button:hover:not(:disabled) {
            background-color: #fcd34d;
            box-shadow: 0 8px 18px rgba(245,158,11,.20);
        }

        .login-button:disabled {
            cursor: wait;
            opacity: .7;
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

        <div class="login-card my-auto w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-xl shadow-slate-300/50">

            <!-- Header navy -->
            <header class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-indigo-900 px-4 pb-9 pt-6 text-center text-white">

                <!-- Ornamen -->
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
                    Panel Administrasi Pemilihan OSIS<br>
                    SMK Informatika Sumedang
                </p>

                <div class="relative mx-auto mt-4 h-1 w-12 rounded-full bg-amber-400"></div>
            </header>

            <!-- Form login -->
            <section class="-mt-5 rounded-t-3xl bg-white px-4 pb-5 pt-5">

                <!-- Judul panel admin -->
                <div class="text-center">

                    <!-- Label dengan jarak atas yang lebih rapi -->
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
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            </svg>

                            <span>PANEL ADMINISTRATOR</span>
                        </span>
                    </div>

                    <h2 class="mt-3 text-lg font-extrabold text-slate-800">
                        Selamat Datang, Admin
                    </h2>

                    <p class="mx-auto mt-2 max-w-sm text-xs leading-5 text-slate-500 sm:text-sm">
                        Silakan masuk untuk mengelola pemilihan OSIS.
                    </p>

                </div>

                <!-- Pesan error -->
                <?php if (!empty($_SESSION['error'])): ?>
                    <div
                        role="alert"
                        class="mt-4 flex items-start gap-2 rounded-xl border border-red-200 bg-red-50 p-3 text-xs leading-5 text-red-700"
                    >
                        <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4m0 4h.01"/>
                        </svg>

                        <span>
                            <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>

                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <!-- Form -->
                <form
                    action="index.php?route=/login_admin"
                    method="POST"
                    class="mt-5 space-y-4"
                    id="loginForm"
                >

                    <!-- Username -->
                    <div>
                        <label
                            for="username"
                            class="mb-2 block text-xs font-extrabold tracking-wide text-slate-700"
                        >
                            USERNAME ADMIN
                        </label>

                        <div class="input-wrap flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-3 transition">

                            <svg class="h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                            </svg>

                            <input
                                id="username"
                                name="username"
                                type="text"
                                required
                                autocomplete="username"
                                placeholder="Masukkan username"
                                class="min-w-0 w-full bg-transparent py-3 text-sm font-semibold text-slate-800 placeholder:font-normal placeholder:text-slate-400"
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label
                            for="password"
                            class="mb-2 block text-xs font-extrabold tracking-wide text-slate-700"
                        >
                            PASSWORD
                        </label>

                        <div class="input-wrap flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-3 transition">

                            <svg class="h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            </svg>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="min-w-0 w-full bg-transparent py-3 text-sm font-semibold text-slate-800 placeholder:font-normal placeholder:text-slate-400"
                            >

                            <!-- Tombol lihat password -->
                            <button
                                type="button"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                class="shrink-0 rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-blue-700"
                            >
                                <svg id="eyeIcon" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol masuk -->
                    <button
                        type="submit"
                        id="loginButton"
                        class="login-button group flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-400 to-amber-300 px-4 py-3 text-sm font-extrabold tracking-wide text-blue-950 shadow-md shadow-amber-200/60"
                    >
                        <span id="buttonText">MASUK ADMIN</span>

                        <svg id="buttonArrow" class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </button>

                </form>

                <!-- Footer form -->
                <div class="mt-5 flex items-center justify-center gap-2 border-t border-slate-100 pt-4">
                    <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>

                    <p class="text-[10px] text-slate-400">
                        Halaman khusus administrator
                    </p>
                </div>

            </section>
        </div>

        <!-- Footer halaman -->
        <footer class="relative mt-4 w-full px-3 pb-1 text-center text-[10px] leading-4 text-slate-400">
            © <?= date('Y') ?> Panitia Pemilihan OSIS<br>
            SMK Informatika Sumedang
        </footer>

    </main>

    <!-- JavaScript -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('loginForm');
        const password = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        // Tampilkan atau sembunyikan password
        toggle.addEventListener('click', function () {
            const showing = password.type === 'password';

            password.type = showing ? 'text' : 'password';

            toggle.setAttribute('aria-pressed', String(showing));
            toggle.setAttribute(
                'aria-label',
                showing ? 'Sembunyikan password' : 'Tampilkan password'
            );

            eyeIcon.innerHTML = showing
                ? '<path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3 3.8"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/>'
                : '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>';
        });

        // Animasi ketika form dikirim
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                return;
            }

            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';

            document.getElementById('loginButton').disabled = true;
            document.getElementById('buttonText').textContent = 'MEMPROSES...';
            document.getElementById('buttonArrow').style.display = 'none';

            document.body.classList.add('fade-out');
        });
    });
    </script>

</body>
</html>