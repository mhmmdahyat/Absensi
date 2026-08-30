<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Edit Pegawai';
$activeMenu = 'pegawai';
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
$stmt->execute([$id]);
$pegawai = $stmt->fetch();
if (!$pegawai) { redirect(BASE_URL . '/admin/pegawai/list.php'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $jabatan = trim($_POST['jabatan']);
    $bidang = trim($_POST['bidang']);
    $email = trim($_POST['email']);
    $noHp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);
    $passwordBaru = $_POST['password'] ?? '';

    if ($nama === '') {
        $error = 'Nama wajib diisi.';
    } else {
        if ($passwordBaru !== '') {
            $hash = password_hash($passwordBaru, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("UPDATE pegawai SET nama=?, jabatan=?, bidang=?, email=?, no_hp=?, alamat=?, password=? WHERE id=?");
            $stmt->execute([$nama, $jabatan, $bidang, $email, $noHp, $alamat, $hash, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE pegawai SET nama=?, jabatan=?, bidang=?, email=?, no_hp=?, alamat=? WHERE id=?");
            $stmt->execute([$nama, $jabatan, $bidang, $email, $noHp, $alamat, $id]);
        }
        catat_audit($pdo, 'Edit data pegawai', 'pegawai', $id, "Mengubah data pegawai $nama");
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Data pegawai berhasil diperbarui.'];
        redirect(BASE_URL . '/admin/pegawai/list.php');
    }
}

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel" style="max-width:720px;">
    <div class="panel-header"><h3>Edit Pegawai — <?= e($pegawai['nama']) ?></h3></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>NIP</label>
                <input type="text" value="<?= e($pegawai['nip']) ?>" disabled>
            </div>
            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="nama" required value="<?= e($pegawai['nama']) ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan" value="<?= e($pegawai['jabatan']) ?>">
            </div>
            <div class="form-group">
                <label>Bidang</label>
                <input type="text" name="bidang" value="<?= e($pegawai['bidang']) ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= e($pegawai['email']) ?>">
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" value="<?= e($pegawai['no_hp']) ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= e($pegawai['alamat']) ?>">
        </div>
        <div class="form-group">
            <label>Reset Password (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" placeholder="Password baru...">
        </div>
        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
        <a href="<?= BASE_URL ?>/admin/pegawai/list.php" class="btn btn-outline">Batal</a>
    </form>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
