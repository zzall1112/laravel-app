<?php
// File untuk memanggil halaman dinamis berdasarkan parameter 'page'

if (isset($_GET['page'])) {
    $page = $_GET['page'];

    switch ($page) {
        // Halaman untuk admin
    
        case 'data_petugas':
            include "pages/admin/data_petugas.php";
            break;

        case 'tambah_petugas':
            include "pages/admin/form_petugas.php";
            break;

        case 'edit_petugas':
            include "pages/admin/form_edit_petugas.php";
            break;

        case 'data_siswa':
            include "pages/admin/data_siswa.php";
            break;

        case 'tambah_siswa':
            include "pages/admin/form_siswa.php";
            break;

        case 'edit_siswa':
            include "pages/admin/form_edit_siswa.php";
            break;

        case 'data_pembayaran':
            include "pages/admin/data_pembayaran.php";
            break;

        case 'tambah_pembayaran':
            include "pages/admin/form_pembayaran.php";
            break;

        case 'edit_pembayaran':
            include "pages/admin/form_edit_pembayaran.php";
            break;

        case 'data_spp':
            include "pages/admin/data_spp.php";
            break;

        case 'tambah_spp':
            include "pages/admin/form_spp.php";
            break;

        case 'edit_spp':
            include "pages/admin/form_edit_spp.php";
            break;

        // Default halaman utama
        default:
            echo "<h3>Halaman tidak ditemukan!</h3>";
            break;

             case 'data_kelas':
            include "pages/admin/data_kelas.php";
            break;
    }
} 
?>
