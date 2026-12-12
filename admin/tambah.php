<?php
// cek dulu apakah sudah login, kalau belum langsung dilempar ke login.php
include 'cek_login.php';
include '../config/koneksi.php';
include 'form_proses.php';

// tempat menyimpan pesan error, kosong artinya belum ada masalah
$error = "";

// kode di dalam if ini jalan hanya saat tombol Simpan ditekan
if (isset($_POST['simpan'])) {

    // ambil isi form, trim() untuk buang spasi di awal dan akhir
    $judul     = trim($_POST['judul']);
    $kategori  = $_POST['kategori'];
    $deskripsi = trim($_POST['deskripsi']);
    $tanggal   = $_POST['tanggal'];

    // cek isi form (fungsinya ada di form_proses.php)
    $error = cekForm($judul, $kategori, $deskripsi, $tanggal, $daftar_kategori);

    // upload foto, boleh dikosongkan
    $foto_baru = null;

    $ada_foto = isset($_FILES['foto'])
        && $_FILES['foto']['error'] == UPLOAD_ERR_OK;

    if ($error == "" && $ada_foto) {
        $foto_baru = uploadFoto($_FILES['foto'], $error);
    }

    // kalau semua aman, simpan ke database
    if ($error == "") {
        $sql = "INSERT INTO konten (judul, kategori, deskripsi, tanggal, foto)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $judul,
            $kategori,
            $deskripsi,
            $tanggal,
            $foto_baru
        );

        if (mysqli_stmt_execute($stmt)) {
            // berhasil, kembali ke halaman kelola data
            header("Location: data.php");
            exit();
        } else {
            $error = "Gagal menyimpan data";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <link rel="stylesheet" href="../assets/admin/adminStyles.css">
</head>
<body>
    <!-- menu samping -->
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1>Tambah Data</h1>
        </header>

        <section>
            <div class="card">

                <!-- pesan error muncul di sini kalau ada -->
                <?php if ($error != "") { ?>
                    <div class="pesan-error">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php } ?>

                <!-- enctype wajib ada supaya foto bisa diupload -->
                <form method="POST" action="" enctype="multipart/form-data">

                    <label>Judul</label>
                    <input type="text" name="judul" maxlength="150" required>

                    <label>Kategori</label>
                    <select name="kategori">
                        <?php foreach ($daftar_kategori as $k) { ?>
                            <option value="<?= $k ?>"><?= $k ?></option>
                        <?php } ?>
                    </select>

                    <label>Tanggal</label>
                    <input type="date" name="tanggal"
                           value="<?= date('Y-m-d') ?>" required>

                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="6" required></textarea>

                    <label>Foto (jpg/png/webp, maks 2 MB)</label>
                    <input type="file" name="foto" accept="image/*">

                    <button type="submit" name="simpan">Simpan</button>
                    <a href="data.php" class="batal">Batal</a>
                </form>

            </div>
        </section>
    </div>
</body>
</html>