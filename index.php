<?php
include 'config/koneksi.php';

// judul yang muncul di tab browser
$judul_halaman = "Home";

// ambil 3 data terbaru
$sql   = "SELECT * FROM konten ORDER BY id_konten DESC LIMIT 3";
$hasil = mysqli_query($conn, $sql);
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- banner utama -->
<div class="hero">
    <h1>Forza Ferrari!</h1>
    <p>
        Semua tentang tim Formula One paling legendaris
        dari Maranello, Italia.
    </p>
    <a href="daftar.php" class="tombol">Lihat Semua Info</a>
</div>

<!-- 3 info terbaru -->
<section>
    <h2 class="judul-bagian">Info Terbaru</h2>

    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <div class="kartu">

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

                <!-- tampilkan 90 huruf pertama saja -->
                <p><?= htmlspecialchars(substr($row['deskripsi'], 0, 90)) ?>...</p>

                <a href="detail.php?id=<?= $row['id_konten'] ?>">
                    Baca selengkapnya &raquo;
                </a>
            </div>

        </div>
        <?php } ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>