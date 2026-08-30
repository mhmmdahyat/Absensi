<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
if ($id !== (int) $_SESSION['user_id']) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $u = $stmt->fetch();
    if ($u) {
        $statusBaru = $u['status'] === 'aktif' ? 'nonaktif' : 'aktif';
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->execute([$statusBaru, $id]);
        catat_audit($pdo, 'Ubah status akun admin', 'users', $id, "Status {$u['nama']} diubah menjadi $statusBaru");
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Status akun {$u['nama']} berhasil diubah."];
    }
}
redirect(BASE_URL . '/admin/users/index.php');
