<?php
/**
 * CRUD Transaksi Peminjaman & Pengembalian - Read & Filter (Fitur 3)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role(['kasir', 'admin']);

$pageTitle = 'Manajemen Transaksi Rental';

$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? 'semua';

$sql = "SELECT t.*, m.nama_lengkap as nama_member, m.no_telp, u.nama_lengkap as nama_petugas,
        (SELECT COUNT(*) FROM transaksi_detail td WHERE td.id_transaksi = t.id_transaksi) as total_kaset
        FROM transaksi t 
        JOIN members m ON t.id_member = m.id_member 
        LEFT JOIN users u ON t.id_petugas = u.id_user 
        WHERE 1=1";

if (!empty($search)) {
    $searchEsc = mysqli_real_escape_string($koneksi, $search);
    $sql .= " AND (t.kode_transaksi LIKE '%$searchEsc%' OR m.nama_lengkap LIKE '%$searchEsc%' OR m.nomor_identitas LIKE '%$searchEsc%')";
}

if ($statusFilter !== 'semua') {
    $statusEsc = mysqli_real_escape_string($koneksi, $statusFilter);
    $sql .= " AND t.status = '$statusEsc'";
}

$sql .= " ORDER BY t.id_transaksi DESC";
$resultTrx = mysqli_query($koneksi, $sql);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Transaksi Peminjaman & Pengembalian</h3>
        <p class="text-muted small mb-0">Catat peminjaman kaset baru, proses pengembalian, kalkulasi denda, dan cetak bukti transaksi.</p>
    </div>
    <a href="transaksi_tambah.php" class="btn btn-warning text-dark fw-semibold">+ Buat Transaksi Sewa Baru</a>
</div>

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="transaksi.php" class="row g-2 align-items-center">
            <div class="col-md-7">
                <input type="text" name="search" class="form-control" placeholder="Cari kode transaksi, nama member, atau nomor identitas..." value="<?= htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="semua" <?= ($statusFilter === 'semua') ? 'selected' : ''; ?>>Semua Status Transaksi</option>
                    <option value="sewa" <?= ($statusFilter === 'sewa') ? 'selected' : ''; ?>>Sedang Disewa (Aktif)</option>
                    <option value="kembali" <?= ($statusFilter === 'kembali') ? 'selected' : ''; ?>>Selesai Dikembalikan</option>
                    <option value="batal" <?= ($statusFilter === 'batal') ? 'selected' : ''; ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-secondary">Filter Data</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Trx</th>
                        <th>Member Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Jatuh Tempo</th>
                        <th>Jumlah Kaset</th>
                        <th>Biaya Sewa</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th width="200" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultTrx) > 0): ?>
                        <?php while ($trx = mysqli_fetch_assoc($resultTrx)): 
                            $dendaData = ($trx['status'] === 'sewa') ? hitung_denda_telat($trx['tanggal_jatuh_tempo']) : ['hari_telat' => 0, 'denda' => $trx['total_denda']];
                        ?>
                            <tr>
                                <td class="fw-bold font-monospace text-primary"><?= htmlspecialchars($trx['kode_transaksi']); ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($trx['nama_member']); ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($trx['no_telp']); ?></small>
                                </td>
                                <td><?= format_tanggal_id($trx['tanggal_sewa']); ?></td>
                                <td>
                                    <?= format_tanggal_id($trx['tanggal_jatuh_tempo']); ?>
                                    <?php if ($trx['status'] === 'sewa' && $dendaData['hari_telat'] > 0): ?>
                                        <div class="text-danger small fw-semibold">Telat <?= $dendaData['hari_telat']; ?> hari</div>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-secondary"><?= $trx['total_kaset']; ?> Keping</span></td>
                                <td><?= format_rupiah($trx['total_biaya']); ?></td>
                                <td>
                                    <?php if ($trx['status'] === 'sewa' && $dendaData['denda'] > 0): ?>
                                        <span class="text-danger fw-bold"><?= format_rupiah($dendaData['denda']); ?></span>
                                    <?php elseif ($trx['total_denda'] > 0): ?>
                                        <span class="text-danger fw-bold"><?= format_rupiah($trx['total_denda']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($trx['status'] === 'sewa'): ?>
                                        <span class="badge bg-warning text-dark">Sedang Disewa</span>
                                    <?php elseif ($trx['status'] === 'kembali'): ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Batal</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="cetak_struk.php?id=<?= $trx['id_transaksi']; ?>" class="btn btn-outline-dark" target="_blank" title="Cetak Nota / Struk">Struk</a>
                                        <?php if ($trx['status'] === 'sewa'): ?>
                                            <a href="transaksi_kembali.php?id=<?= $trx['id_transaksi']; ?>" class="btn btn-success" title="Proses Pengembalian">Kembali</a>
                                            <a href="transaksi_hapus.php?id=<?= $trx['id_transaksi']; ?>" class="btn btn-outline-danger" onclick="return confirm('Batalkan transaksi sewa ini dan kembalikan stok DVD?');" title="Batalkan Transaksi">Batal</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Belum ada data transaksi yang cocok dengan kriteria.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
