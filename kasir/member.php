<?php
/**
 * CRUD Data Member - Read & Filter (Fitur 2)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role(['kasir', 'admin']);

$pageTitle = 'Manajemen Member / Pelanggan';

$search = trim($_GET['search'] ?? '');

$sql = "SELECT m.*, u.username, 
        (SELECT COUNT(*) FROM transaksi t WHERE t.id_member = m.id_member AND t.status = 'sewa') as sewa_aktif 
        FROM members m 
        LEFT JOIN users u ON m.id_user = u.id_user 
        WHERE 1=1";

if (!empty($search)) {
    $searchEsc = mysqli_real_escape_string($koneksi, $search);
    $sql .= " AND (m.nama_lengkap LIKE '%$searchEsc%' OR m.nomor_identitas LIKE '%$searchEsc%' OR m.no_telp LIKE '%$searchEsc%')";
}

$sql .= " ORDER BY m.id_member DESC";
$resultMember = mysqli_query($koneksi, $sql);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Manajemen Member Rental</h3>
        <p class="text-muted small mb-0">Kelola direktori pelanggan, verifikasi identitas, dan status keanggotaan aktif.</p>
    </div>
    <a href="member_tambah.php" class="btn btn-primary">+ Registrasi Member Baru</a>
</div>

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="member.php" class="row g-2 align-items-center">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="Cari nama pelanggan, nomor KTP/SIM, atau telepon..." value="<?= htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-secondary">Cari Member</button>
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
                        <th>Nomor Identitas</th>
                        <th>Nama Lengkap</th>
                        <th>Kontak Telepon</th>
                        <th>Alamat</th>
                        <th>Tanggal Daftar</th>
                        <th>Pinjaman Aktif</th>
                        <th>Status</th>
                        <th width="140" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultMember) > 0): ?>
                        <?php while ($m = mysqli_fetch_assoc($resultMember)): ?>
                            <tr>
                                <td class="fw-bold font-monospace"><?= htmlspecialchars($m['nomor_identitas']); ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($m['nama_lengkap']); ?></div>
                                    <?php if (!empty($m['username'])): ?>
                                        <small class="text-muted">Akun Web: @<?= htmlspecialchars($m['username']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($m['no_telp']); ?></td>
                                <td class="small text-muted" style="max-width: 200px;"><?= htmlspecialchars($m['alamat']); ?></td>
                                <td><?= format_tanggal_id($m['tanggal_daftar']); ?></td>
                                <td>
                                    <?php if ($m['sewa_aktif'] > 0): ?>
                                        <span class="badge bg-warning text-dark"><?= $m['sewa_aktif']; ?> Kaset Sedang Dipinjam</span>
                                    <?php else: ?>
                                        <span class="text-muted small">Tidak ada pinjaman</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($m['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="member_edit.php?id=<?= $m['id_member']; ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                    <a href="member_hapus.php?id=<?= $m['id_member']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menonaktifkan/menghapus member ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data member yang ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
