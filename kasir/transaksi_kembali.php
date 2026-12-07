<?php
/**
 * CRUD Transaksi - Update (Proses Pengembalian & Denda)
 * Sistem Informasi Rental DVD
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rbac.php';

wajib_role(['kasir', 'admin']);

$pageTitle = 'Proses Pengembalian DVD';
$id = (int)($_GET['id'] ?? 0);
$error = '';

$queryTrx = mysqli_query($koneksi, "SELECT t.*, m.nama_lengkap as nama_member, m.nomor_identitas, m.no_telp 
    FROM transaksi t 
    JOIN members m ON t.id_member = m.id_member 
    WHERE t.id_transaksi = $id LIMIT 1");
$trx = mysqli_fetch_assoc($queryTrx);

if (!$trx || $trx['status'] !== 'sewa') {
    $_SESSION['flash_error'] = "Transaksi tidak ditemukan atau sudah selesai dikembalikan.";
    header("Location: transaksi.php");
    exit();
}

// Ambil detail kaset yang dipinjam
$queryItems = mysqli_query($koneksi, "SELECT td.*, d.judul, d.kode_dvd 
    FROM transaksi_detail td 
    JOIN dvd d ON td.id_dvd = d.id_dvd 
    WHERE td.id_transaksi = $id");

$tglKembaliAktual = date('Y-m-d');
$dendaTelatInfo = hitung_denda_telat($trx['tanggal_jatuh_tempo'], $tglKembaliAktual);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tglKembaliInput = $_POST['tanggal_kembali'] ?? date('Y-m-d');
    $dendaTelat = (int)($_POST['denda_telat'] ?? 0);
    $kondisiArr = $_POST['kondisi'] ?? [];
    $dendaKerusakanArr = $_POST['denda_kerusakan'] ?? [];

    $totalDendaKerusakan = 0;
    foreach ($dendaKerusakanArr as $dk) {
        $totalDendaKerusakan += (int)$dk;
    }

    $grandTotalDenda = $dendaTelat + $totalDendaKerusakan;

    mysqli_begin_transaction($koneksi);
    try {
        // Update Transaksi
        $stmtTrx = mysqli_prepare($koneksi, "UPDATE transaksi SET tanggal_kembali = ?, total_denda = ?, status = 'kembali' WHERE id_transaksi = ?");
        mysqli_stmt_bind_param($stmtTrx, "sii", $tglKembaliInput, $grandTotalDenda, $id);
        mysqli_stmt_execute($stmtTrx);

        // Update detail & kembalikan stok DVD
        $stmtDetail = mysqli_prepare($koneksi, "UPDATE transaksi_detail SET kondisi_kembali = ?, denda_kerusakan = ? WHERE id_detail = ?");
        $stmtRestock = mysqli_prepare($koneksi, "UPDATE dvd SET stok_tersedia = stok_tersedia + 1 WHERE id_dvd = ?");

        mysqli_data_seek($queryItems, 0);
        while ($item = mysqli_fetch_assoc($queryItems)) {
            $itemId = $item['id_detail'];
            $kondisi = $kondisiArr[$itemId] ?? 'baik';
            $dendaItem = (int)($dendaKerusakanArr[$itemId] ?? 0);

            mysqli_stmt_bind_param($stmtDetail, "sii", $kondisi, $dendaItem, $itemId);
            mysqli_stmt_execute($stmtDetail);

            // Jika tidak hilang, tambahkan kembali stok fisiknya
            if ($kondisi !== 'hilang') {
                mysqli_stmt_bind_param($stmtRestock, "i", $item['id_dvd']);
                mysqli_stmt_execute($stmtRestock);
            }
        }

        mysqli_commit($koneksi);
        $_SESSION['flash_sukses'] = "Pengembalian DVD untuk transaksi '" . $trx['kode_transaksi'] . "' berhasil diselesaikan.";
        header("Location: cetak_struk.php?id=$id");
        exit();
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $error = "Gagal memproses pengembalian: " . $e->getMessage();
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm border border-secondary border-opacity-25">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold font-heading text-white">Konfirmasi Pengembalian DVD</h5>
                <a href="transaksi.php" class="btn btn-cinematic-outline btn-sm">&larr; Kembali</a>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="card bg-surface border border-secondary border-opacity-50 p-3 mb-4" style="background: rgba(255,255,255,0.02);">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted" width="140">Kode Transaksi</td>
                                    <td class="fw-bold font-monospace text-white"><?= htmlspecialchars($trx['kode_transaksi']); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Nama Member</td>
                                    <td class="fw-semibold text-white"><?= htmlspecialchars($trx['nama_member']); ?> (<?= $trx['nomor_identitas']; ?>)</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Telepon</td>
                                    <td class="text-white"><?= htmlspecialchars($trx['no_telp']); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 border-start border-secondary border-opacity-50">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted" width="140">Tanggal Pinjam</td>
                                    <td class="text-white"><?= format_tanggal_id($trx['tanggal_sewa']); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Batas Jatuh Tempo</td>
                                    <td class="fw-bold text-danger"><?= format_tanggal_id($trx['tanggal_jatuh_tempo']); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Biaya Sewa Awal</td>
                                    <td class="fw-bold text-white"><?= format_rupiah($trx['total_biaya']); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <form method="POST" action="transaksi_kembali.php?id=<?= $id; ?>">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Pengembalian Riil *</label>
                            <input type="date" name="tanggal_kembali" id="tglKembali" class="form-control" value="<?= $tglKembaliAktual; ?>" onchange="recalculateFine()" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Denda Keterlambatan (Rp 2.000 / hari)</label>
                            <input type="number" name="denda_telat" id="dendaTelat" class="form-control fw-bold text-danger" value="<?= $dendaTelatInfo['denda']; ?>" readonly>
                            <small class="text-muted" id="infoTelat">
                                <?= ($dendaTelatInfo['hari_telat'] > 0) ? "Terlambat " . $dendaTelatInfo['hari_telat'] . " hari dari jatuh tempo." : "Pengembalian tepat waktu (tanpa denda telat)."; ?>
                            </small>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-50 pb-2 text-white font-heading">Pemeriksaan Kondisi DVD:</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Kode & Judul Film</th>
                                    <th>Kondisi Fisik Kaset</th>
                                    <th>Biaya Ganti Rugi / Rusak (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php mysqli_data_seek($queryItems, 0); while ($item = mysqli_fetch_assoc($queryItems)): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold font-monospace small text-white"><?= htmlspecialchars($item['kode_dvd']); ?></div>
                                            <div class="fw-semibold text-white"><?= htmlspecialchars($item['judul']); ?></div>
                                        </td>
                                        <td width="220">
                                            <select name="kondisi[<?= $item['id_detail']; ?>]" class="form-select form-select-sm" onchange="autoSuggestDamage(this, 'denda_<?= $item['id_detail']; ?>')">
                                                <option value="baik">Kondisi Baik / Utuh</option>
                                                <option value="rusak">Cakram Tergores / Rusak</option>
                                                <option value="hilang">Kaset Hilang</option>
                                            </select>
                                        </td>
                                        <td width="200">
                                            <input type="number" name="denda_kerusakan[<?= $item['id_detail']; ?>]" id="denda_<?= $item['id_detail']; ?>" class="form-control form-control-sm damage-fine" value="0" min="0" step="1000" onchange="updateTotalPembayaran()">
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="card bg-warning bg-opacity-10 border-warning p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-0 text-white">Total Kewajiban Pembayaran Pengembalian (Denda):</h6>
                                <small class="text-muted">Total Denda Telat + Denda Kerusakan/Kehilangan</small>
                            </div>
                            <div class="text-end">
                                <h3 id="labelTotalDenda" class="fw-bold text-danger mb-0"><?= format_rupiah($dendaTelatInfo['denda']); ?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="transaksi.php" class="btn btn-cinematic-outline me-2">Batal</a>
                        <button type="submit" class="btn btn-cinematic-red px-5 fw-bold">Konfirmasi Selesai Kembali</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const tglJatuhTempo = "<?= $trx['tanggal_jatuh_tempo']; ?>";
const tarifPerHari = 2000;

function recalculateFine() {
    const tglKembali = document.getElementById('tglKembali').value;
    const tempo = new Date(tglJatuhTempo);
    const kembali = new Date(tglKembali);
    
    let denda = 0;
    let hariTelat = 0;
    
    if (kembali > tempo) {
        const diffTime = Math.abs(kembali - tempo);
        hariTelat = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        denda = hariTelat * tarifPerHari;
        document.getElementById('infoTelat').textContent = 'Terlambat ' + hariTelat + ' hari dari tanggal jatuh tempo.';
    } else {
        document.getElementById('infoTelat').textContent = 'Pengembalian tepat waktu (tanpa denda telat).';
    }
    
    document.getElementById('dendaTelat').value = denda;
    updateTotalPembayaran();
}

function autoSuggestDamage(selectEl, inputId) {
    const val = selectEl.value;
    const input = document.getElementById(inputId);
    if (val === 'rusak') {
        input.value = 10000;
    } else if (val === 'hilang') {
        input.value = 50000;
    } else {
        input.value = 0;
    }
    updateTotalPembayaran();
}

function updateTotalPembayaran() {
    const dendaTelat = parseInt(document.getElementById('dendaTelat').value) || 0;
    let totalKerusakan = 0;
    document.querySelectorAll('.damage-fine').forEach(el => {
        totalKerusakan += (parseInt(el.value) || 0);
    });
    
    const grand = dendaTelat + totalKerusakan;
    document.getElementById('labelTotalDenda').textContent = 'Rp ' + grand.toLocaleString('id-ID');
}
</script>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
