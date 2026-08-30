<?php
// Wajib: $pageTitle dan $activeMenu didefinisikan sebelum include file ini
require_admin();
$namaInstansi = get_setting($pdo, 'nama_instansi', 'Bawaslu Provinsi Kalimantan Selatan');
$initial = strtoupper(substr($_SESSION['user_nama'] ?? 'A', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Admin') ?> - Absensi Wajah</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <?= e($namaInstansi) ?>
            <small>Panel Admin</small>
        </div>
        <nav>
            <a href="<?= BASE_URL ?>/admin/dashboard.php" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>

            <div class="section-label">Data Pegawai</div>
            <a href="<?= BASE_URL ?>/admin/pegawai/list.php" class="<?= $activeMenu === 'pegawai' ? 'active' : '' ?>">👤 Data Pegawai</a>
            <a href="<?= BASE_URL ?>/admin/face/register.php" class="<?= $activeMenu === 'face' ? 'active' : '' ?>">🧠 Registrasi Wajah</a>

            <div class="section-label">Absensi</div>
            <a href="<?= BASE_URL ?>/admin/absensi/index.php" class="<?= $activeMenu === 'absensi' ? 'active' : '' ?>">🗓️ Data Absensi</a>
            <a href="<?= BASE_URL ?>/admin/riwayat/index.php" class="<?= $activeMenu === 'riwayat' ? 'active' : '' ?>">📜 Riwayat Absensi</a>
            <a href="<?= BASE_URL ?>/admin/laporan/index.php" class="<?= $activeMenu === 'laporan' ? 'active' : '' ?>">📄 Laporan</a>

            <div class="section-label">Sistem</div>
            <a href="<?= BASE_URL ?>/admin/users/index.php" class="<?= $activeMenu === 'users' ? 'active' : '' ?>">🔐 Manajemen Pengguna</a>
            <a href="<?= BASE_URL ?>/admin/pengaturan/index.php" class="<?= $activeMenu === 'pengaturan' ? 'active' : '' ?>">⚙️ Pengaturan</a>
            <a href="<?= BASE_URL ?>/admin/notifikasi/index.php" class="<?= $activeMenu === 'notifikasi' ? 'active' : '' ?>">🔔 Notifikasi</a>
            <a href="<?= BASE_URL ?>/admin/audit_log/index.php" class="<?= $activeMenu === 'audit' ? 'active' : '' ?>">🕵️ Audit Log</a>
        </nav>
        <div class="logout-area">
            <a href="<?= BASE_URL ?>/logout.php">🚪 Keluar</a>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button onclick="document.getElementById('sidebar').classList.toggle('open')"
                        style="display:none;border:none;background:none;font-size:20px;cursor:pointer" id="burgerBtn">☰</button>
                <h2><?= e($pageTitle ?? '') ?></h2>
            </div>
            <div class="user-chip">
                <span><?= e($_SESSION['user_nama'] ?? '') ?></span>
                <div class="avatar"><?= e($initial) ?></div>
            </div>
        </div>
        <div class="content">
