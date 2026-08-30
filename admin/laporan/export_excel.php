<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$jenis = $_GET['jenis'] ?? 'harian';
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

switch ($jenis) {
    case 'mingguan':
        $dari = date('Y-m-d', strtotime('monday this week', strtotime($tanggal)));
        $sampai = date('Y-m-d', strtotime('sunday this week', strtotime($tanggal)));
        break;
    case 'bulanan':
        $dari = date('Y-m-01', strtotime($tanggal));
        $sampai = date('Y-m-t', strtotime($tanggal));
        break;
    case 'lengkap':
        $dari = $_GET['dari'] ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');
        break;
    default:
        $dari = $sampai = $tanggal;
}

$stmt = $pdo->prepare("
    SELECT a.tanggal, p.nip, p.nama, p.jabatan, a.jam_masuk, a.jam_pulang, a.status, a.keterangan
    FROM absensi a JOIN pegawai p ON p.id = a.pegawai_id
    WHERE a.tanggal BETWEEN ? AND ?
    ORDER BY a.tanggal ASC, p.nama ASC
");
$stmt->execute([$dari, $sampai]);
$rows = $stmt->fetchAll();

catat_audit($pdo, 'Export laporan absensi', null, null, "Export laporan $jenis periode $dari s/d $sampai");

$filename = "laporan_absensi_{$jenis}_{$dari}_sd_{$sampai}.csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'w');
fputs($out, "\xEF\xBB\xBF"); // BOM agar Excel baca UTF-8 dengan benar
fputcsv($out, ['Tanggal', 'NIP', 'Nama', 'Jabatan', 'Jam Masuk', 'Jam Pulang', 'Status', 'Keterangan']);
foreach ($rows as $r) {
    fputcsv($out, [
        format_tanggal_indo($r['tanggal']),
        $r['nip'],
        $r['nama'],
        $r['jabatan'],
        $r['jam_masuk'] ?? '-',
        $r['jam_pulang'] ?? '-',
        ucfirst($r['status']),
        $r['keterangan'] ?? '',
    ]);
}
fclose($out);
exit;
