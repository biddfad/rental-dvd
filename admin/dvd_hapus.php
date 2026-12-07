<?php
/**
 * CRUD Master DVD - Delete (Hapus DVD)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('admin');

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['flash_error'] = "Permintaan tidak sah.";
    header("Location: dvd.php");
    exit();
}

// Cek apakah DVD sedang dalam transaksi sewa aktif
$cekSewa = mysqli_query($koneksi, "SELECT td.id_detail 
    FROM transaksi_detail td 
    JOIN transaksi t ON td.id_transaksi = t.id_transaksi 
    WHERE td.id_dvd = $id AND t.status = 'sewa'");

if (mysqli_num_rows($cekSewa) > 0) {
    $_SESSION['flash_error'] = "DVD tidak dapat dihapus karena unit sedang dipinjam dalam transaksi aktif yang belum dikembalikan.";
    header("Location: dvd.php");
    exit();
}

// Cek data DVD
$queryDvd = mysqli_query($koneksi, "SELECT judul FROM dvd WHERE id_dvd = $id");
$dvd = mysqli_fetch_assoc($queryDvd);

if ($dvd) {
    // Hapus detail riwayat masa lampau jika ada, atau biarkan database menghandle foreign key
    $del = mysqli_query($koneksi, "DELETE FROM dvd WHERE id_dvd = $id");
    if ($del) {
        $_SESSION['flash_sukses'] = "Judul DVD '" . $dvd['judul'] . "' berhasil dihapus dari sistem.";
    } else {
        $_SESSION['flash_error'] = "Gagal menghapus data DVD: " . mysqli_error($koneksi);
    }
} else {
    $_SESSION['flash_error'] = "Data DVD tidak ditemukan.";
}

header("Location: dvd.php");
exit();
