<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "
    SELECT p.idpendaftaran, p.status, p.tanggaldaftar, 
           s.namalengkap, s.nisn, s.alamat, s.tanggallahir, s.nohp, s.jeniskelamin, s.asalsekolah,
           j.namajurusan
    FROM pendaftaran p
    JOIN siswa s ON p.idsiswa = s.idsiswa
    LEFT JOIN jurusan j ON p.idjurusan = j.idjurusan
    WHERE p.idpendaftaran = $id
";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pendaftaran Siswa - Admin</title>
    <link rel="icon" href="../tutwurihandayani.png">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #2a0944, #3b185f);
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
            padding: 30px;
        }
        .card {
            background-color: #2a2a40;
            color: #fff;
            border-radius: 15px;
            padding: 25px;
            max-width: 700px;
            margin: auto;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .card h3 {
            color:rgb(255, 255, 255);
            font-weight: bold;
            margin-bottom: 20px;
        }
        .row-item {
            margin-bottom: 12px;
        }
        .row-item strong {
            display: inline-block;
            width: 160px;
            color: #ccc;
        }
        .btn-back {
            margin-top: 30px;
            display: block;
            text-align: start;
        }
        .badge-status {
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <div class="card">
        <h3><i class="bi bi-person-vcard"></i> Detail Pendaftaran</h3>
        <hr><br>
        <div class="row-item"><strong>Nama Lengkap:</strong> <?= htmlspecialchars($data['namalengkap']) ?></div>
        <div class="row-item"><strong>NISN:</strong> <?= $data['nisn'] ?></div>
        <div class="row-item"><strong>Asal Sekolah:</strong> <?= htmlspecialchars($data['asalsekolah']) ?></div>
        <div class="row-item"><strong>Jenis Kelamin:</strong> <?= $data['jeniskelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></div>
        <div class="row-item"><strong>Tanggal Lahir:</strong> <?= date('d M Y', strtotime($data['tanggallahir'])) ?></div>
        <div class="row-item"><strong>Alamat:</strong> <?= htmlspecialchars($data['alamat']) ?></div>
        <div class="row-item"><strong>No HP:</strong> <?= $data['nohp'] ?></div>
        <div class="row-item"><strong>Jurusan Pilihan:</strong> <?= $data['namajurusan'] ?: '-' ?></div>
        <div class="row-item"><strong>Tanggal Daftar:</strong> <?= $data['tanggaldaftar'] ?></div>
        <div class="row-item"><strong>Status:</strong>
            <span class="badge bg-<?= 
                $data['status'] === 'diterima' ? 'success' :
                ($data['status'] === 'ditolak' ? 'danger' : 'warning') ?> badge-status">
                <?= strtoupper($data['status']) ?>
            </span>
        </div>

        <div class="btn-back">
            <a href="pendaftaran.php" class="btn btn-outline-light"><i class="bi bi-arrow-left-circle"></i> Kembali ke Data</a>
        </div>
    </div>

</body>
<?php include '../admin/footer.php'; ?>
</html>