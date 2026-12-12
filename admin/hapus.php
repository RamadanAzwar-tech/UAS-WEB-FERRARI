<?php
include 'cek_login.php';
include '../config/koneksi.php';

// hapus hanya boleh lewat POST dan harus sudah login (admin)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header("Location: data.php");
    exit();
}

$id = (int) $_POST['id'];

// ambil nama foto dulu biar file-nya ikut terhapus
$stmt = mysqli_prepare($conn, "SELECT foto FROM konten WHERE id_konten = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$stmt2 = mysqli_prepare($conn, "DELETE FROM konten WHERE id_konten = ?");
mysqli_stmt_bind_param($stmt2, "i", $id);

if (mysqli_stmt_execute($stmt2)) {
    if ($data && $data['foto'] && file_exists("../uploads/" . $data['foto'])) {
        unlink("../uploads/" . $data['foto']);
    }
    echo "<script>alert('Data berhasil dihapus'); window.location.href='data.php';</script>";
} else {
    echo "<script>alert('Data gagal dihapus'); window.location.href='data.php';</script>";
}
?>