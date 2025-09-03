<?php 
include 'function.php';
if(isset($_POST["signIn"])){
    if(registrasi($_POST) > 0){
        echo "<script>
                alert('Silahkan Login');
            </script>";  
        header('Location: login.php');
        exit;
    }else{
        echo mysqli_error($conn);
    }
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
            <h2>Silahkan buat akun</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="username">Nama Pengguna</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="password">Verifikasi Kata Sandi</label>
                    <input type="password" id="password" name="password2" required>
                </div>
                <button type="submit" class="login-button" name="signIn">Sign in</button>
            </form>
        </section>
    </div>
    <footer>
        <p>&copy; 2025 SICAMAD. Hak Cipta Dilindungi Undang-Undang.</p>
    </footer>
</body>
</html>