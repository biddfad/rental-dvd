<?php
/**
 * Middleware RBAC & Helper Utilitas Keamanan
 * Sistem Informasi Rental DVD
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Memeriksa apakah pengguna sudah login
 */
function wajib_login($redirectUrl = '../login.php') {
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        $_SESSION['flash_error'] = "Silakan login terlebih dahulu untuk mengakses sistem.";
        header("Location: " . $redirectUrl);
        exit();
    }
}

/**
 * Memeriksa peran (role) pengguna berdasarkan whitelist
 */
function wajib_role($allowedRoles, $redirectUrl = '../login.php') {
    wajib_login($redirectUrl);
    
    if (is_string($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }
    
    $userRole = $_SESSION['role'] ?? '';
    
    if (!in_array($userRole, $allowedRoles)) {
        $_SESSION['flash_error'] = "Akses ditolak: Anda tidak memiliki wewenang untuk membuka halaman tersebut.";
        
        if ($userRole === 'admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($userRole === 'kasir') {
            header("Location: ../kasir/dashboard.php");
        } elseif ($userRole === 'member') {
            header("Location: ../member/dashboard.php");
        } else {
            header("Location: " . $redirectUrl);
        }
        exit();
    }
}

/**
 * Format Angka ke Rupiah Indonesia
 */
function format_rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

/**
 * Format Tanggal Indonesia
 */
function format_tanggal_id($tanggal) {
    if (!$tanggal || $tanggal == '0000-00-00') return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $pecah = explode('-', $tanggal);
    if (count($pecah) === 3) {
        $bln = (int)$pecah[1];
        return $pecah[2] . ' ' . ($bulan[$bln] ?? $pecah[1]) . ' ' . $pecah[0];
    }
    return $tanggal;
}

/**
 * Perhitungan Keterlambatan dan Denda
 */
function hitung_denda_telat($tanggalJatuhTempo, $tanggalKembali = null, $tarifPerHari = 2000) {
    if (!$tanggalKembali) {
        $tanggalKembali = date('Y-m-d');
    }
    
    $tsTempo = strtotime($tanggalJatuhTempo);
    $tsKembali = strtotime($tanggalKembali);
    
    if ($tsKembali > $tsTempo) {
        $selisihDetik = $tsKembali - $tsTempo;
        $hariTelat = (int)ceil($selisihDetik / 86400);
        return [
            'hari_telat' => $hariTelat,
            'denda' => $hariTelat * $tarifPerHari
        ];
    }
    
    return [
        'hari_telat' => 0,
        'denda' => 0
    ];
}

/**
 * Menghasilkan Kode Transaksi Otomatis
 */
function generate_kode_transaksi($koneksi) {
    $prefix = "TRX-" . date('Ym') . "-";
    $query = mysqli_query($koneksi, "SELECT kode_transaksi FROM transaksi WHERE kode_transaksi LIKE '$prefix%' ORDER BY id_transaksi DESC LIMIT 1");
    if ($row = mysqli_fetch_assoc($query)) {
        $lastNum = (int)substr($row['kode_transaksi'], -4);
        $nextNum = str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $nextNum = "0001";
    }
    return $prefix . $nextNum;
}

/**
 * Resolusi URL Poster (Mendukung URL CDN dan Berkas Lokal)
 */
function get_poster_url($poster, $default = 'inception.jpg') {
    if (empty($poster)) {
        $poster = $default;
    }
    if (strpos($poster, 'http://') === 0 || strpos($poster, 'https://') === 0) {
        return $poster;
    }
    
    $uri = $_SERVER['SCRIPT_NAME'] ?? '';
    $inSubfolder = (strpos($uri, '/admin/') !== false || strpos($uri, '/kasir/') !== false || strpos($uri, '/member/') !== false);
    $prefix = $inSubfolder ? '../' : '';
    
    return $prefix . 'assets/images/' . $poster;
}

/**
 * Validasi dan Hitung Diskon Kode Voucher / Referral
 *
 * @param mysqli $koneksi
 * @param string $kodeVoucher
 * @param int $totalBiayaAwal
 * @return array
 */
function validasi_voucher($koneksi, $kodeVoucher, $totalBiayaAwal) {
    $kodeVoucher = strtoupper(trim((string)$kodeVoucher));
    if (empty($kodeVoucher)) {
        return [
            'valid' => false,
            'diskon' => 0,
            'total_akhir' => $totalBiayaAwal,
            'pesan' => 'Kode voucher kosong.',
            'voucher' => null
        ];
    }

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM vouchers WHERE kode_voucher = ? AND status = 'aktif' LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $kodeVoucher);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $v = mysqli_fetch_assoc($res);

    if (!$v) {
        return [
            'valid' => false,
            'diskon' => 0,
            'total_akhir' => $totalBiayaAwal,
            'pesan' => "Kode voucher '$kodeVoucher' tidak ditemukan atau sudah tidak aktif.",
            'voucher' => null
        ];
    }

    if ($v['kuota'] > 0 && $v['terpakai'] >= $v['kuota']) {
        return [
            'valid' => false,
            'diskon' => 0,
            'total_akhir' => $totalBiayaAwal,
            'pesan' => "Mohon maaf, kuota penukaran voucher '$kodeVoucher' sudah habis.",
            'voucher' => null
        ];
    }

    if ($totalBiayaAwal < $v['minimal_sewa']) {
        return [
            'valid' => false,
            'diskon' => 0,
            'total_akhir' => $totalBiayaAwal,
            'pesan' => "Voucher ini berlaku untuk minimal total sewa " . format_rupiah($v['minimal_sewa']) . ".",
            'voucher' => null
        ];
    }

    $diskon = 0;
    if ($v['tipe_diskon'] === 'persen') {
        $hitung = (int)floor($totalBiayaAwal * ($v['nilai_diskon'] / 100));
        $diskon = min($hitung, (int)$v['maksimal_diskon']);
    } else {
        $diskon = min((int)$v['nilai_diskon'], $totalBiayaAwal);
    }

    $totalAkhir = max(0, $totalBiayaAwal - $diskon);

    return [
        'valid' => true,
        'diskon' => $diskon,
        'total_akhir' => $totalAkhir,
        'pesan' => "Voucher '{$v['nama_promo']}' berhasil diterapkan! Hemat " . format_rupiah($diskon) . ".",
        'voucher' => $v
    ];
}
