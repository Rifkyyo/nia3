<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspirasi Pengaduan Sarana Sekolah</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<nav>
    <div class="container">
        <a href="#">ASPIRASI</a>

        <ul>
            <?php if (!isset($_SESSION['role'])): ?>
                <li><a href="?page=login">Login</a></li>
                <li><a href="?page=register">Daftar Siswa</a></li>
            <?php else: ?>
                <?php if ($_SESSION['role'] == "siswa"): ?>
                    <li><a href="?page=form">Input Aspirasi</a></li>
                    <li><a href="?page=histori">Histori Aspirasi</a></li>
                <?php else: ?>
                    <li><a href="?page=aspirasi">Laporan Aspirasi</a></li>
                    <li><a href="?page=kategori">Kategori</a></li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>

        <?php if (isset($_SESSION['role'])): ?>
            <div class="right">
                Halo, <b><?= $_SESSION['user'] ?></b>
                <a href="?page=logout">Logout</a>
            </div>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <!-- konten halaman -->
</div>

</body>
</html>
