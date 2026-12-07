<?php
/**
 * Katalog DVD Member - Modern Cinematic Theme
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('member');

$pageTitle = 'Katalog Koleksi Film';

$search = trim($_GET['search'] ?? '');
$kategoriId = (int)($_GET['kategori'] ?? 0);

$queryKategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

$sql = "SELECT d.*, k.nama_kategori 
        FROM dvd d 
        LEFT JOIN kategori k ON d.id_kategori = k.id_kategori 
        WHERE 1=1";

if (!empty($search)) {
    $searchEsc = mysqli_real_escape_string($koneksi, $search);
    $sql .= " AND (d.judul LIKE '%$searchEsc%' OR d.sutradara LIKE '%$searchEsc%' OR d.kode_dvd LIKE '%$searchEsc%')";
}

if ($kategoriId > 0) {
    $sql .= " AND d.id_kategori = $kategoriId";
}

$sql .= " ORDER BY d.id_dvd DESC";
$resultDvd = mysqli_query($koneksi, $sql);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <span class="text-danger small fw-bold text-uppercase" style="letter-spacing: 2px;">KATALOG PENYEWAAN</span>
        <h2 class="fw-bold font-heading mb-0 text-white">KOLEKSI FILM MANCANEGARA</h2>
        <p class="text-muted small mb-0">Tersedia lebih dari 130+ judul film blockbuster Hollywood, film Korea peraih penghargaan, dan anime Jepang.</p>
    </div>
    <a href="dashboard.php" class="btn btn-cinematic-outline btn-sm">&larr; Kembali ke Dashboard</a>
</div>

<!-- Filter Card -->
<div class="card mb-4" style="background: rgba(20, 24, 36, 0.7); backdrop-filter: blur(10px);">
    <div class="card-body p-3">
        <form method="GET" action="katalog.php" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Cari judul film, sutradara, atau kode..." value="<?= htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="0">-- Seluruh Genre / Kategori --</option>
                    <?php while ($kat = mysqli_fetch_assoc($queryKategori)): ?>
                        <option value="<?= $kat['id_kategori']; ?>" <?= ($kategoriId == $kat['id_kategori']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($kat['nama_kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-cinematic-red">Filter Film</button>
            </div>
        </form>
    </div>
</div>

<!-- Grid Poster Film -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
    <?php if (mysqli_num_rows($resultDvd) > 0): ?>
        <?php while ($dvd = mysqli_fetch_assoc($resultDvd)): 
            $posterUrl = get_poster_url($dvd['poster']);
        ?>
            <div class="col">
                <div class="poster-card h-100 d-flex flex-column">
                    <div class="poster-img-wrapper">
                        <img src="<?= htmlspecialchars($posterUrl); ?>" alt="<?= htmlspecialchars($dvd['judul']); ?>" onerror="this.src='../assets/images/movie_placeholder.svg'">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 border border-secondary font-monospace" style="font-size: 0.75rem;">
                                <?= htmlspecialchars($dvd['kode_dvd']); ?>
                            </span>
                        </div>
                        <div class="poster-overlay">
                            <span class="badge bg-danger text-uppercase mb-1" style="font-size: 0.7rem;">
                                <?= htmlspecialchars($dvd['nama_kategori'] ?? 'Umum'); ?>
                            </span>
                            <h5 class="fw-bold text-white mb-1 font-heading"><?= htmlspecialchars($dvd['judul']); ?></h5>
                            <div class="text-white-50 small mb-2">Tahun: <?= $dvd['tahun']; ?> | Sutradara: <?= htmlspecialchars($dvd['sutradara']); ?></div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-danger"><?= format_rupiah($dvd['harga_sewa']); ?>/hari</span>
                                <?php if ($dvd['stok_tersedia'] > 0): ?>
                                    <span class="badge bg-success bg-opacity-75">Tersedia: <?= $dvd['stok_tersedia']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-75">Habis Disewa</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 bg-dark border-top border-secondary border-opacity-25 mt-auto">
                        <a href="sewa_dvd.php?id=<?= $dvd['id_dvd']; ?>" class="btn btn-cinematic-red btn-sm w-100 <?= ($dvd['stok_tersedia'] <= 0) ? 'disabled' : ''; ?>">
                            <?= ($dvd['stok_tersedia'] > 0) ? 'Pinjam Sekarang' : 'Stok Sedang Habis'; ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-dark text-center py-5 border-secondary">
                <h5 class="fw-bold">Tidak ada film yang cocok dengan filter pencarian.</h5>
                <p class="text-muted small mb-0">Silakan gunakan kata kunci pencarian atau kategori lain.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
