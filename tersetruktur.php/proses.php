<?php

// Fungsi untuk menentukan harga makanan berdasarkan nama
function hargaMakanan($namaMakanan) {
    switch (strtolower($namaMakanan)) {
        case "burger": return 20000;       // Harga burger Rp 20.000
        case "nasi goreng": return 16000;  // Harga nasi goreng Rp 16.000
        case "mie ayam": return 15000;     // Harga mie ayam Rp 15.000
        case "hotdog": return 18000;       // Harga hotdog Rp 18.000
        default: return 0;                 // Jika nama makanan tidak dikenali
    }
}

//Fungsi untuk menghitung total bayar
function hitungTotal($harga, $jumlah) {
    // Mengalikan harga satuan dengan jumlah pesanan
    return $harga * $jumlah;
}

//Proses data dari form (jika dikirim dengan metode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama = $_POST["nama"];        // Nama pembeli
    $makanan = $_POST["makanan"];  // Nama makanan yang dipesan
    $jumlah = $_POST["jumlah"];    // Jumlah pesanan

    // Hitung harga dan total bayar
    $harga = hargaMakanan($makanan);   // Panggil fungsi untuk ambil harga
    $total = hitungTotal($harga, $jumlah); // Panggil fungsi untuk hitung total

    //Tampilkan hasil pemesanan
    echo "<h2>Struk Pemesanan</h2>";
    echo "Nama Pembeli: $nama <br>";
    echo "Makanan Dipilih: $makanan <br>";
    echo "Jumlah Pesanan: $jumlah <br>";
    echo "Harga Satuan: Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "<strong>Total Bayar: Rp " . number_format($total, 0, ',', '.') . "</strong>";
}
?>
