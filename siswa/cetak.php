<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa') {
  header("Location: ../login.php");
  exit;
}

$username = $_SESSION['username'];
$siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username'"));
$pendaftaran = mysqli_fetch_assoc(mysqli_query($conn, "
  SELECT p.*, j.namajurusan 
  FROM pendaftaran p 
  LEFT JOIN jurusan j ON p.idjurusan = j.idjurusan 
  WHERE p.idsiswa = {$siswa['idsiswa']}
"));

if (!$pendaftaran) {
  echo "Belum ada data pendaftaran.";
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Bukti Pendaftaran</title>
  <link rel="icon" href="../tutwurihandayani.png">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
  font-family: 'Segoe UI', sans-serif;
  background-color: #fdfdff;
  color: #333;
  padding: 40px 20px;
}

.print-container {
  max-width: 800px;
  margin: auto;
  background: #ffffff;
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 0 25px rgba(127, 90, 240, 0.1);
  border: 1px solid #e5e5f0;
}

.header {
  text-align: center;
  margin-bottom: 30px;
}

.header img {
  width: 70px;
  margin-bottom: 15px;
}

.header h3 {
  font-weight: bold;
  margin-bottom: 0;
  color: #5a5a89;
}

.line {
  height: 3px;
  background: #7f5af0;
  margin: 20px 0;
  border-radius: 10px;
}

table.info-table {
  width: 100%;
  font-size: 1rem;
  color: #444;
}

table.info-table td {
  padding: 10px 4px;
  vertical-align: top;
}

table.info-table td:first-child {
  width: 180px;
  color: #5a5a89;
  font-weight: 600;
}

.footer {
  margin-top: 40px;
  font-size: 0.9rem;
  text-align: right;
  font-style: italic;
  color: #888;
}

.btn-print {
  margin-top: 30px;
  background: linear-gradient(135deg, #7f5af0, #a78bfa);
  border: none;
  color: white;
  font-weight: 600;
  padding: 10px 26px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(127, 90, 240, 0.3);
}

.btn-print:hover {
  background: linear-gradient(135deg, #a78bfa, #7f5af0);
}

.btn-outline-light {
  border-color: #7f5af0;
  color: #7f5af0;
}

.btn-outline-light:hover {
  background-color: #7f5af0;
  color: white;
}

@media print {
  body {
    background: #fff;
    color: #000;
  }

  .print-container {
    background: #fff;
    color: #000;
    border: none;
    box-shadow: none;
  }

  .header h3,
  .footer,
  table.info-table td {
    color: #000 !important;
  }

  .btn-print,
  .line,
  .btn-outline-light {
    display: none !important;
  }
}
</style>
</head>
<body>
  <div class="print-container">
    <div class="header">
      <img src="../tutwurihandayani.png" alt="Logo">
      <h3>Bukti Pendaftaran Siswa Baru</h3>
      <div class="line"></div>
    </div>

    <table class="info-table">
      <tr>
        <td>Nama Lengkap</td>
        <td>: <?= htmlspecialchars($siswa['namalengkap']) ?></td>
      </tr>
      <tr>
        <td>NISN</td>
        <td>: <?= htmlspecialchars($siswa['nisn']) ?></td>
      </tr>
      <tr>
        <td>Asal Sekolah</td>
        <td>: <?= htmlspecialchars($siswa['asalsekolah']) ?></td>
      </tr>
      <tr>
        <td>Jurusan Pilihan</td>
        <td>: <?= htmlspecialchars($pendaftaran['namajurusan']) ?></td>
      </tr>
      <tr>
        <td>Tanggal Daftar</td>
        <td>: <?= date('d-m-Y', strtotime($pendaftaran['tanggaldaftar'])) ?></td>
      </tr>
      <tr>
        <td>Status</td>
        <td>: <?= strtoupper($pendaftaran['status']) ?></td>
      </tr>
    </table>

    <div class="footer">
      Dicetak pada: <?= date('d-m-Y H:i') ?>
    </div>

    <div class="text-end">
      <button onclick="window.print()" class="btn btn-print">
        <i class="bi bi-printer"></i> Cetak Bukti Ini
      </button>
     </div>
      <a href="dashboard.php" class="btn btn-outline-light mt-4"><i class="bi bi-house-door"></i> Dashboard</a>
  </div>
</body>

</html>