<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_pegawai();

$pageTitle = 'Profil Saya';
$activeMenu = 'profil';
$pegawaiId = $_SESSION['pegawai_id'];

$stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
$stmt->execute([$pegawaiId]);
$pegawai = $stmt->fetch();

$error = ''; $sukses = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noHp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);
    $passwordBaru = $_POST['password'] ?? '';

    if ($passwordBaru !== '') {
        $hash = password_hash($passwordBaru, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE pegawai SET no_hp=?, alamat=?, password=? WHERE id=?");
        $stmt->execute([$noHp, $alamat, $hash, $pegawaiId]);
    } else {
        $stmt = $pdo->prepare("UPDATE pegawai SET no_hp=?, alamat=? WHERE id=?");
        $stmt->execute([$noHp, $alamat, $pegawaiId]);
    }
    $sukses = 'Profil berhasil diperbarui.';
    $stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
    $stmt->execute([$pegawaiId]);
    $pegawai = $stmt->fetch();
}

require __DIR__ . '/../includes/pegawai_header.php';
?>

<div class="panel" style="max-width:600px;">
    <div class="panel-header"><h3>Profil Saya</h3></div>
    <?php if ($sukses): ?><div class="alert alert-success"><?= e($sukses) ?></div><?php endif; ?>

    <div style="text-align:center;margin-bottom:20px;">
        <?php if ($pegawai['foto_profil']): ?>
            <img src="<?= BASE_URL ?>/<?= e($pegawai['foto_profil']) ?>" style="width:120px;height:120px;border-radius:50%;object-fit:cover;">
        <?php else: ?>
            <div class="avatar" style="width:120px;height:120px;font-size:40px;margin:0 auto;"><?= strtoupper(substr($pegawai['nama'],0,1)) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-row" style="margin-bottom:16px;">
        <div><strong>NIP</strong><br><?= e($pegawai['nip']) ?></div>
        <div><strong>Nama</strong><br><?= e($pegawai['nama']) ?></div>
        <div><strong>Jabatan</strong><br><?= e($pegawai['jabatan'] ?: '-') ?></div>
        <div><strong>Bidang</strong><br><?= e($pegawai['bidang'] ?: '-') ?></div>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" value="<?= e($pegawai['email']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" value="<?= e($pegawai['no_hp']) ?>">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= e($pegawai['alamat']) ?>">
        </div>
        <div class="form-group">
            <label>Ganti Password (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" placeholder="Password baru...">
        </div>
        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
    </form>
</div>

<?php require __DIR__ . '/../includes/pegawai_footer.php'; ?>
