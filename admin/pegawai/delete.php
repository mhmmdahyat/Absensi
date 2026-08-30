<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$aksi = $_GET['aksi'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
$stmt->execute([$id]);
$pegawai = $stmt->fetch();

if ($pegawai) {
    $statusBaru = $aksi === 'aktifkan' ? 'aktif' : 'nonaktif';
    $stmt = $pdo->prepare("UPDATE pegawai SET status = ? WHERE id = ?");
    $stmt->execute([$statusBaru, $id]);

    catat_audit($pdo, ucfirst($statusBaru) . ' pegawai', 'pegawai', $id, "Status {$pegawai['nama']} diubah menjadi $statusBaru");
    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Pegawai {$pegawai['nama']} berhasil di-$statusBaru" . "kan."];
}

redirect(BASE_URL . '/admin/pegawai/list.php');
