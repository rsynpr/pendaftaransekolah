<?php
session_start();
include '../koneksi.php';
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$totalPendaftar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran"))['total'];
$diterima       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran WHERE status='diterima'"))['total'];
$ditolak        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran WHERE status='ditolak'"))['total'];
$jurusan        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jurusan"))['total'];
$pesanMasuk     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanadmin"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Admin</title>
    <link rel="icon" href="../tutwurihandayani.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
   body {
    background: #f4f4f9;
    transition: background-color 0.3s ease, color 0.3s ease;
    color: #2a0944;
    font-family: 'Segoe UI', sans-serif;
}

.dashboard-header {
     background: linear-gradient(135deg, #6a11cb, #8f19e8);
    color: white;
    padding: 40px 20px;
    text-align: center;
    border-bottom: 5px solid #a78bfa;
}

.dashboard-header h1 {
    font-size: 2.5rem;
    font-weight: bold;
}

.card-stat {
    background: white;
    border: 2px solid #a78bfa;
    border-radius: 12px;
    padding: 20px;
    color: #2a0944;
    transition: 0.3s ease-in-out;
    box-shadow: 0 4px 15px rgba(127, 90, 240, 0.15);
}

.card-stat:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 25px rgba(127, 90, 240, 0.3);
}

.card-stat .icon {
    font-size: 32px;
    margin-bottom: 10px;
    color: #7f5af0;
}

.card-stat h6 {
    font-size: 14px;
    color: #7a659d;
    margin-bottom: 5px;
}

.card-stat h4 {
    font-size: 26px;
    font-weight: bold;
    color: #3b185f;
}

.btn-purple {
    background: linear-gradient(135deg, #7f5af0, #a78bfa);
    color: white;
    border: none;
    transition: 0.3s ease;
    box-shadow: 0 4px 15px rgba(127, 90, 240, 0.3);
}

.btn-purple:hover {
    background: linear-gradient(135deg, #a78bfa, #7f5af0);
    transform: scale(1.03);
    box-shadow: 0 8px 25px rgba(127, 90, 240, 0.4);
}

.section-title {
    color: #3b185f;
    margin-top: 40px;
    margin-bottom: 20px;
}

.menu-btn {
    min-width: 200px;
}

.avatar-wrapper {
    text-align: center;
    padding-bottom: 15px;
}

.avatar-wrapper img {
    width: 80px;
}

    </style>
</head>
<body>

    <div class="dashboard-header text-center">
        <div class="avatar-wrapper">
      <img src="../tutwurihandayani.png" alt="avatar">
    </div>
        <h1 class="mb-2"><i class="bi bi-person-lines-fill"></i> Dashboard Admin</h1>
        <p class="mb-0">Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>. Kelola data pendaftaran dengan lebih baik.</p>
    </div>

    <div class="container my-5">
        <h4 class="section-title"><i class="bi bi-graph-up"></i> Statistik Pendaftaran</h4>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card card-stat p-3 d-flex align-items-left">
                    <div class="d-flex align-items-left">
                     
                        <div>
                            <h6 class="mb-1">Total Pendaftar</h6>
                            <h4 class="mb-0"><?= $totalPendaftar ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-stat p-3 d-flex align-items-left">
                    <div class="d-flex align-items-left">
                        
                        <div>
                            <h6 class="mb-1">Diterima</h6>
                            <h4 class="mb-0"><?= $diterima ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-stat p-3 d-flex align-items-left">
                    <div class="d-flex align-items-left">
                        <div>
                            <h6 class="mb-1">Ditolak</h6>
                            <h4 class="mb-0"><?= $ditolak ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-stat p-3 d-flex align-items-left">
                    <div class="d-flex align-items-left">
                        <div>
                            <h6 class="mb-1">Jurusan</h6>
                            <h4 class="mb-0"><?= $jurusan ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="section-title"><i class="bi bi-inbox-fill"></i> Pesan Masuk</h4>
        <div class="card p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-left">
                <div>
                    <i class="bi bi-chat-dots-fill me-2 text-info"></i>
                    Ada <strong><?= $pesanMasuk ?></strong> pesan baru dari calon siswa.
                </div>
                <a href="pesan.php" class="btn btn-purple btn-sm"><i class="bi bi-envelope"></i> Lihat Pesan</a>
            </div>
        </div>

        <h4 class="section-title"><i class="bi bi-folder2-open align-items-left"></i> Navigasi Admin</h4>
       <div class="d-flex flex-wrap justify-content-center gap-3 mt-3">
        <a href="pendaftaran.php" class="btn btn-purple menu-btn"><i class="bi bi-clipboard-data"></i> Data Pendaftaran</a>
        <a href="jurusan.php" class="btn btn-purple menu-btn"><i class="bi bi-journal-text"></i> Data Jurusan</a>
        <a href="riwayat.php" class="btn btn-purple menu-btn"><i class="bi bi-clock-history"></i> Riwayat</a>
        <a href="../admin/tentang.php" class="btn btn-purple menu-btn"> <i class="bi bi-info-lg"></i> Tentang</a>
        <a href="../logout.php" class="btn btn-purple menu-btn"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
        
    </div>

</body>
<?php include '../admin/footer.php'; ?>
</html>