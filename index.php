<?php
// File: index.php
// Halaman utama website sekolah

// Informasi sekolah (nanti bisa diambil dari database)
$nama_sekolah = "SMK NEGERI 2 SURAKARTA";
$alamat_sekolah = "Jl. Adi Sucipto No.33, Manahan, Kec. Banjarsari, Kota Surakarta, Jawa Tengah";
$tahun_berdiri = 1952;

// Data berita terbaru
$berita = [
    [
        'judul' => 'Penerimaan Siswa Baru 2024',
        'tanggal' => '15 Januari 2024',
        'isi' => 'Pendaftaran siswa baru telah dibuka...'
    ],
    [
        'judul' => 'Prestasi Olimpiade Matematika',
        'tanggal' => '10 Januari 2024', 
        'isi' => 'Siswa kami meraih juara 1 olimpiade...'
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nama_sekolah; ?> - Beranda</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1><?php echo $nama_sekolah; ?></h1>
                <p>Berdiri sejak <?php echo $tahun_berdiri; ?></p>
            </div>
            <nav class="navbar">
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="about.php">Tentang</a></li>
                    <li><a href="news.php">Berita</a></li>
                    <li><a href="contact.php">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Banner Utama -->
    <section class="hero">
        <div class="container">
            <h2>Selamat Datang di <?php echo $nama_sekolah; ?></h2>
            <p>Membentuk generasi cerdas dan berkarakter</p>
            <a href="about.php" class="btn-primary">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- Berita Terbaru -->
    <section class="news-section">
        <div class="container">
            <h2>Berita Terbaru</h2>
            <div class="news-grid">
                <?php foreach($berita as $item): ?>
                <div class="news-card">
                    <h3><?php echo $item['judul']; ?></h3>
                    <p class="date"><?php echo $item['tanggal']; ?></p>
                    <p><?php echo $item['isi']; ?></p>
                    <a href="#" class="read-more">Baca Selengkapnya</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>© 2024 <?php echo $nama_sekolah; ?>. Semua hak dilindungi.</p>
            <p><?php echo $alamat_sekolah; ?></p>
        </div>
    </footer>
</body>
</html>