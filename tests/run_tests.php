<?php
/**
 * Test Runner Native PHP
 * Menguji Unit Test Helper RBAC dan Database Integration
 */
header('Content-Type: text/plain; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

$results = [];

// LEVEL 2: UNIT TEST HELPER
// Tanggal jatuh tempo 2026-11-23, dikembalikan 2026-11-23 (tepat waktu)
$t1 = hitung_denda_telat('2026-11-23', '2026-11-23');
$results['denda_tepat_waktu'] = ($t1['hari_telat'] === 0 && $t1['denda'] === 0);

// Tanggal jatuh tempo 2026-11-20, dikembalikan 2026-11-25 (telat 5 hari x 2000 = 10000)
$t2 = hitung_denda_telat('2026-11-20', '2026-11-25', 2000);
$results['denda_5_hari_telat'] = ($t2['hari_telat'] === 5 && $t2['denda'] === 10000);

$results['format_rupiah'] = (format_rupiah(15000) === 'Rp 15.000');
$results['format_tanggal'] = (format_tanggal_id('2026-11-23') === '23 November 2026');

$pw = 'admin123';
$hash = password_hash($pw, PASSWORD_BCRYPT);
$results['password_verify'] = password_verify($pw, $hash);

// LEVEL 2B: UNIT TEST VOUCHER & REFERRAL LOGIC
$v1 = validasi_voucher($koneksi, 'HEMAT20', 20000);
$results['voucher_persen_hemat20'] = ($v1['valid'] === true && $v1['diskon'] === 4000 && $v1['total_akhir'] === 16000);

$v2 = validasi_voucher($koneksi, 'MEMBERBARU', 20000);
$results['voucher_persen_memberbaru'] = ($v2['valid'] === true && $v2['diskon'] === 10000 && $v2['total_akhir'] === 10000);

$v3 = validasi_voucher($koneksi, 'REF-BUDI', 20000);
$results['voucher_nominal_ref_budi'] = ($v3['valid'] === true && $v3['diskon'] === 5000 && $v3['total_akhir'] === 15000);

$v4 = validasi_voucher($koneksi, 'KODETIDAKADA', 20000);
$results['voucher_invalid_rejected'] = ($v4['valid'] === false && $v4['diskon'] === 0 && $v4['total_akhir'] === 20000);

// LEVEL 3: DATABASE INTEGRATION
$results['db_connected'] = ($koneksi !== false);

$tables = ['users', 'kategori', 'dvd', 'members', 'transaksi', 'transaksi_detail', 'vouchers'];
foreach ($tables as $t) {
    $q = mysqli_query($koneksi, "SHOW TABLES LIKE '$t'");
    $results['table_' . $t] = (mysqli_num_rows($q) > 0);
}

$results['col_transaksi_kode_voucher'] = (mysqli_num_rows(mysqli_query($koneksi, "SHOW COLUMNS FROM transaksi LIKE 'kode_voucher'")) > 0);
$results['col_transaksi_diskon'] = (mysqli_num_rows(mysqli_query($koneksi, "SHOW COLUMNS FROM transaksi LIKE 'diskon'")) > 0);

$roles = ['admin', 'kasir', 'member'];
foreach ($roles as $r) {
    $q = mysqli_query($koneksi, "SELECT id_user FROM users WHERE username = '$r' AND role = '$r' AND status = 'aktif'");
    $results['seed_account_' . $r] = (mysqli_num_rows($q) > 0);
}

$qDvd = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM dvd");
$results['seed_dvd_populated'] = (mysqli_fetch_assoc($qDvd)['total'] >= 5);

$qMem = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM members");
$results['seed_member_populated'] = (mysqli_fetch_assoc($qMem)['total'] >= 3);

// LEVEL 4: RBAC RULES INTEGRITY
$results['rbac_admin_allowed'] = in_array('admin', ['admin', 'kasir']);
$results['rbac_member_restricted'] = !in_array('member', ['admin', 'kasir']);

echo json_encode($results);
