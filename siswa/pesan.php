<?php
session_start();
include '../koneksi.php';

// Pastikan siswa login
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$pesanTerkirim = false;
$getSiswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username'"));

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $cek = mysqli_query($conn, "SELECT * FROM pesanadmin WHERE id = $id AND username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "DELETE FROM pesanadmin WHERE id = $id");
        header("Location: pesan.php?hapus=berhasil");
        exit;
    }
}

if (isset($_POST['kirim'])) {
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    mysqli_query($conn, "INSERT INTO pesanadmin (username, isi) VALUES ('$username', '$isi')");
    $pesanTerkirim = true;
}

$result = mysqli_query($conn, "
    SELECT id, isi, tanggal 
    FROM pesanadmin 
    WHERE username = '$username' 
    ORDER BY tanggal DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Pesan ke Admin</title>
  <link rel="icon" href="../tutwurihandayani.png">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f8ff;
      color: #333;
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
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
      box-shadow: 0 4px 20px rgba(127, 90, 240, 0.3);
    }
    .card-box {
      background-color: #ffffff;
      border-radius: 10px;
      padding: 25px;
      box-shadow: 0 0 20px rgba(127, 90, 240, 0.1);
    }
    .btn-purple {
      background: linear-gradient(135deg, #7f5af0, #a78bfa);
      color: white;
      border: none;
    }
    .btn-purple:hover {
      background: linear-gradient(135deg, #a78bfa, #7f5af0);
    }
    .avatar-wrapper {
      text-align: center;
      padding-bottom: 15px;
    }
    .avatar-wrapper img {
      width: 80px;
    }
    .avatar-wrapper h6 {
      color: #5a5a89;
      margin-top: 10px;
      word-break: break-word;
    }
    .pesan {
      background-color: #f0f0ff;
      border: 1px solid #e2e2f8;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 15px;
      position: relative;
    }
    .tanggal {
      font-size: 0.85em;
      color: #888;
      margin-top: 10px;
    }
    .btn-hapus {
      position: absolute;
      right: 15px;
      top: 15px;
      color: white;
      background-color: #ff4d4f;
      border: none;
      padding: 5px 10px;
      font-size: 0.9em;
      border-radius: 5px;
      text-decoration: none;
    }
    .btn-hapus:hover {
      background-color: #ff7875;
    }
    textarea {
      width: 100%;
      background-color: #ffffff;
      border: 1px solid #ccc;
      color: #333;
      padding: 15px;
      border-radius: 10px;
      resize: vertical;
    }
    textarea::placeholder {
      color: #aaa;
    }
    .menu-toggle {
      display: none;
      background: none;
      border: none;
      color: #5a5a89;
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
        position: fixed;
        height: 100%;
        width: 240px;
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
    <a href="dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
    <a href="jurusan.php"><i class="bi bi-book"></i> Lihat Jurusan</a>
    <a href="edit_profil.php"><i class="bi bi-pencil-square"></i> Edit Profil</a>
    <a href="pesan.php" class="active"><i class="fas fa-headset"></i> Pusat Bantuan</a>
    <a href="tentang.php"><i class="bi bi-info-lg"></i> Tentang</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>

  <div class="main">
    <div class="topbar">
      <h4><i class="bi bi-info-lg"></i> Pusat Bantuan</h4>
    </div>

    <?php if ($pesanTerkirim): ?>
      <div class="alert alert-success">Pesan berhasil dikirim ke admin.</div>
    <?php elseif (isset($_GET['hapus']) && $_GET['hapus'] == 'berhasil'): ?>
      <div class="alert alert-success">Pesan berhasil dihapus.</div>
    <?php endif; ?>

    <div class="card-box">
      <form method="post" class="mb-4">
        <label for="isi" class="form-label">Tulis Pesan:</label>
        <textarea name="isi" id="isi" placeholder="Tulis pertanyaan atau pesan Anda..." required></textarea>
        <button type="submit" name="kirim" class="btn btn-purple mt-3"><i class="bi bi-send"></i> Kirim</button>
      </form>

      <h5>Pesan Anda Sebelumnya</h5>
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <div class="pesan">
            <a href="pesan.php?hapus=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus pesan ini?')"><i class="bi bi-trash"></i></a>
            <?= nl2br(htmlspecialchars($row['isi'])) ?>
            <div class="tanggal">Dikirim pada <?= $row['tanggal'] ?></div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>Tidak ada pesan yang dikirim.</p>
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
