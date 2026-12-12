<?php
// cek login dulu, kalau belum login dilempar ke login.php
include 'cek_login.php';
include '../config/koneksi.php';
include 'form_proses.php';

// ambil id dari url, ubah ke angka biar aman
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// ambil data lama untuk ditampilkan di form
$sql  = "SELECT * FROM konten WHERE id_konten = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

// kalau id tidak ada, balik ke halaman kelola data
if (mysqli_num_rows($hasil) == 0) {
    echo "<script>
            alert('Data tidak ditemukan');
            window.location = 'data.php';
          </script>";
    exit();
}

$data = mysqli_fetch_assoc($hasil);

// tempat menyimpan pesan error, kosong artinya belum ada masalah
$error = "";

// kode di dalam if ini jalan hanya saat tombol Simpan Perubahan ditekan
if (isset($_POST['update'])) {

    // ambil isi form, trim() untuk buang spasi di awal dan akhir
    $judul     = trim($_POST['judul']);
    $kategori  = $_POST['kategori'];
    $deskripsi = trim($_POST['deskripsi']);
    $tanggal   = $_POST['tanggal'];

    // cek isi form (fungsinya ada di form_proses.php)
    $error = cekForm($judul, $kategori, $deskripsi, $tanggal, $daftar_kategori);

    // kalau ada foto baru, upload. kalau tidak, pakai foto lama
    $foto_baru = $data['foto'];

    $ada_foto = isset($_FILES['foto'])
        && $_FILES['foto']['error'] == UPLOAD_ERR_OK;

    if ($error == "" && $ada_foto) {
        $foto_upload = uploadFoto($_FILES['foto'], $error);

        if ($error == "") {
            // upload berhasil, hapus foto lama dari folder uploads
            $path_lama = "../uploads/" . $data['foto'];

            if ($data['foto'] && file_exists($path_lama)) {
                unlink($path_lama);
            }

            $foto_baru = $foto_upload;
        }
    }

    // kalau semua aman, simpan perubahan ke database
    if ($error == "") {
        $sql2 = "UPDATE konten
                 SET judul = ?, kategori = ?, deskripsi = ?,
                     tanggal = ?, foto = ?
                 WHERE id_konten = ?";

        $stmt2 = mysqli_prepare($conn, $sql2);
        mysqli_stmt_bind_param(
            $stmt2,
            "sssssi",
            $judul,
            $kategori,
            $deskripsi,
            $tanggal,
            $foto_baru,
            $id
        );

        if (mysqli_stmt_execute($stmt2)) {
            // berhasil, kembali ke halaman kelola data
            header("Location: data.php");
            exit();
        } else {
            $error = "Gagal mengubah data";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link rel="stylesheet" href="../assets/admin/adminStyles.css">
</head>
<body>
    <!-- menu samping -->
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1>Edit: <?= htmlspecialchars($data['judul']) ?></h1>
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
                    <input type="text" name="judul" maxlength="150"
                           value="<?= htmlspecialchars($data['judul']) ?>" required>

                    <label>Kategori</label>
                    <select name="kategori">
                        <?php foreach ($daftar_kategori as $k) { ?>
                            <option value="<?= $k ?>"
                                <?= ($k == $data['kategori']) ? 'selected' : '' ?>>
                                <?= $k ?>
                            </option>
                        <?php } ?>
                    </select>

                    <label>Tanggal</label>
                    <input type="date" name="tanggal"
                           value="<?= htmlspecialchars($data['tanggal']) ?>" required>

                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="6" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>

                    <!-- tampilkan foto yang sekarang kalau ada -->
                    <?php if ($data['foto']) { ?>
                        <p>Foto sekarang:</p>
                        <img src="../uploads/<?= htmlspecialchars($data['foto']) ?>"
                             width="140" alt="">
                    <?php } ?>

                    <label>Ganti Foto (kosongkan kalau tidak diganti)</label>
                    <input type="file" name="foto" accept="image/*">

                    <button type="submit" name="update">Simpan Perubahan</button>
                    <a href="data.php" class="batal">Batal</a>
                </form>

            </div>
        </section>
    </div>
</body>
</html>