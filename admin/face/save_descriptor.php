<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
header('Content-Type: application/json');

if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Tidak diizinkan.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$pegawaiId = (int) ($input['pegawai_id'] ?? 0);
$descriptor = $input['descriptor'] ?? null;
$foto = $input['foto'] ?? null;

if (!$pegawaiId || !$descriptor || count($descriptor) < 100) {
    echo json_encode(['success' => false, 'message' => 'Data wajah tidak valid.']);
    exit;
}

// Simpan foto referensi wajah (opsional, untuk audit visual)
$fotoPath = null;
if ($foto && preg_match('/^data:image\/(\w+);base64,/', $foto, $m)) {
    $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
    $data = base64_decode(substr($foto, strpos($foto, ',') + 1));
    $filename = 'wajah_' . $pegawaiId . '_' . time() . '.' . $ext;
    $dir = __DIR__ . '/../../assets/uploads/faces/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($dir . $filename, $data);
    $fotoPath = 'assets/uploads/faces/' . $filename;
}

$stmt = $pdo->prepare("UPDATE pegawai SET face_descriptor = ?, face_registered_at = NOW()" .
    ($fotoPath ? ", foto_profil = ?" : "") . " WHERE id = ?");
if ($fotoPath) {
    $stmt->execute([json_encode($descriptor), $fotoPath, $pegawaiId]);
} else {
    $stmt->execute([json_encode($descriptor), $pegawaiId]);
}

catat_audit($pdo, 'Registrasi/update data wajah', 'pegawai', $pegawaiId, 'Data wajah pegawai diperbarui');

$stmt = $pdo->prepare("SELECT nama FROM pegawai WHERE id = ?");
$stmt->execute([$pegawaiId]);
$nama = $stmt->fetch()['nama'] ?? '';
kirim_notifikasi($pdo, 'pegawai', $pegawaiId, 'Data Wajah Diperbarui', "Data wajah Anda telah diperbarui oleh admin.", 'info');

echo json_encode(['success' => true]);
