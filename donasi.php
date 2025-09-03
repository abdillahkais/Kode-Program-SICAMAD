<?php
session_start();
// Cek apakah session 'login' tidak ada
if (!isset($_SESSION["login"])) {
    // Jika tidak ada, tendang pengguna kembali ke halaman login
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Donasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Selamat Datang di Halaman Donasi, <?php echo $_SESSION['username']; ?>!</h1>
        <p>Hanya pengguna yang sudah login yang bisa melihat halaman ini.</p>
        <br>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SICAMAD - Alur Donasi</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>

    <header>
        <h1>SICAMAD</h1>
        <p>Sistem Pelacakan dan Otomasi Donasi</p>
    </header>

    <nav>
        <ul>
            <li><a href="donasi.php" class="active">Lakukan Donasi</a></li>
            <li><a href="index.html">Beranda</a></li>
            <li><a href="tentang.html">Tentang Kami</a></li>
            <li><a href="alur.html">Alur Donasi</a></li>
            <li><a href="#">Statistik</a></li>
            <li><a href="Kontak.html">Kontak</a></li>
            <li><a href="login.php" class="nav-login-button">Login</a></li>
        </ul>
    </nav>

    <div class="container">
        <section class="section">
            <h3>Alur Program Otomasi Donasi & Bantuan Sosial</h3>
            <p>SICAMAD dirancang dengan alur yang sistematis untuk memastikan setiap proses berjalan lancar, transparan, dan dapat dipertanggungjawabkan. Berikut adalah tahapan utama dalam sistem kami:</p>
            <ol>
                <li><strong>Mulai:</strong> Inisiasi program atau kampanye donasi baru. Sistem siap menerima dan memproses data.</li>
                <li><strong>Pendataan & Registrasi:</strong> Tahap pengumpulan informasi lengkap dari donatur (jumlah, jenis donasi) dan calon penerima bantuan (nama, alamat, kondisi, kriteria kelayakan). Data dimasukkan ke dalam sistem.</li>
                <li><strong>Verifikasi & Validasi:</strong> Data yang telah terkumpul akan diverifikasi untuk memastikan keakuratan dan keabsahan. Ini termasuk pengecekan identitas, kelayakan penerima sesuai kriteria, dan konfirmasi donasi. Jika data valid, proses berlanjut.</li>
                <li><strong>Pengelolaan Donasi:</strong> Setelah data terverifikasi, donasi akan dikelola dan dicatat dalam database. Ini mencakup klasifikasi donasi (uang, barang), pelacakan stok, dan persiapan untuk distribusi.</li>
                <li><strong>Distribusi Bantuan:</strong> Bantuan disalurkan kepada penerima yang telah lolos verifikasi. Proses distribusi dicatat secara detail, termasuk tanggal, jumlah, jenis bantuan, dan tanda terima.</li>
                <li><strong>Monitoring & Transparansi:</strong> Setelah distribusi, sistem melakukan pemantauan untuk memastikan bantuan sampai tujuan dan memberikan dampak yang diharapkan. Seluruh data dan proses dapat diakses untuk menjaga transparansi dan akuntabilitas. (Jika ada anomali atau data perlu diverifikasi ulang, proses dapat kembali ke langkah Verifikasi & Validasi).</li>
                <li><strong>Selesai:</strong> Program donasi/bantuan dinyatakan selesai setelah semua proses dari mulai hingga monitoring terlaksana dengan baik.</li>
            </ol>
            <p>Dengan alur ini, SICAMAD berkomitmen untuk memberikan pengalaman donasi yang aman, terpercaya, dan berdampak positif.</p>
        </section>
    </div>

    <footer>
        <p>&copy; 2025 SICAMAD. Hak Cipta Dilindungi Undang-Undang.</p>
        <p>Dibuat dengan ❤️ di Malang.</p>
    </footer>

</body>
</html>