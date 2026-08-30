<?php
require_pegawai();
$namaInstansi = get_setting($pdo, 'nama_instansi', 'Bawaslu Provinsi Kalimantan Selatan');
$initial = strtoupper(substr($_SESSION['pegawai_nama'] ?? 'P', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Pegawai') ?> - Absensi Wajah</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <?= e($namaInstansi) ?>
            <small>Portal Pegawai</small>
        </div>
        <nav>
            <a href="<?= BASE_URL ?>/pegawai/dashboard.php" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
            <a href="<?= BASE_URL ?>/pegawai/absensi.php" class="<?= $activeMenu === 'absensi' ? 'active' : '' ?>">🧠 Absensi Wajah</a>
            <a href="<?= BASE_URL ?>/pegawai/riwayat.php" class="<?= $activeMenu === 'riwayat' ? 'active' : '' ?>">📜 Riwayat Absensi</a>
            <a href="<?= BASE_URL ?>/pegawai/notifikasi.php" class="<?= $activeMenu === 'notifikasi' ? 'active' : '' ?>">🔔 Notifikasi</a>
            <a href="<?= BASE_URL ?>/pegawai/profil.php" class="<?= $activeMenu === 'profil' ? 'active' : '' ?>">🙍 Profil Saya</a>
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
                <span><?= e($_SESSION['pegawai_nama'] ?? '') ?> <small style="opacity:.6">(<?= e($_SESSION['pegawai_nip'] ?? '') ?>)</small></span>
                <div class="avatar"><?= e($initial) ?></div>
            </div>
        </div>
        <div class="content">
