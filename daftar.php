<?php
include 'config/koneksi.php';

// judul yang muncul di tab browser
$judul_halaman = "Daftar Info";

// filter kategori (kalau dipilih)
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

if ($kategori != '') {
    // tampilkan data sesuai kategori yang dipilih
    $sql  = "SELECT * FROM konten WHERE kategori = ? ORDER BY id_konten DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $kategori);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    // tampilkan semua data
    $sql   = "SELECT * FROM konten ORDER BY id_konten DESC";
    $hasil = mysqli_query($conn, $sql);
}
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

<section>
    <h2 class="judul-bagian">Daftar Info Ferrari</h2>

    <!-- tombol filter, yang sedang dipilih diberi class "aktif" -->
    <div class="filter">
        <a href="daftar.php"
           class="<?= $kategori == '' ? 'aktif' : '' ?>">Semua</a>

        <a href="daftar.php?kategori=Pembalap"
           class="<?= $kategori == 'Pembalap' ? 'aktif' : '' ?>">Pembalap</a>

        <a href="daftar.php?kategori=Mobil"
           class="<?= $kategori == 'Mobil' ? 'aktif' : '' ?>">Mobil</a>

        <a href="daftar.php?kategori=Sejarah"
           class="<?= $kategori == 'Sejarah' ? 'aktif' : '' ?>">Sejarah</a>

        <a href="daftar.php?kategori=Berita"
           class="<?= $kategori == 'Berita' ? 'aktif' : '' ?>">Berita</a>
    </div>

    <!-- kotak pencarian, dikerjakan oleh script.js -->
    <input type="text" id="cari" class="kotak-cari"
           placeholder="Cari judul...">

    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <div class="kartu item-cari">

            <!-- foto, kalau belum ada tampilkan kotak "SF" -->
            <?php if ($row['foto']) { ?>
                <img src="uploads/<?= htmlspecialchars($row['foto']) ?>"
                     alt="<?= htmlspecialchars($row['judul']) ?>">
            <?php } else { ?>
                <div class="foto-kosong">SF</div>
            <?php } ?>

            <div class="isi-kartu">
                <span class="label"><?= htmlspecialchars($row['kategori']) ?></span>
                <h3><?= htmlspecialchars($row['judul']) ?></h3>
                <small><?= date('d M Y', strtotime($row['tanggal'])) ?></small>

                <!-- tampilkan 90 huruf pertama saja -->
                <p><?= htmlspecialchars(substr($row['deskripsi'], 0, 90)) ?>...</p>

                <a href="detail.php?id=<?= $row['id_konten'] ?>">
                    Lihat detail &raquo;
                </a>
            </div>

        </div>
        <?php } ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>