<?php
/**
 * Profil Member & Ganti Password
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('member');

$pageTitle = 'Profil Saya';
$userId = (int)$_SESSION['user_id'];
$error = '';

$qMember = mysqli_query($koneksi, "SELECT m.*, u.username FROM members m JOIN users u ON m.id_user = u.id_user WHERE m.id_user = $userId LIMIT 1");
$member = mysqli_fetch_assoc($qMember);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $telp = trim($_POST['no_telp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $passBaru = trim($_POST['password_baru'] ?? '');

    if (empty($nama) || empty($telp) || empty($alamat)) {
        $error = "Nama, telepon, dan alamat wajib diisi.";
    } else {
        mysqli_begin_transaction($koneksi);
        try {
            // Update tabel members
            $stmtM = mysqli_prepare($koneksi, "UPDATE members SET nama_lengkap = ?, no_telp = ?, alamat = ? WHERE id_member = ?");
            mysqli_stmt_bind_param($stmtM, "sssi", $nama, $telp, $alamat, $member['id_member']);
            mysqli_stmt_execute($stmtM);

            // Update tabel users
            if (!empty($passBaru)) {
                $hash = password_hash($passBaru, PASSWORD_BCRYPT);
                $stmtU = mysqli_prepare($koneksi, "UPDATE users SET nama_lengkap = ?, password = ? WHERE id_user = ?");
                mysqli_stmt_bind_param($stmtU, "ssi", $nama, $hash, $userId);
            } else {
                $stmtU = mysqli_prepare($koneksi, "UPDATE users SET nama_lengkap = ? WHERE id_user = ?");
                mysqli_stmt_bind_param($stmtU, "si", $nama, $userId);
            }
            mysqli_stmt_execute($stmtU);

            mysqli_commit($koneksi);
            $_SESSION['nama_lengkap'] = $nama;
            $_SESSION['flash_sukses'] = "Profil dan informasi akun Anda berhasil diperbarui.";
            header("Location: profil.php");
            exit();
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $error = "Gagal memperbarui profil: " . $e->getMessage();
        }
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm border border-secondary border-opacity-25">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-bold font-heading text-white">Informasi Profil Member</h5>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="profil.php">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor Identitas (KTP/SIM)</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($member['nomor_identitas']); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Username Akun</label>
                            <input type="text" class="form-control" value="@<?= htmlspecialchars($member['username']); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap *</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($member['nama_lengkap']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor WhatsApp / HP *</label>
                            <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($member['no_telp']); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat Domisili *</label>
                            <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($member['alamat']); ?></textarea>
                        </div>
                    </div>

                    <div class="card bg-surface border border-secondary border-opacity-50 p-3 mb-4" style="background: rgba(255,255,255,0.02);">
                        <h6 class="fw-bold mb-2 text-white">Ganti Kata Sandi (Opsional)</h6>
                        <label class="form-label small text-muted">Biarkan kosong jika tidak ingin mengubah kata sandi login Anda.</label>
                        <input type="password" name="password_baru" class="form-control" placeholder="Masukkan kata sandi baru...">
                    </div>

                    <div class="text-end">
                        <a href="dashboard.php" class="btn btn-cinematic-outline me-2">Kembali ke Dashboard</a>
                        <button type="submit" class="btn btn-cinematic-red px-4 fw-semibold">Simpan Perubahan Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
