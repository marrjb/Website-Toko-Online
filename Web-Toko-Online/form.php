<?php
session_start();
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$produk = null;

if ($id) {
    $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id");
    $produk = mysqli_fetch_assoc($query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>085624371576, vendor jersey komunitas musik Jakarta, konveksi jersey komunitas musik Jakarta</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <h1>085624371576, vendor jersey komunitas musik Jakarta, konveksi jersey komunitas musik Jakarta</h1>
            <input type="text" placeholder="search">
        </header>
        <div class="image1">
            <img src="baju (1).jpg" alt="jersey1">
        </div>
        <div class="menu">
            <nav>
                <ul>
                    <li>
                        <a href="#">Home</a>
                        <a href="#">Toko Online</a>
                    </li>
                </ul>
            </nav>
        </div>
        <div class="content">
            <div class="image-preview">
                <?php if ($produk): ?>
                    <img src="uploads/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama']) ?>" style="max-width: 300px; border-radius: 6px;">
                <?php else: ?>
                    <p>Gambar tidak tersedia.</p>
                <?php endif; ?>
            </div>
            <form action="dashboard.php" method="post" class="form-pesan" autocomplete="off">
                <label>Nama:</label>
                <input type="text" name="nama" required>
                <label>Alamat:</label>
                <textarea name="alamat" required></textarea>
                <label>Email:</label>
                <input type="email" name="email" required>
                <label>No HP:</label>
                <input type="text" name="no_hp" required>
                <label>Ukuran Baju:</label>
                <select name="ukuran" required>
                    <option value="">-- Pilih Ukuran --</option>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                    <option value="XXL">XXL</option>
                </select>
                <label>Jumlah Pesanan:</label>
                <input type="number" name="jumlah" min="1" required>
                <input type="hidden" name="id_produk" value="<?= $produk['id'] ?>">
                <button type="submit">Kirim Pesanan</button>
                <a href="produk.php?id=<?= $produk['id'] ?>" class="kembali">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>