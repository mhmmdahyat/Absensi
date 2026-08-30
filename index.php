<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Jika sudah login, langsung arahkan ke dashboard masing-masing
if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    redirect(BASE_URL . '/admin/dashboard.php');
}
if (!empty($_SESSION['pegawai_id'])) {
    redirect(BASE_URL . '/pegawai/dashboard.php');
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
$namaInstansi = get_setting($pdo, 'nama_instansi', 'Bawaslu Provinsi Kalimantan Selatan');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistem Absensi Wajah <?= e($namaInstansi) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="logo-area">
            <div class="badge-logo">B</div>
        </div>
        <h1><?= e($namaInstansi) ?></h1>
        <p class="subtitle">Sistem Absensi Berbasis Pengenalan Wajah</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="role-tabs">
            <button type="button" id="tabAdmin" class="active" onclick="switchTab('admin')">Admin</button>
            <button type="button" id="tabPegawai" onclick="switchTab('pegawai')">Pegawai</button>
        </div>

        <!-- Form login Admin (email) -->
        <form id="formAdmin" action="process_login.php" method="POST">
            <input type="hidden" name="login_type" value="admin">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="admin@bawaslukalsel.go.id" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-login">Masuk sebagai Admin</button>
        </form>

        <!-- Form login Pegawai (NIP) -->
        <form id="formPegawai" action="process_login.php" method="POST" style="display:none;">
            <input type="hidden" name="login_type" value="pegawai">
            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" placeholder="Masukkan NIP" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-login">Masuk sebagai Pegawai</button>
        </form>
    </div>
</div>

<script>
function switchTab(role) {
    const isAdmin = role === 'admin';
    document.getElementById('tabAdmin').classList.toggle('active', isAdmin);
    document.getElementById('tabPegawai').classList.toggle('active', !isAdmin);
    document.getElementById('formAdmin').style.display = isAdmin ? 'block' : 'none';
    document.getElementById('formPegawai').style.display = isAdmin ? 'none' : 'block';
}
</script>
</body>
</html>
