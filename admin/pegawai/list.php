<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Data Pegawai';
$activeMenu = 'pegawai';

$keyword = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM pegawai WHERE 1=1";
$params = [];
if ($keyword !== '') {
    $sql .= " AND (nama LIKE ? OR nip LIKE ? OR jabatan LIKE ?)";
    $params = ["%$keyword%", "%$keyword%", "%$keyword%"];
}
$sql .= " ORDER BY nama ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$daftarPegawai = $stmt->fetchAll();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require __DIR__ . '/../../includes/admin_header.php';
?>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-header">
        <h3>Daftar Pegawai</h3>
        <a href="<?= BASE_URL ?>/admin/pegawai/add.php" class="btn btn-primary">+ Tambah Pegawai</a>
    </div>

    <form method="GET" class="filter-bar">
        <div class="form-group">
            <input type="text" name="q" placeholder="Cari nama / NIP / jabatan..." value="<?= e($keyword) ?>" style="min-width:260px;">
        </div>
        <button class="btn btn-outline" type="submit">Cari</button>
    </form>

    <?php if (empty($daftarPegawai)): ?>
        <div class="empty-state">Belum ada data pegawai.</div>
    <?php else: ?>
    <table class="table">
        <thead>
        <tr>
            <th>NIP</th><th>Nama</th><th>Jabatan</th><th>Bidang</th><th>Status</th><th>Data Wajah</th><th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($daftarPegawai as $p): ?>
            <tr>
                <td><?= e($p['nip']) ?></td>
                <td><?= e($p['nama']) ?></td>
                <td><?= e($p['jabatan']) ?></td>
                <td><?= e($p['bidang']) ?></td>
                <td><span class="badge badge-<?= e($p['status']) ?>"><?= e(ucfirst($p['status'])) ?></span></td>
                <td><?= $p['face_descriptor'] ? '✅ Terdaftar' : '❌ Belum' ?></td>
                <td style="white-space:nowrap;">
                    <a href="<?= BASE_URL ?>/admin/pegawai/detail.php?id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Detail</a>
                    <a href="<?= BASE_URL ?>/admin/pegawai/edit.php?id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                    <?php if ($p['status'] === 'aktif'): ?>
                        <a href="<?= BASE_URL ?>/admin/pegawai/delete.php?id=<?= $p['id'] ?>&aksi=nonaktifkan"
                           onclick="return confirm('Nonaktifkan pegawai ini?')" class="btn btn-danger btn-sm">Nonaktifkan</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/admin/pegawai/delete.php?id=<?= $p['id'] ?>&aksi=aktifkan"
                           onclick="return confirm('Aktifkan kembali pegawai ini?')" class="btn btn-success btn-sm">Aktifkan</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
