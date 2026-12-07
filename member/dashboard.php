<?php
/**
 * Dashboard Member / Pelanggan (Role 3)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('member');

$pageTitle = 'Dashboard Member';

$userId = (int)$_SESSION['user_id'];
$qMember = mysqli_query($koneksi, "SELECT * FROM members WHERE id_user = $userId LIMIT 1");
$member = mysqli_fetch_assoc($qMember);

$idMember = $member['id_member'] ?? 0;
$today = date('Y-m-d');

// Statistik Pribadi Member
$countAktif = 0;
$countSelesai = 0;
$totalKasetDipinjam = 0;

if ($idMember > 0) {
    $qAktif = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE id_member = $idMember AND status = 'sewa'");
    $countAktif = mysqli_fetch_assoc($qAktif)['total'];

    $qSelesai = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE id_member = $idMember AND status = 'kembali'");
    $countSelesai = mysqli_fetch_assoc($qSelesai)['total'];
}

// Transaksi Aktif yang Sedang Dipinjam
$queryPinjamanAktif = mysqli_query($koneksi, "SELECT t.*, 
    (SELECT COUNT(*) FROM transaksi_detail td WHERE td.id_transaksi = t.id_transaksi) as total_kaset 
    FROM transaksi t 
    WHERE t.id_member = $idMember AND t.status = 'sewa' 
    ORDER BY t.tanggal_jatuh_tempo ASC");

include_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Area Member Pelanggan</h2>
        <p class="text-muted">Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>. Cek ketersediaan kaset film favorit dan kelola pinjaman Anda.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="katalog.php" class="btn btn-danger">+ Pinjam Kaset DVD</a>
        <a href="riwayat.php" class="btn btn-outline-secondary">Riwayat Pinjaman</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card bg-warning text-dark h-100">
            <div class="card-body">
                <h6 class="text-black-50 text-uppercase fw-semibold mb-2">Pinjaman Sedang Aktif</h6>
                <h3 class="fw-bold mb-0"><?= $countAktif; ?> Transaksi</h3>
                <small class="text-black-50">Kaset DVD sedang berada pada Anda</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card bg-success text-white h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-2">Selesai Dikembalikan</h6>
                <h3 class="fw-bold mb-0"><?= $countSelesai; ?> Transaksi</h3>
                <small class="text-white-50">Total transaksi selesai dengan baik</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card bg-primary text-white h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-2">Status Keanggotaan</h6>
                <h3 class="fw-bold mb-0"><?= strtoupper($member['status'] ?? 'AKTIF'); ?></h3>
                <small class="text-white-50">NIK: <?= htmlspecialchars($member['nomor_identitas'] ?? '-'); ?></small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Pinjaman Kaset yang Sedang Berjalan</span>
        <a href="katalog.php" class="btn btn-sm btn-outline-primary">Tambah Pinjaman Baru</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Trx</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Jatuh Tempo</th>
                        <th>Jumlah Kaset</th>
                        <th>Biaya Sewa</th>
                        <th>Status / Peringatan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($queryPinjamanAktif) > 0): ?>
                        <?php while ($pinjam = mysqli_fetch_assoc($queryPinjamanAktif)): 
                            $dendaData = hitung_denda_telat($pinjam['tanggal_jatuh_tempo']);
                        ?>
                            <tr>
                                <td class="fw-bold font-monospace"><?= htmlspecialchars($pinjam['kode_transaksi']); ?></td>
                                <td><?= format_tanggal_id($pinjam['tanggal_sewa']); ?></td>
                                <td>
                                    <?= format_tanggal_id($pinjam['tanggal_jatuh_tempo']); ?>
                                </td>
                                <td><span class="badge bg-secondary"><?= $pinjam['total_kaset']; ?> Keping</span></td>
                                <td><?= format_rupiah($pinjam['total_biaya']); ?></td>
                                <td>
                                    <?php if ($dendaData['hari_telat'] > 0): ?>
                                        <span class="badge bg-danger">Terlambat <?= $dendaData['hari_telat']; ?> Hari (Est. Denda: <?= format_rupiah($dendaData['denda']); ?>)</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Masa Pinjam Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="../kasir/cetak_struk.php?id=<?= $pinjam['id_transaksi']; ?>" class="btn btn-sm btn-outline-dark" target="_blank">Lihat Bukti Sewa</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Anda tidak memiliki pinjaman aktif saat ini. Silakan kunjungi <a href="katalog.php">Katalog Film</a> untuk menyewa kaset DVD.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
