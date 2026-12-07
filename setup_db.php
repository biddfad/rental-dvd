<?php
/**
 * Setup Database Sistem Informasi Rental DVD
 * Jalankan file ini melalui browser atau CLI: php setup_db.php
 */

header('Content-Type: text/plain; charset=utf-8');

$host = 'localhost';
$user = 'root';
$pass = '';
$dbName = 'rental_dvd';

echo "=== MEMULAI INISIALISASI DATABASE RENTAL DVD ===\n\n";

// 1. Koneksi awal ke MySQL Server
$conn = @mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Koneksi gagal ke server MySQL: " . mysqli_connect_error() . "\nPastikan service MySQL di XAMPP telah menyala.\n");
}
echo "[OK] Terhubung ke MySQL Server ($host)\n";

// 2. Buat database jika belum ada
$sqlCreateDb = "CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!mysqli_query($conn, $sqlCreateDb)) {
    die("Gagal membuat database: " . mysqli_error($conn) . "\n");
}
echo "[OK] Basis data '$dbName' siap digunakan\n";

mysqli_select_db($conn, $dbName);

// 3. Eksekusi tabel-tabel utama
$tables = [
    "users" => "CREATE TABLE IF NOT EXISTS `users` (
        `id_user` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `nama_lengkap` VARCHAR(100) NOT NULL,
        `role` ENUM('admin', 'kasir', 'member') NOT NULL DEFAULT 'member',
        `status` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "kategori" => "CREATE TABLE IF NOT EXISTS `kategori` (
        `id_kategori` INT AUTO_INCREMENT PRIMARY KEY,
        `nama_kategori` VARCHAR(50) NOT NULL UNIQUE,
        `deskripsi` TEXT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "dvd" => "CREATE TABLE IF NOT EXISTS `dvd` (
        `id_dvd` INT AUTO_INCREMENT PRIMARY KEY,
        `kode_dvd` VARCHAR(20) NOT NULL UNIQUE,
        `judul` VARCHAR(150) NOT NULL,
        `id_kategori` INT NULL,
        `tahun` INT NOT NULL,
        `sutradara` VARCHAR(100) NOT NULL,
        `harga_sewa` INT NOT NULL DEFAULT 5000,
        `stok_total` INT NOT NULL DEFAULT 1,
        `stok_tersedia` INT NOT NULL DEFAULT 1,
        `poster` VARCHAR(255) NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT `fk_dvd_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori`(`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "members" => "CREATE TABLE IF NOT EXISTS `members` (
        `id_member` INT AUTO_INCREMENT PRIMARY KEY,
        `id_user` INT NULL UNIQUE,
        `nomor_identitas` VARCHAR(30) NOT NULL UNIQUE,
        `nama_lengkap` VARCHAR(100) NOT NULL,
        `no_telp` VARCHAR(20) NOT NULL,
        `alamat` TEXT NOT NULL,
        `tanggal_daftar` DATE NOT NULL,
        `status` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT `fk_member_user` FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "transaksi" => "CREATE TABLE IF NOT EXISTS `transaksi` (
        `id_transaksi` INT AUTO_INCREMENT PRIMARY KEY,
        `kode_transaksi` VARCHAR(30) NOT NULL UNIQUE,
        `id_member` INT NOT NULL,
        `id_petugas` INT NULL,
        `tanggal_sewa` DATE NOT NULL,
        `tanggal_jatuh_tempo` DATE NOT NULL,
        `tanggal_kembali` DATE NULL,
        `total_biaya` INT NOT NULL DEFAULT 0,
        `total_denda` INT NOT NULL DEFAULT 0,
        `status` ENUM('sewa', 'kembali', 'batal') NOT NULL DEFAULT 'sewa',
        `catatan` TEXT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT `fk_transaksi_member` FOREIGN KEY (`id_member`) REFERENCES `members`(`id_member`) ON DELETE RESTRICT ON UPDATE CASCADE,
        CONSTRAINT `fk_transaksi_petugas` FOREIGN KEY (`id_petugas`) REFERENCES `users`(`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "transaksi_detail" => "CREATE TABLE IF NOT EXISTS `transaksi_detail` (
        `id_detail` INT AUTO_INCREMENT PRIMARY KEY,
        `id_transaksi` INT NOT NULL,
        `id_dvd` INT NOT NULL,
        `harga_sewa` INT NOT NULL,
        `kondisi_kembali` ENUM('baik', 'rusak', 'hilang') DEFAULT 'baik',
        `denda_kerusakan` INT DEFAULT 0,
        CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi`(`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT `fk_detail_dvd` FOREIGN KEY (`id_dvd`) REFERENCES `dvd`(`id_dvd`) ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($tables as $name => $query) {
    if (mysqli_query($conn, $query)) {
        echo "[OK] Tabel '$name' berhasil diverifikasi\n";
    } else {
        echo "[GAGAL] Tabel '$name': " . mysqli_error($conn) . "\n";
    }
}

// 4. Seeding Data Akun Demo (admin, kasir, member)
$hashAdmin = password_hash('admin123', PASSWORD_BCRYPT);
$hashKasir = password_hash('kasir123', PASSWORD_BCRYPT);
$hashMember = password_hash('member123', PASSWORD_BCRYPT);

$seedUsers = [
    [1, 'admin', $hashAdmin, 'Administrator Rental', 'admin', 'aktif'],
    [2, 'kasir', $hashKasir, 'Siti Rahmawati (Kasir)', 'kasir', 'aktif'],
    [3, 'member', $hashMember, 'Budi Santoso (Member)', 'member', 'aktif']
];

$stmtUser = mysqli_prepare($conn, "INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `status`) 
    VALUES (?, ?, ?, ?, ?, ?) 
    ON DUPLICATE KEY UPDATE `password`=VALUES(`password`), `role`=VALUES(`role`), `nama_lengkap`=VALUES(`nama_lengkap`)");

foreach ($seedUsers as $u) {
    mysqli_stmt_bind_param($stmtUser, "isssss", $u[0], $u[1], $u[2], $u[3], $u[4], $u[5]);
    mysqli_stmt_execute($stmtUser);
}
echo "[OK] Akun demo (admin/kasir/member) berhasil di-seed\n";

// 5. Seeding Kategori
$categories = [
    [1, 'Action', 'Film aksi laga, pertempuran seru, dan kejar-kejaran kendaraan'],
    [2, 'Sci-Fi', 'Fiksi ilmiah, perjalanan ruang angkasa, masa depan, dan teknologi mutakhir'],
    [3, 'Drama', 'Kisah mendalam mengenai drama kehidupan, keluarga, dan konflik emosional'],
    [4, 'Horor', 'Misteri mencekam, supernatural, ketakutan, dan investigasi supranatural'],
    [5, 'Animasi', 'Karya seni animasi sinematik, ramah keluarga dan petualangan fantasi'],
    [6, 'Komedi', 'Humor segar, parodi, dan cerita hiburan jenaka']
];

$stmtCat = mysqli_prepare($conn, "INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES (?, ?, ?) 
    ON DUPLICATE KEY UPDATE `deskripsi`=VALUES(`deskripsi`)");
foreach ($categories as $cat) {
    mysqli_stmt_bind_param($stmtCat, "iss", $cat[0], $cat[1], $cat[2]);
    mysqli_stmt_execute($stmtCat);
}
echo "[OK] Master Kategori berhasil di-seed\n";

// 6. Seeding DVD
$dvds = [
    [1, 'DVD-ACT-001', 'Inception', 2, 2010, 'Christopher Nolan', 7000, 5, 4, 'inception.jpg'],
    [2, 'DVD-ACT-002', 'The Dark Knight', 1, 2008, 'Christopher Nolan', 7000, 4, 3, 'dark_knight.jpg'],
    [3, 'DVD-ACT-003', 'Avengers: Endgame', 1, 2019, 'Anthony & Joe Russo', 8000, 6, 6, 'endgame.jpg'],
    [4, 'DVD-DRA-001', 'Parasite', 3, 2019, 'Bong Joon-ho', 6000, 3, 3, 'parasite.jpg'],
    [5, 'DVD-ANI-001', 'Spirited Away', 5, 2001, 'Hayao Miyazaki', 5000, 4, 4, 'spirited_away.jpg'],
    [6, 'DVD-SCI-001', 'Interstellar', 2, 2014, 'Christopher Nolan', 7000, 4, 3, 'interstellar.jpg'],
    [7, 'DVD-HOR-001', 'The Conjuring', 4, 2013, 'James Wan', 5000, 3, 3, 'conjuring.jpg']
];

$stmtDvd = mysqli_prepare($conn, "INSERT INTO `dvd` (`id_dvd`, `kode_dvd`, `judul`, `id_kategori`, `tahun`, `sutradara`, `harga_sewa`, `stok_total`, `stok_tersedia`, `poster`) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?) 
    ON DUPLICATE KEY UPDATE `judul`=VALUES(`judul`), `harga_sewa`=VALUES(`harga_sewa`), `stok_total`=VALUES(`stok_total`)");
foreach ($dvds as $d) {
    mysqli_stmt_bind_param($stmtDvd, "issiisiiis", $d[0], $d[1], $d[2], $d[3], $d[4], $d[5], $d[6], $d[7], $d[8], $d[9]);
    mysqli_stmt_execute($stmtDvd);
}
echo "[OK] Master DVD berhasil di-seed\n";

// 7. Seeding Member
$members = [
    [1, 3, '3171012304950001', 'Budi Santoso', '081234567890', 'Jl. Merdeka Raya No. 45, Jakarta Pusat', '2026-10-01', 'aktif'],
    [2, NULL, '3171025508980002', 'Dewi Lestari', '085698741230', 'Jl. Melati Indah Kav. 12, Tangerang', '2026-10-15', 'aktif'],
    [3, NULL, '3171031201920003', 'Ahmad Fauzi', '087811223344', 'Jl. Kenanga Timur No. 8, Depok', '2026-11-05', 'aktif']
];

$stmtMem = mysqli_prepare($conn, "INSERT INTO `members` (`id_member`, `id_user`, `nomor_identitas`, `nama_lengkap`, `no_telp`, `alamat`, `tanggal_daftar`, `status`) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?) 
    ON DUPLICATE KEY UPDATE `nama_lengkap`=VALUES(`nama_lengkap`), `no_telp`=VALUES(`no_telp`)");
foreach ($members as $m) {
    mysqli_stmt_bind_param($stmtMem, "iissssss", $m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $m[6], $m[7]);
    mysqli_stmt_execute($stmtMem);
}
echo "[OK] Data Member berhasil di-seed\n";

// 8. Seeding Transaksi
$transaksi = [
    [1, 'TRX-202611-0001', 1, 2, '2026-11-20', '2026-11-23', NULL, 14000, 0, 'sewa', 'Pinjaman 2 DVD durasi 3 hari'],
    [2, 'TRX-202611-0002', 2, 2, '2026-11-15', '2026-11-18', '2026-11-18', 7000, 0, 'kembali', 'Dikembalikan tepat waktu, kondisi mulus']
];

$stmtTrx = mysqli_prepare($conn, "INSERT INTO `transaksi` (`id_transaksi`, `kode_transaksi`, `id_member`, `id_petugas`, `tanggal_sewa`, `tanggal_jatuh_tempo`, `tanggal_kembali`, `total_biaya`, `total_denda`, `status`, `catatan`) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) 
    ON DUPLICATE KEY UPDATE `status`=VALUES(`status`)");
foreach ($transaksi as $t) {
    mysqli_stmt_bind_param($stmtTrx, "isiisssiiss", $t[0], $t[1], $t[2], $t[3], $t[4], $t[5], $t[6], $t[7], $t[8], $t[9], $t[10]);
    mysqli_stmt_execute($stmtTrx);
}
echo "[OK] Transaksi awal berhasil di-seed\n";

// 9. Seeding Detail Transaksi
$details = [
    [1, 1, 1, 7000, 'baik', 0],
    [2, 1, 2, 7000, 'baik', 0],
    [3, 2, 6, 7000, 'baik', 0]
];
$stmtDet = mysqli_prepare($conn, "INSERT INTO `transaksi_detail` (`id_detail`, `id_transaksi`, `id_dvd`, `harga_sewa`, `kondisi_kembali`, `denda_kerusakan`) 
    VALUES (?, ?, ?, ?, ?, ?) 
    ON DUPLICATE KEY UPDATE `harga_sewa`=VALUES(`harga_sewa`)");
foreach ($details as $dt) {
    mysqli_stmt_bind_param($stmtDet, "iiiisi", $dt[0], $dt[1], $dt[2], $dt[3], $dt[4], $dt[5]);
    mysqli_stmt_execute($stmtDet);
}
echo "[OK] Detail Transaksi berhasil di-seed\n\n";

echo "=== INISIALISASI DATABASE SELESAI DENGAN SUKSES! ===\n";
echo "Database: $dbName\n";
echo "Akun Demo:\n";
echo "1. admin / admin123 (Role: Administrator)\n";
echo "2. kasir / kasir123 (Role: Petugas Kasir)\n";
echo "3. member / member123 (Role: Member/Penyewa)\n";
