<?php
/**
 * CRUD Transaksi - Delete / Batalkan Transaksi
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role(['kasir', 'admin']);

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['flash_error'] = "Permintaan tidak sah.";
    header("Location: transaksi.php");
    exit();
}

$queryTrx = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = $id LIMIT 1");
$trx = mysqli_fetch_assoc($queryTrx);

if (!$trx) {
    $_SESSION['flash_error'] = "Data transaksi tidak ditemukan.";
    header("Location: transaksi.php");
    exit();
}

if ($trx['status'] === 'kembali') {
    $_SESSION['flash_error'] = "Transaksi yang telah selesai dikembalikan tidak dapat dibatalkan.";
    header("Location: transaksi.php");
    exit();
}

// Kembalikan stok DVD jika transaksi dibatalkan saat status masih 'sewa'
mysqli_begin_transaction($koneksi);
try {
    $qDetails = mysqli_query($koneksi, "SELECT id_dvd FROM transaksi_detail WHERE id_transaksi = $id");
    while ($dt = mysqli_fetch_assoc($qDetails)) {
        mysqli_query($koneksi, "UPDATE dvd SET stok_tersedia = stok_tersedia + 1 WHERE id_dvd = " . (int)$dt['id_dvd']);
    }

    // Set status menjadi batal
    mysqli_query($koneksi, "UPDATE transaksi SET status = 'batal' WHERE id_transaksi = $id");

    mysqli_commit($koneksi);
    $_SESSION['flash_sukses'] = "Transaksi '" . $trx['kode_transaksi'] . "' berhasil dibatalkan dan stok kaset telah dipulihkan.";
} catch (Exception $e) {
    mysqli_rollback($koneksi);
    $_SESSION['flash_error'] = "Gagal membatalkan transaksi: " . $e->getMessage();
}

header("Location: transaksi.php");
exit();
