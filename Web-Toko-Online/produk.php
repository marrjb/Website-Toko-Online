<?php
session_start();
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id");
$produk = mysqli_fetch_assoc($query);
$role = $_SESSION['role'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produk ? htmlspecialchars($produk['nama']) . " - Detail Produk" : "Produk Tidak Ditemukan" ?></title>
    <link rel="stylesheet" href="produk.css">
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
                        <a href="home.php">Home</a>
                        <a href="tokoonline.php">Toko Online</a>
                    </li>
                </ul>
            </nav>
        </div>
        <div class="content">
            <div class="product-detail-container">
                <?php if ($produk): ?>
                <div class="image-container">
                    <img src="uploads/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama']) ?>" style="max-width: 100%;">
                </div>
                <div class="info-container">
                    <h2><?= htmlspecialchars($produk['nama']) ?></h2>
                    <p><strong>Harga:</strong> Rp<?= number_format($produk['harga'], 0, ',', '.') ?></p>
                    <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>
                    <?php if ($role === 'Pelanggan'): ?>
                        <form action="form.php" method="GET">
                            <input type="hidden" name="id" value="<?= $produk['id'] ?>">
                            <button type="submit" class="pesan-btn">Pesan Sekarang</button>
                        </form>
                    <?php endif; ?>
                    <?php else: ?>
                        <div class="info-container">
                            <h2>Produk tidak ditemukan</h2>
                            <p>ID produk tidak valid atau data tidak tersedia.</p>
                        </div>
                    <?php endif; ?>
                    <a href="tokoonline.php"><button class="kembali-btn">Kembali</button></a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>