<?php
/**
 * CRUD Master DVD - Update (Edit DVD)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('admin');

$pageTitle = 'Edit Data DVD';
$id = (int)($_GET['id'] ?? 0);
$error = '';

$query = mysqli_query($koneksi, "SELECT * FROM dvd WHERE id_dvd = $id LIMIT 1");
$dvd = mysqli_fetch_assoc($query);

if (!$dvd) {
    $_SESSION['flash_error'] = "Data DVD dengan ID $id tidak ditemukan.";
    header("Location: dvd.php");
    exit();
}

$queryKat = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = strtoupper(trim($_POST['kode_dvd'] ?? ''));
    $judul = trim($_POST['judul'] ?? '');
    $idKat = (int)($_POST['id_kategori'] ?? 0);
    $tahun = (int)($_POST['tahun'] ?? $dvd['tahun']);
    $sutradara = trim($_POST['sutradara'] ?? '');
    $harga = (int)($_POST['harga_sewa'] ?? 5000);
    $stokBaru = (int)($_POST['stok_total'] ?? $dvd['stok_total']);

    if (empty($kode) || empty($judul) || empty($sutradara) || $harga <= 0 || $stokBaru <= 0) {
        $error = "Seluruh field bertanda bintang (*) wajib diisi.";
    } else {
        // Cek duplikasi kode pada rekaman lain
        $cek = mysqli_query($koneksi, "SELECT id_dvd FROM dvd WHERE kode_dvd = '" . mysqli_real_escape_string($koneksi, $kode) . "' AND id_dvd != $id");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Kode DVD '$kode' telah digunakan oleh film lain.";
        } else {
            // Hitung selisih penyesuaian stok tersedia
            $selisihStok = $stokBaru - $dvd['stok_total'];
            $stokTersediaBaru = max(0, $dvd['stok_tersedia'] + $selisihStok);

            $stmt = mysqli_prepare($koneksi, "UPDATE dvd SET kode_dvd=?, judul=?, id_kategori=?, tahun=?, sutradara=?, harga_sewa=?, stok_total=?, stok_tersedia=? WHERE id_dvd=?");
            mysqli_stmt_bind_param($stmt, "ssiisiiii", $kode, $judul, $idKat, $tahun, $sutradara, $harga, $stokBaru, $stokTersediaBaru, $id);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash_sukses'] = "Data DVD '$judul' berhasil diperbarui.";
                header("Location: dvd.php");
                exit();
            } else {
                $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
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
                <h5 class="mb-0 fw-bold">Edit Data DVD: <?= htmlspecialchars($dvd['judul']); ?></h5>
                <a href="dvd.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="dvd_edit.php?id=<?= $id; ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kode DVD *</label>
                            <input type="text" name="kode_dvd" class="form-control" value="<?= htmlspecialchars($_POST['kode_dvd'] ?? $dvd['kode_dvd']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori / Genre *</label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Genre --</option>
                                <?php mysqli_data_seek($queryKat, 0); while ($k = mysqli_fetch_assoc($queryKat)): ?>
                                    <option value="<?= $k['id_kategori']; ?>" <?= ((isset($_POST['id_kategori']) ? $_POST['id_kategori'] : $dvd['id_kategori']) == $k['id_kategori']) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($k['nama_kategori']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Judul Film *</label>
                            <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($_POST['judul'] ?? $dvd['judul']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Sutradara *</label>
                            <input type="text" name="sutradara" class="form-control" value="<?= htmlspecialchars($_POST['sutradara'] ?? $dvd['sutradara']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun Rilis *</label>
                            <input type="number" name="tahun" class="form-control" value="<?= htmlspecialchars($_POST['tahun'] ?? $dvd['tahun']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tarif Sewa Per Hari (Rp) *</label>
                            <input type="number" name="harga_sewa" class="form-control" min="1000" step="500" value="<?= htmlspecialchars($_POST['harga_sewa'] ?? $dvd['harga_sewa']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jumlah Stok Fisik Total *</label>
                            <input type="number" name="stok_total" class="form-control" min="1" max="100" value="<?= htmlspecialchars($_POST['stok_total'] ?? $dvd['stok_total']); ?>" required>
                            <small class="text-muted">Stok tersedia saat ini: <?= $dvd['stok_tersedia']; ?> unit.</small>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-end">
                        <a href="dvd.php" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-warning px-4 fw-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
