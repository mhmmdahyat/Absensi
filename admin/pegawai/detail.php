<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Detail Pegawai';
$activeMenu = 'pegawai';
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
$stmt->execute([$id]);
$pegawai = $stmt->fetch();
if (!$pegawai) { redirect(BASE_URL . '/admin/pegawai/list.php'); }

$stmt = $pdo->prepare("SELECT * FROM absensi WHERE pegawai_id = ? ORDER BY tanggal DESC LIMIT 10");
$stmt->execute([$id]);
$riwayat = $stmt->fetchAll();

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Detail Pegawai</h3>
        <div>
            <a href="<?= BASE_URL ?>/admin/pegawai/edit.php?id=<?= $id ?>" class="btn btn-outline btn-sm">Edit</a>
            <a href="<?= BASE_URL ?>/admin/face/register.php?pegawai_id=<?= $id ?>" class="btn btn-primary btn-sm">Kelola Data Wajah</a>
        </div>
    </div>
    <div class="form-row">
        <div><strong>NIP</strong><br><?= e($pegawai['nip']) ?></div>
        <div><strong>Nama</strong><br><?= e($pegawai['nama']) ?></div>
        <div><strong>Jabatan</strong><br><?= e($pegawai['jabatan'] ?: '-') ?></div>
        <div><strong>Bidang</strong><br><?= e($pegawai['bidang'] ?: '-') ?></div>
        <div><strong>Email</strong><br><?= e($pegawai['email'] ?: '-') ?></div>
        <div><strong>No. HP</strong><br><?= e($pegawai['no_hp'] ?: '-') ?></div>
        <div><strong>Status</strong><br><span class="badge badge-<?= e($pegawai['status']) ?>"><?= e(ucfirst($pegawai['status'])) ?></span></div>
        <div><strong>Data Wajah</strong><br><?= $pegawai['face_descriptor'] ? '✅ Terdaftar (' . e($pegawai['face_registered_at']) . ')' : '❌ Belum registrasi' ?></div>
    </div>
</div>

<div class="panel">
    <div class="panel-header"><h3>10 Absensi Terakhir</h3></div>
    <?php if (empty($riwayat)): ?>
        <div class="empty-state">Belum ada riwayat absensi.</div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($riwayat as $r): ?>
            <tr>
                <td><?= format_tanggal_indo($r['tanggal']) ?></td>
                <td><?= e($r['jam_masuk'] ?? '-') ?></td>
                <td><?= e($r['jam_pulang'] ?? '-') ?></td>
                <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
