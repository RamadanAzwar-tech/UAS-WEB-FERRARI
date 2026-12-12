<?php
session_start();
include '../config/koneksi.php';

// kalau sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$pesan = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // cari user pakai prepared statement
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($hasil) > 0) {
        $row = mysqli_fetch_assoc($hasil);

        // cek password yang sudah di-hash
        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['username'] = $row['username'];

            header("Location: dashboard.php");
            exit();
        } else {
            $pesan = "Password salah";
        }
    } else {
        $pesan = "Username tidak ditemukan";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Ferrari</title>
    <link rel="stylesheet" href="../assets/admin/adminStyles.css">
</head>
<body class="halaman-login">
    <div class="kotak-login">
        <h2>Login Admin</h2>
        <p class="sub">Scuderia Ferrari</p>

        <?php if ($pesan != "") { ?>
            <div class="pesan-error"><?= htmlspecialchars($pesan) ?></div>
        <?php } ?>

        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" name="login">Login</button>
        </form>
        <a href="../index.php" class="kembali-web">&laquo; Kembali ke website</a>
    </div>
</body>
</html>