# Sistem Absensi Wajah — Bawaslu Provinsi Kalimantan Selatan

Sistem absensi pegawai berbasis pengenalan wajah (face recognition), dengan
2 peran pengguna: **Admin** dan **Pegawai**.

## Teknologi

- **Backend:** PHP native (PDO MySQL) — tanpa framework, mudah dijalankan di XAMPP/Laragon.
- **Database:** MySQL/MariaDB.
- **Face Recognition:** [face-api.js](https://github.com/justadudewhohacks/face-api.js) — berjalan
  sepenuhnya di **browser** pegawai (client-side), memakai kamera laptop/HP. Model dimuat dari CDN,
  jadi butuh koneksi internet saat pertama kali memuat halaman absensi/registrasi wajah.
- **Radius Kantor:** dihitung dari GPS browser (Geolocation API) memakai rumus Haversine.
- **UI:** HTML/CSS murni (tanpa framework CSS eksternal) agar ringan.

## Cara Instalasi

1. Salin folder ini ke `htdocs` (XAMPP) atau `www` (Laragon), misalnya `absensi-bawaslu`.
2. Buat database dengan mengimpor `database/schema.sql` lewat phpMyAdmin
   (klik tab Import, pilih file `schema.sql`).
3. Sesuaikan koneksi database di `config/database.php` jika perlu (default: host `localhost`,
   user `root`, password kosong).
4. Buka `http://localhost/absensi-bawaslu/install.php` di browser, isi form untuk membuat
   **akun admin pertama**. Setelah berhasil, **hapus file `install.php`** demi keamanan.
5. Login sebagai admin di `index.php`, lalu:
   - Tambah data pegawai (menu **Data Pegawai**).
   - Daftarkan wajah tiap pegawai (menu **Registrasi Wajah**) — pegawai perlu hadir di depan
     kamera admin, atau admin bisa membimbing pegawai lewat perangkat pegawai sendiri.
   - Atur lokasi & radius kantor, jam kerja, dan toleransi keterlambatan di menu **Pengaturan**.
6. Pegawai login dengan **NIP** di halaman yang sama (tab "Pegawai"), lalu bisa langsung
   melakukan absen masuk/pulang di menu **Absensi Wajah**.

## Catatan Penting

- **Kamera & GPS butuh HTTPS** (atau `localhost`) di kebanyakan browser modern. Saat deploy ke
  server produksi, pastikan situs memakai HTTPS agar fitur kamera & lokasi berfungsi.
- **Export laporan** saat ini dalam format **CSV** (bisa langsung dibuka di Excel) karena tidak
  memakai library PHP tambahan (composer). Untuk **cetak PDF**, gunakan tombol "Cetak / Simpan
  PDF" yang memanfaatkan fitur print-to-PDF bawaan browser — hasilnya rapi dan tanpa perlu
  instalasi library PDF tambahan.
- **Ambang batas kecocokan wajah** (face match threshold) bisa diatur di menu Pengaturan.
  Semakin kecil nilainya (mis. 0.4), semakin ketat pencocokan wajah; semakin besar (mis. 0.6),
  semakin longgar.
- Login admin memakai **email**, login pegawai memakai **NIP**, sesuai kebutuhan awal.
- Password pegawai dibuat oleh admin saat menambah pegawai baru, dan bisa direset lewat
  menu **Manajemen Pengguna**.

## Struktur Folder

```
absensi-bawaslu/
├── config/database.php        # Konfigurasi koneksi DB
├── includes/                  # Helper functions & layout header/footer
├── database/schema.sql        # Skema database
├── install.php                # Setup akun admin pertama (hapus setelah dipakai)
├── index.php / process_login.php / logout.php
├── admin/                     # Semua halaman & fitur admin
│   ├── dashboard.php
│   ├── pegawai/               # CRUD data pegawai
│   ├── face/                  # Registrasi & kelola data wajah
│   ├── absensi/                # Data absensi harian & koreksi
│   ├── riwayat/                # Riwayat absensi per pegawai
│   ├── laporan/                # Laporan harian/mingguan/bulanan + export
│   ├── users/                  # Manajemen akun & reset password
│   ├── pengaturan/             # Jam kerja, radius, threshold wajah
│   ├── notifikasi/
│   └── audit_log/
├── pegawai/                    # Semua halaman & fitur pegawai
│   ├── dashboard.php
│   ├── absensi.php             # Absen masuk/pulang pakai wajah
│   ├── proses_absen.php        # Endpoint simpan absensi
│   ├── riwayat.php
│   ├── notifikasi.php
│   └── profil.php
└── assets/                     # CSS, JS, dan folder upload foto
```
