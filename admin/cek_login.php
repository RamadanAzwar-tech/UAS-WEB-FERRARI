<?php
// file ini dipanggil di semua halaman admin
// kalau belum login, langsung dilempar ke halaman login
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>