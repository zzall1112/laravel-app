<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Makanan</title>
</head>
<body>
    <h2>Pemesanan Makanan</h2>
    <form action="proses.php" method="post">
        <label>Nama Pembeli:</label><br>
        <input type="text" name="nama" required><br><br>
    
        <label>Pilih Makanan:</label><br>
        <select name="makanan" required>
            <option value="burger">Burger</option>
            <option value="nasi goreng">Nasi Goreng</option>
            <option value="mie ayam">Mie Ayam</option>
            <option value="hotdog">Hotdog</option>
        </select><br><br>

        <label>Jumlah:</label><br>
        <input type="number" name="jumlah" min="1" required><br><br>

        <input type="submit" value="Pesan Sekarang">
    </form>
</body>
</html>
