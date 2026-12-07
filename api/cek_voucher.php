<?php
/**
 * API Validasi Kode Voucher / Referral
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'pesan' => 'Sesi login tidak valid. Silakan login kembali.'
    ]);
    exit();
}

$kode = trim($_GET['kode'] ?? $_POST['kode'] ?? '');
$biaya = (int)($_GET['biaya'] ?? $_POST['biaya'] ?? 0);

if (empty($kode)) {
    echo json_encode([
        'success' => false,
        'pesan' => 'Silakan masukkan kode voucher atau referral promo.'
    ]);
    exit();
}

$hasil = validasi_voucher($koneksi, $kode, $biaya);

echo json_encode([
    'success' => $hasil['valid'],
    'diskon' => $hasil['diskon'],
    'diskon_formatted' => format_rupiah($hasil['diskon']),
    'total_akhir' => $hasil['total_akhir'],
    'total_akhir_formatted' => format_rupiah($hasil['total_akhir']),
    'nama_promo' => $hasil['voucher']['nama_promo'] ?? '',
    'kode_voucher' => $hasil['voucher']['kode_voucher'] ?? '',
    'pesan' => $hasil['pesan']
]);
