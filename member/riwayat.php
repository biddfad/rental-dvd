<?php
/**
 * Riwayat Peminjaman Member
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('member');

$pageTitle = 'Riwayat Peminjaman Saya';

$userId = (int)$_SESSION['user_id'];
$qMember = mysqli_query($koneksi, "SELECT id_member FROM members WHERE id_user = $userId LIMIT 1");
$m = mysqli_fetch_assoc($qMember);
$idMember = $m['id_member'] ?? 0;

$sql = "SELECT t.*, 
        (SELECT COUNT(*) FROM transaksi_detail td WHERE td.id_transaksi = t.id_transaksi) as total_kaset 
        FROM transaksi t 
        WHERE t.id_member = $idMember 
        ORDER BY t.id_transaksi DESC";
$resultRiwayat = mysqli_query($koneksi, $sql);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Riwayat Peminjaman Kaset DVD</h3>
        <p class="text-muted small mb-0">Daftar transaksi penyewaan aktif, jatuh tempo pengembalian, dan riwayat arsip.</p>
    </div>
    <a href="katalog.php" class="btn btn-danger btn-sm">+ Pinjam Film Lain</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Trx</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Jatuh Tempo</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Jumlah Kaset</th>
                        <th>Biaya Sewa</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th width="120" class="text-center">Bukti Nota</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultRiwayat) > 0): ?>
                        <?php while ($r = mysqli_fetch_assoc($resultRiwayat)): 
                            $dendaInfo = ($r['status'] === 'sewa') ? hitung_denda_telat($r['tanggal_jatuh_tempo']) : ['hari_telat' => 0, 'denda' => $r['total_denda']];
                        ?>
                            <tr>
                                <td class="fw-bold font-monospace"><?= htmlspecialchars($r['kode_transaksi']); ?></td>
                                <td><?= format_tanggal_id($r['tanggal_sewa']); ?></td>
                                <td>
                                    <?= format_tanggal_id($r['tanggal_jatuh_tempo']); ?>
                                    <?php if ($r['status'] === 'sewa' && $dendaInfo['hari_telat'] > 0): ?>
                                        <div class="text-danger small fw-bold">Telat <?= $dendaInfo['hari_telat']; ?> hari</div>
                                    <?php endif; ?>
                                </td>
                                <td><?= format_tanggal_id($r['tanggal_kembali']); ?></td>
                                <td><span class="badge bg-secondary"><?= $r['total_kaset']; ?> Keping</span></td>
                                <td>
                                    <div class="fw-bold"><?= format_rupiah($r['total_biaya']); ?></div>
                                    <?php if (!empty($r['kode_voucher']) && $r['diskon'] > 0): ?>
                                        <small class="text-success d-block fw-semibold">Voucher: <?= htmlspecialchars($r['kode_voucher']); ?> (-<?= format_rupiah($r['diskon']); ?>)</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($r['status'] === 'sewa' && $dendaInfo['denda'] > 0): ?>
                                        <span class="text-danger fw-bold"><?= format_rupiah($dendaInfo['denda']); ?></span>
                                    <?php elseif ($r['total_denda'] > 0): ?>
                                        <span class="text-danger fw-bold"><?= format_rupiah($r['total_denda']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($r['status'] === 'sewa'): ?>
                                        <span class="badge bg-warning text-dark">Sedang Disewa</span>
                                    <?php elseif ($r['status'] === 'kembali'): ?>
                                        <span class="badge bg-success">Selesai Dikembalikan</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Batal</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="../kasir/cetak_struk.php?id=<?= $r['id_transaksi']; ?>" class="btn btn-sm btn-cinematic-outline" target="_blank">Lihat Struk</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Belum ada riwayat transaksi sewa yang tercatat.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
