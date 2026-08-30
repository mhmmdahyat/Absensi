<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Tambah Pegawai';
$activeMenu = 'pegawai';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nip = trim($_POST['nip']);
    $nama = trim($_POST['nama']);
    $jabatan = trim($_POST['jabatan']);
    $bidang = trim($_POST['bidang']);
    $email = trim($_POST['email']);
    $noHp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);
    $password = $_POST['password'];

    if ($nip === '' || $nama === '' || $password === '') {
        $error = 'NIP, Nama, dan Password wajib diisi.';
    } else {
        $cek = $pdo->prepare("SELECT id FROM pegawai WHERE nip = ?");
        $cek->execute([$nip]);
        if ($cek->fetch()) {
            $error = 'NIP sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO pegawai (nip, nama, jabatan, bidang, email, no_hp, alamat, password)
                VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([$nip, $nama, $jabatan, $bidang, $email, $noHp, $alamat, $hash]);
            $newId = $pdo->lastInsertId();

            catat_audit($pdo, 'Tambah pegawai', 'pegawai', $newId, "Menambahkan pegawai $nama ($nip)");
            $_SESSION['flash'] = ['type' => 'success', 'msg' => "Pegawai $nama berhasil ditambahkan. Jangan lupa registrasi data wajahnya."];
            redirect(BASE_URL . '/admin/pegawai/list.php');
        }
    }
}

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel" style="max-width:720px;">
    <div class="panel-header"><h3>Tambah Pegawai Baru</h3></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>NIP *</label>
                <input type="text" name="nip" required value="<?= e($_POST['nip'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="nama" required value="<?= e($_POST['nama'] ?? '') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan" value="<?= e($_POST['jabatan'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Bidang</label>
                <input type="text" name="bidang" value="<?= e($_POST['bidang'] ?? '') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" value="<?= e($_POST['no_hp'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= e($_POST['alamat'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Password Akun Pegawai *</label>
            <input type="password" name="password" required>
        </div>
        <button class="btn btn-primary" type="submit">Simpan Pegawai</button>
        <a href="<?= BASE_URL ?>/admin/pegawai/list.php" class="btn btn-outline">Batal</a>
    </form>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
