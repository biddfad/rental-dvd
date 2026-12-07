<?php
/**
 * CRUD Data Member - Delete (Hapus / Nonaktifkan Member)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role(['kasir', 'admin']);

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['flash_error'] = "Permintaan tidak valid.";
    header("Location: member.php");
    exit();
}

// Periksa apakah member memiliki transaksi aktif yang belum dikembalikan
$cekSewa = mysqli_query($koneksi, "SELECT id_transaksi FROM transaksi WHERE id_member = $id AND status = 'sewa'");
if (mysqli_num_rows($cekSewa) > 0) {
    $_SESSION['flash_error'] = "Member tidak dapat dihapus karena masih memiliki pinjaman kaset DVD yang belum dikembalikan.";
    header("Location: member.php");
    exit();
}

// Cek apakah memiliki riwayat transaksi masa lalu
$cekRiwayat = mysqli_query($koneksi, "SELECT id_transaksi FROM transaksi WHERE id_member = $id");
if (mysqli_num_rows($cekRiwayat) > 0) {
    // Jika ada riwayat transaksi, alihkan ke mode nonaktif demi menjaga integritas data akuntansi/arsip
    mysqli_query($koneksi, "UPDATE members SET status = 'nonaktif' WHERE id_member = $id");
    $_SESSION['flash_sukses'] = "Member dinonaktifkan (arsip riwayat transaksi tetap terjaga).";
} else {
    // Hapus permanen jika belum pernah bertransaksi
    mysqli_query($koneksi, "DELETE FROM members WHERE id_member = $id");
    $_SESSION['flash_sukses'] = "Data member berhasil dihapus secara permanen.";
}

header("Location: member.php");
exit();
