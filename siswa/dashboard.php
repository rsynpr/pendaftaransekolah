<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa') {
  header("Location: ../login.php");
  exit;
}

$username = $_SESSION['username'];
$getSiswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username'"));
$idsiswa = $getSiswa['idsiswa'];

$pendaftaran = mysqli_query($conn, "
    SELECT p.*, j.namajurusan 
    FROM pendaftaran p
    LEFT JOIN jurusan j ON p.idjurusan = j.idjurusan 
    WHERE p.idsiswa = '$idsiswa'
");
$dataPendaftaran = mysqli_fetch_assoc($pendaftaran);
$statusColor = 'bg-secondary';
$statusText = '';
$message = '';
if ($dataPendaftaran) {
  $status = strtolower($dataPendaftaran['status']);
  if ($status === 'diproses') {
    $statusColor = 'bg-warning text-dark';
  } elseif ($status === 'diterima') {
    $statusColor = 'bg-success';
    $message = '<div class="alert alert-success mt-3"><i class="bi bi-stars me-1"></i> Selamat! Anda telah <strong>DITERIMA</strong> di jurusan pilihan Anda.</div>';
  } elseif ($status === 'ditolak') {
    $statusColor = 'bg-danger';
    $message = '<div class="alert alert-danger mt-3"><i class="bi bi-exclamation-triangle"></i> Mohon maaf, Anda <strong>TIDAK DITERIMA</strong> dalam pendaftaran kali ini. Tetap semangat dan terus berusaha!</div>';
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Siswa</title>
  <link rel="icon" href="../tutwurihandayani.png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
  body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(to right, #f8f8ff, #ece4ff);
  color: #4b2faf;
  min-height: 100vh;
}

.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 240px;
  height: 100%;
  background: #ffffff;
  padding-top: 20px;
  border-right: 1px solid #dedede;
  z-index: 1000;
  box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
  transition: transform 0.3s ease;
}

.sidebar a {
  display: block;
  padding: 15px 30px;
  color: #5a5a89;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
  background-color: #7f5af0;
  color: #fff;
}

.main {
  margin-left: 240px;
  padding: 30px;
}

.topbar {
  background: linear-gradient(135deg, #7f5af0, #a78bfa);
  padding: 20px;
  border-radius: 10px;
  margin-bottom: 20px;
  color: white;
  box-shadow: 0 4px 20px rgba(127, 90, 240, 0.3);
}

.card-box {
  background-color: #ffffff;
  color: #4b2faf;
  border-radius: 10px;
  padding: 25px;
  margin-top: 20px;
  box-shadow: 0 0 15px rgba(127, 90, 240, 0.1);
}

.btn-purple {
  background: linear-gradient(135deg, #7f5af0, #a78bfa);
  color: white;
  border: none;
  transition: 0.3s;
}

.btn-purple:hover {
  background: linear-gradient(135deg, #a78bfa, #7f5af0);
  transform: scale(1.03);
}

.avatar-wrapper {
  text-align: center;
  padding-bottom: 15px;
}

.avatar-wrapper img {
  width: 80px;
}

.avatar-wrapper h6 {
  margin-top: 10px;
  word-break: break-word;
  color: #7f5af0;
  font-weight: bold;
}

.menu-toggle {
  display: none;
  background: none;
  border: none;
  color: #7f5af0;
  font-size: 1.5rem;
  position: fixed;
  top: 15px;
  left: 15px;
  z-index: 1101;
  padding: 8px 12px;
  border-radius: 6px;
  border: 1px solid #7f5af0;
  background-color: #fff;
}

@media (max-width: 768px) {
  .sidebar {
    transform: translateX(-100%);
  }
  .sidebar.active {
    transform: translateX(0);
  }
  .menu-toggle {
    display: block;
  }
  .main {
    margin-left: 0;
    padding: 80px 20px 20px 20px;
  }
}
  </style>
</head>
<body>
  <button class="menu-toggle" id="menuToggle">
    <i class="bi bi-list"></i>
  </button>

  <div class="sidebar" id="sidebar">
    <div class="avatar-wrapper">
      <img src="../tutwurihandayani.png" alt="avatar">
      <h6>@<?= htmlspecialchars($username) ?></h6>
    </div>
    <a href="dashboard.php" class="active"><i class="bi bi-house-door"></i> Dashboard</a>
    <a href="jurusan.php"><i class="bi bi-book"></i> Lihat Jurusan</a>
    <a href="edit_profil.php"><i class="bi bi-pencil-square"></i> Edit Profil</a>
    <a href="pesan.php"><i class="fas fa-headset"></i> Pusat Bantuan</a>
    <a href="tentang.php"><i class="bi bi-info-lg"></i> Tentang</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>
  <div class="main">
    <div class="topbar">
      <h4><i class="bi bi-house-door"></i> Dashboard Siswa</h4>
      <div><i class="bi bi-person-circle"></i> Hai, <strong><?= htmlspecialchars($getSiswa['namalengkap']) ?></strong></div>
    </div>

    <div class="card-box">
      <h5 class="mb-3"><i class="bi bi-clipboard-check"></i> Status Pendaftaran</h5>
      <?php if ($dataPendaftaran): ?>
        <p><strong>Jurusan:</strong> <?= $dataPendaftaran['namajurusan'] ?></p>
        <p><strong>Tanggal Daftar:</strong> <?= $dataPendaftaran['tanggaldaftar'] ?></p>
        <p><strong>Status:</strong> 
          <span class="badge <?= $statusColor ?>"><?= strtoupper($dataPendaftaran['status']) ?></span>
        </p>
        <?= $message ?>
        <?php if ($dataPendaftaran['status'] === 'diproses'): ?>
          <a href="daftar.php?edit=1" class="btn btn-purple btn-sm mt-2"><i class="bi bi-pencil-square"></i> Edit Pendaftaran</a>
        <?php endif; ?>
        <a href="cetak.php" class="btn btn-purple btn-sm mt-2"><i class="bi bi-printer"></i> Cetak Bukti</a>
      <?php else: ?>
        <p>Anda belum mendaftar.</p>
        <a href="daftar.php" class="btn btn-purple btn-sm"> <i class="bi bi-journal-plus"></i> Daftar Sekarang</a>
      <?php endif; ?>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const toggleBtn = document.getElementById("menuToggle");
      const sidebar = document.getElementById("sidebar");

      toggleBtn.addEventListener("click", function(e) {
        e.stopPropagation();
        sidebar.classList.toggle("active");
      });

      document.addEventListener("click", function(e) {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
          sidebar.classList.remove("active");
        }
      });
    });
  </script>
</body>
<?php include '../siswa/footer.php'; ?>
</html>
