<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if (empty($_SESSION['pegawai_id'])) {
    echo json_encode(['success' => false, 'message' => 'Sesi tidak valid, silakan login ulang.']);
    exit;
}

$pegawaiId = $_SESSION['pegawai_id'];
$input = json_decode(file_get_contents('php://input'), true);
$mode = $input['mode'] ?? '';
$foto = $input['foto'] ?? null;
$lat = $input['lat'] ?? null;
$lng = $input['lng'] ?? null;
$today = date('Y-m-d');
$now = date('H:i:s');

if (!in_array($mode, ['masuk', 'pulang'])) {
    echo json_encode(['success' => false, 'message' => 'Mode absen tidak valid.']);
    exit;
}

// Simpan foto
$fotoPath = null;
if ($foto && preg_match('/^data:image\/(\w+);base64,/', $foto, $m)) {
    $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
    $data = base64_decode(substr($foto, strpos($foto, ',') + 1));
    $filename = "absen_{$mode}_{$pegawaiId}_" . time() . ".$ext";
    $dir = __DIR__ . '/../assets/uploads/absensi/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($dir . $filename, $data);
    $fotoPath = 'assets/uploads/absensi/' . $filename;
}

$stmt = $pdo->prepare("SELECT * FROM absensi WHERE pegawai_id = ? AND tanggal = ?");
$stmt->execute([$pegawaiId, $today]);
$existing = $stmt->fetch();

if ($mode === 'masuk') {
    if ($existing) {
        echo json_encode(['success' => false, 'message' => 'Anda sudah melakukan absen masuk hari ini.']);
        exit;
    }
    $status = tentukan_status_masuk($pdo, $now);
    $stmt = $pdo->prepare("INSERT INTO absensi (pegawai_id, tanggal, jam_masuk, foto_masuk, lokasi_masuk_lat, lokasi_masuk_lng, status)
        VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$pegawaiId, $today, $now, $fotoPath, $lat, $lng, $status]);

    if ($status === 'terlambat') {
        kirim_notifikasi($pdo, 'admin', null, 'Pegawai Terlambat', "Pegawai ID $pegawaiId absen masuk pukul $now (terlambat).", 'keterlambatan');
    }
    kirim_notifikasi($pdo, 'pegawai', $pegawaiId, 'Absen Masuk Berhasil', "Absen masuk tercatat pukul $now.", 'absensi');

} else { // pulang
    if (!$existing) {
        echo json_encode(['success' => false, 'message' => 'Anda belum melakukan absen masuk hari ini.']);
        exit;
    }
    if ($existing['jam_pulang']) {
        echo json_encode(['success' => false, 'message' => 'Anda sudah melakukan absen pulang hari ini.']);
        exit;
    }
    $stmt = $pdo->prepare("UPDATE absensi SET jam_pulang=?, foto_pulang=?, lokasi_pulang_lat=?, lokasi_pulang_lng=? WHERE id=?");
    $stmt->execute([$now, $fotoPath, $lat, $lng, $existing['id']]);

    kirim_notifikasi($pdo, 'pegawai', $pegawaiId, 'Absen Pulang Berhasil', "Absen pulang tercatat pukul $now.", 'absensi');
}

echo json_encode(['success' => true]);
