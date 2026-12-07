<?php
/**
 * Konfigurasi Database Terpusat
 * Sistem Informasi Rental DVD
 */

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'rental_dvd';

// Nonaktifkan default fatal exception mysqli agar error koneksi dapat ditangani secara anggun
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = @mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);

if (!$koneksi) {
    // Fallback ke 127.0.0.1 jika socket localhost gagal
    $koneksi = @mysqli_connect('127.0.0.1', $dbUser, $dbPass, $dbName);
}

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error() . "<br><br><b>Catatan:</b> Pastikan service MySQL di XAMPP telah aktif dan database 'rental_dvd' telah diinisialisasi melalui <a href='setup_db.php'>setup_db.php</a>.");
}

// Pastikan charset UTF-8
mysqli_set_charset($koneksi, "utf8mb4");

/**
 * Base URL Helper Otomatis
 */
function get_base_url() {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    // Cari root project rental_dvd
    $pos = strpos($scriptDir, 'rental_dvd');
    if ($pos !== false) {
        return substr($scriptDir, 0, $pos + 10) . '/';
    }
    return '/';
}
