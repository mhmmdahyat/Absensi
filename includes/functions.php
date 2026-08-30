<?php
// =========================================================
// Kumpulan fungsi bantuan (helper functions)
// =========================================================

session_status() === PHP_SESSION_NONE && session_start();

if (!defined('BASE_URL')) {
    define('BASE_URL', '/' . basename(dirname(__DIR__)));
}


/** Ambil nilai pengaturan dari tabel `pengaturan` */
function get_setting(PDO $pdo, string $key, $default = null) {
    static $cache = [];
    if (isset($cache[$key])) return $cache[$key];
    $stmt = $pdo->prepare("SELECT nilai FROM pengaturan WHERE nama_setting = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    $cache[$key] = $row ? $row['nilai'] : $default;
    return $cache[$key];
}

/** Update nilai pengaturan */
function set_setting(PDO $pdo, string $key, $value) {
    $stmt = $pdo->prepare("INSERT INTO pengaturan (nama_setting, nilai) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)");
    return $stmt->execute([$key, $value]);
}

/** Hitung jarak antar dua koordinat (meter) - Haversine formula */
function hitung_jarak_meter($lat1, $lng1, $lat2, $lng2) {
    $earthRadius = 6371000; // meter
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);
    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLng / 2) * sin($dLng / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    return $earthRadius * $c;
}

/** Wajibkan login sebagai admin */
function require_admin() {
    if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

/** Wajibkan login sebagai pegawai */
function require_pegawai() {
    if (empty($_SESSION['pegawai_id'])) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

/** Catat aktivitas ke audit log */
function catat_audit(PDO $pdo, string $aksi, string $tabel = null, int $targetId = null, string $detail = null) {
    $stmt = $pdo->prepare("INSERT INTO audit_log (admin_id, aksi, target_tabel, target_id, detail, ip_address)
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_SESSION['user_id'] ?? null,
        $aksi,
        $tabel,
        $targetId,
        $detail,
        $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
}

/** Kirim notifikasi */
function kirim_notifikasi(PDO $pdo, string $tipePenerima, ?int $penerimaId, string $judul, string $pesan, string $tipe = 'info') {
    $stmt = $pdo->prepare("INSERT INTO notifikasi (penerima_tipe, penerima_id, judul, pesan, tipe) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$tipePenerima, $penerimaId, $judul, $pesan, $tipe]);
}

/** Format tanggal Indonesia, mis: 30 Agustus 2026 */
function format_tanggal_indo($tanggal) {
    $bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $ts = strtotime($tanggal);
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Tentukan status kehadiran berdasarkan jam masuk aktual vs jam masuk + toleransi */
function tentukan_status_masuk(PDO $pdo, string $jamMasukAktual) {
    $jamMasuk = get_setting($pdo, 'jam_masuk', '08:00');
    $toleransi = (int) get_setting($pdo, 'toleransi_terlambat', '15');
    $batasTepatWaktu = date('H:i:s', strtotime($jamMasuk) + $toleransi * 60);
    return $jamMasukAktual > $batasTepatWaktu ? 'terlambat' : 'hadir';
}

/** Escape output HTML singkat */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/** Redirect helper */
function redirect($path) {
    header("Location: $path");
    exit;
}
