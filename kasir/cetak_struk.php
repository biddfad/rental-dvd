<?php
/**
 * Cetak Struk Bukti Transaksi
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_login('../login.php');

$id = (int)($_GET['id'] ?? 0);

$queryTrx = mysqli_query($koneksi, "SELECT t.*, m.nama_lengkap as nama_member, m.nomor_identitas, m.no_telp, m.alamat, u.nama_lengkap as nama_petugas 
    FROM transaksi t 
    JOIN members m ON t.id_member = m.id_member 
    LEFT JOIN users u ON t.id_petugas = u.id_user 
    WHERE t.id_transaksi = $id LIMIT 1");
$trx = mysqli_fetch_assoc($queryTrx);

if (!$trx) {
    die("Transaksi tidak ditemukan.");
}

// Jika role member, pastikan hanya bisa mencetak transaksi miliknya sendiri
if ($_SESSION['role'] === 'member') {
    $qMemberCheck = mysqli_query($koneksi, "SELECT id_member FROM members WHERE id_user = " . (int)$_SESSION['user_id']);
    $mCheck = mysqli_fetch_assoc($qMemberCheck);
    if (!$mCheck || $mCheck['id_member'] != $trx['id_member']) {
        die("Akses ditolak: Anda tidak memiliki wewenang untuk melihat struk ini.");
    }
}

$queryDetails = mysqli_query($koneksi, "SELECT td.*, d.judul, d.kode_dvd 
    FROM transaksi_detail td 
    JOIN dvd d ON td.id_dvd = d.id_dvd 
    WHERE td.id_transaksi = $id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi - <?= htmlspecialchars($trx['kode_transaksi']); ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #f5f5f5;
            color: #000;
            margin: 0;
            padding: 20px;
        }
        .ticket {
            background: #fff;
            max-width: 420px;
            margin: 0 auto;
            padding: 20px;
            border: 1px dashed #aaa;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h3 {
            margin: 0 0 5px 0;
            font-size: 18px;
        }
        .header p {
            margin: 0;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        td {
            padding: 4px 0;
            vertical-align: top;
        }
        .border-top {
            border-top: 1px dashed #000;
        }
        .border-bottom {
            border-bottom: 1px dashed #000;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .btn-print {
            display: block;
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #2c3e50;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .ticket {
                box-shadow: none;
                border: none;
                max-width: 100%;
            }
            .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="ticket">
    <div class="header">
        <h3>SISTEM INFORMASI RENTAL DVD</h3>
        <p>Jl. Merdeka Raya No. 100, Jakarta Pusat</p>
        <p>Telp: (021) 555-8899 | WhatsApp: 0812-9988-7766</p>
    </div>

    <table>
        <tr>
            <td>No. Transaksi</td>
            <td class="text-right"><strong><?= htmlspecialchars($trx['kode_transaksi']); ?></strong></td>
        </tr>
        <tr>
            <td>Tanggal Pinjam</td>
            <td class="text-right"><?= $trx['tanggal_sewa']; ?></td>
        </tr>
        <tr>
            <td>Batas Jatuh Tempo</td>
            <td class="text-right"><strong><?= $trx['tanggal_jatuh_tempo']; ?></strong></td>
        </tr>
        <?php if ($trx['tanggal_kembali']): ?>
            <tr>
                <td>Tanggal Kembali</td>
                <td class="text-right"><?= $trx['tanggal_kembali']; ?></td>
            </tr>
        <?php endif; ?>
        <tr>
            <td>Nama Member</td>
            <td class="text-right"><?= htmlspecialchars($trx['nama_member']); ?></td>
        </tr>
        <tr>
            <td>Kasir / Petugas</td>
            <td class="text-right"><?= htmlspecialchars($trx['nama_petugas'] ?? 'Sistem'); ?></td>
        </tr>
        <tr>
            <td>Status</td>
            <td class="text-right"><strong><?= strtoupper($trx['status']); ?></strong></td>
        </tr>
    </table>

    <div style="margin: 15px 0;" class="border-top border-bottom">
        <table>
            <tr style="font-weight: bold;">
                <td>Judul DVD</td>
                <td class="text-right">Biaya</td>
            </tr>
            <?php while ($d = mysqli_fetch_assoc($queryDetails)): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($d['judul']); ?><br>
                        <small>[<?= $d['kode_dvd']; ?>] Kondisi: <?= strtoupper($d['kondisi_kembali'] ?? 'BAIK'); ?></small>
                    </td>
                    <td class="text-right"><?= format_rupiah($d['harga_sewa']); ?></td>
                </tr>
                <?php if ($d['denda_kerusakan'] > 0): ?>
                    <tr>
                        <td style="color: #c00;"><small>+ Denda Kondisi (<?= $d['kondisi_kembali']; ?>)</small></td>
                        <td class="text-right" style="color: #c00;"><small><?= format_rupiah($d['denda_kerusakan']); ?></small></td>
                    </tr>
                <?php endif; ?>
            <?php endwhile; ?>
        </table>
    </div>

    <table>
        <?php if (!empty($trx['kode_voucher']) && $trx['diskon'] > 0): ?>
            <tr>
                <td>Tarif Normal</td>
                <td class="text-right"><?= format_rupiah($trx['total_biaya'] + $trx['diskon']); ?></td>
            </tr>
            <tr style="color: #27ae60; font-weight: bold;">
                <td>Diskon Voucher (<?= htmlspecialchars($trx['kode_voucher']); ?>)</td>
                <td class="text-right">-<?= format_rupiah($trx['diskon']); ?></td>
            </tr>
        <?php endif; ?>
        <tr>
            <td>Subtotal Biaya Sewa</td>
            <td class="text-right"><?= format_rupiah($trx['total_biaya']); ?></td>
        </tr>
        <?php if ($trx['total_denda'] > 0): ?>
            <tr>
                <td style="color: #c00;">Total Denda</td>
                <td class="text-right" style="color: #c00; font-weight: bold;"><?= format_rupiah($trx['total_denda']); ?></td>
            </tr>
        <?php endif; ?>
        <tr class="border-top" style="font-size: 15px; font-weight: bold;">
            <td>TOTAL BAYAR</td>
            <td class="text-right"><?= format_rupiah($trx['total_biaya'] + $trx['total_denda']); ?></td>
        </tr>
    </table>

    <div class="border-top" style="margin-top: 20px; padding-top: 10px; text-align: center; font-size: 11px;">
        <p>Terima kasih atas kepercayaan Anda menyewa DVD di tempat kami.<br>
        * Keterlambatan pengembalian dikenakan denda Rp 2.000 / hari.<br>
        * Harap menjaga kebersihan dan keutuhan pita cakram DVD.</p>
    </div>

    <button onclick="window.print()" class="btn-print">Cetak Nota Sekarang</button>
</div>

</body>
</html>
