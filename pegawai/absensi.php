<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_pegawai();

$pageTitle = 'Absensi Wajah';
$activeMenu = 'absensi';
$pegawaiId = $_SESSION['pegawai_id'];
$today = date('Y-m-d');

$stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
$stmt->execute([$pegawaiId]);
$pegawai = $stmt->fetch();

if (!$pegawai['face_descriptor']) {
    require __DIR__ . '/../includes/pegawai_header.php';
    echo '<div class="alert alert-danger">Data wajah Anda belum didaftarkan oleh admin. Silakan hubungi admin terlebih dahulu.</div>';
    require __DIR__ . '/../includes/pegawai_footer.php';
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM absensi WHERE pegawai_id = ? AND tanggal = ?");
$stmt->execute([$pegawaiId, $today]);
$absensiHariIni = $stmt->fetch();

$mode = (!$absensiHariIni) ? 'masuk' : ((!$absensiHariIni['jam_pulang']) ? 'pulang' : 'selesai');

$kantorLat = get_setting($pdo, 'kantor_lat');
$kantorLng = get_setting($pdo, 'kantor_lng');
$radius = get_setting($pdo, 'radius_meter');
$threshold = get_setting($pdo, 'face_match_threshold', '0.5');

require __DIR__ . '/../includes/pegawai_header.php';
?>

<div class="panel">
    <div class="panel-header"><h3>Absensi Wajah — <?= $mode === 'masuk' ? 'Absen Masuk' : ($mode === 'pulang' ? 'Absen Pulang' : 'Selesai') ?></h3></div>

    <?php if ($mode === 'selesai'): ?>
        <p style="color:#166534;font-weight:600;">✅ Anda sudah menyelesaikan absensi masuk & pulang hari ini. Sampai jumpa besok!</p>
    <?php else: ?>
        <div class="face-camera-box">
            <video id="video" autoplay muted playsinline></video>
            <div id="faceStatus" class="face-status info">Klik "Nyalakan Kamera" untuk memulai absen <?= $mode ?>.</div>
            <div style="margin-top:14px;display:flex;gap:10px;justify-content:center;">
                <button class="btn btn-outline" id="btnKamera" onclick="toggleKamera()">Nyalakan Kamera</button>
                <button class="btn btn-primary" id="btnAbsen" onclick="prosesAbsen()" disabled>Absen <?= ucfirst($mode) ?> Sekarang</button>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($mode !== 'selesai'): ?>
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/face-recognition.js"></script>
<script>
const mode = '<?= $mode ?>';
const descriptorTersimpan = new Float32Array(<?= $pegawai['face_descriptor'] ?>);
const threshold = <?= (float) $threshold ?>;
const kantorLat = <?= (float) $kantorLat ?>;
const kantorLng = <?= (float) $kantorLng ?>;
const radiusMaks = <?= (float) $radius ?>;

let stream = null;
const video = document.getElementById('video');
const statusEl = document.getElementById('faceStatus');
const btnKamera = document.getElementById('btnKamera');
const btnAbsen = document.getElementById('btnAbsen');

function setStatus(msg, tipe) {
    statusEl.textContent = msg;
    statusEl.className = 'face-status ' + (tipe || 'info');
}

function jarakMeter(lat1, lng1, lat2, lng2) {
    const R = 6371000;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

function ambilLokasi() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) { reject(new Error('Perangkat tidak mendukung GPS.')); return; }
        navigator.geolocation.getCurrentPosition(
            pos => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
            err => reject(new Error('Gagal mengambil lokasi: ' + err.message)),
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });
}

async function toggleKamera() {
    if (stream) {
        matikanKamera(stream);
        stream = null;
        btnKamera.textContent = 'Nyalakan Kamera';
        btnAbsen.disabled = true;
        setStatus('Kamera dimatikan.', 'info');
        return;
    }
    try {
        setStatus('Memuat model AI, mohon tunggu...', 'info');
        await muatModelFaceApi((m) => setStatus(m, 'info'));
        stream = await nyalakanKamera(video);
        btnKamera.textContent = 'Matikan Kamera';
        btnAbsen.disabled = false;
        setStatus('Kamera aktif. Posisikan wajah di tengah lalu klik tombol Absen.', 'info');
    } catch (err) {
        setStatus('Gagal mengakses kamera: ' + err.message, 'error');
    }
}

async function prosesAbsen() {
    btnAbsen.disabled = true;
    try {
        setStatus('Memeriksa lokasi GPS Anda...', 'info');
        const lokasi = await ambilLokasi();
        const jarak = jarakMeter(lokasi.lat, lokasi.lng, kantorLat, kantorLng);
        if (jarak > radiusMaks) {
            setStatus(`Anda berada di luar radius kantor (jarak ${Math.round(jarak)}m, maksimal ${radiusMaks}m). Absensi ditolak.`, 'error');
            btnAbsen.disabled = false;
            return;
        }

        setStatus('Mendeteksi wajah...', 'info');
        const descriptor = await ambilDescriptorWajah(video);
        if (!descriptor) {
            setStatus('Wajah tidak terdeteksi. Pastikan pencahayaan cukup.', 'error');
            btnAbsen.disabled = false;
            return;
        }

        const jarakWajah = jarakDescriptor(descriptor, descriptorTersimpan);
        if (jarakWajah > threshold) {
            setStatus('Wajah tidak cocok dengan data terdaftar. Silakan coba lagi.', 'error');
            btnAbsen.disabled = false;
            return;
        }

        const foto = screenshotDariVideo(video);
        setStatus('Wajah cocok! Menyimpan absensi...', 'info');

        const res = await fetch('<?= BASE_URL ?>/pegawai/proses_absen.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mode, foto, lat: lokasi.lat, lng: lokasi.lng }),
        });
        const data = await res.json();
        if (data.success) {
            setStatus('✅ Absen ' + mode + ' berhasil! Mengalihkan...', 'success');
            setTimeout(() => window.location.href = '<?= BASE_URL ?>/pegawai/dashboard.php', 1200);
        } else {
            setStatus('Gagal: ' + data.message, 'error');
            btnAbsen.disabled = false;
        }
    } catch (err) {
        setStatus(err.message, 'error');
        btnAbsen.disabled = false;
    }
}
</script>
<?php endif; ?>

<?php require __DIR__ . '/../includes/pegawai_footer.php'; ?>
