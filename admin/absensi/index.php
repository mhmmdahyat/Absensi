<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Data Absensi';
$activeMenu = 'absensi';

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$statusFilter = $_GET['status'] ?? '';

$sql = "SELECT a.*, p.nama, p.nip, p.jabatan FROM absensi a JOIN pegawai p ON p.id = a.pegawai_id WHERE a.tanggal = ?";
$params = [$tanggal];
if ($statusFilter !== '') {
    $sql .= " AND a.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY a.jam_masuk ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$dataAbsensi = $stmt->fetchAll();

// Pegawai yang belum absen sama sekali hari itu (alpa)
$stmt2 = $pdo->prepare("
    SELECT p.id, p.nip, p.nama, p.jabatan FROM pegawai p
    WHERE p.status = 'aktif' AND p.id NOT IN (SELECT pegawai_id FROM absensi WHERE tanggal = ?)
    ORDER BY p.nama
");
$stmt2->execute([$tanggal]);
$belumAbsen = $stmt2->fetchAll();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require __DIR__ . '/../../includes/admin_header.php';
?>

<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>

<div class="panel">
    <div class="panel-header"><h3>Data Absensi</h3></div>
    <form method="GET" class="filter-bar">
        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= e($tanggal) ?>">
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="">Semua</option>
                <?php foreach (['hadir','terlambat','izin','sakit','alpa'] as $s): ?>
                    <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-outline" type="submit">Terapkan Filter</button>
    </form>

    <p style="color:#6b7280;font-size:13px;">Menampilkan absensi tanggal <strong><?= format_tanggal_indo($tanggal) ?></strong></p>

    <?php if (empty($dataAbsensi)): ?>
        <div class="empty-state">Tidak ada data absensi pada tanggal ini.</div>
    <?php else: ?>
    <table class="table">
        <thead>
        <tr><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Foto</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($dataAbsensi as $a): ?>
            <tr>
                <td><?= e($a['nama']) ?></td>
                <td><?= e($a['nip']) ?></td>
                <td><?= e($a['jabatan']) ?></td>
                <td><?= e($a['jam_masuk'] ?? '-') ?></td>
                <td><?= e($a['jam_pulang'] ?? '-') ?></td>
                <td>
                    <?php if ($a['foto_masuk']): ?><a href="<?= BASE_URL ?>/<?= e($a['foto_masuk']) ?>" target="_blank">masuk</a><?php endif; ?>
                    <?php if ($a['foto_pulang']): ?> / <a href="<?= BASE_URL ?>/<?= e($a['foto_pulang']) ?>" target="_blank">pulang</a><?php endif; ?>
                </td>
                <td><span class="badge badge-<?= e($a['status']) ?>"><?= e(ucfirst($a['status'])) ?></span>
                    <?php if ($a['is_koreksi']): ?><br><small style="color:#9ca3af;">*dikoreksi</small><?php endif; ?>
                </td>
                <td><a href="<?= BASE_URL ?>/admin/absensi/koreksi.php?id=<?= $a['id'] ?>" class="btn btn-outline btn-sm">Koreksi</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-header"><h3>Belum Absen Hari Ini (<?= count($belumAbsen) ?>)</h3></div>
    <?php if (empty($belumAbsen)): ?>
        <div class="empty-state">Semua pegawai sudah absen. 🎉</div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($belumAbsen as $b): ?>
            <tr>
                <td><?= e($b['nip']) ?></td>
                <td><?= e($b['nama']) ?></td>
                <td><?= e($b['jabatan']) ?></td>
                <td><a href="<?= BASE_URL ?>/admin/absensi/koreksi.php?tambah=1&pegawai_id=<?= $b['id'] ?>&tanggal=<?= e($tanggal) ?>" class="btn btn-outline btn-sm">Tandai Manual</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
