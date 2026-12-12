<?php
include 'config/koneksi.php';

// judul yang muncul di tab browser
$judul_halaman = "Detail";

// ambil id dari url, ubah ke angka biar aman
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// cari data berdasarkan id
$sql  = "SELECT * FROM konten WHERE id_konten = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

// kalau id tidak ada, balik ke halaman daftar
if (mysqli_num_rows($hasil) == 0) {
    echo "<script>
            alert('Data tidak ditemukan');
            window.location = 'daftar.php';
          </script>";
    exit();
}

$row = mysqli_fetch_assoc($hasil);
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

<section>
    <div class="detail">

        <!-- foto, kalau belum ada tampilkan kotak "SF" -->
        <?php if ($row['foto']) { ?>
            <img src="uploads/<?= htmlspecialchars($row['foto']) ?>"
                 alt="<?= htmlspecialchars($row['judul']) ?>">
        <?php } else { ?>
            <div class="foto-kosong besar">SF</div>
        <?php } ?>

        <span class="label"><?= htmlspecialchars($row['kategori']) ?></span>
        <h2><?= htmlspecialchars($row['judul']) ?></h2>
        <small><?= date('d M Y', strtotime($row['tanggal'])) ?></small>

        <!-- nl2br supaya enter di deskripsi jadi baris baru -->
        <p><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>

        <a href="daftar.php" class="tombol">&laquo; Kembali</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>