<?php
// Aktifkan error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'inc/db.php';
require_once 'inc/auth.php';

// Cek login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Ambil role pengguna
$role_pengguna = $_SESSION['role'] ?? 'petugas'; // default ke petugas

// Ambil pengaturan
$setting = $conn->query("SELECT nama_app, nama_sekolah FROM pengaturan WHERE id = 1")->fetch_assoc();
$nama_app = $setting['nama_app'] ?? 'WoluSmart';
$nama_sekolah = $setting['nama_sekolah'] ?? 'SMPN 8';

// Ambil data TOP 3
$sql = "
SELECT s.kelas, s.nama, COUNT(k.id) as jumlah_kunjungan
FROM kunjungan k
JOIN siswa s ON k.siswa_id = s.id
WHERE YEAR(k.tanggal) = YEAR(CURDATE()) AND MONTH(k.tanggal) = MONTH(CURDATE())
GROUP BY s.id
ORDER BY jumlah_kunjungan DESC
LIMIT 3
";
$result = $conn->query($sql);

// Ambil data untuk ditampilkan
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Jika tombol download PDF diklik
if (isset($_GET['download']) && $_GET['download'] === '1') {
    if (!file_exists('lib/tcpdf/tcpdf.php')) {
        die('Folder lib/tcpdf tidak ditemukan. Silakan unduh dan ekstrak TCPDF ke folder tersebut.');
    }

    require_once 'lib/tcpdf/tcpdf.php';

    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetTitle('Laporan TOP 3 Pengunjung - ' . $nama_app);
    $pdf->SetSubject('Laporan Pengunjung Perpustakaan');
    $pdf->SetKeywords('PDF, WoluSmart, TOP 3, Perpustakaan');
    $pdf->SetMargins(15, 15, 15);
    $pdf->SetAutoPageBreak(TRUE, 15);
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 16);

    $html = '<h1 style="text-align: center;">' . htmlspecialchars($nama_app) . '</h1>';
    $html .= '<p style="text-align: center; font-size: 12px;">' . htmlspecialchars($nama_sekolah) . '</p>';
    $html .= '<h2 style="text-align: center; font-size: 14px; margin-top: 10px;">Laporan TOP 3 Pengunjung Perpustakaan</h2>';
    $html .= '<p style="text-align: center; font-size: 10px;">Periode: ' . date('F Y') . '</p><br>';

    $pdf->writeHTML($html, true, false, true, false, '');

    if (count($data) > 0) {
        $tbl = '
        <table border="1" cellpadding="6" style="font-size: 11px; text-align: center;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jumlah Kunjungan</th>
                </tr>
            </thead>
            <tbody>';
        $no = 1;
        foreach ($data as $row) {
            $tbl .= '
            <tr>
                <td>' . $no . '.</td>
                <td>' . htmlspecialchars($row['nama']) . '</td>
                <td>' . htmlspecialchars($row['kelas']) . '</td>
                <td>' . $row['jumlah_kunjungan'] . '</td>
            </tr>';
            $no++;
        }
        $tbl .= '
            </tbody>
        </table>';
    } else {
        $tbl = '<p style="text-align: center; font-style: italic; color: #777;">Belum ada data kunjungan bulan ini.</p>';
    }

    $pdf->writeHTML($tbl, true, false, true, false, '');
    $pdf->Output('Laporan-TOP3-' . date('Y-m') . '.pdf', 'D'); // 'D' = download
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview Laporan - WoluSmart</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            padding: 24px;
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 24px;
        }
        .header h1 {
            color: #2c3e50;
            font-size: 24px;
        }
        .header p {
            color: #7f8c8d;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        th, td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            color: #34495e;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .no-data {
            text-align: center;
            color: #7f8c8d;
            font-style: italic;
            padding: 24px;
        }
        .btn-download {
            display: block;
            background: #27ae60;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            margin: 0 auto 16px;
            width: 200px;
        }
        .btn-download:hover {
            background: #219653;
        }
        .btn-back {
            display: block;
            background: #3498db;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            margin: 0 auto;
            width: 200px;
        }
        .btn-back:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1><?= htmlspecialchars($nama_app) ?></h1>
        <p><?= htmlspecialchars($nama_sekolah) ?></p>
        <p>Laporan TOP 3 Pengunjung Perpustakaan</p>
        <p>Periode: <?= date('F Y') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jumlah Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($data) > 0): ?>
                <?php $no = 1; foreach ($data as $row): ?>
                    <tr>
                        <td><?= $no ?>.</td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['kelas']) ?></td>
                        <td><?= $row['jumlah_kunjungan'] ?></td>
                    </tr>
                    <?php $no++; endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="no-data">Belum ada data kunjungan bulan ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="?download=1" class="btn-download">Download PDF</a>
    
    <!-- Tombol kembali dinamis -->
    <a href="
    <?php
    if ($role_pengguna === 'admin') {
        echo 'admin/report.php';
    } else {
        echo 'petugas/report.php';
    }
    ?>" class="btn-back">← Kembali</a>
</div>

</body>
</html>