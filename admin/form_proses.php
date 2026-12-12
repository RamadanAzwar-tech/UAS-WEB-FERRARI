<?php
// fungsi bantu untuk validasi form tambah dan edit
// dipanggil dari tambah.php dan edit.php

$daftar_kategori = array("Pembalap", "Mobil", "Sejarah", "Berita");

// cek dan simpan upload foto, hasilnya nama file baru (atau pesan error)
function uploadFoto($file, &$error) {
    $ekstensi_boleh = array("jpg", "jpeg", "png", "webp");
    $nama = $file['name'];
    $ukuran = $file['size'];
    $tmp = $file['tmp_name'];

    $ekstensi = strtolower(pathinfo($nama, PATHINFO_EXTENSION));

    if (!in_array($ekstensi, $ekstensi_boleh)) {
        $error = "Foto harus berformat jpg, jpeg, png, atau webp";
        return "";
    }
    if ($ukuran > 2 * 1024 * 1024) {
        $error = "Ukuran foto maksimal 2 MB";
        return "";
    }
    // pastikan benar-benar gambar
    if (getimagesize($tmp) === false) {
        $error = "File yang diupload bukan gambar";
        return "";
    }

    $nama_baru = uniqid() . "." . $ekstensi;
    move_uploaded_file($tmp, "../uploads/" . $nama_baru);
    return $nama_baru;
}

// cek isi form, return pesan error (kosong kalau aman)
function cekForm($judul, $kategori, $deskripsi, $tanggal, $daftar_kategori) {
    if ($judul == "" || $deskripsi == "" || $tanggal == "") {
        return "Semua kolom wajib diisi";
    }
    if (strlen($judul) > 150) {
        return "Judul maksimal 150 karakter";
    }
    if (!in_array($kategori, $daftar_kategori)) {
        return "Kategori tidak valid";
    }
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);
    if (!$d || $d->format('Y-m-d') !== $tanggal) {
        return "Format tanggal tidak valid";
    }
    return "";
}
?>