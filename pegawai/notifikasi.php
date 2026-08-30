<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_pegawai();

$pageTitle = 'Notifikasi';
$activeMenu = 'notifikasi';
$pegawaiId = $_SESSION['pegawai_id'];

if (($_GET['aksi'] ?? '') === 'tandai_semua') {
    $stmt = $pdo->prepare("UPDATE notifikasi SET is_read = 1 WHERE penerima_tipe='pegawai' AND (penerima_id = ? OR penerima_id IS NULL)");
    $stmt->execute([$pegawaiId]);
    redirect(BASE_URL . '/pegawai/notifikasi.php');
}

$stmt = $pdo->prepare("SELECT * FROM notifikasi WHERE penerima_tipe='pegawai' AND (penerima_id = ? OR penerima_id IS NULL) ORDER BY created_at DESC LIMIT 50");
$stmt->execute([$pegawaiId]);
$daftar = $stmt->fetchAll();

require __DIR__ . '/../includes/pegawai_header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Notifikasi Saya</h3>
        <a href="?aksi=tandai_semua" class="btn btn-outline btn-sm">Tandai semua sudah dibaca</a>
    </div>
    <?php if (empty($daftar)): ?>
        <div class="empty-state">Belum ada notifikasi.</div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>Judul</th><th>Pesan</th><th>Waktu</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $n): ?>
            <tr style="<?= $n['is_read'] ? '' : 'font-weight:600;background:#f8fafc;' ?>">
                <td><?= e($n['judul']) ?></td>
                <td><?= e($n['pesan']) ?></td>
                <td><?= e($n['created_at']) ?></td>
                <td><?= $n['is_read'] ? 'Dibaca' : 'Baru' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/pegawai_footer.php'; ?>
