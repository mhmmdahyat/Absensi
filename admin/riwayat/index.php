<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Riwayat Absensi Pegawai';
$activeMenu = 'riwayat';

$daftarPegawai = $pdo->query("SELECT id, nip, nama FROM pegawai ORDER BY nama")->fetchAll();

$pegawaiId = (int) ($_GET['pegawai_id'] ?? 0);
$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$riwayat = [];
$pegawaiTerpilih = null;
if ($pegawaiId) {
    $stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
    $stmt->execute([$pegawaiId]);
    $pegawaiTerpilih = $stmt->fetch();

    $stmt = $pdo->prepare("SELECT * FROM absensi WHERE pegawai_id = ? AND tanggal BETWEEN ? AND ? ORDER BY tanggal DESC");
    $stmt->execute([$pegawaiId, $dari, $sampai]);
    $riwayat = $stmt->fetchAll();
}

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Riwayat Absensi Pegawai</h3></div>
    <form method="GET" class="filter-bar">
        <div class="form-group">
            <label>Pegawai</label>
            <select name="pegawai_id" required style="min-width:220px;">
                <option value="">-- Pilih pegawai --</option>
                <?php foreach ($daftarPegawai as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $p['id'] == $pegawaiId ? 'selected' : '' ?>><?= e($p['nama']) ?> (<?= e($p['nip']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Dari</label>
            <input type="date" name="dari" value="<?= e($dari) ?>">
        </div>
        <div class="form-group">
            <label>Sampai</label>
            <input type="date" name="sampai" value="<?= e($sampai) ?>">
        </div>
        <button class="btn btn-outline" type="submit">Tampilkan</button>
    </form>

    <?php if ($pegawaiTerpilih): ?>
        <?php
        $hadir = count(array_filter($riwayat, fn($r) => $r['status'] === 'hadir'));
        $terlambat = count(array_filter($riwayat, fn($r) => $r['status'] === 'terlambat'));
        $izinSakit = count(array_filter($riwayat, fn($r) => in_array($r['status'], ['izin','sakit'])));
        ?>
        <div class="grid-cards" style="margin-top:10px;">
            <div class="stat-card success"><div class="stat-value"><?= $hadir ?></div><div class="stat-label">Hadir Tepat Waktu</div></div>
            <div class="stat-card warning"><div class="stat-value"><?= $terlambat ?></div><div class="stat-label">Terlambat</div></div>
            <div class="stat-card"><div class="stat-value"><?= $izinSakit ?></div><div class="stat-label">Izin/Sakit</div></div>
        </div>

        <?php if (empty($riwayat)): ?>
            <div class="empty-state">Tidak ada riwayat pada periode ini.</div>
        <?php else: ?>
        <table class="table">
            <thead><tr><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th><th>Keterangan</th><th>Detail</th></tr></thead>
            <tbody>
            <?php foreach ($riwayat as $r): ?>
                <tr>
                    <td><?= format_tanggal_indo($r['tanggal']) ?></td>
                    <td><?= e($r['jam_masuk'] ?? '-') ?></td>
                    <td><?= e($r['jam_pulang'] ?? '-') ?></td>
                    <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
                    <td><?= e($r['keterangan'] ?: '-') ?></td>
                    <td>
                        <?php if ($r['foto_masuk'] || $r['foto_pulang']): ?>
                            <a href="<?= BASE_URL ?>/admin/riwayat/detail.php?id=<?= $r['id'] ?>" class="btn btn-outline btn-sm">Lihat</a>
                        <?php else: ?>-<?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">Pilih pegawai untuk melihat riwayat absensinya.</div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
