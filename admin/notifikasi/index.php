<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Notifikasi';
$activeMenu = 'notifikasi';

// Tandai semua terbaca
if (($_GET['aksi'] ?? '') === 'tandai_semua') {
    $pdo->exec("UPDATE notifikasi SET is_read = 1 WHERE penerima_tipe = 'admin'");
    redirect(BASE_URL . '/admin/notifikasi/index.php');
}

$stmt = $pdo->query("SELECT * FROM notifikasi WHERE penerima_tipe = 'admin' ORDER BY created_at DESC LIMIT 50");
$daftar = $stmt->fetchAll();

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Notifikasi Sistem</h3>
        <a href="?aksi=tandai_semua" class="btn btn-outline btn-sm">Tandai semua sudah dibaca</a>
    </div>
    <?php if (empty($daftar)): ?>
        <div class="empty-state">Belum ada notifikasi.</div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>Judul</th><th>Pesan</th><th>Tipe</th><th>Waktu</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $n): ?>
            <tr style="<?= $n['is_read'] ? '' : 'font-weight:600;background:#f8fafc;' ?>">
                <td><?= e($n['judul']) ?></td>
                <td><?= e($n['pesan']) ?></td>
                <td><span class="badge badge-izin"><?= e($n['tipe']) ?></span></td>
                <td><?= e($n['created_at']) ?></td>
                <td><?= $n['is_read'] ? 'Dibaca' : 'Baru' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
