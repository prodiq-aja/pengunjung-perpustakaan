<?php
require_once 'inc/db.php';

// === HANDLE AJAX: MUAT NAMA BERDASARKAN KELAS ===
if (isset($_GET['ajax']) && $_GET['ajax'] === 'nama' && isset($_GET['kelas'])) {
    $kelas = $_GET['kelas'];
    $stmt = $conn->prepare("SELECT nama FROM siswa WHERE kelas = ? ORDER BY nama");
    $stmt->bind_param("s", $kelas);
    $stmt->execute();
    $result = $stmt->get_result();
    $nama_list = [];
    while ($row = $result->fetch_assoc()) {
        $nama_list[] = $row['nama'];
    }
    header('Content-Type: application/json');
    echo json_encode($nama_list);
    exit(); // penting: hentikan eksekusi di sini
}

// === AMBIL DAFTAR KELAS UNTUK TAMPILAN ===
$result_kelas = $conn->query("SELECT DISTINCT kelas FROM siswa ORDER BY kelas");
$kelas_list = [];
while ($row = $result_kelas->fetch_assoc()) {
    $kelas_list[] = $row['kelas'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WoluSmart - Buku Tamu Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf9 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }
        .header {
            width: 100%;
            max-width: 500px;
            display: flex;
            justify-content: flex-end;
            margin-bottom: 16px;
        }
        .btn-login {
            background: #2c3e50;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-login:hover {
            background: #1a252f;
        }
        .container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            padding: 32px;
            width: 100%;
            max-width: 500px;
            text-align: center;
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 24px;
            font-weight: 600;
            font-size: 28px;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: 600;
            font-size: 14px;
        }
        select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }
        button {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }
        button:hover {
            background: #2980b9;
        }
        .success {
            color: #27ae60;
            margin-top: 16px;
            font-weight: 600;
        }
        footer {
            margin-top: 32px;
            color: #7f8c8d;
            font-size: 12px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="header">
    <a href="login.php" class="btn-login">Login Admin / Petugas</a>
</div>

<div class="container">
    <h1>📚 Selamat Datang di Perpustakaan!</h1>
    <p style="margin-bottom: 20px; color: #7f8c8d;">Isi data di bawah sebelum masuk ya!</p>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $kelas = $_POST['kelas'] ?? '';
        $nama = $_POST['nama'] ?? '';
        $keterangan = trim($_POST['keterangan'] ?? '');

        if ($kelas && $nama) {
            $stmt = $conn->prepare("SELECT id FROM siswa WHERE kelas = ? AND nama = ?");
            $stmt->bind_param("ss", $kelas, $nama);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $siswa_id = $row['id'];
                $stmt2 = $conn->prepare("INSERT INTO kunjungan (siswa_id, keterangan) VALUES (?, ?)");
                $stmt2->bind_param("is", $siswa_id, $keterangan);
                if ($stmt2->execute()) {
                    echo '<div class="success">✅ Terima kasih! Silakan masuk perpustakaan.</div>';
                } else {
                    echo '<div style="color:#e74c3c;">❌ Gagal menyimpan data.</div>';
                }
            } else {
                echo '<div style="color:#e74c3c;">❌ Siswa tidak ditemukan.</div>';
            }
        } else {
            echo '<div style="color:#e74c3c;">❌ Harap pilih kelas dan nama.</div>';
        }
    }
    ?>

    <form method="POST">
        <div class="form-group">
            <label for="kelas">Kelas</label>
            <select id="kelas" name="kelas" required onchange="loadNama()">
                <option value="">-- Pilih Kelas --</option>
                <?php foreach ($kelas_list as $k): ?>
                    <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nama">Nama</label>
            <select id="nama" name="nama" required disabled>
                <option value="">-- Pilih Kelas Dulu --</option>
            </select>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan (Opsional)</label>
            <textarea id="keterangan" name="keterangan" rows="2" placeholder="Contoh: baca komik, cari referensi, dll"></textarea>
        </div>

        <button type="submit">Masuk Perpustakaan</button>
    </form>
</div>

<footer>
    ©2025 WoluSmart — Buku Tamu Digital Perpustakaan
</footer>

<script>
function loadNama() {
    const kelas = document.getElementById('kelas').value;
    const namaSelect = document.getElementById('nama');
    if (!kelas) {
        namaSelect.innerHTML = '<option value="">-- Pilih Kelas Dulu --</option>';
        namaSelect.disabled = true;
        return;
    }

    fetch('index.php?ajax=nama&kelas=' + encodeURIComponent(kelas))
        .then(res => {
            if (!res.ok) throw new Error('Jaringan error');
            return res.json();
        })
        .then(data => {
            let html = '<option value="">-- Pilih Nama --</option>';
            data.forEach(n => {
                const escaped = n.replace(/"/g, '&quot;');
                html += `<option value="${escaped}">${n}</option>`;
            });
            namaSelect.innerHTML = html;
            namaSelect.disabled = false;
        })
        .catch(() => {
            namaSelect.innerHTML = '<option value="">Gagal memuat nama</option>';
            namaSelect.disabled = true;
        });
}
</script>

</body>
</html>