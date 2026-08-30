<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Pengaturan Sistem';
$activeMenu = 'pengaturan';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['nama_instansi','jam_masuk','jam_pulang','toleransi_terlambat','kantor_lat','kantor_lng','radius_meter','face_match_threshold'];
    foreach ($fields as $f) {
        if (isset($_POST[$f])) set_setting($pdo, $f, trim($_POST[$f]));
    }
    catat_audit($pdo, 'Ubah pengaturan sistem', 'pengaturan', null, 'Admin memperbarui pengaturan sistem');
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Pengaturan berhasil disimpan.'];
    redirect(BASE_URL . '/admin/pengaturan/index.php');
}

$settings = [];
foreach ($pdo->query("SELECT nama_setting, nilai FROM pengaturan")->fetchAll() as $r) {
    $settings[$r['nama_setting']] = $r['nilai'];
}
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require __DIR__ . '/../../includes/admin_header.php';
?>

<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>

<div class="panel" style="max-width:640px;">
    <div class="panel-header"><h3>Pengaturan Umum & Jam Kerja</h3></div>
    <form method="POST">
        <div class="form-group">
            <label>Nama Instansi</label>
            <input type="text" name="nama_instansi" value="<?= e($settings['nama_instansi'] ?? '') ?>">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Jam Masuk Kerja</label>
                <input type="time" name="jam_masuk" value="<?= e($settings['jam_masuk'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Jam Pulang Kerja</label>
                <input type="time" name="jam_pulang" value="<?= e($settings['jam_pulang'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Toleransi Keterlambatan (menit)</label>
            <input type="number" name="toleransi_terlambat" value="<?= e($settings['toleransi_terlambat'] ?? '') ?>">
        </div>

        <hr style="margin:22px 0;border:none;border-top:1px solid #eef1f5;">
        <h4 style="margin:0 0 12px;color:var(--primary-dark);">Lokasi & Radius Absen</h4>
        <div class="form-row">
            <div class="form-group">
                <label>Latitude Kantor</label>
                <input type="text" name="kantor_lat" value="<?= e($settings['kantor_lat'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Longitude Kantor</label>
                <input type="text" name="kantor_lng" value="<?= e($settings['kantor_lng'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Radius Diizinkan (meter)</label>
            <input type="number" name="radius_meter" value="<?= e($settings['radius_meter'] ?? '') ?>">
        </div>
        <p style="font-size:12px;color:#6b7280;">Tips: buka Google Maps, klik lokasi kantor Bawaslu, salin koordinat latitude/longitude yang muncul.</p>

        <hr style="margin:22px 0;border:none;border-top:1px solid #eef1f5;">
        <h4 style="margin:0 0 12px;color:var(--primary-dark);">Pengenalan Wajah</h4>
        <div class="form-group">
            <label>Ambang Batas Kecocokan Wajah (0.3 ketat — 0.6 longgar)</label>
            <input type="text" name="face_match_threshold" value="<?= e($settings['face_match_threshold'] ?? '') ?>">
        </div>

        <button class="btn btn-primary" type="submit">Simpan Pengaturan</button>
    </form>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
