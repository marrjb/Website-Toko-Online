<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="edit.css">
</head>
<body>
    <div class="container">
        <a href="crud.php" class="btn-kembali">← Kembali ke CRUD</a>
        <h2>Edit Produk</h2>
        <?php
        include 'koneksi.php';
        if (!isset($_GET['id'])) {
            echo "<p>Produk tidak ditemukan.</p>";
            exit;
        }

        $id = $_GET['id'];
        $query = $koneksi->query("SELECT * FROM produk WHERE id = $id");
        $data = $query->fetch_assoc();

        if (!$data) {
            echo "<p>Produk tidak ditemukan.</p>";
            exit;
        }

        if (isset($_POST['submit'])) {
            $nama = $_POST['nama'];
            $harga = $_POST['harga'];
            $deskripsi = $_POST['deskripsi'];
            if ($_FILES['gambar']['name']) {
                $gambar = $_FILES['gambar']['name'];
                $tmp = $_FILES['gambar']['tmp_name'];
                move_uploaded_file($tmp, "uploads/" . $gambar);
                $koneksi->query("UPDATE produk SET nama='$nama', harga='$harga', deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id");
            } else {
                $koneksi->query("UPDATE produk SET nama='$nama', harga='$harga', deskripsi='$deskripsi' WHERE id=$id");
            }
            header("Location: crud.php");
        }
        ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Nama Produk:</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required><br>
            <label>Harga Produk:</label><br>
            <input type="number" name="harga" value="<?= $data['harga'] ?>" required><br>
            <label>Deskripsi:</label><br>
            <textarea name="deskripsi" required><?= htmlspecialchars($data['deskripsi']) ?></textarea><br>
            <label>Gambar Produk:</label><br>
            <input type="file" name="gambar" accept="image/*"><br>
            <small>Biarkan kosong jika tidak ingin mengubah gambar</small><br><br>
            <input type="submit" name="submit" value="Update">
        </form>
    </div>
</body>
</html>