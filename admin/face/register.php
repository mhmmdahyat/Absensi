<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$pageTitle = 'Registrasi Data Wajah';
$activeMenu = 'face';

$selectedId = (int) ($_GET['pegawai_id'] ?? 0);
$daftarPegawai = $pdo->query("SELECT id, nip, nama, face_descriptor, face_registered_at FROM pegawai WHERE status='aktif' ORDER BY nama")->fetchAll();

require __DIR__ . '/../../includes/admin_header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Registrasi & Kelola Data Wajah</h3></div>
    <div class="form-group" style="max-width:420px;">
        <label>Pilih Pegawai</label>
        <select id="selectPegawai" onchange="window.location.href='?pegawai_id='+this.value">
            <option value="">-- Pilih pegawai --</option>
            <?php foreach ($daftarPegawai as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $p['id'] == $selectedId ? 'selected' : '' ?>>
                    <?= e($p['nama']) ?> (<?= e($p['nip']) ?>) <?= $p['face_descriptor'] ? '✅' : '' ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<?php if ($selectedId):
    $stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
    $stmt->execute([$selectedId]);
    $pegawai = $stmt->fetch();
    if (!$pegawai) {
        echo '<div class="alert alert-danger">Pegawai tidak ditemukan.</div>';
    } else {
?>
<div class="panel">
    <div class="panel-header">
        <h3>Data Wajah — <?= e($pegawai['nama']) ?></h3>
        <?php if ($pegawai['face_descriptor']): ?>
            <a href="<?= BASE_URL ?>/admin/face/delete.php?id=<?= $pegawai['id'] ?>" onclick="return confirm('Hapus data wajah pegawai ini?')" class="btn btn-danger btn-sm">Hapus Data Wajah</a>
        <?php endif; ?>
    </div>

    <?php if ($pegawai['face_descriptor']): ?>
        <p style="color:#166534;font-weight:600;">✅ Wajah sudah terdaftar sejak <?= e($pegawai['face_registered_at']) ?>. Anda bisa memperbarui dengan mengambil ulang di bawah ini.</p>
    <?php else: ?>
        <p style="color:#92400e;font-weight:600;">⚠️ Pegawai ini belum memiliki data wajah terdaftar.</p>
    <?php endif; ?>

    <div class="face-camera-box">
        <video id="video" autoplay muted playsinline></video>
        <div id="faceStatus" class="face-status info">Klik "Nyalakan Kamera" untuk mulai.</div>
        <div style="margin-top:14px;display:flex;gap:10px;justify-content:center;">
            <button class="btn btn-outline" id="btnKamera" onclick="toggleKamera()">Nyalakan Kamera</button>
            <button class="btn btn-primary" id="btnAmbil" onclick="ambilDanSimpan()" disabled>Ambil & Simpan Wajah</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/face-recognition.js"></script>
<script>
const pegawaiId = <?= (int) $pegawai['id'] ?>;
let stream = null;
const video = document.getElementById('video');
const statusEl = document.getElementById('faceStatus');
const btnKamera = document.getElementById('btnKamera');
const btnAmbil = document.getElementById('btnAmbil');

function setStatus(msg, tipe) {
    statusEl.textContent = msg;
    statusEl.className = 'face-status ' + (tipe || 'info');
}

async function toggleKamera() {
    if (stream) {
        matikanKamera(stream);
        stream = null;
        btnKamera.textContent = 'Nyalakan Kamera';
        btnAmbil.disabled = true;
        setStatus('Kamera dimatikan.', 'info');
        return;
    }
    try {
        setStatus('Memuat model AI, mohon tunggu...', 'info');
        await muatModelFaceApi((m) => setStatus(m, 'info'));
        stream = await nyalakanKamera(video);
        btnKamera.textContent = 'Matikan Kamera';
        btnAmbil.disabled = false;
        setStatus('Kamera aktif. Posisikan wajah di tengah, lalu klik "Ambil & Simpan Wajah".', 'info');
    } catch (err) {
        setStatus('Gagal mengakses kamera: ' + err.message, 'error');
    }
}

async function ambilDanSimpan() {
    setStatus('Mendeteksi wajah...', 'info');
    const descriptor = await ambilDescriptorWajah(video);
    if (!descriptor) {
        setStatus('Wajah tidak terdeteksi. Pastikan pencahayaan cukup dan wajah menghadap kamera.', 'error');
        return;
    }
    const foto = screenshotDariVideo(video);

    const res = await fetch('<?= BASE_URL ?>/admin/face/save_descriptor.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            pegawai_id: pegawaiId,
            descriptor: Array.from(descriptor),
            foto: foto,
        }),
    });
    const data = await res.json();
    if (data.success) {
        setStatus('✅ Data wajah berhasil disimpan!', 'success');
        setTimeout(() => location.reload(), 1200);
    } else {
        setStatus('Gagal menyimpan: ' + data.message, 'error');
    }
}
</script>
<?php } endif; ?>

<?php require __DIR__ . '/../../includes/admin_footer.php'; ?>
