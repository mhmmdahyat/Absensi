<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Laporan Absensi';
$activeMenu = 'laporan';

$jenis = $_GET['jenis'] ?? 'harian'; // harian, mingguan, bulanan, lengkap
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

switch ($jenis) {
    case 'mingguan':
        $dari = date('Y-m-d', strtotime('monday this week', strtotime($tanggal)));
        $sampai = date('Y-m-d', strtotime('sunday this week', strtotime($tanggal)));
        break;
    case 'bulanan':
        $dari = date('Y-m-01', strtotime($tanggal));
        $sampai = date('Y-m-t', strtotime($tanggal));
        break;
    case 'lengkap':
        $dari = $_GET['dari'] ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');
        break;
    default: // harian
        $dari = $sampai = $tanggal;
}

$stmt = $pdo->prepare("
    SELECT a.*, p.nama, p.nip, p.jabatan
    FROM absensi a JOIN pegawai p ON p.id = a.pegawai_id
    WHERE a.tanggal BETWEEN ? AND ?
    ORDER BY a.tanggal ASC, p.nama ASC
");
$stmt->execute([$dari, $sampai]);
$laporan = $stmt->fetchAll();

// Rekap per pegawai
$rekap = [];
foreach ($laporan as $r) {
    $key = $r['pegawai_id'];
    if (!isset($rekap[$key])) {
        $rekap[$key] = ['nama' => $r['nama'], 'nip' => $r['nip'], 'hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];
    }
    $rekap[$key][$r['status']] = ($rekap[$key][$r['status']] ?? 0) + 1;
}

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Laporan Absensi</h3></div>
    <form method="GET" class="filter-bar">
        <div class="form-group">
            <label>Jenis Laporan</label>
            <select name="jenis" onchange="this.form.submit()">
                <option value="harian" <?= $jenis==='harian'?'selected':'' ?>>Harian</option>
                <option value="mingguan" <?= $jenis==='mingguan'?'selected':'' ?>>Mingguan</option>
                <option value="bulanan" <?= $jenis==='bulanan'?'selected':'' ?>>Bulanan</option>
                <option value="lengkap" <?= $jenis==='lengkap'?'selected':'' ?>>Lengkap (rentang bebas)</option>
            </select>
        </div>
        <?php if ($jenis === 'lengkap'): ?>
            <div class="form-group"><label>Dari</label><input type="date" name="dari" value="<?= e($dari) ?>"></div>
            <div class="form-group"><label>Sampai</label><input type="date" name="sampai" value="<?= e($sampai) ?>"></div>
        <?php else: ?>
            <div class="form-group"><label>Tanggal Acuan</label><input type="date" name="tanggal" value="<?= e($tanggal) ?>"></div>
        <?php endif; ?>
        <button class="btn btn-outline" type="submit">Tampilkan</button>
        <a class="btn btn-primary" href="export_excel.php?<?= http_build_query(compact('jenis','dari','sampai','tanggal')) ?>">⬇ Export Excel (CSV)</a>
        <button type="button" class="btn btn-outline" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    </form>
    <p style="color:#6b7280;font-size:13px;">Periode: <strong><?= format_tanggal_indo($dari) ?></strong> s/d <strong><?= format_tanggal_indo($sampai) ?></strong></p>
</div>

<div class="panel">
    <div class="panel-header"><h3>Rekap Kehadiran & Keterlambatan</h3></div>
    <?php if (empty($rekap)): ?>
        <div class="empty-state">Tidak ada data pada periode ini.</div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>NIP</th><th>Nama</th><th>Hadir</th><th>Terlambat</th><th>Izin</th><th>Sakit</th><th>Alpa</th></tr></thead>
        <tbody>
        <?php foreach ($rekap as $r): ?>
            <tr>
                <td><?= e($r['nip']) ?></td>
                <td><?= e($r['nama']) ?></td>
                <td><?= $r['hadir'] ?></td>
                <td><?= $r['terlambat'] ?></td>
                <td><?= $r['izin'] ?></td>
                <td><?= $r['sakit'] ?></td>
                <td><?= $r['alpa'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-header"><h3>Laporan Lengkap (Detail Harian)</h3></div>
    <?php if (empty($laporan)): ?>
        <div class="empty-state">Tidak ada data.</div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>Tanggal</th><th>NIP</th><th>Nama</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th><th>Kesimpulan</th></tr></thead>
        <tbody>
        <?php foreach ($laporan as $r):
            $kesimpulan = $r['status'] === 'terlambat' ? 'Terlambat' : ($r['status'] === 'hadir' ? 'Tepat Waktu' : ucfirst($r['status']));
        ?>
            <tr>
                <td><?= format_tanggal_indo($r['tanggal']) ?></td>
                <td><?= e($r['nip']) ?></td>
                <td><?= e($r['nama']) ?></td>
                <td><?= e($r['jam_masuk'] ?? '-') ?></td>
                <td><?= e($r['jam_pulang'] ?? '-') ?></td>
                <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
                <td><?= e($kesimpulan) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<style>
@media print {
    .sidebar, .topbar, .filter-bar, form { display: none !important; }
    .main-content { margin-left: 0 !important; }
}
</style>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
