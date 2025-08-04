<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa') {
  header("Location: ../login.php");
  exit;
}

$username = $_SESSION['username'];
$getSiswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username'"));
$jurusan = mysqli_query($conn, "SELECT * FROM jurusan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Jurusan</title>
  <link rel="icon" href="../tutwurihandayani.png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: #f7f6fb;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
      margin: 0;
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

    .avatar-wrapper {
      text-align: center;
      padding-bottom: 15px;
    }
    .avatar-wrapper img {
      width: 80px;
    }
    .avatar-wrapper h6 {
      color: #fff;
      margin-top: 10px;
      word-break: break-word;
    }
    .main {
      margin-left: 240px;
      padding: 30px;
    }
    .topbar {
      background: linear-gradient(135deg, #a78bfa, #7f5af0);
      padding: 20px;
      border-radius: 12px;
      color: white;
      margin-bottom: 25px;
      box-shadow: 0 4px 20px rgba(127, 90, 240, 0.3);
    }
    .card-box {
      background-color: #fff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
    }
    .card-jurusan {
      background: linear-gradient(135deg, #dcd6f7, #f3efff);
      color:#4b2faf;
      border-radius: 12px;
      border: 1px solid #e3dfff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }
    .card-jurusan:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(127, 90, 240, 0.2);
    }
    .card-jurusan .icon {
      background-color: #7f5af0;
      color: white;
      padding: 8px;
      border-radius: 50%;
      margin-right: 10px;
    }
    .menu-toggle {
      display: none;
      background: none;
      border: none;
      color: white;
      font-size: 1.5rem;
      position: fixed;
      top: 15px;
      left: 15px;
      z-index: 1101;
      background-color: transparent;
      padding: 8px 12px;
      border-radius: 6px;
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
        color: #7f5af0;
      }
      .main {
        margin-left: 0;
        padding: 80px 20px 20px 20px;
      }
    }
  </style>
</head>
<body>
  <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>

  <div class="sidebar" id="sidebar">
    <div class="avatar-wrapper">
      <img src="../tutwurihandayani.png" alt="avatar">
      <h6>@<?= htmlspecialchars($username) ?></h6>
    </div>
    <a href="dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
    <a href="jurusan.php" class="active"><i class="bi bi-book"></i> Lihat Jurusan</a>
    <a href="edit_profil.php"><i class="bi bi-pencil-square"></i> Edit Profil</a>
    <a href="pesan.php"><i class="fas fa-headset"></i> Pusat Bantuan</a>
    <a href="tentang.php"><i class="bi bi-info-lg"></i> Tentang</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>

  <div class="main">
    <div class="topbar">
      <h4><i class="bi bi-book"></i> Data Jurusan</h4>
    </div>
    <div class="card-box">
      <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php while ($row = mysqli_fetch_assoc($jurusan)): ?>
        <div class="col">
          <div class="card card-jurusan h-100">
            <div class="card-body">
              <h5 class="card-title d-flex align-items-center">
                <i class="bi bi-bookmark-star-fill icon"></i>
                <?= htmlspecialchars($row['namajurusan']) ?>
              </h5>
              <p class="card-text"><?= nl2br(htmlspecialchars($row['keterangan'])) ?></p>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const toggleBtn = document.getElementById("menuToggle");
      const sidebar = document.getElementById("sidebar");

      toggleBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        sidebar.classList.toggle("active");
      });

      document.addEventListener("click", function (e) {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
          sidebar.classList.remove("active");
        }
      });
    });
  </script>
</body>
<?php include '../siswa/footer.php'; ?>
</html>
