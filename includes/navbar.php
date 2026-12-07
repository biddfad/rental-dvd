<?php
/**
 * Dynamic Navbar Component - Cinematic Theme
 */
$role = $_SESSION['role'] ?? null;
$userName = $_SESSION['nama_lengkap'] ?? null;

$uri = $_SERVER['SCRIPT_NAME'] ?? '';
$inSubfolder = (strpos($uri, '/admin/') !== false || strpos($uri, '/kasir/') !== false || strpos($uri, '/member/') !== false);
$prefix = $inSubfolder ? '../' : '';
?>
<nav class="navbar navbar-expand-lg navbar-cinematic sticky-top">
    <div class="container-fluid px-lg-5 px-3">
        <a class="navbar-brand d-flex align-items-center" href="<?= $prefix; ?>index.php">
            <span class="red-dot me-2"></span>
            <span class="fw-bold tracking-wider">RENTAL<span class="text-danger">DVD</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 text-uppercase small" style="letter-spacing: 1px;">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $prefix; ?>index.php">Katalog Film</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $prefix; ?>index.php#rekomendasi">Top Rekomendasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $prefix; ?>index.php#sorotan">Sorotan Bioskop</a>
                </li>

                <?php if ($role === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link text-warning" href="<?= $prefix; ?>admin/dashboard.php">Dashboard Admin</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $prefix; ?>admin/dvd.php">Master DVD</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $prefix; ?>admin/kategori.php">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $prefix; ?>admin/users.php">RBAC User</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $prefix; ?>admin/laporan.php">Laporan</a></li>
                <?php elseif ($role === 'kasir'): ?>
                    <li class="nav-item"><a class="nav-link text-warning" href="<?= $prefix; ?>kasir/dashboard.php">Dashboard Kasir</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $prefix; ?>kasir/member.php">Member</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $prefix; ?>kasir/transaksi.php">Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link text-danger fw-bold" href="<?= $prefix; ?>kasir/transaksi_tambah.php">+ Sewa Baru</a></li>
                <?php elseif ($role === 'member'): ?>
                    <li class="nav-item"><a class="nav-link text-warning" href="<?= $prefix; ?>member/dashboard.php">Dashboard Member</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $prefix; ?>member/riwayat.php">Riwayat Pinjaman</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $prefix; ?>member/profil.php">Profil Saya</a></li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">
                <?php if ($role): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="me-2"><?= htmlspecialchars($userName); ?></span>
                            <?php if ($role === 'admin'): ?>
                                <span class="badge bg-danger">ADMIN</span>
                            <?php elseif ($role === 'kasir'): ?>
                                <span class="badge bg-warning text-dark">KASIR</span>
                            <?php else: ?>
                                <span class="badge bg-info text-dark">MEMBER</span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow border-secondary" aria-labelledby="userMenu">
                            <li><h6 class="dropdown-header">Akun: @<?= htmlspecialchars($_SESSION['username'] ?? ''); ?></h6></li>
                            <?php if ($role === 'admin'): ?>
                                <li><a class="dropdown-item" href="<?= $prefix; ?>admin/dashboard.php">Panel Admin</a></li>
                            <?php elseif ($role === 'kasir'): ?>
                                <li><a class="dropdown-item" href="<?= $prefix; ?>kasir/dashboard.php">Panel Kasir</a></li>
                            <?php elseif ($role === 'member'): ?>
                                <li><a class="dropdown-item" href="<?= $prefix; ?>member/profil.php">Profil Member</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li><a class="dropdown-item text-danger" href="<?= $prefix; ?>logout.php">Keluar (Logout)</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item me-2">
                        <a class="btn btn-cinematic-outline btn-sm" href="<?= $prefix; ?>login.php">Masuk (Login)</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-cinematic-red btn-sm" href="<?= $prefix; ?>login.php">Uji Akun Demo</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
