<?php
/**
 * CRUD Master DVD - Create (Tambah DVD)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('admin');

$pageTitle = 'Tambah Judul DVD';
$error = '';

$queryKat = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = strtoupper(trim($_POST['kode_dvd'] ?? ''));
    $judul = trim($_POST['judul'] ?? '');
    $idKat = (int)($_POST['id_kategori'] ?? 0);
    $tahun = (int)($_POST['tahun'] ?? date('Y'));
    $sutradara = trim($_POST['sutradara'] ?? '');
    $harga = (int)($_POST['harga_sewa'] ?? 5000);
    $stok = (int)($_POST['stok_total'] ?? 1);

    if (empty($kode) || empty($judul) || empty($sutradara) || $harga <= 0 || $stok <= 0) {
        $error = "Seluruh field bertanda bintang (*) wajib diisi dengan benar.";
    } else {
        // Cek duplikasi kode
        $cek = mysqli_query($koneksi, "SELECT id_dvd FROM dvd WHERE kode_dvd = '" . mysqli_real_escape_string($koneksi, $kode) . "'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Kode DVD '$kode' sudah terdaftar. Silakan gunakan kode unik lain.";
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO dvd (kode_dvd, judul, id_kategori, tahun, sutradara, harga_sewa, stok_total, stok_tersedia) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stokTersedia = $stok;
            mysqli_stmt_bind_param($stmt, "ssiisiii", $kode, $judul, $idKat, $tahun, $sutradara, $harga, $stok, $stokTersedia);
            
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash_sukses'] = "Judul DVD '$judul' ($kode) berhasil ditambahkan ke inventaris.";
                header("Location: dvd.php");
                exit();
            } else {
                $error = "Gagal menyimpan data DVD: " . mysqli_error($koneksi);
            }
        }
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold">Tambah Judul DVD Baru</h5>
                <a href="dvd.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Daftar</a>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="dvd_tambah.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kode DVD *</label>
                            <input type="text" name="kode_dvd" class="form-control" placeholder="Contoh: DVD-ACT-005" value="<?= htmlspecialchars($_POST['kode_dvd'] ?? ''); ?>" required>
                            <small class="text-muted">Kode pengenal unik untuk label cakram fisik.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori / Genre *</label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Genre --</option>
                                <?php mysqli_data_seek($queryKat, 0); while ($k = mysqli_fetch_assoc($queryKat)): ?>
                                    <option value="<?= $k['id_kategori']; ?>" <?= (isset($_POST['id_kategori']) && $_POST['id_kategori'] == $k['id_kategori']) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($k['nama_kategori']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Judul Film *</label>
                            <input type="text" name="judul" class="form-control" placeholder="Masukkan judul lengkap film..." value="<?= htmlspecialchars($_POST['judul'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Sutradara *</label>
                            <input type="text" name="sutradara" class="form-control" placeholder="Nama sutradara..." value="<?= htmlspecialchars($_POST['sutradara'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun Rilis *</label>
                            <input type="number" name="tahun" class="form-control" min="1950" max="<?= date('Y') + 2; ?>" value="<?= htmlspecialchars($_POST['tahun'] ?? date('Y')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tarif Sewa Per Hari (Rp) *</label>
                            <input type="number" name="harga_sewa" class="form-control" min="1000" step="500" value="<?= htmlspecialchars($_POST['harga_sewa'] ?? '5000'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jumlah Stok Fisik *</label>
                            <input type="number" name="stok_total" class="form-control" min="1" max="100" value="<?= htmlspecialchars($_POST['stok_total'] ?? '3'); ?>" required>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-end">
                        <a href="dvd.php" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-danger px-4">Simpan DVD Baru</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
