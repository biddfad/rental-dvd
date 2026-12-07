<?php
/**
 * CRUD Data Member - Create (Tambah Member Baru)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role(['kasir', 'admin']);

$pageTitle = 'Registrasi Member Baru';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nomor_identitas'] ?? '');
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $telp = trim($_POST['no_telp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $tglDaftar = $_POST['tanggal_daftar'] ?? date('Y-m-d');
    $buatAkun = isset($_POST['buat_akun']);
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '123456');

    if (empty($nik) || empty($nama) || empty($telp) || empty($alamat)) {
        $error = "Seluruh field bertanda bintang (*) wajib diisi.";
    } else {
        // Cek duplikasi NIK
        $cekNik = mysqli_query($koneksi, "SELECT id_member FROM members WHERE nomor_identitas = '" . mysqli_real_escape_string($koneksi, $nik) . "'");
        if (mysqli_num_rows($cekNik) > 0) {
            $error = "Nomor identitas '$nik' telah terdaftar.";
        } else {
            $idUserBaru = null;

            // Jika dibuatkan akun web untuk login member
            if ($buatAkun && !empty($username)) {
                $cekUser = mysqli_query($koneksi, "SELECT id_user FROM users WHERE username = '" . mysqli_real_escape_string($koneksi, $username) . "'");
                if (mysqli_num_rows($cekUser) > 0) {
                    $error = "Username '$username' telah digunakan pengguna lain.";
                } else {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmtUser = mysqli_prepare($koneksi, "INSERT INTO users (username, password, nama_lengkap, role, status) VALUES (?, ?, ?, 'member', 'aktif')");
                    mysqli_stmt_bind_param($stmtUser, "sss", $username, $hash, $nama);
                    mysqli_stmt_execute($stmtUser);
                    $idUserBaru = mysqli_insert_id($koneksi);
                }
            }

            if (empty($error)) {
                $stmtMember = mysqli_prepare($koneksi, "INSERT INTO members (id_user, nomor_identitas, nama_lengkap, no_telp, alamat, tanggal_daftar, status) VALUES (?, ?, ?, ?, ?, ?, 'aktif')");
                mysqli_stmt_bind_param($stmtMember, "isssss", $idUserBaru, $nik, $nama, $telp, $alamat, $tglDaftar);

                if (mysqli_stmt_execute($stmtMember)) {
                    $_SESSION['flash_sukses'] = "Member baru '$nama' berhasil didaftarkan.";
                    header("Location: member.php");
                    exit();
                } else {
                    $error = "Gagal menyimpan data member: " . mysqli_error($koneksi);
                }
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
                <h5 class="mb-0 fw-bold">Registrasi Member Rental Baru</h5>
                <a href="member.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="member_tambah.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor Identitas (KTP / SIM) *</label>
                            <input type="text" name="nomor_identitas" class="form-control" placeholder="Contoh: 3171012304950001" value="<?= htmlspecialchars($_POST['nomor_identitas'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Pendaftaran *</label>
                            <input type="date" name="tanggal_daftar" class="form-control" value="<?= htmlspecialchars($_POST['tanggal_daftar'] ?? date('Y-m-d')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap Member *</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap pelanggan..." value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor WhatsApp / HP *</label>
                            <input type="text" name="no_telp" class="form-control" placeholder="Contoh: 081234567890" value="<?= htmlspecialchars($_POST['no_telp'] ?? ''); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat Domisili *</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap tempat tinggal pelanggan..." required><?= htmlspecialchars($_POST['alamat'] ?? ''); ?></textarea>
                        </div>
                    </div>

                    <div class="card bg-light border-0 mt-4 p-3">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="buat_akun" id="buatAkun" value="1" onchange="toggleAkunFields(this.checked)">
                            <label class="form-check-label fw-semibold text-dark" for="buatAkun">
                                Buatkan Akun Login Web Mandiri untuk Member Ini (Role: Member)
                            </label>
                        </div>
                        <div id="akunFields" class="row g-2" style="display: none;">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Username Login</label>
                                <input type="text" name="username" class="form-control form-control-sm" placeholder="Contoh: budi_santoso">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Password Awal</label>
                                <input type="password" name="password" class="form-control form-control-sm" placeholder="Default: 123456" value="123456">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-end">
                        <a href="member.php" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Daftarkan Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleAkunFields(checked) {
    document.getElementById('akunFields').style.display = checked ? 'flex' : 'none';
}
</script>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
