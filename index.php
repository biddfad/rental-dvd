<?php
/**
 * Landing Page & Katalog Publik - Modern Cinematic Theme
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/rbac.php';

$pageTitle = 'Katalog Film & Rental DVD';

// Filter Pencarian & Kategori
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

// Query 4 Film Top Rekomendasi
$sqlTop4 = "SELECT d.*, k.nama_kategori 
            FROM dvd d 
            LEFT JOIN kategori k ON d.id_kategori = k.id_kategori 
            ORDER BY d.harga_sewa DESC, d.id_dvd ASC LIMIT 4";
$resultTop4 = mysqli_query($koneksi, $sqlTop4);

include_once __DIR__ . '/includes/header.php';
?>

<!-- ========================================== -->
<!-- 1. HERO SECTION SINEMATIK (GAYA DRAFT) -->
<!-- ========================================== -->
<section class="hero-cinematic position-relative text-white mb-5 rounded-4 overflow-hidden" style="
    background: linear-gradient(180deg, rgba(8,9,13,0.35) 0%, rgba(8,9,13,0.75) 60%, #08090d 100%), url('assets/images/hero_backdrop.jpg') center/cover no-repeat;
    min-height: 85vh;
    padding: 3.5rem 2.5rem 2.5rem 2.5rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border: 1px solid rgba(255, 255, 255, 0.08);
">
    <!-- Top Micro Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-white border-opacity-10">
        <div class="d-flex align-items-center">
            <span class="red-dot me-2"></span>
            <span class="text-uppercase small fw-bold tracking-wider" style="letter-spacing: 2px;">CINEMA EXPERIENCE</span>
        </div>
        <div class="d-none d-md-flex gap-4 text-uppercase small text-white-50" style="letter-spacing: 1.5px; font-size: 0.8rem;">
            <span>BLOCKBUSTER</span>
            <span>SCI-FI</span>
            <span>ANIME</span>
            <span>HORROR</span>
        </div>
    </div>

    <!-- Main Typographic Header & Slide Number -->
    <div class="row align-items-center my-auto py-4">
        <div class="col-lg-10">
            <h1 class="display-1 fw-black text-uppercase mb-2 font-heading" style="font-size: clamp(3rem, 8vw, 6.5rem); font-weight: 900; line-height: 0.95; letter-spacing: -2px;">
                RENTAL<br>
                <span class="text-white" style="letter-spacing: 1px;">CINEMA</span>
            </h1>
            <p class="lead text-white-50 mt-3 mb-4" style="max-width: 620px; font-size: 1.15rem; line-height: 1.6;">
                Nikmati pengalaman menonton film bioskop legendaris di rumah dengan koleksi kaset DVD original terlengkap, sistem booking instan, dan layanan ramah pelanggan.
            </p>
            <div class="d-flex gap-3 align-items-center flex-wrap">
                <a href="#katalog" class="btn btn-cinematic-red btn-lg px-4 py-3 fw-bold">Jelajahi Koleksi Film</a>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="btn btn-cinematic-outline btn-lg px-4 py-3">Masuk / Akun Demo</a>
                <?php else: ?>
                    <a href="<?= $_SESSION['role']; ?>/dashboard.php" class="btn btn-cinematic-outline btn-lg px-4 py-3">Buka Panel Saya</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Slide Indicator (Right Side) -->
        <div class="col-lg-2 d-none d-lg-block text-end font-monospace">
            <div class="text-white-50 small mb-1">01</div>
            <div class="text-white-50 small mb-1">02</div>
            <div class="d-flex align-items-center justify-content-end text-white fw-bold fs-3 my-1">
                <span>03</span>
                <span class="ms-2" style="display:inline-block; width: 35px; height: 2px; background: #e50914;"></span>
            </div>
            <div class="text-white-50 small mb-1">04</div>
            <div class="text-white-50 small">05</div>
        </div>
    </div>

    <!-- Bottom Feature Snippets & Swipe Indicator -->
    <div class="pt-4 border-top border-white border-opacity-10">
        <div class="row g-4 text-white-50" style="font-size: 0.85rem;">
            <div class="col-md-3">
                <span class="text-white fw-bold d-block text-uppercase mb-1 tracking-wider">Koleksi Terverifikasi</span>
                <p class="mb-0">Ratusan keping cakram DVD original terawat dari berbagai genre sinema global.</p>
            </div>
            <div class="col-md-3">
                <span class="text-white fw-bold d-block text-uppercase mb-1 tracking-wider">Tarif Terjangkau</span>
                <p class="mb-0">Sewa harian mulai dari Rp 5.000 dengan perhitungan denda transparan.</p>
            </div>
            <div class="col-md-3">
                <span class="text-white fw-bold d-block text-uppercase mb-1 tracking-wider">Multi-Role RBAC</span>
                <p class="mb-0">Sistem keamanan multi-level terisolasi untuk Admin, Kasir, dan Pelanggan.</p>
            </div>
            <div class="col-md-3 d-flex flex-column justify-content-end align-items-md-end">
                <a href="#rekomendasi" class="text-white text-decoration-none fw-bold small text-uppercase" style="letter-spacing: 2px;">
                    JELAJAHI REKOMENDASI &gt;&gt;
                </a>
                <div class="mt-2 w-100" style="height: 2px; background: linear-gradient(90deg, #e50914 0%, rgba(229,9,20,0.1) 100%);"></div>
            </div>
        </div>
    </div>
</section>


<!-- ========================================== -->
<!-- 2. SECTION TOP 4 REKOMENDASI (GAYA DRAFT) -->
<!-- ========================================== -->
<section class="mb-5 py-4" id="rekomendasi">
    <div class="text-center mb-5">
        <span class="text-uppercase text-danger fw-bold small tracking-widest" style="letter-spacing: 2.5px;">KOLEKSI PILIHAN UTAMA</span>
        <h2 class="display-6 fw-bold text-uppercase mt-1 font-heading">FILM TERPOPULER MINGGU INI</h2>
        <p class="text-muted small mx-auto" style="max-width: 500px;">Pilihan film dengan rating tertinggi yang paling banyak disewa oleh para penikmat sinema.</p>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <?php 
        $ranks = ['1st Place', '2nd Place', '3rd Place', '4th Place'];
        $i = 0;
        while ($top = mysqli_fetch_assoc($resultTop4)): 
            $rankText = $ranks[$i++] ?? 'Top Pick';
            $posterPath = get_poster_url($top['poster']);
        ?>
            <div class="col">
                <div class="poster-card h-100 d-flex flex-column">
                    <div class="poster-img-wrapper">
                        <img src="<?= htmlspecialchars($posterPath); ?>" alt="<?= htmlspecialchars($top['judul']); ?>" onerror="this.src='assets/images/movie_placeholder.svg'">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-danger text-uppercase fw-bold px-2 py-1" style="letter-spacing: 1px; font-size: 0.75rem;">
                                <?= $rankText; ?>
                            </span>
                        </div>
                        <div class="poster-overlay">
                            <span class="badge bg-dark bg-opacity-75 text-white border border-secondary mb-1">
                                <?= htmlspecialchars($top['nama_kategori'] ?? 'Populer'); ?>
                            </span>
                            <h5 class="fw-bold text-white mb-1 font-heading"><?= htmlspecialchars($top['judul']); ?></h5>
                            <div class="text-white-50 small mb-2">Tahun: <?= $top['tahun']; ?> | Sutradara: <?= htmlspecialchars($top['sutradara']); ?></div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-danger"><?= format_rupiah($top['harga_sewa']); ?>/hari</span>
                                <?php if ($top['stok_tersedia'] > 0): ?>
                                    <span class="badge bg-success bg-opacity-75">Stok: <?= $top['stok_tersedia']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-75">Disewa</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 bg-dark border-top border-secondary border-opacity-25 mt-auto">
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'member'): ?>
                            <a href="member/sewa_dvd.php?id=<?= $top['id_dvd']; ?>" class="btn btn-cinematic-red btn-sm w-100 <?= ($top['stok_tersedia'] <= 0) ? 'disabled' : ''; ?>">
                                <?= ($top['stok_tersedia'] > 0) ? 'Pinjam Sekarang' : 'Stok Kosong'; ?>
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-cinematic-outline btn-sm w-100">
                                Login untuk Sewa
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>


<!-- ========================================== -->
<!-- 3. SECTION SPOTLIGHT CINEMA (GAYA DRAFT) -->
<!-- ========================================== -->
<section class="mb-5 py-5 px-4 px-md-5 rounded-4 position-relative overflow-hidden" id="sorotan" style="
    background: radial-gradient(circle at 80% 20%, rgba(229,9,20,0.15) 0%, rgba(15,18,26,0.95) 70%), #0d1017;
    border: 1px solid var(--border-color);
">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <span class="text-uppercase text-danger fw-bold small tracking-widest" style="letter-spacing: 2px;">BIOSKOP PRIBADI DI RUMAH</span>
            <h2 class="display-5 fw-bold text-white text-uppercase my-3 font-heading" style="line-height: 1.1;">
                NIKMATI SETIAP DETIK MAKAKARYA SINEMA
            </h2>
            <p class="text-muted mb-4" style="line-height: 1.7;">
                Koleksi kaset DVD kami mencakup karya para sutradara legendaris seperti Christopher Nolan, Bong Joon-ho, hingga animasi abadi Hayao Miyazaki. Dapatkan kualitas gambar murni tanpa kompresi buffering streaming.
            </p>

            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="#katalog" class="btn btn-cinematic-red px-4 py-2 fw-semibold">Pilih Film Favorit</a>
                <a href="login.php" class="btn btn-cinematic-outline px-4 py-2">Uji Coba Demo Akun</a>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="row g-3">
                <div class="col-6">
                    <div class="rounded-3 overflow-hidden border border-secondary border-opacity-25 shadow-lg position-relative" style="height: 240px;">
                        <img src="assets/images/hero_banner2.jpg" alt="Cinema screen" style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 p-3 bg-gradient w-100" style="background: linear-gradient(180deg, transparent, rgba(0,0,0,0.9));">
                            <small class="text-white fw-bold d-block">Suasana Bioskop</small>
                            <span class="text-white-50" style="font-size: 0.75rem;">Audio & Visual Murni</span>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="rounded-3 overflow-hidden border border-secondary border-opacity-25 shadow-lg position-relative" style="height: 240px;">
                        <img src="assets/images/endgame.jpg" alt="Avengers poster" style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 p-3 bg-gradient w-100" style="background: linear-gradient(180deg, transparent, rgba(0,0,0,0.9));">
                            <small class="text-white fw-bold d-block">Blockbuster Hits</small>
                            <span class="text-white-50" style="font-size: 0.75rem;">Avengers & Superhero</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ========================================== -->
<!-- 4. SECTION FILTER & KATALOG LENGKAP -->
<!-- ========================================== -->
<section class="mb-5" id="katalog">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
        <div>
            <span class="text-uppercase text-danger fw-bold small tracking-widest" style="letter-spacing: 2px;">DAFTAR LENGKAP</span>
            <h2 class="display-6 fw-bold text-uppercase font-heading mb-0">KATALOG FILM DVD</h2>
        </div>
        <div class="text-muted small">
            Menampilkan koleksi kaset yang siap dipinjam
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card mb-4" style="background: rgba(20, 24, 36, 0.7); backdrop-filter: blur(10px);">
        <div class="card-body p-3">
            <form method="GET" action="index.php" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul film, sutradara, atau kode..." value="<?= htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="0">-- Semua Genre / Kategori --</option>
                        <?php mysqli_data_seek($queryKategori, 0); while ($kat = mysqli_fetch_assoc($queryKategori)): ?>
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

    <!-- Grid Seluruh Koleksi DVD -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php if (mysqli_num_rows($resultDvd) > 0): ?>
            <?php while ($dvd = mysqli_fetch_assoc($resultDvd)): 
                $posterFile = get_poster_url($dvd['poster']);
            ?>
                <div class="col">
                    <div class="poster-card h-100 d-flex flex-column">
                        <div class="poster-img-wrapper">
                            <img src="<?= htmlspecialchars($posterFile); ?>" alt="<?= htmlspecialchars($dvd['judul']); ?>" onerror="this.src='assets/images/movie_placeholder.svg'">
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
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'member'): ?>
                                <a href="member/sewa_dvd.php?id=<?= $dvd['id_dvd']; ?>" class="btn btn-cinematic-red btn-sm w-100 <?= ($dvd['stok_tersedia'] <= 0) ? 'disabled' : ''; ?>">
                                    Pinjam Kaset Ini
                                </a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-cinematic-outline btn-sm w-100">
                                    Login untuk Meminjam
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-dark text-center py-5 border-secondary">
                    <h5 class="fw-bold">Tidak ada kaset film yang sesuai.</h5>
                    <p class="text-muted small mb-0">Silakan gunakan kata kunci pencarian atau kategori lain.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
