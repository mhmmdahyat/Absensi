<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$loginType = $_POST['login_type'] ?? '';

if ($loginType === 'admin') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        $_SESSION['login_error'] = 'Email atau password admin salah.';
        redirect(BASE_URL . '/index.php');
    }
    if ($user['status'] !== 'aktif') {
        $_SESSION['login_error'] = 'Akun admin ini sudah dinonaktifkan.';
        redirect(BASE_URL . '/index.php');
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nama'] = $user['nama'];
    $_SESSION['role'] = 'admin';

    catat_audit($pdo, 'Login admin', 'users', $user['id']);
    redirect(BASE_URL . '/admin/dashboard.php');

} elseif ($loginType === 'pegawai') {
    $nip = trim($_POST['nip'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM pegawai WHERE nip = ? LIMIT 1");
    $stmt->execute([$nip]);
    $pegawai = $stmt->fetch();

    if (!$pegawai || !password_verify($password, $pegawai['password'])) {
        $_SESSION['login_error'] = 'NIP atau password salah.';
        redirect(BASE_URL . '/index.php');
    }
    if ($pegawai['status'] !== 'aktif') {
        $_SESSION['login_error'] = 'Akun Anda sudah dinonaktifkan. Hubungi admin.';
        redirect(BASE_URL . '/index.php');
    }

    $_SESSION['pegawai_id'] = $pegawai['id'];
    $_SESSION['pegawai_nama'] = $pegawai['nama'];
    $_SESSION['pegawai_nip'] = $pegawai['nip'];

    redirect(BASE_URL . '/pegawai/dashboard.php');

} else {
    $_SESSION['login_error'] = 'Tipe login tidak valid.';
    redirect(BASE_URL . '/index.php');
}
