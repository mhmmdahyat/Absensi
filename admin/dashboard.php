<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';

$today = date('Y-m-d');

$totalPegawai = $pdo->query("SELECT COUNT(*) c FROM pegawai WHERE status='aktif'")->fetch()['c'];
$totalWajahTerdaftar = $pdo->query("SELECT COUNT(*) c FROM pegawai WHERE face_descriptor IS NOT NULL")->fetch()['c'];

$stmt = $pdo->prepare("SELECT COUNT(*) c FROM absensi WHERE tanggal = ? AND status IN ('hadir','terlambat')");
$stmt->execute([$today]);
$hadirHariIni = $stmt->fetch()['c'];

$stmt = $pdo->prepare("SELECT COUNT(*) c FROM absensi WHERE tanggal = ? AND status = 'terlambat'");
$stmt->execute([$today]);
$terlambatHariIni = $stmt->fetch()['c'];

$alpaHariIni = max(0, $totalPegawai - $hadirHariIni);

$stmt = $pdo->prepare("
    SELECT a.*, p.nama, p.nip, p.jabatan
    FROM absensi a JOIN pegawai p ON p.id = a.pegawai_id
    WHERE a.tanggal = ?
    ORDER BY a.jam_masuk DESC
    LIMIT 10
");
$stmt->execute([$today]);
$absensiTerbaru = $stmt->fetchAll();

require __DIR__ . '/../includes/admin_header.php';
?>

<div class="grid-cards">
    <div class="stat-card">
        <div class="stat-value"><?= $totalPegawai ?></div>
        <div class="stat-label">Total Pegawai Aktif</div>
    </div>
    <div class="stat-card success">
        <div class="stat-value"><?= $hadirHariIni ?></div>
        <div class="stat-label">Hadir Hari Ini (<?= format_tanggal_indo($today) ?>)</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-value"><?= $terlambatHariIni ?></div>
        <div class="stat-label">Terlambat Hari Ini</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-value"><?= $alpaHariIni ?></div>
        <div class="stat-label">Belum Absen / Alpa Hari Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $totalWajahTerdaftar ?></div>
        <div class="stat-label">Pegawai dengan Data Wajah Terdaftar</div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <h3>Absensi Hari Ini</h3>
        <a href="<?= BASE_URL ?>/admin/absensi/index.php" class="btn btn-outline btn-sm">Lihat Semua →</a>
    </div>
    <?php if (empty($absensiTerbaru)): ?>
        <div class="empty-state">Belum ada data absensi hari ini.</div>
    <?php else: ?>
    <table class="table">
        <thead>
        <tr>
            <th>Nama</th><th>NIP</th><th>Jabatan</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($absensiTerbaru as $row): ?>
            <tr>
                <td><?= e($row['nama']) ?></td>
                <td><?= e($row['nip']) ?></td>
                <td><?= e($row['jabatan']) ?></td>
                <td><?= e($row['jam_masuk'] ?? '-') ?></td>
                <td><?= e($row['jam_pulang'] ?? '-') ?></td>
                <td><span class="badge badge-<?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
