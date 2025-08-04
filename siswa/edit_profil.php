<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username'"));

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nisn = $_POST['nisn'];
    $namalengkap = $_POST['namalengkap'];
    $alamat = $_POST['alamat'];
    $jeniskelamin = $_POST['jeniskelamin'];
    $tanggallahir = $_POST['tanggallahir'];
    $nohp = $_POST['nohp'];
    $asalsekolah = $_POST['asalsekolah'];

    $update = mysqli_query($conn, "UPDATE siswa SET
        nisn = '$nisn',
        namalengkap = '$namalengkap',
        alamat = '$alamat',
        jeniskelamin = '$jeniskelamin',
        tanggallahir = '$tanggallahir',
        nohp = '$nohp',
        asalsekolah = '$asalsekolah'
        WHERE username = '$username'");

    if ($update) {
        $success = true;
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE username = '$username'"));
    } else {
        $error = "Gagal memperbarui profil.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Profil</title>
  <link rel="icon" href="../tutwurihandayani.png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: #f7f6fb;
      color: #333;
      font-family: 'Segoe UI', sans-serif;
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
    }
    .main {
      margin-left: 240px;
      padding: 30px;
    }
    .form-container {
      background-color: #fff;
      border-radius: 15px;
      padding: 40px;
      box-shadow: 0 10px 25px rgba(127, 90, 240, 0.1);
    }
    .btn-purple {
      background: linear-gradient(135deg, #7f5af0, #a78bfa);
      color: white;
      border: none;
    }
    .btn-purple:hover {
      background: linear-gradient(135deg, #a78bfa, #7f5af0);
    }
    .form-label {
      font-weight: bold;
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
      word-break: break-all;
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
    <a href="dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
    <a href="jurusan.php"><i class="bi bi-book"></i> Lihat Jurusan</a>
    <a href="edit_profil.php" class="active"><i class="bi bi-pencil-square"></i> Edit Profil</a>
    <a href="pesan.php"><i class="fas fa-headset"></i> Pusat Bantuan</a>
    <a href="tentang.php"><i class="bi bi-info-lg"></i> Tentang</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>
  <div class="main">
    <form method="post" class="form-container" id="formProfil">
      <h3><i class="bi bi-pencil-square"></i> Edit Profil Siswa</h3>

      <?php if (isset($error)): ?>
        <div class="alert alert-danger mt-3 text-center"><?= $error ?></div>
      <?php elseif ($success): ?>
        <div class="alert alert-success mt-3 text-center" id="alertBerhasil">Profil berhasil diperbarui.</div>
      <?php endif; ?>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="nisn" class="form-label">NISN</label>
          <input type="text" name="nisn" id="nisn" class="form-control" required value="<?= htmlspecialchars($data['nisn']) ?>" disabled>
        </div>
        <div class="col-md-6 mb-3">
          <label for="namalengkap" class="form-label">Nama Lengkap</label>
          <input type="text" name="namalengkap" id="namalengkap" class="form-control" required value="<?= htmlspecialchars($data['namalengkap']) ?>" disabled>
        </div>
      </div>

      <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea name="alamat" id="alamat" class="form-control" rows="3" disabled><?= htmlspecialchars($data['alamat']) ?></textarea>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="jeniskelamin" class="form-label">Jenis Kelamin</label>
          <select name="jeniskelamin" id="jeniskelamin" class="form-select" disabled>
            <option value="L" <?= $data['jeniskelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="P" <?= $data['jeniskelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label for="tanggallahir" class="form-label">Tanggal Lahir</label>
          <input type="date" name="tanggallahir" id="tanggallahir" class="form-control" value="<?= $data['tanggallahir'] ?>" disabled>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="nohp" class="form-label">Nomor HP</label>
          <input type="text" name="nohp" id="nohp" class="form-control" value="<?= htmlspecialchars($data['nohp']) ?>" disabled>
        </div>
        <div class="col-md-6 mb-3">
          <label for="asalsekolah" class="form-label">Asal Sekolah</label>
          <input type="text" name="asalsekolah" id="asalsekolah" class="form-control" value="<?= htmlspecialchars($data['asalsekolah']) ?>" disabled>
        </div>
      </div>

      <div class="mt-4">
        <button type="button" class="btn btn-secondary me-2" id="btnEdit"><i class="bi bi-pencil"></i> Edit</button>
        <button type="submit" class="btn btn-purple" id="btnSimpan" disabled><i class="bi bi-save"></i> Simpan</button>
      </div>
    </form>
  </div>

  <script>
    const btnEdit = document.getElementById('btnEdit');
    const btnSimpan = document.getElementById('btnSimpan');
    const formInputs = document.querySelectorAll('#formProfil input, #formProfil textarea, #formProfil select');

    btnEdit.addEventListener('click', () => {
      formInputs.forEach(input => input.disabled = false);
      btnSimpan.disabled = false;
    });

    const alertBox = document.getElementById('alertBerhasil');
    if (alertBox) {
      setTimeout(() => alertBox.style.display = 'none', 3000);
    }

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
