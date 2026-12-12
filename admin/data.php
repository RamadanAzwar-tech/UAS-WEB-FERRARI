<?php
include 'cek_login.php';
include '../config/koneksi.php';

$hasil = mysqli_query($conn, "SELECT * FROM konten ORDER BY id_konten DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data</title>
    <link rel="stylesheet" href="../assets/admin/adminStyles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1>Kelola Data</h1>
            <a href="tambah.php" class="tombol-tambah">+ Tambah Data</a>
        </header>

        <section>
            <div class="card tabel-bungkus">
                <table>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($hasil)) {
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= htmlspecialchars($row['kategori']) ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td>
                            <?php if ($row['foto']) { ?>
                                <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>" width="70" alt="">
                            <?php } else { ?>
                                Tidak ada foto
                            <?php } ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_konten'] ?>">EDIT</a> |
                            <form action="hapus.php" method="POST" class="form-hapus" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                <input type="hidden" name="id" value="<?= $row['id_konten'] ?>">
                                <button type="submit" class="link-hapus">HAPUS</button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </section>
    </div>
</body>
</html>