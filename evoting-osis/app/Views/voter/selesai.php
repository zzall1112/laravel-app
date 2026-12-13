<?php
/**
 * View: Halaman Ucapan Terima Kasih Selesai Memilih
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172554">
    <title>Suara Terkirim | E-Voting OSIS</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { opacity: 1; transition: opacity .25s ease; }
        body.page-ready { opacity: 1; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl border border-slate-200 shadow-xl p-8 text-center relative overflow-hidden">
        
        <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <span class="inline-block px-3 py-1 bg-yellow-400 text-blue-950 text-xs font-black rounded-full mb-3 uppercase tracking-wider">
            BERHASIL
        </span>

        <h2 class="text-2xl font-black text-blue-950 mb-2">Terima Kasih!</h2>
        <p class="text-sm text-slate-600 leading-relaxed mb-8">
            Suara Anda telah berhasil disimpan di dalam sistem. Partisipasi Anda sangat berarti untuk masa depan OSIS sekolah kita.
        </p>

        <a href="index.php?route=/logout" 
           class="inline-block w-full py-3.5 bg-blue-950 hover:bg-blue-900 text-yellow-400 font-extrabold rounded-2xl shadow-md transition text-sm">
            Kembali ke Halaman Utama
        </a>

        <div class="pointer-events-none absolute -right-10 -bottom-10 h-32 w-32 rounded-full bg-blue-50"></div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        requestAnimationFrame(function () {
            document.body.classList.add('page-ready');
        });
    });
</script>

</body>
</html>