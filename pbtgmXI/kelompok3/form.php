<?php

// KELAS ABSTRAK DASAR

abstract class pesan {
    // Properti privat 
    private $name;
    private $basePrice;
    private $jumlah;

    // Konstruktor untuk menginisialisasi nilai awal
    public function __construct($name, $basePrice, $jumlah = 1) {
        $this->name = $name;
        $this->basePrice = $basePrice;
        $this->jumlah = $jumlah;
    }

    // Getter untuk mengambil nilai properti
    public function getName() { return $this->name; }
    public function getBasePrice() { return $this->basePrice; }
    public function getJumlah() { return $this->jumlah; }

    // Setter untuk mengubah jumlah dengan validasi
    public function setJumlah($jumlah) {
        if ($jumlah > 0) {
            $this->jumlah = $jumlah;
        } else {
            // Melempar Exception jika jumlah tidak valid
            throw new Exception("jumlah harus lebih dari 0");
        }
    }

    // Method abstrak (harus diimplementasikan di subclass)
    abstract public function calculatePrice();
}



// KELAS TURUNAN: MAKANAN UTAMA
class MainCourse extends pesan {
    // Menghitung harga makanan utama (diskon 10%)
    public function calculatePrice() {
        $price = $this->getBasePrice() * $this->getJumlah();
        return $price * 0.9; // Dikenakan diskon 10%
    }
}



// KELAS TURUNAN: MINUMAN

class Drink extends pesan {
    // Menghitung harga minuman (tanpa diskon)
    public function calculatePrice() {
        return $this->getBasePrice() * $this->getJumlah();
    }
}



// KELAS UNTUK MENGELOLA PESANAN

class Order {
    private $items = []; // Array untuk menampung daftar pesanan

    // Menambahkan item ke daftar pesanan
    public function addItem(pesan $item) {
        $this->items[] = $item;
    }

    // Menghitung total harga dari semua item yang dipesan
    public function getTotalPrice() {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->calculatePrice();
        }
        return $total;
    }

    // Menampilkan detail pesanan dalam format HTML
    public function displayOrder() {
        if (empty($this->items)) {
            echo "<p><em>Belum ada pesanan.</em></p>";
            return;
        }

        echo "<h3>Detail Pesanan:</h3>";
        foreach ($this->items as $item) {
            echo "- " . $item->getName() . " (jml: " . $item->getJumlah() . "): Rp " .
                 number_format($item->calculatePrice(), 0, ',', '.') . "<br>";
        }
        echo "<strong>Total: Rp " . number_format($this->getTotalPrice(), 0, ',', '.') . "</strong>";
    }
}



// BAGIAN UTAMA PROGRAM


// Membuat objek Order baru
$order = new Order();
$error = '';              // Variabel untuk menyimpan pesan error
$displayOutput = false;   // Penanda untuk menampilkan hasil


// Mengecek apakah form dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Mengambil data dari form
        $itemName = $_POST['item_name'] ?? '';
        $itemType = $_POST['item_type'] ?? '';
        $jumlah = intval($_POST['jumlah'] ?? 1);

        // Validasi input form
        if (empty($itemName) || empty($itemType) || $jumlah <= 0) {
            throw new Exception("Input tidak valid");
        }

        // Menentukan harga dasar berdasarkan jenis item
        $basePrice = ($itemType == 'main') ? 25000 : 10000;

        // Membuat objek item sesuai jenisnya
        if ($itemType == 'main') {
            $item = new MainCourse($itemName, $basePrice, $jumlah);
        } else {
            $item = new Drink($itemName, $basePrice, $jumlah);
        }

        // Menambahkan item ke pesanan
        $order->addItem($item);
        $displayOutput = true;
    } catch (Exception $e) {
        // Menangkap error dari Exception
        $error = $e->getMessage();
    }
}
?>

<!-- BAGIAN TAMPILAN HTML -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pemesanan Makanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Pemesanan Makanan</h1>

    <!-- Menampilkan pesan error jika ada -->
    <?php if ($error): ?>
        <p class="error">Error: <?= $error; ?></p>
    <?php endif; ?>

    <!-- Form input pesanan -->
    <h2>Masukan pesanan anda</h2>
    <form method="POST">
        <label>Nama Item:</label>
        <input type="text" name="item_name" placeholder="Contoh: Nasi Goreng" required>

        <label>Jenis Item:</label>
        <select name="item_type" required>
            <option value="">Pilih Jenis</option>
            <option value="main">Makanan Utama (Diskon 10%)</option>
            <option value="drink">Minuman (Tanpa Diskon)</option>
        </select>

        <label>Jumlah:</label>
        <input type="number" name="jumlah" value="1" min="1" required>

        <button type="submit">Pesan Sekarang</button>
    </form>

    <!-- Output hasil pesanan -->
    <div class="output">
        <?php
        if ($displayOutput && empty($error)) {
            $order->displayOrder();
        }
        ?>
    </div>
</body>
</html>
