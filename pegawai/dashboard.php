<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_pegawai();

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
$pegawaiId = $_SESSION['pegawai_id'];
$today = date('Y-m-d');

$stmt = $pdo->prepare("SELECT * FROM absensi WHERE pegawai_id = ? AND tanggal = ?");
$stmt->execute([$pegawaiId, $today]);
$absensiHariIni = $stmt->fetch();

$bulanIni = date('Y-m');
$stmt = $pdo->prepare("SELECT status, COUNT(*) c FROM absensi WHERE pegawai_id = ? AND DATE_FORMAT(tanggal,'%Y-%m') = ? GROUP BY status");
$stmt->execute([$pegawaiId, $bulanIni]);
$rekapBulanIni = ['hadir'=>0,'terlambat'=>0,'izin'=>0,'sakit'=>0,'alpa'=>0];
foreach ($stmt->fetchAll() as $row) { $rekapBulanIni[$row['status']] = $row['c']; }

require __DIR__ . '/../includes/pegawai_header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Status Absensi Hari Ini — <?= format_tanggal_indo($today) ?></h3></div>
    <?php if (!$absensiHariIni): ?>
        <div class="alert alert-danger">Anda belum melakukan absen masuk hari ini.</div>
        <a href="<?= BASE_URL ?>/pegawai/absensi.php" class="btn btn-primary">Absen Sekarang →</a>
    <?php else: ?>
        <div class="grid-cards">
            <div class="stat-card success">
                <div class="stat-value"><?= e($absensiHariIni['jam_masuk'] ?? '-') ?></div>
                <div class="stat-label">Jam Masuk</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= e($absensiHariIni['jam_pulang'] ?? 'Belum') ?></div>
                <div class="stat-label">Jam Pulang</div>
            </div>
            <div class="stat-card <?= $absensiHariIni['status']==='terlambat'?'warning':'success' ?>">
                <div class="stat-value"><span class="badge badge-<?= e($absensiHariIni['status']) ?>"><?= e(ucfirst($absensiHariIni['status'])) ?></span></div>
                <div class="stat-label">Status Kehadiran</div>
            </div>
        </div>
        <?php if (!$absensiHariIni['jam_pulang']): ?>
            <a href="<?= BASE_URL ?>/pegawai/absensi.php" class="btn btn-primary">Absen Pulang →</a>
        <?php else: ?>
            <p style="color:#166534;font-weight:600;">✅ Absensi hari ini sudah lengkap. Terima kasih!</p>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-header"><h3>Rekap Bulan Ini (<?= date('F Y', strtotime($today)) ?>)</h3></div>
    <div class="grid-cards">
        <div class="stat-card success"><div class="stat-value"><?= $rekapBulanIni['hadir'] ?></div><div class="stat-label">Hadir</div></div>
        <div class="stat-card warning"><div class="stat-value"><?= $rekapBulanIni['terlambat'] ?></div><div class="stat-label">Terlambat</div></div>
        <div class="stat-card"><div class="stat-value"><?= $rekapBulanIni['izin'] + $rekapBulanIni['sakit'] ?></div><div class="stat-label">Izin/Sakit</div></div>
        <div class="stat-card danger"><div class="stat-value"><?= $rekapBulanIni['alpa'] ?></div><div class="stat-label">Alpa</div></div>
    </div>
</div>

<?php require __DIR__ . '/../includes/pegawai_footer.php'; ?>
