<?php
/**
 * CRUD Pengguna Sistem & RBAC Management
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('admin');

$pageTitle = 'Manajemen Pengguna & RBAC';

// Hapus User
if (isset($_GET['hapus'])) {
    $hapusId = (int)$_GET['hapus'];
    if ($hapusId === (int)$_SESSION['user_id']) {
        $_SESSION['flash_error'] = "Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.";
    } else {
        mysqli_query($koneksi, "DELETE FROM users WHERE id_user = $hapusId");
        $_SESSION['flash_sukses'] = "Pengguna berhasil dihapus dari sistem.";
    }
    header("Location: users.php");
    exit();
}

// Tambah / Update Pengguna
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUser = (int)($_POST['id_user'] ?? 0);
    $username = strtolower(trim($_POST['username'] ?? ''));
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $role = $_POST['role'] ?? 'kasir';
    $status = $_POST['status'] ?? 'aktif';
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($nama)) {
        $_SESSION['flash_error'] = "Username dan Nama Lengkap wajib diisi.";
    } else {
        if ($idUser > 0) {
            // Update
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = mysqli_prepare($koneksi, "UPDATE users SET username=?, nama_lengkap=?, role=?, status=?, password=? WHERE id_user=?");
                mysqli_stmt_bind_param($stmt, "sssssi", $username, $nama, $role, $status, $hash, $idUser);
            } else {
                $stmt = mysqli_prepare($koneksi, "UPDATE users SET username=?, nama_lengkap=?, role=?, status=? WHERE id_user=?");
                mysqli_stmt_bind_param($stmt, "ssssi", $username, $nama, $role, $status, $idUser);
            }
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash_sukses'] = "Data pengguna '$username' berhasil diperbarui.";
            } else {
                $_SESSION['flash_error'] = "Gagal memperbarui pengguna: " . mysqli_error($koneksi);
            }
        } else {
            // Create
            if (empty($password)) {
                $password = '123456';
            }
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $cek = mysqli_query($koneksi, "SELECT id_user FROM users WHERE username = '" . mysqli_real_escape_string($koneksi, $username) . "'");
            if (mysqli_num_rows($cek) > 0) {
                $_SESSION['flash_error'] = "Username '$username' sudah terdaftar.";
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password, nama_lengkap, role, status) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sssss", $username, $hash, $nama, $role, $status);
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['flash_sukses'] = "Pengguna baru '$username' dengan role '$role' berhasil ditambahkan.";
                } else {
                    $_SESSION['flash_error'] = "Gagal menambahkan pengguna: " . mysqli_error($koneksi);
                }
            }
        }
        header("Location: users.php");
        exit();
    }
}

$editId = (int)($_GET['edit'] ?? 0);
$editUser = null;
if ($editId > 0) {
    $qUser = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = $editId");
    $editUser = mysqli_fetch_assoc($qUser);
}

$resultUsers = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id_user ASC");

include_once __DIR__ . '/../includes/header.php';
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-bold"><?= $editUser ? 'Ubah Pengguna & Role' : 'Tambah Pengguna Baru'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="users.php">
                    <?php if ($editUser): ?>
                        <input type="hidden" name="id_user" value="<?= $editUser['id_user']; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap *</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap..." value="<?= htmlspecialchars($editUser['nama_lengkap'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username *</label>
                        <input type="text" name="username" class="form-control" placeholder="username..." value="<?= htmlspecialchars($editUser['username'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi <?= $editUser ? '(Kosongkan jika tidak diganti)' : '*'; ?></label>
                        <input type="password" name="password" class="form-control" placeholder="<?= $editUser ? 'Kosongkan jika tetap' : 'Password baru...'; ?>" <?= $editUser ? '' : 'required'; ?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role Pengguna (RBAC) *</label>
                        <select name="role" class="form-select" required>
                            <option value="admin" <?= (($editUser['role'] ?? '') === 'admin') ? 'selected' : ''; ?>>Administrator (Super Admin)</option>
                            <option value="kasir" <?= (($editUser['role'] ?? '') === 'kasir') ? 'selected' : ''; ?>>Petugas Kasir (Operasional)</option>
                            <option value="member" <?= (($editUser['role'] ?? '') === 'member') ? 'selected' : ''; ?>>Member / Pelanggan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Akun *</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" <?= (($editUser['status'] ?? '') === 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="nonaktif" <?= (($editUser['status'] ?? '') === 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn <?= $editUser ? 'btn-warning' : 'btn-danger'; ?>">
                            <?= $editUser ? 'Simpan Perubahan' : 'Buat Pengguna Baru'; ?>
                        </button>
                        <?php if ($editUser): ?>
                            <a href="users.php" class="btn btn-outline-secondary btn-sm">Batal Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-bold">Daftar Akun Pengguna & Hak Akses (RBAC)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th width="140" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($u = mysqli_fetch_assoc($resultUsers)): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($u['nama_lengkap']); ?></div>
                                        <small class="text-muted">@<?= htmlspecialchars($u['username']); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($u['role'] === 'admin'): ?>
                                            <span class="badge bg-danger">ADMIN</span>
                                        <?php elseif ($u['role'] === 'kasir'): ?>
                                            <span class="badge bg-warning text-dark">KASIR</span>
                                        <?php else: ?>
                                            <span class="badge bg-info text-dark">MEMBER</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($u['status'] === 'aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small"><?= substr($u['created_at'], 0, 10); ?></td>
                                    <td class="text-center">
                                        <a href="users.php?edit=<?= $u['id_user']; ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                        <?php if ($u['id_user'] != $_SESSION['user_id']): ?>
                                            <a href="users.php?hapus=<?= $u['id_user']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus akun ini?');">Hapus</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
