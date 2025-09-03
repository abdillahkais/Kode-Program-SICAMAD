<?php
// Selalu mulai session di baris paling atas
session_start();

// Jika pengguna sudah login, langsung arahkan ke halaman donasi
if (isset($_SESSION["login"])) {
    header("location: donasi.php");
    exit;
}

// Sertakan file koneksi database
include 'function.php';

// Cek apakah tombol login sudah ditekan
if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Menggunakan Prepared Statements untuk keamanan dari SQL Injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM login WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Cek apakah username ditemukan
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password yang di-input dengan hash di database
        if ($password == $row["password"]) {
            // Jika password benar, buat session sebagai tanda login berhasil
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];

            // Arahkan ke halaman donasi
            header("location: donasi.php");
            exit; // Hentikan eksekusi skrip
        }
    }

    // Jika username tidak ditemukan atau password salah
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SICAMAD - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>SICAMAD</h1>
        <p>Sistem Informasi Donasi & Bantuan Masyarakat</p>
    </header>
    <nav>
        <ul>
            <li><a href="donasi.php">Lakukan Donasi</a></li>
            <li><a href="index.html">Beranda</a></li>
            <li><a href="tentang.html">Tentang Kami</a></li>
            <li><a href="alur.html">Alur Donasi</a></li>
            <li><a href="#">Statistik</a></li> 
            <li><a href="Kontak.html">Kontak</a></li> 
            <li><a href="login.html" class="nav-login-button">Login</a></li>
        </ul>
        </nav>
    <div class="container">
        <section class="login-container">
            <h2>Masuk ke Akun Anda</h2>
            
            <?php if(isset($error)) : ?>
                <p style="color: red; font-style: italic; text-align: center;">Username atau password salah!</p>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="username">Nama Pengguna</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="login-button" name="login">Login</button>
            </form>
            <a href="signin.php">Belum punya akun? Buat</a>
        </section>
    </div>
    <footer>
        <p>&copy; 2025 SICAMAD. Hak Cipta Dilindungi Undang-Undang.</p>
    </footer>
</body>
</html>