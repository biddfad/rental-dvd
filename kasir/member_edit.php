<?php
/**
 * CRUD Data Member - Update (Edit Member)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role(['kasir', 'admin']);

$pageTitle = 'Edit Data Member';
$id = (int)($_GET['id'] ?? 0);
$error = '';

$query = mysqli_query($koneksi, "SELECT * FROM members WHERE id_member = $id LIMIT 1");
$member = mysqli_fetch_assoc($query);

if (!$member) {
    $_SESSION['flash_error'] = "Data member tidak ditemukan.";
    header("Location: member.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nomor_identitas'] ?? '');
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $telp = trim($_POST['no_telp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $status = $_POST['status'] ?? 'aktif';

    if (empty($nik) || empty($nama) || empty($telp) || empty($alamat)) {
        $error = "Seluruh field bertanda bintang (*) wajib diisi.";
    } else {
        // Cek duplikasi NIK selain id ini
        $cekNik = mysqli_query($koneksi, "SELECT id_member FROM members WHERE nomor_identitas = '" . mysqli_real_escape_string($koneksi, $nik) . "' AND id_member != $id");
        if (mysqli_num_rows($cekNik) > 0) {
            $error = "Nomor identitas '$nik' telah digunakan oleh member lain.";
        } else {
            $stmt = mysqli_prepare($koneksi, "UPDATE members SET nomor_identitas=?, nama_lengkap=?, no_telp=?, alamat=?, status=? WHERE id_member=?");
            mysqli_stmt_bind_param($stmt, "sssssi", $nik, $nama, $telp, $alamat, $status, $id);

            if (mysqli_stmt_execute($stmt)) {
                // Jika memiliki relasi id_user, update nama juga di users
                if (!empty($member['id_user'])) {
                    mysqli_query($koneksi, "UPDATE users SET nama_lengkap = '" . mysqli_real_escape_string($koneksi, $nama) . "', status = '$status' WHERE id_user = " . (int)$member['id_user']);
                }

                $_SESSION['flash_sukses'] = "Data member '$nama' berhasil diperbarui.";
                header("Location: member.php");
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
                <h5 class="mb-0 fw-bold">Edit Data Member: <?= htmlspecialchars($member['nama_lengkap']); ?></h5>
                <a href="member.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="member_edit.php?id=<?= $id; ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor Identitas (KTP / SIM) *</label>
                            <input type="text" name="nomor_identitas" class="form-control" value="<?= htmlspecialchars($_POST['nomor_identitas'] ?? $member['nomor_identitas']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Keanggotaan *</label>
                            <select name="status" class="form-select" required>
                                <option value="aktif" <?= (($member['status'] ?? '') === 'aktif') ? 'selected' : ''; ?>>Aktif (Dapat Meminjam)</option>
                                <option value="nonaktif" <?= (($member['status'] ?? '') === 'nonaktif') ? 'selected' : ''; ?>>Nonaktif (Ditangguhkan)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap Member *</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? $member['nama_lengkap']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor WhatsApp / HP *</label>
                            <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($_POST['no_telp'] ?? $member['no_telp']); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat Domisili *</label>
                            <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($_POST['alamat'] ?? $member['alamat']); ?></textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-end">
                        <a href="member.php" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-warning px-4 fw-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
