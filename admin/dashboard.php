<?php
/**
 * Dashboard Administrator (Role 1)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('admin');

$pageTitle = 'Dashboard Administrator';

// Query Ringkasan Statistik
$totalDvd = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total, SUM(stok_total) as total_stok, SUM(stok_tersedia) as stok_ada FROM dvd"));
$totalMember = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM members WHERE status='aktif'"))['total'];
$totalTrxAktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status='sewa'"))['total'];
$totalPendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_biaya) as biaya, SUM(total_denda) as denda FROM transaksi WHERE status='kembali'"));

$grandTotalUang = ($totalPendapatan['biaya'] ?? 0) + ($totalPendapatan['denda'] ?? 0);

// Transaksi Terbaru
$queryTerbaru = mysqli_query($koneksi, "SELECT t.*, m.nama_lengkap as nama_member, u.nama_lengkap as nama_petugas 
    FROM transaksi t 
    JOIN members m ON t.id_member = m.id_member 
    LEFT JOIN users u ON t.id_petugas = u.id_user 
    ORDER BY t.id_transaksi DESC LIMIT 5");

include_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Panel Administrator</h2>
        <p class="text-muted">Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>. Kelola inventaris, hak akses RBAC, dan laporan operasional.</p>
    </div>
    <div>
        <a href="dvd_tambah.php" class="btn btn-danger">+ Tambah Judul DVD</a>
        <a href="laporan.php" class="btn btn-outline-secondary">Lihat Laporan</a>
    </div>
</div>

<!-- Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-primary text-white h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-2">Total Judul DVD</h6>
                <h3 class="fw-bold mb-0"><?= $totalDvd['total'] ?? 0; ?> Judul</h3>
                <small class="text-white-50"><?= $totalDvd['stok_ada'] ?? 0; ?> unit siap sewa dari total <?= $totalDvd['total_stok'] ?? 0; ?> keping</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-success text-white h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-2">Member Aktif</h6>
                <h3 class="fw-bold mb-0"><?= $totalMember; ?> Orang</h3>
                <small class="text-white-50">Pelanggan terverifikasi dalam sistem</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-warning text-dark h-100">
            <div class="card-body">
                <h6 class="text-black-50 text-uppercase fw-semibold mb-2">Sewa Sedang Aktif</h6>
                <h3 class="fw-bold mb-0"><?= $totalTrxAktif; ?> Transaksi</h3>
                <small class="text-black-50">Kaset DVD sedang dipinjam</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-danger text-white h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-2">Total Kas Masuk</h6>
                <h3 class="fw-bold mb-0"><?= format_rupiah($grandTotalUang); ?></h3>
                <small class="text-white-50">Sewa: <?= format_rupiah($totalPendapatan['biaya'] ?? 0); ?> | Denda: <?= format_rupiah($totalPendapatan['denda'] ?? 0); ?></small>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Transaksi Terbaru -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Aktivitas Transaksi Terbaru</span>
        <a href="laporan.php" class="btn btn-sm btn-outline-primary">Lihat Seluruh Transaksi</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Member Peminjam</th>
                        <th>Petugas</th>
                        <th>Tanggal Sewa</th>
                        <th>Jatuh Tempo</th>
                        <th>Biaya Sewa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($queryTerbaru) > 0): ?>
                        <?php while ($trx = mysqli_fetch_assoc($queryTerbaru)): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($trx['kode_transaksi']); ?></td>
                                <td><?= htmlspecialchars($trx['nama_member']); ?></td>
                                <td><?= htmlspecialchars($trx['nama_petugas'] ?? 'Reservasi Daring'); ?></td>
                                <td><?= format_tanggal_id($trx['tanggal_sewa']); ?></td>
                                <td><?= format_tanggal_id($trx['tanggal_jatuh_tempo']); ?></td>
                                <td><?= format_rupiah($trx['total_biaya']); ?></td>
                                <td>
                                    <?php if ($trx['status'] === 'sewa'): ?>
                                        <span class="badge bg-warning text-dark">Sedang Disewa</span>
                                    <?php elseif ($trx['status'] === 'kembali'): ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Dibatalkan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-3 text-muted">Belum ada transaksi tercatat.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
