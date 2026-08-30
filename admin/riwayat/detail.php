<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Detail Absensi';
$activeMenu = 'riwayat';
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT a.*, p.nama, p.nip, p.jabatan FROM absensi a JOIN pegawai p ON p.id=a.pegawai_id WHERE a.id=?");
$stmt->execute([$id]);
$a = $stmt->fetch();
if (!$a) redirect(BASE_URL . '/admin/riwayat/index.php');

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Detail Absensi — <?= e($a['nama']) ?> (<?= format_tanggal_indo($a['tanggal']) ?>)</h3></div>
    <div class="form-row">
        <div style="text-align:center;">
            <strong>Foto Absen Masuk</strong><br>
            <?php if ($a['foto_masuk']): ?>
                <img src="<?= BASE_URL ?>/<?= e($a['foto_masuk']) ?>" style="max-width:280px;border-radius:10px;margin-top:8px;">
            <?php else: ?><p style="color:#9ca3af;">Tidak ada foto</p><?php endif; ?>
            <p>Jam masuk: <strong><?= e($a['jam_masuk'] ?? '-') ?></strong></p>
        </div>
        <div style="text-align:center;">
            <strong>Foto Absen Pulang</strong><br>
            <?php if ($a['foto_pulang']): ?>
                <img src="<?= BASE_URL ?>/<?= e($a['foto_pulang']) ?>" style="max-width:280px;border-radius:10px;margin-top:8px;">
            <?php else: ?><p style="color:#9ca3af;">Tidak ada foto</p><?php endif; ?>
            <p>Jam pulang: <strong><?= e($a['jam_pulang'] ?? '-') ?></strong></p>
        </div>
    </div>
    <p>Status: <span class="badge badge-<?= e($a['status']) ?>"><?= e(ucfirst($a['status'])) ?></span></p>
    <?php if ($a['keterangan']): ?><p>Keterangan: <?= e($a['keterangan']) ?></p><?php endif; ?>
    <a href="<?= BASE_URL ?>/admin/riwayat/index.php?pegawai_id=<?= $a['pegawai_id'] ?>" class="btn btn-outline">← Kembali</a>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
