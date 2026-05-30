<?php
session_start();
include 'koneksi.php';

$greeting = '';
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $role = $_SESSION['role'];
    if (isset($_SESSION['just_logged_in']) && $_SESSION['just_logged_in'] === true) {
        $greeting = ($role == 'Admin') ? "Hai $username, anda login sebagai admin" : "Hai $username";
        unset($_SESSION['just_logged_in']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>085624371576, vendor jersey komunitas musik Jakarta, konveksi jersey komunitas musik Jakarta</title>
    <link rel="stylesheet" href="tokoonline.css">
</head>
<body>
    <div class="wrapper">
        <?php if ($greeting): ?>
            <div id="greeting-msg" style="text-align:right; padding: 10px 20px; font-weight: bold; color: #333;">
                <?= $greeting ?>
            </div>
            <script>
                setTimeout(() => {
                    const msg = document.getElementById('greeting-msg');
                    if (msg) msg.remove();
                }, 2000);
            </script>
        <?php endif; ?>
        <header class="header">
            <h1>085624371576, vendor jersey komunitas musik Jakarta, konveksi jersey komunitas musik Jakarta</h1>
            <input type="text" placeholder="Cari">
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
                        <?php if (!isset($_SESSION['username'])): ?>
                            <a href="login.php">Login</a>
                        <?php else: ?>
                            <span>Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        </div>
        <div class="content">
            <div class="product-container">
                <?php
                $result = mysqli_query($koneksi, "SELECT * FROM produk");

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="product-card">';
                        echo '<a href="' . (isset($_SESSION['username']) ? 'produk.php?id=' . $row['id'] : 'login.php') . '">';
                        echo '<img src="uploads/' . $row['gambar'] . '" alt="Produk">';
                        echo '</a>';
                        echo '<div class="caption">Lihat Produk</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="no-produk">';
                    echo '<p>Belum ada produk</p>';
                    if (!isset($_SESSION['username'])) {
                        echo '<p style="margin-top: 8px; font-size: 14px; color: #666;">Silahkan login terlebih dahulu</p>';
                    } else {
                        echo '<p style="margin-top: 8px; font-size: 14px; color: #666;">Tambahkan produk terlebih dahulu</p>';
                    }
                    echo '</div>';
                }
                ?>
            </div>
        </div>
        <footer class="footer">
            <span class="span2">Dipublikasikan di <a href="#">vendor jersey</a> | <a href="#">Tinggalkan balasan</a></span>
            <?php if (isset($role) && $role == 'Admin'): ?>
                <a href="crud.php" class="kelola-produk-btn">Kelola Produk</a>
            <?php endif; ?>
        </footer>
    </div>
</body>
</html>