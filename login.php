<?php
/**
 * Otentikasi Terpusat (Login) - Modern Cinematic Theme
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/rbac.php';

// Jika sudah login, langsung alihkan sesuai role
if (isset($_SESSION['user_id']) && !empty($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit();
    } elseif ($_SESSION['role'] === 'kasir') {
        header("Location: kasir/dashboard.php");
        exit();
    } else {
        header("Location: member/dashboard.php");
        exit();
    }
}

$error = '';
$usernameVal = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $usernameVal = $username;

    if (empty($username) || empty($password)) {
        $error = "Silakan isi nama pengguna (username) dan kata sandi.";
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id_user, username, password, nama_lengkap, role, status FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {
            if ($user['status'] !== 'aktif') {
                $error = "Akun Anda saat ini dinonaktifkan. Silakan hubungi Administrator.";
            } else {
                $passwordMatch = password_verify($password, $user['password']) || ($password === $user['password']);

                if ($passwordMatch) {
                    $_SESSION['user_id'] = $user['id_user'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['flash_sukses'] = "Selamat datang kembali, " . $user['nama_lengkap'] . "!";

                    if ($user['role'] === 'admin') {
                        header("Location: admin/dashboard.php");
                    } elseif ($user['role'] === 'kasir') {
                        header("Location: kasir/dashboard.php");
                    } else {
                        header("Location: member/dashboard.php");
                    }
                    exit();
                } else {
                    $error = "Kata sandi yang Anda masukkan tidak sesuai.";
                }
            }
        } else {
            $error = "Pengguna dengan username tersebut tidak ditemukan.";
        }
    }
}

$pageTitle = 'Masuk ke Sistem';
include_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center my-4">
    <div class="col-md-6 col-lg-5 col-xl-4">
        <div class="card shadow-2xl border-secondary border-opacity-25" style="background: rgba(20, 24, 36, 0.85); backdrop-filter: blur(20px);">
            <div class="card-header text-center py-4 border-secondary border-opacity-25">
                <div class="d-flex justify-content-center align-items-center mb-2">
                    <span class="red-dot me-2"></span>
                    <span class="fw-bold tracking-wider fs-5">RENTAL<span class="text-danger">DVD</span></span>
                </div>
                <h4 class="mb-0 fw-bold font-heading text-white">MASUK KE SISTEM</h4>
                <small class="text-muted">Pilih atau masukkan akun pengujian Anda</small>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small bg-danger bg-opacity-25 border-danger text-white" role="alert">
                        <?= htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php" id="loginForm">
                    <div class="mb-3">
                        <label for="username" class="form-label small fw-semibold text-white-50">Nama Pengguna (Username)</label>
                        <input type="text" name="username" id="username" class="form-control" placeholder="admin / kasir / member" value="<?= htmlspecialchars($usernameVal); ?>" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold text-white-50">Kata Sandi (Password)</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan kata sandi..." required>
                    </div>

                    <div class="d-grid mb-3 pt-2">
                        <button type="submit" class="btn btn-cinematic-red btn-lg fw-bold">Masuk Sekarang</button>
                    </div>
                </form>

                <hr class="border-secondary border-opacity-50 my-4">

                <div class="card bg-dark bg-opacity-50 border-secondary border-opacity-25 p-3">
                    <span class="text-uppercase small fw-bold text-center d-block text-danger mb-2" style="letter-spacing: 1px;">
                        AKUN DEMO PENILAIAN UAS (KLIK OTOMATIS)
                    </span>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-danger btn-sm text-start py-2" onclick="fillDemo('admin', 'admin123')">
                            <strong class="d-block text-white">1. Administrator (Super Admin)</strong>
                            <small class="text-white-50">admin / admin123 (Akses Penuh &amp; RBAC)</small>
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm text-start py-2" onclick="fillDemo('kasir', 'kasir123')">
                            <strong class="d-block text-white">2. Petugas Kasir (Operasional)</strong>
                            <small class="text-white-50">kasir / kasir123 (Sewa, Kembali, Struk)</small>
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm text-start py-2" onclick="fillDemo('member', 'member123')">
                            <strong class="d-block text-white">3. Pelanggan (Member)</strong>
                            <small class="text-white-50">member / member123 (Katalog &amp; Riwayat)</small>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent text-center py-3 border-secondary border-opacity-25">
                <a href="index.php" class="text-decoration-none text-muted small">&larr; Kembali ke Katalog Utama</a>
            </div>
        </div>
    </div>
</div>

<script>
function fillDemo(username, password) {
    document.getElementById('username').value = username;
    document.getElementById('password').value = password;
    document.getElementById('loginForm').submit();
}
</script>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
