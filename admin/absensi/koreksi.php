<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Koreksi Absensi';
$activeMenu = 'absensi';

$id = (int) ($_GET['id'] ?? 0);
$isTambah = ($_GET['tambah'] ?? '') === '1';
$absensi = null;
$pegawai = null;

if ($isTambah) {
    $pegawaiId = (int) ($_GET['pegawai_id'] ?? 0);
    $tanggal = $_GET['tanggal'] ?? date('Y-m-d');
    $stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
    $stmt->execute([$pegawaiId]);
    $pegawai = $stmt->fetch();
    if (!$pegawai) redirect(BASE_URL . '/admin/absensi/index.php');
} else {
    $stmt = $pdo->prepare("SELECT a.*, p.nama, p.nip FROM absensi a JOIN pegawai p ON p.id=a.pegawai_id WHERE a.id = ?");
    $stmt->execute([$id]);
    $absensi = $stmt->fetch();
    if (!$absensi) redirect(BASE_URL . '/admin/absensi/index.php');
    $pegawaiId = $absensi['pegawai_id'];
    $tanggal = $absensi['tanggal'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jamMasuk = $_POST['jam_masuk'] ?: null;
    $jamPulang = $_POST['jam_pulang'] ?: null;
    $status = $_POST['status'];
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($isTambah) {
        $stmt = $pdo->prepare("INSERT INTO absensi (pegawai_id, tanggal, jam_masuk, jam_pulang, status, keterangan, is_koreksi, dikoreksi_oleh)
            VALUES (?,?,?,?,?,?,1,?)");
        $stmt->execute([$pegawaiId, $tanggal, $jamMasuk, $jamPulang, $status, $keterangan, $_SESSION['user_id']]);
        $targetId = $pdo->lastInsertId();
        catat_audit($pdo, 'Tambah absensi manual', 'absensi', $targetId, "Menandai manual absensi {$pegawai['nama']} tgl $tanggal");
    } else {
        $stmt = $pdo->prepare("UPDATE absensi SET jam_masuk=?, jam_pulang=?, status=?, keterangan=?, is_koreksi=1, dikoreksi_oleh=? WHERE id=?");
        $stmt->execute([$jamMasuk, $jamPulang, $status, $keterangan, $_SESSION['user_id'], $id]);
        catat_audit($pdo, 'Koreksi absensi', 'absensi', $id, "Mengoreksi absensi {$absensi['nama']} tgl {$absensi['tanggal']}");
    }
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Data absensi berhasil disimpan.'];
    redirect(BASE_URL . '/admin/absensi/index.php?tanggal=' . $tanggal);
}

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel" style="max-width:600px;">
    <div class="panel-header">
        <h3><?= $isTambah ? 'Tandai Absensi Manual' : 'Koreksi Absensi' ?> — <?= e($pegawai['nama'] ?? $absensi['nama']) ?></h3>
    </div>
    <p style="color:#6b7280;font-size:13px;">Tanggal: <strong><?= format_tanggal_indo($tanggal) ?></strong></p>
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Jam Masuk</label>
                <input type="time" name="jam_masuk" value="<?= e($absensi['jam_masuk'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Jam Pulang</label>
                <input type="time" name="jam_pulang" value="<?= e($absensi['jam_pulang'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <?php foreach (['hadir','terlambat','izin','sakit','alpa'] as $s): ?>
                    <option value="<?= $s ?>" <?= ($absensi['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Keterangan Koreksi</label>
            <input type="text" name="keterangan" value="<?= e($absensi['keterangan'] ?? '') ?>" placeholder="Alasan koreksi / catatan...">
        </div>
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a href="<?= BASE_URL ?>/admin/absensi/index.php?tanggal=<?= e($tanggal) ?>" class="btn btn-outline">Batal</a>
    </form>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
