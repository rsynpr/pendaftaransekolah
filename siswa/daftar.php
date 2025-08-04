<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username'"));

if (!$siswa) {
    echo "<script>alert('Silakan lengkapi data diri Anda terlebih dahulu.'); window.location.href = 'edit_profil.php';</script>";
    exit;
}

$idsiswa = $siswa['idsiswa'];

$pendaftaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE idsiswa = $idsiswa"));
$jurusanList = mysqli_query($conn, "SELECT * FROM jurusan");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idjurusan = $_POST['idjurusan'];

    if ($pendaftaran) {
        if ($pendaftaran['status'] === 'diproses') {
            mysqli_query($conn, "UPDATE pendaftaran SET idjurusan = $idjurusan WHERE idpendaftaran = {$pendaftaran['idpendaftaran']}");
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<script>alert('Pendaftaran sudah {$pendaftaran['status']}, tidak bisa diubah.');</script>";
        }
    } else {
        mysqli_query($conn, "INSERT INTO pendaftaran (idsiswa, idjurusan, status) VALUES ($idsiswa, $idjurusan, 'diproses')");
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Formulir Pendaftaran</title>
  <link rel="icon" href="../tutwurihandayani.png">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #fdfcff, #f5f3ff);
      color: #2a0944;
      font-family: 'Segoe UI', sans-serif;
      padding: 40px 20px;
      min-height: 100vh;
    }
    .form-box {
      max-width: 600px;
      margin: auto;
      background-color: #fff;
      padding: 35px 30px;
      border-radius: 12px;
      box-shadow: 0 0 25px rgba(127, 90, 240, 0.1);
      border: 1px solid #ddd;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 700;
      color: #7f5af0;
    }
    label {
      margin-top: 15px;
      font-weight: 500;
      color: #3e3e3e;
    }
    input[type="text"],
    select {
      background-color: #f9f9ff;
      border: 1px solid #c5bdf5;
      color: #333;
      border-radius: 8px;
    }
    input[readonly] {
      background-color: #eee;
      cursor: not-allowed;
    }
    select:focus,
    input[type="text"]:focus {
      border-color: #7f5af0;
      box-shadow: 0 0 6px #a78bfa88;
    }
    input[type="submit"] {
      margin-top: 30px;
      background: linear-gradient(135deg, #7f5af0, #a78bfa);
      color: #fff;
      font-weight: 600;
      border: none;
      border-radius: 10px;
      padding: 12px;
      transition: background 0.3s ease;
    }
    input[type="submit"]:hover {
      background: linear-gradient(135deg, #a78bfa, #7f5af0);
      box-shadow: 0 0 10px rgba(127, 90, 240, 0.4);
    }
    a.btn-back {
      color: #7f5af0;
      text-decoration: none;
      display: inline-block;
      margin-bottom: 20px;
      font-weight: 500;
    }
    a.btn-back:hover {
      color: #a78bfa;
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="form-box">
    <h2><i class="bi bi-journal-plus"></i> Formulir Pendaftaran</h2>
    <a href="dashboard.php" class="btn-back"><i class="bi bi-arrow-left-circle"></i> Kembali ke Dashboard</a>

    <form method="post">
      <label>Nama Lengkap:</label>
      <input type="text" class="form-control" value="<?= htmlspecialchars($siswa['namalengkap']) ?>" readonly>

      <label>NISN:</label>
      <input type="text" class="form-control" value="<?= htmlspecialchars($siswa['nisn']) ?>" readonly>

      <label>Asal Sekolah:</label>
      <input type="text" class="form-control" value="<?= htmlspecialchars($siswa['asalsekolah']) ?>" readonly>

      <label>Pilih Jurusan:</label>
      <select name="idjurusan" class="form-select" required>
        <option value="">-- Pilih Jurusan --</option>
        <?php while ($j = mysqli_fetch_assoc($jurusanList)): ?>
          <option value="<?= $j['idjurusan'] ?>" <?= isset($pendaftaran['idjurusan']) && $pendaftaran['idjurusan'] == $j['idjurusan'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($j['namajurusan']) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <input type="submit" value="<?= $pendaftaran ? 'Update Pendaftaran' : 'Kirim Pendaftaran' ?>" class="form-control">
    </form>
  </div>

  <?php include '../admin/footer.php'; ?>
</body>
</html>