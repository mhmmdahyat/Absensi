/**
 * Modul bantuan Face Recognition (memakai face-api.js)
 * Model & library dimuat dari CDN (lihat tag <script> di halaman).
 */

const FACE_MODEL_URL = 'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@master/weights';

let modelsLoaded = false;

/** Muat model-model face-api.js yang diperlukan (sekali saja) */
async function muatModelFaceApi(onProgress) {
    if (modelsLoaded) return;
    onProgress && onProgress('Memuat model deteksi wajah...');
    await faceapi.nets.tinyFaceDetector.loadFromUri(FACE_MODEL_URL);
    onProgress && onProgress('Memuat model landmark wajah...');
    await faceapi.nets.faceLandmark68Net.loadFromUri(FACE_MODEL_URL);
    onProgress && onProgress('Memuat model pengenalan wajah...');
    await faceapi.nets.faceRecognitionNet.loadFromUri(FACE_MODEL_URL);
    modelsLoaded = true;
}

/** Nyalakan kamera pada elemen <video> */
async function nyalakanKamera(videoEl) {
    const stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'user', width: { ideal: 480 }, height: { ideal: 360 } },
        audio: false,
    });
    videoEl.srcObject = stream;
    await videoEl.play();
    return stream;
}

/** Matikan kamera */
function matikanKamera(stream) {
    if (stream) stream.getTracks().forEach(t => t.stop());
}

/** Deteksi satu wajah dari elemen video/gambar dan kembalikan descriptor (128-d) */
async function ambilDescriptorWajah(mediaEl) {
    const hasil = await faceapi
        .detectSingleFace(mediaEl, new faceapi.TinyFaceDetectorOptions())
        .withFaceLandmarks()
        .withFaceDescriptor();
    return hasil ? hasil.descriptor : null;
}

/** Hitung jarak Euclidean antara dua descriptor */
function jarakDescriptor(a, b) {
    let sum = 0;
    for (let i = 0; i < a.length; i++) {
        sum += (a[i] - b[i]) ** 2;
    }
    return Math.sqrt(sum);
}

/** Ambil screenshot dari video sebagai base64 JPEG */
function screenshotDariVideo(videoEl) {
    const canvas = document.createElement('canvas');
    canvas.width = videoEl.videoWidth;
    canvas.height = videoEl.videoHeight;
    canvas.getContext('2d').drawImage(videoEl, 0, 0);
    return canvas.toDataURL('image/jpeg', 0.85);
}
