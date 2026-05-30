<?php
include 'koneksi.php';

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_produk = $_POST['id_produk'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $ukuran = $_POST['ukuran'];
    $jumlah = $_POST['jumlah'];

    $result = mysqli_query($koneksi, "SELECT nama FROM produk WHERE id = $id_produk");
    $produk = mysqli_fetch_assoc($result);
    $nama_produk = $produk['nama'] ?? 'produk';

    $query = "INSERT INTO pesanan (id_produk, nama, alamat, email, no_hp, ukuran, jumlah)
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "isssssi", $id_produk, $nama, $alamat, $email, $no_hp, $ukuran, $jumlah);
    mysqli_stmt_execute($stmt);

    $pesan = "🎉 Terima kasih <b>$nama</b> telah membeli <b>$nama_produk</b> ukuran <b>$ukuran</b> sebanyak <b>$jumlah</b> pcs!<br>Pesanan kamu sedang kami proses, mohon tunggu konfirmasi selanjutnya melalui WhatsApp atau Email. 🙌";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Konfirmasi Pesanan</title>
    <link rel="stylesheet" href="dashboard.css">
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
            <div class="pesan-konfirmasi" style="padding: 20px; background-color: #e0f7fa; border-radius: 10px; font-size: 16px;">
                <?= $pesan ?>
                <br><br>
            </div>
        </div>
        <a href="tokoonline.php" class="tombol-kembali">⬅ Kembali ke Toko</a>
    </div>
</body>
</html>