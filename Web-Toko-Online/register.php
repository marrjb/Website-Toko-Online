<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = htmlspecialchars($_POST['email']);
    $role = $_POST['rol'];
    if ($password === $confirm_password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek) === 0) {
            $query = mysqli_query($koneksi, "INSERT INTO users (username, password, email, role) VALUES ('$username', '$hashed_password', '$email', '$role')");
            if ($query) {
                header("Location: login.php");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <form method="POST" action="" autocomplete="off">
            <input type="text" name="username" placeholder="Username" required>
            <div class="password-container">
                <input type="password" name="password" id="password" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword('password', this)">🐵</span>
            </div>
            <div class="password-container">
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Konfirmasi Password" required>
                <span class="toggle-password" onclick="togglePassword('confirm_password', this)">🐵</span>
            </div>
            <input type="email" name="email" placeholder="Email" required>
            <select name="rol" required>
                <option value="">-- Pilih Role --</option>
                <option value="Admin">Admin</option>
                <option value="Pelanggan">Pelanggan</option>
            </select>
            <div class="checkbox-container recaptcha-fake" id="recaptchaBox">
                <div class="left-side">
                    <div class="custom-checkbox" id="fakeCheck">
                        <div class="checkmark"></div>
                        <div class="loader"></div>
                    </div>
                    <label class="checkbox-label-main">I'm not a robot</label>
                </div>
                <div class="recaptcha-logo">
                    <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" alt="reCAPTCHA logo">
                    <div class="recaptcha-text">reCAPTCHA<br><small>Privacy - Terms</small></div>
                </div>
            </div>
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        <a href="tokoonline.php" class="back-button">← Kembali ke Toko Online</a>
    </div>
    <script src="register.js"></script>
</body>
</html>