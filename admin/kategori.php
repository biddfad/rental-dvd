<?php
/**
 * CRUD Kategori Genre Film
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('admin');

$pageTitle = 'Kelola Kategori Genre';
$editMode = false;
$editId = (int)($_GET['edit'] ?? 0);
$editKat = null;

// Hapus Kategori
if (isset($_GET['hapus'])) {
    $hapusId = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori = $hapusId");
    $_SESSION['flash_sukses'] = "Kategori berhasil dihapus.";
    header("Location: kategori.php");
    exit();
}

// Ambil data untuk mode edit
if ($editId > 0) {
    $qEdit = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori = $editId");
    if ($editKat = mysqli_fetch_assoc($qEdit)) {
        $editMode = true;
    }
}

// Proses Simpan / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $idPost = (int)($_POST['id_kategori'] ?? 0);

    if (empty($nama)) {
        $_SESSION['flash_error'] = "Nama kategori tidak boleh kosong.";
    } else {
        if ($idPost > 0) {
            $stmt = mysqli_prepare($koneksi, "UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $deskripsi, $idPost);
            mysqli_stmt_execute($stmt);
            $_SESSION['flash_sukses'] = "Kategori '$nama' berhasil diperbarui.";
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $nama, $deskripsi);
            mysqli_stmt_execute($stmt);
            $_SESSION['flash_sukses'] = "Kategori baru '$nama' berhasil ditambahkan.";
        }
        header("Location: kategori.php");
        exit();
    }
}

// Daftar Kategori beserta jumlah DVD
$sqlList = "SELECT k.*, COUNT(d.id_dvd) as total_dvd 
            FROM kategori k 
            LEFT JOIN dvd d ON k.id_kategori = d.id_kategori 
            GROUP BY k.id_kategori 
            ORDER BY k.nama_kategori ASC";
$resultList = mysqli_query($koneksi, $sqlList);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-bold"><?= $editMode ? 'Ubah Kategori' : 'Tambah Kategori Baru'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="kategori.php">
                    <?php if ($editMode): ?>
                        <input type="hidden" name="id_kategori" value="<?= $editKat['id_kategori']; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Genre / Kategori *</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Thriller" value="<?= htmlspecialchars($editMode ? $editKat['nama_kategori'] : ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Keterangan tema film..."><?= htmlspecialchars($editMode ? $editKat['deskripsi'] : ''); ?></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn <?= $editMode ? 'btn-warning' : 'btn-danger'; ?>">
                            <?= $editMode ? 'Simpan Perubahan' : 'Tambah Kategori'; ?>
                        </button>
                        <?php if ($editMode): ?>
                            <a href="kategori.php" class="btn btn-outline-secondary btn-sm">Batal Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-bold">Daftar Kategori Film</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Jumlah Koleksi DVD</th>
                                <th width="140" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($resultList) > 0): ?>
                                <?php while ($kat = mysqli_fetch_assoc($resultList)): ?>
                                    <tr>
                                        <td class="fw-bold"><?= htmlspecialchars($kat['nama_kategori']); ?></td>
                                        <td class="small text-muted"><?= htmlspecialchars($kat['deskripsi'] ?? '-'); ?></td>
                                        <td><span class="badge bg-secondary"><?= $kat['total_dvd']; ?> Judul</span></td>
                                        <td class="text-center">
                                            <a href="kategori.php?edit=<?= $kat['id_kategori']; ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                            <a href="kategori.php?hapus=<?= $kat['id_kategori']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kategori ini? Kategori film terkait akan menjadi tak terkategori.');">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada kategori yang ditambahkan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
