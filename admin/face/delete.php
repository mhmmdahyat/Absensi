<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT nama FROM pegawai WHERE id = ?");
$stmt->execute([$id]);
$pegawai = $stmt->fetch();

if ($pegawai) {
    $stmt = $pdo->prepare("UPDATE pegawai SET face_descriptor = NULL, face_registered_at = NULL WHERE id = ?");
    $stmt->execute([$id]);
    catat_audit($pdo, 'Hapus data wajah', 'pegawai', $id, "Data wajah {$pegawai['nama']} dihapus");
    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Data wajah {$pegawai['nama']} berhasil dihapus."];
}

redirect(BASE_URL . '/admin/face/register.php?pegawai_id=' . $id);
