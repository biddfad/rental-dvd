<?php
/**
 * CRUD Transaksi - Create (Buat Transaksi Sewa Baru)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role(['kasir', 'admin']);

$pageTitle = 'Transaksi Sewa Baru';
$error = '';

$kodeTrxOtomatis = generate_kode_transaksi($koneksi);
$queryMember = mysqli_query($koneksi, "SELECT id_member, nomor_identitas, nama_lengkap, no_telp FROM members WHERE status = 'aktif' ORDER BY nama_lengkap ASC");
$queryDvd = mysqli_query($koneksi, "SELECT d.*, k.nama_kategori FROM dvd d LEFT JOIN kategori k ON d.id_kategori = k.id_kategori WHERE d.stok_tersedia > 0 ORDER BY d.judul ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeTrx = trim($_POST['kode_transaksi'] ?? $kodeTrxOtomatis);
    $idMember = (int)($_POST['id_member'] ?? 0);
    $durasiHari = (int)($_POST['durasi_hari'] ?? 3);
    $tglSewa = $_POST['tanggal_sewa'] ?? date('Y-m-d');
    $catatan = trim($_POST['catatan'] ?? '');
    $selectedDvds = $_POST['dvd_ids'] ?? [];
    $idPetugas = $_SESSION['user_id'] ?? null;

    if ($idMember <= 0 || empty($selectedDvds) || $durasiHari <= 0) {
        $error = "Silakan pilih member peminjam dan minimal satu (1) judul DVD yang tersedia.";
    } else {
        // Hitung tanggal jatuh tempo
        $tglTempo = date('Y-m-d', strtotime("$tglSewa + $durasiHari days"));

        // Hitung total biaya sewa
        $totalBiaya = 0;
        $dvdDetails = [];

        foreach ($selectedDvds as $dvdId) {
            $dvdId = (int)$dvdId;
            $qCheck = mysqli_query($koneksi, "SELECT id_dvd, harga_sewa, stok_tersedia, judul FROM dvd WHERE id_dvd = $dvdId LIMIT 1");
            if ($row = mysqli_fetch_assoc($qCheck)) {
                if ($row['stok_tersedia'] <= 0) {
                    $error = "Stok DVD '" . $row['judul'] . "' saat ini habis.";
                    break;
                }
                $biayaFilm = $row['harga_sewa'] * $durasiHari;
                $totalBiaya += $biayaFilm;
                $dvdDetails[] = [
                    'id_dvd' => $dvdId,
                    'harga_sewa' => $biayaFilm
                ];
            }
        }

        if (empty($error)) {
            // Mulai Database Transaction
            mysqli_begin_transaction($koneksi);
            try {
                $stmtTrx = mysqli_prepare($koneksi, "INSERT INTO transaksi (kode_transaksi, id_member, id_petugas, tanggal_sewa, tanggal_jatuh_tempo, total_biaya, total_denda, status, catatan) VALUES (?, ?, ?, ?, ?, ?, 0, 'sewa', ?)");
                mysqli_stmt_bind_param($stmtTrx, "siissis", $kodeTrx, $idMember, $idPetugas, $tglSewa, $tglTempo, $totalBiaya, $catatan);
                mysqli_stmt_execute($stmtTrx);
                $newTrxId = mysqli_insert_id($koneksi);

                $stmtDetail = mysqli_prepare($koneksi, "INSERT INTO transaksi_detail (id_transaksi, id_dvd, harga_sewa, kondisi_kembali, denda_kerusakan) VALUES (?, ?, ?, 'baik', 0)");
                $stmtUpdateStok = mysqli_prepare($koneksi, "UPDATE dvd SET stok_tersedia = stok_tersedia - 1 WHERE id_dvd = ?");

                foreach ($dvdDetails as $item) {
                    mysqli_stmt_bind_param($stmtDetail, "iii", $newTrxId, $item['id_dvd'], $item['harga_sewa']);
                    mysqli_stmt_execute($stmtDetail);

                    mysqli_stmt_bind_param($stmtUpdateStok, "i", $item['id_dvd']);
                    mysqli_stmt_execute($stmtUpdateStok);
                }

                mysqli_commit($koneksi);
                $_SESSION['flash_sukses'] = "Transaksi sewa '$kodeTrx' berhasil dibuat. Stok DVD telah diperbarui.";
                header("Location: cetak_struk.php?id=$newTrxId");
                exit();
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                $error = "Terjadi kegagalan saat menyimpan transaksi: " . $e->getMessage();
            }
        }
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border border-secondary border-opacity-25">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold font-heading text-white">Formulir Peminjaman DVD Baru</h5>
                <a href="transaksi.php" class="btn btn-cinematic-outline btn-sm">&larr; Kembali</a>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="transaksi_tambah.php">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Transaksi</label>
                            <input type="text" name="kode_transaksi" class="form-control fw-bold font-monospace" value="<?= htmlspecialchars($kodeTrxOtomatis); ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Pilih Member Peminjam *</label>
                            <select name="id_member" class="form-select" required>
                                <option value="">-- Pilih Member Terdaftar --</option>
                                <?php mysqli_data_seek($queryMember, 0); while ($m = mysqli_fetch_assoc($queryMember)): ?>
                                    <option value="<?= $m['id_member']; ?>" <?= (isset($_GET['member_id']) && $_GET['member_id'] == $m['id_member']) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($m['nama_lengkap']); ?> (NIK: <?= $m['nomor_identitas']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Durasi Pinjam (Hari) *</label>
                            <select name="durasi_hari" id="durasi_hari" class="form-select" onchange="updateTotalEstimasi()" required>
                                <option value="1">1 Hari</option>
                                <option value="2">2 Hari</option>
                                <option value="3" selected>3 Hari (Standar)</option>
                                <option value="5">5 Hari</option>
                                <option value="7">7 Hari (1 Pekan)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_sewa" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Catatan Transaksi</label>
                            <input type="text" name="catatan" class="form-control" placeholder="Contoh: Titip identitas KTP asli">
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-50 pb-2 font-heading text-white">Pilih Judul DVD yang Dipinjam:</h5>

                    <div class="table-responsive mb-4" style="max-height: 350px; overflow-y: auto;">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="sticky-top">
                                <tr>
                                    <th width="50" class="text-center">Pilih</th>
                                    <th>Kode DVD</th>
                                    <th>Judul Film</th>
                                    <th>Kategori</th>
                                    <th>Tarif/Hari</th>
                                    <th>Stok Siap Sewa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($queryDvd) > 0): ?>
                                    <?php while ($dvd = mysqli_fetch_assoc($queryDvd)): ?>
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" name="dvd_ids[]" value="<?= $dvd['id_dvd']; ?>" data-harga="<?= $dvd['harga_sewa']; ?>" class="form-check-input check-dvd" onchange="updateTotalEstimasi()">
                                            </td>
                                            <td class="fw-bold font-monospace text-white"><?= htmlspecialchars($dvd['kode_dvd']); ?></td>
                                            <td class="fw-semibold text-white"><?= htmlspecialchars($dvd['judul']); ?></td>
                                            <td><span class="badge bg-secondary"><?= htmlspecialchars($dvd['nama_kategori'] ?? '-'); ?></span></td>
                                            <td class="text-danger fw-semibold"><?= format_rupiah($dvd['harga_sewa']); ?></td>
                                            <td><span class="badge bg-success"><?= $dvd['stok_tersedia']; ?> Tersedia</span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-3 text-muted">Semua kaset DVD sedang habis disewa.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="card bg-surface border border-secondary border-opacity-50 p-3 mb-4" style="background: rgba(255,255,255,0.02);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold text-muted">Total Kaset Dipilih:</span>
                                <span id="labelJumlahKaset" class="fw-bold ms-1 text-white">0 Keping</span>
                            </div>
                            <div class="text-end">
                                <span class="text-muted fw-semibold">Estimasi Total Biaya Sewa:</span>
                                <h3 id="labelTotalBiaya" class="fw-bold text-danger mb-0">Rp 0</h3>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="transaksi.php" class="btn btn-cinematic-outline me-2">Batal</a>
                        <button type="submit" class="btn btn-cinematic-red px-5 fw-bold">Simpan Transaksi Sewa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateTotalEstimasi() {
    const checkboxes = document.querySelectorAll('.check-dvd:checked');
    const durasi = parseInt(document.getElementById('durasi_hari').value) || 1;
    let total = 0;
    
    checkboxes.forEach(cb => {
        const harga = parseInt(cb.getAttribute('data-harga')) || 0;
        total += (harga * durasi);
    });

    document.getElementById('labelJumlahKaset').textContent = checkboxes.length + ' Keping';
    document.getElementById('labelTotalBiaya').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
