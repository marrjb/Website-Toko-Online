<!DOCTYPE html>
<html>
<head>
    <title>CRUD Produk</title>
    <link rel="stylesheet" href="crud.css">
</head>
<body>
    <div class="container">
        <a href="tokoonline.php" class="btn-kembali">← Kembali ke Beranda</a>
        <h2>Tambah Produk</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Nama Produk:</label><br>
            <input type="text" name="nama" required><br>
            <label>Harga Produk:</label><br>
            <input type="number" name="harga" required><br>
            <label>Deskripsi:</label><br>
            <textarea name="deskripsi" required></textarea><br>
            <label>Gambar Produk:</label><br>
            <input type="file" name="gambar" accept="image/*" required><br>
            <input type="submit" name="submit" value="Tambah">
        </form>
        <hr>
        <a href="data.php" style="display:inline-block; margin-bottom:15px; background-color:#0693e3; color:white; padding:10px 15px; text-decoration:none; border-radius:5px;">Lihat Data Pengguna</a>
        <h2>Daftar Produk</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
            <?php
            include 'koneksi.php';
            if (isset($_POST['submit'])) {
                $nama = $_POST['nama'];
                $harga = $_POST['harga'];
                $deskripsi = $_POST['deskripsi'];
                $gambar = $_FILES['gambar']['name'];
                $tmp = $_FILES['gambar']['tmp_name'];
                $folder = "uploads/";
                move_uploaded_file($tmp, $folder . $gambar);
                $koneksi->query("INSERT INTO produk (nama, harga, deskripsi, gambar) VALUES ('$nama', '$harga', '$deskripsi', '$gambar')");
            }

            if (isset($_GET['hapus'])) {
                $id = $_GET['hapus'];
                $koneksi->query("DELETE FROM pesanan WHERE id_produk=$id");
                $koneksi->query("DELETE FROM produk WHERE id=$id");
                header("Location: crud.php");
            }

            $result = $koneksi->query("SELECT * FROM produk ORDER BY id DESC");
            $no = 1;
            
            if ($result->num_rows > 0) {
                while ($data = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td><img src='uploads/" . $data['gambar'] . "' width='100'></td>";
                    echo "<td>" . htmlspecialchars($data['nama']) . "</td>";
                    echo "<td>Rp " . number_format($data['harga'], 0, ',', '.') . "</td>";
                    echo "<td>" . nl2br(htmlspecialchars($data['deskripsi'])) . "</td>";
                    echo "<td>
                            <a href='edit.php?id=" . $data['id'] . "'>Edit</a> | 
                            <a href='crud.php?hapus=" . $data['id'] . "' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
                        </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>Belum ada produk</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>