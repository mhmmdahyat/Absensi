<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pegawaiId = (int) $_POST['pegawai_id'];
    $password = $_POST['password'];
    $hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("UPDATE pegawai SET password = ? WHERE id = ?");
    $stmt->execute([$hash, $pegawaiId]);

    $stmt = $pdo->prepare("SELECT nama FROM pegawai WHERE id = ?");
    $stmt->execute([$pegawaiId]);
    $nama = $stmt->fetch()['nama'] ?? '';

    catat_audit($pdo, 'Reset password pegawai', 'pegawai', $pegawaiId, "Password $nama direset oleh admin");
    kirim_notifikasi($pdo, 'pegawai', $pegawaiId, 'Password Direset', 'Password akun Anda telah direset oleh admin. Segera login dengan password baru.', 'info');

    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Password $nama berhasil direset."];
}
redirect(BASE_URL . '/admin/users/index.php');
