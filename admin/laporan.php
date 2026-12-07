<?php
/**
 * Laporan & Rekapitulasi Transaksi
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('admin');

$pageTitle = 'Laporan Transaksi & Pendapatan';

$tglMulai = $_GET['tgl_mulai'] ?? date('Y-m-01');
$tglSelesai = $_GET['tgl_selesai'] ?? date('Y-m-d');
$statusFilter = $_GET['status'] ?? 'semua';

$sql = "SELECT t.*, m.nama_lengkap as nama_member, m.nomor_identitas, u.nama_lengkap as nama_petugas 
        FROM transaksi t 
        JOIN members m ON t.id_member = m.id_member 
        LEFT JOIN users u ON t.id_petugas = u.id_user 
        WHERE t.tanggal_sewa BETWEEN '$tglMulai' AND '$tglSelesai'";

if ($statusFilter !== 'semua') {
    $statusEsc = mysqli_real_escape_string($koneksi, $statusFilter);
    $sql .= " AND t.status = '$statusEsc'";
}

$sql .= " ORDER BY t.id_transaksi DESC";
$resultLaporan = mysqli_query($koneksi, $sql);

$totalBiayaSemua = 0;
$totalDendaSemua = 0;
$rows = [];

while ($r = mysqli_fetch_assoc($resultLaporan)) {
    $rows[] = $r;
    $totalBiayaSemua += $r['total_biaya'];
    $totalDendaSemua += $r['total_denda'];
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
    <div>
        <h3 class="fw-bold mb-0">Laporan Transaksi & Keuangan</h3>
        <p class="text-muted small mb-0">Rekapitulasi sirkulasi penyewaan, pengembalian kaset, dan pendapatan denda.</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-dark">
        Cetak Laporan (Print / PDF)
    </button>
</div>

<!-- Filter Laporan -->
<div class="card mb-4 d-print-none">
    <div class="card-body py-3">
        <form method="GET" action="laporan.php" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tanggal Mulai</label>
                <input type="date" name="tgl_mulai" class="form-control" value="<?= htmlspecialchars($tglMulai); ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tanggal Selesai</label>
                <input type="date" name="tgl_selesai" class="form-control" value="<?= htmlspecialchars($tglSelesai); ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status Transaksi</label>
                <select name="status" class="form-select">
                    <option value="semua" <?= ($statusFilter === 'semua') ? 'selected' : ''; ?>>Semua Status</option>
                    <option value="sewa" <?= ($statusFilter === 'sewa') ? 'selected' : ''; ?>>Sedang Disewa</option>
                    <option value="kembali" <?= ($statusFilter === 'kembali') ? 'selected' : ''; ?>>Selesai Kembali</option>
                    <option value="batal" <?= ($statusFilter === 'batal') ? 'selected' : ''; ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Statistik Laporan -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-light border">
            <div class="card-body">
                <h6 class="text-muted small mb-1">Total Transaksi</h6>
                <h4 class="fw-bold mb-0"><?= count($rows); ?> Transaksi</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-light border">
            <div class="card-body">
                <h6 class="text-muted small mb-1">Total Biaya Sewa</h6>
                <h4 class="fw-bold text-primary mb-0"><?= format_rupiah($totalBiayaSemua); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-light border">
            <div class="card-body">
                <h6 class="text-muted small mb-1">Total Denda Keterlambatan</h6>
                <h4 class="fw-bold text-danger mb-0"><?= format_rupiah($totalDendaSemua); ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Trx</th>
                        <th>Member Peminjam</th>
                        <th>Tanggal Sewa</th>
                        <th>Jatuh Tempo</th>
                        <th>Tanggal Kembali</th>
                        <th>Biaya Sewa</th>
                        <th>Denda</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($rows) > 0): ?>
                        <?php $no = 1; foreach ($rows as $trx): ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="fw-bold font-monospace"><?= htmlspecialchars($trx['kode_transaksi']); ?></td>
                                <td>
                                    <div><?= htmlspecialchars($trx['nama_member']); ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($trx['nomor_identitas']); ?></small>
                                </td>
                                <td><?= format_tanggal_id($trx['tanggal_sewa']); ?></td>
                                <td><?= format_tanggal_id($trx['tanggal_jatuh_tempo']); ?></td>
                                <td><?= format_tanggal_id($trx['tanggal_kembali']); ?></td>
                                <td><?= format_rupiah($trx['total_biaya']); ?></td>
                                <td class="text-danger"><?= format_rupiah($trx['total_denda']); ?></td>
                                <td class="fw-bold text-success"><?= format_rupiah($trx['total_biaya'] + $trx['total_denda']); ?></td>
                                <td>
                                    <?php if ($trx['status'] === 'sewa'): ?>
                                        <span class="badge bg-warning text-dark">Sewa Aktif</span>
                                    <?php elseif ($trx['status'] === 'kembali'): ?>
                                        <span class="badge bg-success">Kembali</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Batal</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-secondary fw-bold">
                            <td colspan="6" class="text-end">GRAND TOTAL:</td>
                            <td><?= format_rupiah($totalBiayaSemua); ?></td>
                            <td class="text-danger"><?= format_rupiah($totalDendaSemua); ?></td>
                            <td colspan="2" class="text-success"><?= format_rupiah($totalBiayaSemua + $totalDendaSemua); ?></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">Tidak ada transaksi ditemukan pada periode tanggal tersebut.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
