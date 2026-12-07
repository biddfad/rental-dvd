<?php
/**
 * Dashboard Petugas Kasir (Role 2)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role(['kasir', 'admin']);

$pageTitle = 'Dashboard Kasir Operasional';

$today = date('Y-m-d');

// Statistik Kasir
$countMember = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM members WHERE status='aktif'"))['total'];
$countSewaAktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status='sewa'"))['total'];
$countJatuhTempo = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status='sewa' AND tanggal_jatuh_tempo <= '$today'"))['total'];
$countSewaHariIni = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE tanggal_sewa = '$today'"))['total'];

// Daftar Transaksi Jatuh Tempo / Telat
$queryTelat = mysqli_query($koneksi, "SELECT t.*, m.nama_lengkap as nama_member, m.no_telp 
    FROM transaksi t 
    JOIN members m ON t.id_member = m.id_member 
    WHERE t.status = 'sewa' AND t.tanggal_jatuh_tempo <= '$today' 
    ORDER BY t.tanggal_jatuh_tempo ASC");

include_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Panel Operasional Kasir</h2>
        <p class="text-muted">Selamat bertugas, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>. Layani transaksi sewa dan pengembalian pelanggan.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="transaksi_tambah.php" class="btn btn-warning text-dark fw-semibold">+ Transaksi Sewa Baru</a>
        <a href="member_tambah.php" class="btn btn-primary">+ Registrasi Member</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-primary text-white h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-2">Member Terdaftar</h6>
                <h3 class="fw-bold mb-0"><?= $countMember; ?> Orang</h3>
                <small class="text-white-50">Pelanggan aktif sistem</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-warning text-dark h-100">
            <div class="card-body">
                <h6 class="text-black-50 text-uppercase fw-semibold mb-2">Sewa Berjalan</h6>
                <h3 class="fw-bold mb-0"><?= $countSewaAktif; ?> Peminjaman</h3>
                <small class="text-black-50">Kaset DVD belum dikembalikan</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-danger text-white h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-2">Jatuh Tempo / Telat</h6>
                <h3 class="fw-bold mb-0"><?= $countJatuhTempo; ?> Transaksi</h3>
                <small class="text-white-50">Perlu konfirmasi pengembalian</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-success text-white h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-2">Sewa Hari Ini</h6>
                <h3 class="fw-bold mb-0"><?= $countSewaHariIni; ?> Transaksi</h3>
                <small class="text-white-50">Tanggal <?= format_tanggal_id($today); ?></small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold text-danger">Perhatian: Transaksi Jatuh Tempo / Mendekati Batas Waktu</span>
        <a href="transaksi.php" class="btn btn-sm btn-outline-secondary">Buka Manajemen Transaksi</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Trx</th>
                        <th>Member Peminjam</th>
                        <th>Kontak Telepon</th>
                        <th>Jatuh Tempo</th>
                        <th>Status Telat</th>
                        <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($queryTelat) > 0): ?>
                        <?php while ($t = mysqli_fetch_assoc($queryTelat)): 
                            $dendaData = hitung_denda_telat($t['tanggal_jatuh_tempo']);
                        ?>
                            <tr>
                                <td class="fw-bold font-monospace"><?= htmlspecialchars($t['kode_transaksi']); ?></td>
                                <td><?= htmlspecialchars($t['nama_member']); ?></td>
                                <td><?= htmlspecialchars($t['no_telp']); ?></td>
                                <td><?= format_tanggal_id($t['tanggal_jatuh_tempo']); ?></td>
                                <td>
                                    <?php if ($dendaData['hari_telat'] > 0): ?>
                                        <span class="badge bg-danger">Telat <?= $dendaData['hari_telat']; ?> Hari (Est. Denda: <?= format_rupiah($dendaData['denda']); ?>)</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Jatuh Tempo Hari Ini</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="transaksi_kembali.php?id=<?= $t['id_transaksi']; ?>" class="btn btn-sm btn-success">Proses Pengembalian</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi yang jatuh tempo atau terlambat saat ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
