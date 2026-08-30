<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Audit Log';
$activeMenu = 'audit';

$stmt = $pdo->query("
    SELECT al.*, u.nama AS admin_nama
    FROM audit_log al LEFT JOIN users u ON u.id = al.admin_id
    ORDER BY al.created_at DESC LIMIT 100
");
$daftar = $stmt->fetchAll();

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Audit Log Aktivitas Admin</h3></div>
    <?php if (empty($daftar)): ?>
        <div class="empty-state">Belum ada aktivitas tercatat.</div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>Waktu</th><th>Admin</th><th>Aksi</th><th>Target</th><th>Detail</th><th>IP</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $log): ?>
            <tr>
                <td><?= e($log['created_at']) ?></td>
                <td><?= e($log['admin_nama'] ?? 'Sistem') ?></td>
                <td><?= e($log['aksi']) ?></td>
                <td><?= e($log['target_tabel'] ? $log['target_tabel'] . ' #' . $log['target_id'] : '-') ?></td>
                <td><?= e($log['detail']) ?></td>
                <td><?= e($log['ip_address']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
