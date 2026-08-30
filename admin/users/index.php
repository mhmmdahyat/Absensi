<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Manajemen Pengguna';
$activeMenu = 'users';

// Tambah admin baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah_admin') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $cek = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $cek->execute([$email]);
    if ($cek->fetch()) {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Email sudah digunakan.'];
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?,?,?, 'admin')");
        $stmt->execute([$nama, $email, $hash]);
        catat_audit($pdo, 'Tambah akun admin', 'users', $pdo->lastInsertId(), "Menambahkan admin $nama");
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Akun admin baru berhasil ditambahkan.'];
    }
    redirect(BASE_URL . '/admin/users/index.php');
}

$daftarAdmin = $pdo->query("SELECT * FROM users ORDER BY nama")->fetchAll();
$daftarPegawai = $pdo->query("SELECT id, nip, nama FROM pegawai WHERE status='aktif' ORDER BY nama")->fetchAll();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require __DIR__ . '/../../includes/admin_header.php';
?>

<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>

<div class="panel">
    <div class="panel-header"><h3>Akun Admin</h3></div>
    <table class="table">
        <thead><tr><th>Nama</th><th>Email</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftarAdmin as $u): ?>
            <tr>
                <td><?= e($u['nama']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge badge-<?= e($u['status']) ?>"><?= e(ucfirst($u['status'])) ?></span></td>
                <td><?= e($u['created_at']) ?></td>
                <td>
                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                    <a href="<?= BASE_URL ?>/admin/users/toggle_admin.php?id=<?= $u['id'] ?>"
                       onclick="return confirm('Ubah status akun ini?')" class="btn btn-outline btn-sm">
                       <?= $u['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                    </a>
                    <?php else: ?><em style="color:#9ca3af;font-size:12px;">Akun Anda</em><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h4 style="margin:20px 0 12px;color:var(--primary-dark);">+ Tambah Akun Admin</h4>
    <form method="POST" class="form-row" style="align-items:end;">
        <input type="hidden" name="aksi" value="tambah_admin">
        <div class="form-group"><label>Nama</label><input type="text" name="nama" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <div class="form-group"><button class="btn btn-primary" type="submit">Tambah</button></div>
    </form>
</div>

<div class="panel">
    <div class="panel-header"><h3>Reset Password Pegawai</h3></div>
    <form method="POST" action="<?= BASE_URL ?>/admin/users/reset_password.php" class="form-row" style="align-items:end;">
        <div class="form-group">
            <label>Pilih Pegawai</label>
            <select name="pegawai_id" required style="min-width:220px;">
                <option value="">-- Pilih --</option>
                <?php foreach ($daftarPegawai as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= e($p['nama']) ?> (<?= e($p['nip']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Password Baru</label><input type="password" name="password" required></div>
        <div class="form-group"><button class="btn btn-primary" type="submit">Reset Password</button></div>
    </form>
</div>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
