<?php
session_start();

$logoutMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['logout'])) {
    if (isset($_SESSION['username'])) {
        session_unset();
        session_destroy();
        $logoutMessage = "Anda berhasil logout";
        $messageType = "success";
    } else {
        $logoutMessage = "Anda belum login";
        $messageType = "warning";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>085624371576, vendor jersey komunitas musik Jakarta, konveksi jersey komunitas musik Jakarta</title>
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="wrapper">
        <?php if (!empty($logoutMessage)): ?>
            <div id="logout-message" style="text-align:center; font-weight:bold; color: <?= $messageType == 'success' ? 'green' : 'red' ?>;">
                <?= $logoutMessage ?>
            </div>
            <script>
                setTimeout(() => {
                    const msg = document.getElementById('logout-message');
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
            <h2>085624371576, vendor jersey komunitas musik elektronik Jakarta, vendor kaos komunitas DJ Jakarta</h2>
            <span>Ditulis pada <a href="">Juni 30, 2025</a></span>
            <p>Untuk komunitas musik elektronik dan DJ, kami hadirkan jersey dengan desain futuristik. Tersedia opsi warna neon, sablon glow, atau motif abstrak. Bahan dryfit ringan sangat cocok untuk aktivitas panggung yang intens.
Kaos bisa dibuat lengan panjang atau pendek, tergantung kebutuhan. Logo komunitas dan nama panggilan DJ bisa ditambahkan di bagian belakang. Sablon awet dan tidak mudah retak.
Kami terbuka untuk desain kreatif dari komunitas. Order mudah via WhatsApp. Pengiriman bisa dilakukan dalam waktu singkat ke seluruh area Jakarta.</p>
            <div class="image2">
                <img src="baju (1).jpg" alt="jersey2">
                <img src="baju (2).jpg" alt="jersey3">
                <img src="baju (3).jpg" alt="jersey4">
                <img src="WhatsApp Image 2025-05-20 at 10.56.58.jpeg" alt="whatsapp">
            </div>
            <div class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.221950020604!2d107.5755519!3d-6.863984!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e7748543f4fd%3A0xc193915954fe028e!2sPT%20FSI%20DIGITAL%20MEDIA!5e0!3m2!1sid!2sid!4v1744612825991!5m2!1sid!2sid" width="100%" height="450" border-radius="25%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        <footer class="footer">
            <span class="span2">Dipublikasikan di <a href="">vendor jersey</a> | <a href="">Tinggalkan balasan</a></span>
            <form method="post" style="margin-top: 10px;">
                <button type="submit" name="logout">Logout</button>
            </form>
        </footer>
    </div>
</body>
</html>