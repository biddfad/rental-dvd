<?php
/**
 * CRUD Master DVD - Read & Filter
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('admin');

$pageTitle = 'Master Data DVD & Stok';

$search = trim($_GET['search'] ?? '');
$kategoriId = (int)($_GET['kategori'] ?? 0);

$queryKat = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

$sql = "SELECT d.*, k.nama_kategori 
        FROM dvd d 
        LEFT JOIN kategori k ON d.id_kategori = k.id_kategori 
        WHERE 1=1";

if (!empty($search)) {
    $searchEsc = mysqli_real_escape_string($koneksi, $search);
    $sql .= " AND (d.judul LIKE '%$searchEsc%' OR d.kode_dvd LIKE '%$searchEsc%' OR d.sutradara LIKE '%$searchEsc%')";
}

if ($kategoriId > 0) {
    $sql .= " AND d.id_kategori = $kategoriId";
}

$sql .= " ORDER BY d.id_dvd DESC";
$resultDvd = mysqli_query($koneksi, $sql);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Manajemen Master DVD</h3>
        <p class="text-muted small mb-0">Kelola daftar kaset film, tarif sewa harian, dan ketersediaan stok fisik.</p>
    </div>
    <a href="dvd_tambah.php" class="btn btn-danger">+ Tambah Judul Baru</a>
</div>

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="dvd.php" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Cari kode, judul film, atau sutradara..." value="<?= htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="0">-- Seluruh Genre / Kategori --</option>
                    <?php while ($k = mysqli_fetch_assoc($queryKat)): ?>
                        <option value="<?= $k['id_kategori']; ?>" <?= ($kategoriId == $k['id_kategori']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($k['nama_kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter Data</button>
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
                        <th width="60">Poster</th>
                        <th width="110">Kode</th>
                        <th>Judul Film</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Sutradara</th>
                        <th>Tarif Sewa/Hari</th>
                        <th>Stok (Tersedia/Total)</th>
                        <th width="140" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultDvd) > 0): ?>
                        <?php while ($dvd = mysqli_fetch_assoc($resultDvd)): 
                            $posterImg = get_poster_url($dvd['poster']);
                        ?>
                            <tr>
                                <td>
                                    <img src="<?= htmlspecialchars($posterImg); ?>" alt="Poster" style="width: 40px; height: 58px; object-fit: cover; border-radius: 4px;" class="border border-secondary">
                                </td>
                                <td class="fw-bold font-monospace text-warning"><?= htmlspecialchars($dvd['kode_dvd']); ?></td>
                                <td class="fw-semibold text-white"><?= htmlspecialchars($dvd['judul']); ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($dvd['nama_kategori'] ?? '-'); ?></span></td>
                                <td><?= $dvd['tahun']; ?></td>
                                <td><?= htmlspecialchars($dvd['sutradara']); ?></td>
                                <td class="fw-bold text-danger"><?= format_rupiah($dvd['harga_sewa']); ?></td>
                                <td>
                                    <?php if ($dvd['stok_tersedia'] > 0): ?>
                                        <span class="badge bg-success"><?= $dvd['stok_tersedia']; ?></span> / <?= $dvd['stok_total']; ?> Unit
                                    <?php else: ?>
                                        <span class="badge bg-danger">0</span> / <?= $dvd['stok_total']; ?> (Habis)
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="dvd_edit.php?id=<?= $dvd['id_dvd']; ?>" class="btn btn-sm btn-outline-warning">Ubah</a>
                                    <a href="dvd_hapus.php?id=<?= $dvd['id_dvd']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus judul DVD ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data DVD yang cocok dengan filter.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
