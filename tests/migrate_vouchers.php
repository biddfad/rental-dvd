<?php
/**
 * Migrasi Skema Basis Data: Tabel Vouchers & Kolom Diskon Transaksi
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';

// 1. Buat tabel vouchers
$sqlVoucher = "CREATE TABLE IF NOT EXISTS `vouchers` (
  `id_voucher` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_voucher` VARCHAR(30) NOT NULL,
  `nama_promo` VARCHAR(100) NOT NULL,
  `tipe_diskon` ENUM('persen','nominal') NOT NULL DEFAULT 'persen',
  `nilai_diskon` INT(11) NOT NULL,
  `minimal_sewa` INT(11) NOT NULL DEFAULT 0,
  `maksimal_diskon` INT(11) NOT NULL DEFAULT 50000,
  `kuota` INT(11) NOT NULL DEFAULT 100,
  `terpakai` INT(11) NOT NULL DEFAULT 0,
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_voucher`),
  UNIQUE KEY `kode_voucher` (`kode_voucher`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

if (!mysqli_query($koneksi, $sqlVoucher)) {
    die("Gagal membuat tabel vouchers: " . mysqli_error($koneksi) . "\n");
}

// 2. Tambah kolom pada tabel transaksi jika belum ada
$resCols = mysqli_query($koneksi, "SHOW COLUMNS FROM `transaksi` LIKE 'kode_voucher'");
if (mysqli_num_rows($resCols) == 0) {
    mysqli_query($koneksi, "ALTER TABLE `transaksi` ADD COLUMN `kode_voucher` VARCHAR(30) NULL AFTER `tanggal_kembali`");
}

$resColsDiskon = mysqli_query($koneksi, "SHOW COLUMNS FROM `transaksi` LIKE 'diskon'");
if (mysqli_num_rows($resColsDiskon) == 0) {
    mysqli_query($koneksi, "ALTER TABLE `transaksi` ADD COLUMN `diskon` INT(11) NOT NULL DEFAULT 0 AFTER `kode_voucher`");
}

// 3. Masukkan seed data promo voucher dan referral
$seedVouchers = [
    ['HEMAT20', 'Diskon Spesial 20%', 'persen', 20, 0, 10000, 200],
    ['MEMBERBARU', 'Spesial Member Baru 50%', 'persen', 50, 0, 15000, 100],
    ['REF-BUDI', 'Referral Teman Budi Rp 5.000', 'nominal', 5000, 10000, 5000, 50],
    ['NOBARASIK', 'Diskon Nobar Rp 7.000', 'nominal', 7000, 15000, 7000, 100],
    ['FILMKEREN', 'Promo Box Office 30%', 'persen', 30, 0, 12000, 150]
];

foreach ($seedVouchers as $v) {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO `vouchers` (`kode_voucher`, `nama_promo`, `tipe_diskon`, `nilai_diskon`, `minimal_sewa`, `maksimal_diskon`, `kuota`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, 'aktif') ON DUPLICATE KEY UPDATE `nama_promo`=VALUES(`nama_promo`), `nilai_diskon`=VALUES(`nilai_diskon`), `minimal_sewa`=VALUES(`minimal_sewa`), `maksimal_diskon`=VALUES(`maksimal_diskon`)");
    mysqli_stmt_bind_param($stmt, "sssiiii", $v[0], $v[1], $v[2], $v[3], $v[4], $v[5], $v[6]);
    mysqli_stmt_execute($stmt);
}

echo "MIGRASI_VOUCHER_BERHASIL\n";
