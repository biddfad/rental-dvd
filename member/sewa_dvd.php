<?php
/**
 * Formulir Peminjaman DVD oleh Member
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role('member');

$pageTitle = 'Formulir Peminjaman DVD';
$idDvd = (int)($_GET['id'] ?? 0);
$userId = (int)$_SESSION['user_id'];
$error = '';

// Ambil profil member
$qMember = mysqli_query($koneksi, "SELECT * FROM members WHERE id_user = $userId LIMIT 1");
$member = mysqli_fetch_assoc($qMember);

if (!$member) {
    $_SESSION['flash_error'] = "Profil member Anda belum terhubung. Silakan lengkapi profil terlebih dahulu.";
    header("Location: profil.php");
    exit();
}

if ($member['status'] !== 'aktif') {
    $_SESSION['flash_error'] = "Status keanggotaan Anda saat ini tidak aktif sehingga tidak dapat melakukan peminjaman.";
    header("Location: dashboard.php");
    exit();
}

// Ambil data DVD
$qDvd = mysqli_query($koneksi, "SELECT d.*, k.nama_kategori FROM dvd d LEFT JOIN kategori k ON d.id_kategori = k.id_kategori WHERE d.id_dvd = $idDvd LIMIT 1");
$dvd = mysqli_fetch_assoc($qDvd);

if (!$dvd || $dvd['stok_tersedia'] <= 0) {
    $_SESSION['flash_error'] = "Kaset film yang dipilih tidak tersedia untuk disewa.";
    header("Location: katalog.php");
    exit();
}

$kodeTrx = generate_kode_transaksi($koneksi);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $durasi = (int)($_POST['durasi_hari'] ?? 3);
    $catatan = trim($_POST['catatan'] ?? 'Peminjaman mandiri via web member');
    $kodeVoucherInput = strtoupper(trim($_POST['kode_voucher'] ?? ''));
    $tglSewa = date('Y-m-d');
    $tglTempo = date('Y-m-d', strtotime("+$durasi days"));
    $subtotal = $dvd['harga_sewa'] * $durasi;
    $diskon = 0;
    $voucherTerpakai = null;

    mysqli_begin_transaction($koneksi);
    try {
        // Cek stok kembali
        $qStok = mysqli_query($koneksi, "SELECT stok_tersedia FROM dvd WHERE id_dvd = $idDvd FOR UPDATE");
        $stokAktif = mysqli_fetch_assoc($qStok)['stok_tersedia'] ?? 0;

        if ($stokAktif <= 0) {
            throw new Exception("Mohon maaf, kaset DVD ini baru saja disewa oleh pelanggan lain.");
        }

        // Validasi voucher jika diinput
        if (!empty($kodeVoucherInput)) {
            $vRes = validasi_voucher($koneksi, $kodeVoucherInput, $subtotal);
            if ($vRes['valid']) {
                $diskon = $vRes['diskon'];
                $voucherTerpakai = $vRes['voucher'];
            } else {
                throw new Exception($vRes['pesan']);
            }
        }
        $totalBiaya = max(0, $subtotal - $diskon);

        // Insert Transaksi
        $stmtTrx = mysqli_prepare($koneksi, "INSERT INTO transaksi (kode_transaksi, id_member, id_petugas, tanggal_sewa, tanggal_jatuh_tempo, total_biaya, total_denda, status, catatan, kode_voucher, diskon) VALUES (?, ?, NULL, ?, ?, ?, 0, 'sewa', ?, ?, ?)");
        $kodeVoucherDb = $voucherTerpakai ? $voucherTerpakai['kode_voucher'] : null;
        mysqli_stmt_bind_param($stmtTrx, "sississi", $kodeTrx, $member['id_member'], $tglSewa, $tglTempo, $totalBiaya, $catatan, $kodeVoucherDb, $diskon);
        mysqli_stmt_execute($stmtTrx);
        $newTrxId = mysqli_insert_id($koneksi);

        // Update kuota terpakai voucher
        if ($voucherTerpakai) {
            $idVoucher = (int)$voucherTerpakai['id_voucher'];
            mysqli_query($koneksi, "UPDATE vouchers SET terpakai = terpakai + 1 WHERE id_voucher = $idVoucher");
        }

        // Insert Detail
        $stmtDetail = mysqli_prepare($koneksi, "INSERT INTO transaksi_detail (id_transaksi, id_dvd, harga_sewa, kondisi_kembali, denda_kerusakan) VALUES (?, ?, ?, 'baik', 0)");
        mysqli_stmt_bind_param($stmtDetail, "iii", $newTrxId, $idDvd, $totalBiaya);
        mysqli_stmt_execute($stmtDetail);

        // Potong stok
        mysqli_query($koneksi, "UPDATE dvd SET stok_tersedia = stok_tersedia - 1 WHERE id_dvd = $idDvd");

        mysqli_commit($koneksi);
        $pesanSukses = "Peminjaman DVD '" . $dvd['judul'] . "' berhasil diajukan dengan Kode Trx: $kodeTrx.";
        if ($diskon > 0) {
            $pesanSukses .= " Anda berhasil hemat " . format_rupiah($diskon) . " dengan voucher $kodeVoucherDb.";
        }
        $_SESSION['flash_sukses'] = $pesanSukses;
        header("Location: riwayat.php");
        exit();
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $error = $e->getMessage();
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm border border-secondary border-opacity-25">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold font-heading text-white">Konfirmasi Peminjaman DVD</h5>
                <a href="katalog.php" class="btn btn-cinematic-outline btn-sm">&larr; Kembali ke Katalog</a>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="card bg-surface border-secondary border-opacity-50 p-3 mb-4" style="background: rgba(255,255,255,0.02);">
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?= htmlspecialchars(get_poster_url($dvd['poster'])); ?>" alt="<?= htmlspecialchars($dvd['judul']); ?>" style="width: 75px; height: 110px; object-fit: cover; border-radius: 8px;" class="border border-secondary" onerror="this.onerror=null; this.src='../assets/images/movie_placeholder.svg';">
                        <div class="flex-grow-1">
                            <span class="badge bg-danger mb-1"><?= htmlspecialchars($dvd['nama_kategori'] ?? 'Umum'); ?></span>
                            <h4 class="fw-bold mb-1 font-heading text-white"><?= htmlspecialchars($dvd['judul']); ?></h4>
                            <p class="text-muted small mb-0">Kode: <?= $dvd['kode_dvd']; ?> | Sutradara: <?= htmlspecialchars($dvd['sutradara']); ?> (<?= $dvd['tahun']; ?>)</p>
                        </div>
                        <div class="text-end">
                            <span class="text-muted small d-block">Tarif Dasar:</span>
                            <h5 class="fw-bold text-danger mb-0" id="tarifDasar" data-harga="<?= $dvd['harga_sewa']; ?>"><?= format_rupiah($dvd['harga_sewa']); ?>/hari</h5>
                        </div>
                    </div>
                </div>

                <form method="POST" action="sewa_dvd.php?id=<?= $idDvd; ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Peminjam Terdaftar</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($member['nama_lengkap']); ?> (NIK: <?= $member['nomor_identitas']; ?>)" readonly>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Pinjam</label>
                            <input type="date" class="form-control" value="<?= date('Y-m-d'); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pilih Durasi Sewa *</label>
                            <select name="durasi_hari" id="durasiSewa" class="form-select" onchange="hitungTotal()" required>
                                <option value="1">1 Hari</option>
                                <option value="2">2 Hari</option>
                                <option value="3" selected>3 Hari (Standar)</option>
                                <option value="5">5 Hari</option>
                                <option value="7">7 Hari (1 Pekan)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Input Kode Voucher / Referral -->
                    <div class="mb-4 p-3 rounded border border-secondary border-opacity-50" style="background: rgba(255, 255, 255, 0.02);">
                        <label class="form-label fw-semibold text-white d-flex justify-content-between align-items-center mb-2">
                            <span><span class="red-dot me-2"></span>Kode Voucher / Referral Diskon</span>
                            <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 small">Diskon Sewa</span>
                        </label>
                        <div class="input-group">
                            <input type="text" name="kode_voucher" id="inputVoucher" class="form-control text-uppercase font-monospace" placeholder="Contoh: HEMAT20 atau MEMBERBARU" autocomplete="off" onkeyup="if(event.key==='Enter'){event.preventDefault(); cekVoucher();}">
                            <button class="btn btn-cinematic-red px-4 fw-semibold" type="button" id="btnTerapkanVoucher" onclick="cekVoucher()">Terapkan</button>
                        </div>
                        <div id="voucherFeedback" class="mt-2 small" style="display: none;"></div>
                        <div class="d-flex flex-wrap gap-2 mt-2 pt-1 align-items-center">
                            <span class="text-muted small">Pilihan Promo Aktif:</span>
                            <a href="javascript:void(0)" class="badge bg-dark border border-secondary text-decoration-none text-info py-1 px-2" onclick="isiVoucher('HEMAT20')">HEMAT20 (-20%)</a>
                            <a href="javascript:void(0)" class="badge bg-dark border border-secondary text-decoration-none text-warning py-1 px-2" onclick="isiVoucher('MEMBERBARU')">MEMBERBARU (-50%)</a>
                            <a href="javascript:void(0)" class="badge bg-dark border border-secondary text-decoration-none text-success py-1 px-2" onclick="isiVoucher('REF-BUDI')">REF-BUDI (-Rp 5.000)</a>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Contoh: Titip di loker depan">
                    </div>

                    <!-- Ringkasan Estimasi Biaya & Diskon -->
                    <div class="card bg-surface border border-secondary border-opacity-50 p-3 mb-4" style="background: rgba(255, 255, 255, 0.02);">
                        <div class="d-flex justify-content-between align-items-center mb-2 text-muted small">
                            <span>Subtotal Biaya Sewa (<span id="labelDurasiRingkasan">3</span> hari):</span>
                            <span id="labelSubtotal" class="text-white fw-semibold">Rp 0</span>
                        </div>
                        <div id="barisDiskon" class="d-flex justify-content-between align-items-center mb-2 text-success small" style="display: none !important;">
                            <span>Potongan Diskon (<span id="labelNamaVoucher">-</span>):</span>
                            <span id="labelDiskon" class="fw-bold">-Rp 0</span>
                        </div>
                        <hr class="border-secondary border-opacity-25 my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold text-white">Total Biaya Sewa:</span>
                                <div class="text-muted small">* Denda keterlambatan Rp 2.000 / hari jika lewat tanggal jatuh tempo.</div>
                            </div>
                            <h3 class="fw-bold text-danger mb-0" id="labelTotal">Rp 0</h3>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-cinematic-red btn-lg fw-bold">Konfirmasi Pinjam Kaset Ini</button>
                        <a href="katalog.php" class="btn btn-cinematic-outline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let diskonAktif = 0;
let voucherTerverifikasi = '';

function hitungTotal() {
    const durasi = parseInt(document.getElementById('durasiSewa').value) || 1;
    const harga = parseInt(document.getElementById('tarifDasar').getAttribute('data-harga')) || 0;
    const subtotal = durasi * harga;
    
    document.getElementById('labelDurasiRingkasan').textContent = durasi;
    document.getElementById('labelSubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

    // Jika ada voucher yang telah terverifikasi, validasi ulang dengan subtotal baru
    if (voucherTerverifikasi) {
        cekVoucher(false);
    } else {
        const totalAkhir = Math.max(0, subtotal - diskonAktif);
        document.getElementById('labelTotal').textContent = 'Rp ' + totalAkhir.toLocaleString('id-ID');
    }
}

function isiVoucher(kode) {
    document.getElementById('inputVoucher').value = kode;
    cekVoucher(true);
}

function cekVoucher(showAlert = true) {
    const input = document.getElementById('inputVoucher');
    const kode = input.value.trim().toUpperCase();
    const durasi = parseInt(document.getElementById('durasiSewa').value) || 1;
    const harga = parseInt(document.getElementById('tarifDasar').getAttribute('data-harga')) || 0;
    const subtotal = durasi * harga;
    const feedback = document.getElementById('voucherFeedback');
    const barisDiskon = document.getElementById('barisDiskon');

    if (!kode) {
        diskonAktif = 0;
        voucherTerverifikasi = '';
        barisDiskon.style.setProperty('display', 'none', 'important');
        feedback.style.display = 'none';
        document.getElementById('labelTotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        return;
    }

    const btn = document.getElementById('btnTerapkanVoucher');
    btn.disabled = true;
    btn.textContent = 'Mengecek...';

    fetch('../api/cek_voucher.php?kode=' + encodeURIComponent(kode) + '&biaya=' + subtotal)
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.textContent = 'Terapkan';

            if (data.success) {
                diskonAktif = data.diskon;
                voucherTerverifikasi = data.kode_voucher;
                input.value = data.kode_voucher;

                feedback.className = 'mt-2 small text-success';
                feedback.innerHTML = '<strong>Berhasil:</strong> ' + data.pesan;
                feedback.style.display = 'block';

                document.getElementById('labelNamaVoucher').textContent = data.kode_voucher;
                document.getElementById('labelDiskon').textContent = '-' + data.diskon_formatted;
                barisDiskon.style.setProperty('display', 'flex', 'important');

                document.getElementById('labelTotal').textContent = data.total_akhir_formatted;
            } else {
                diskonAktif = 0;
                voucherTerverifikasi = '';
                barisDiskon.style.setProperty('display', 'none', 'important');

                if (showAlert) {
                    feedback.className = 'mt-2 small text-danger';
                    feedback.innerHTML = '<strong>Gagal:</strong> ' + data.pesan;
                    feedback.style.display = 'block';
                }

                document.getElementById('labelTotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.textContent = 'Terapkan';
            console.error('Error cek voucher:', err);
        });
}

hitungTotal();
</script>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
