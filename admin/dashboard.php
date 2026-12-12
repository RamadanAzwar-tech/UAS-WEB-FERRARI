<?php
include 'cek_login.php';
include '../config/koneksi.php';

// hitung data
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM konten"));
$pembalap = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM konten WHERE kategori = 'Pembalap'"));
$mobil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM konten WHERE kategori = 'Mobil'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/admin/adminStyles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!</h1>
            <p>Ini halaman dashboard admin.</p>
        </header>

        <section class="cards">
            <div class="card">
                <h3>Total Data</h3>
                <p><?= $total['jml'] ?></p>
            </div>
            <div class="card">
                <h3>Data Pembalap</h3>
                <p><?= $pembalap['jml'] ?></p>
            </div>
            <div class="card">
                <h3>Data Mobil</h3>
                <p><?= $mobil['jml'] ?></p>
            </div>
        </section>
    </div>
</body>
</html>