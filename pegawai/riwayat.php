<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_pegawai();

$pageTitle = 'Riwayat Absensi Saya';
$activeMenu = 'riwayat';
$pegawaiId = $_SESSION['pegawai_id'];

$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$stmt = $pdo->prepare("SELECT * FROM absensi WHERE pegawai_id = ? AND tanggal BETWEEN ? AND ? ORDER BY tanggal DESC");
$stmt->execute([$pegawaiId, $dari, $sampai]);
$riwayat = $stmt->fetchAll();

require __DIR__ . '/../includes/pegawai_header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Riwayat Absensi Saya</h3></div>
    <form method="GET" class="filter-bar">
        <div class="form-group"><label>Dari</label><input type="date" name="dari" value="<?= e($dari) ?>"></div>
        <div class="form-group"><label>Sampai</label><input type="date" name="sampai" value="<?= e($sampai) ?>"></div>
        <button class="btn btn-outline" type="submit">Tampilkan</button>
    </form>

    <?php if (empty($riwayat)): ?>
        <div class="empty-state">Tidak ada riwayat absensi pada periode ini.</div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th><th>Keterangan</th></tr></thead>
        <tbody>
        <?php foreach ($riwayat as $r): ?>
            <tr>
                <td><?= format_tanggal_indo($r['tanggal']) ?></td>
                <td><?= e($r['jam_masuk'] ?? '-') ?></td>
                <td><?= e($r['jam_pulang'] ?? '-') ?></td>
                <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
                <td><?= e($r['keterangan'] ?: '-') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/pegawai_footer.php'; ?>
