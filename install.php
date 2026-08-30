<?php
/**
 * =========================================================
 * SCRIPT INSTALASI AWAL
 * Jalankan file ini SEKALI lewat browser (mis: http://localhost/absensi-bawaslu/install.php)
 * setelah mengimpor database/schema.sql, untuk membuat akun admin pertama.
 * HAPUS FILE INI setelah proses instalasi selesai demi keamanan.
 * =========================================================
 */
require_once __DIR__ . '/config/database.php';
$baseUrl = '/' . basename(__DIR__);

$pesan = '';
$sudahAdaAdmin = $pdo->query("SELECT COUNT(*) c FROM users")->fetch()['c'] > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$sudahAdaAdmin) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($nama && $email && strlen($password) >= 6) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?,?,?, 'admin')");
        $stmt->execute([$nama, $email, $hash]);
        $pesan = "✅ Akun admin berhasil dibuat! Silakan <a href='<?= BASE_URL ?>/index.php'>login di sini</a>. Jangan lupa hapus file install.php.";
        $sudahAdaAdmin = true;
    } else {
        $pesan = "❌ Semua field wajib diisi, password minimal 6 karakter.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Instalasi - Absensi Wajah Bawaslu Kalsel</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <h1>Instalasi Awal Sistem</h1>
        <p class="subtitle">Buat akun admin pertama</p>
        <?php if ($pesan): ?><div class="alert <?= str_contains($pesan,'✅') ? 'alert-success' : 'alert-danger' ?>"><?= $pesan ?></div><?php endif; ?>

        <?php if ($sudahAdaAdmin && !$pesan): ?>
            <p>Akun admin sudah ada. Silakan <a href="<?= BASE_URL ?>/index.php">login di sini</a>.</p>
        <?php elseif (!$sudahAdaAdmin): ?>
        <form method="POST">
            <div class="form-group"><label>Nama Admin</label><input type="text" name="nama" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required minlength="6"></div>
            <button class="btn-login" type="submit">Buat Akun Admin</button>
        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
