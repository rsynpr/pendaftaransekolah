<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
$query = "
    SELECT l.*, s.namalengkap, p.status as status_akhir
    FROM log_pendaftaran l
    JOIN pendaftaran p ON l.idpendaftaran = p.idpendaftaran
    JOIN siswa s ON p.idsiswa = s.idsiswa
    ORDER BY l.waktu DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pendaftaran - Admin</title>
    <link rel="icon" href="../tutwurihandayani.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
      body {
    background: #f4f4f9;
    color: #2a0944;
    font-family: 'Segoe UI', sans-serif;
    padding: 20px;
}

.container {
    max-width: 1000px;
}

.table thead th {
    background-color:rgb(255, 255, 255);
    color: #a78bfa;
}

.table tbody td {
    background-color: #ffffff;
    color: #2a0944;
}

.table tbody tr:hover td {
    background-color: #f1eaff;
}

.btn-outline-purple {
    color: #7f5af0;
    border: 1px solid #7f5af0;
    background-color: transparent;
}

.btn-outline-purple:hover {
    background-color: #7f5af0;
    color: white;
}

.section-title {
    color: #3b185f;
    font-weight: 600;
}

/* Optional: Tetap tampilkan badge status dengan warna jelas di tema terang */
.badge.bg-success {
    background-color: #198754 !important;
}
.badge.bg-danger {
    background-color: #dc3545 !important;
}
.badge.bg-warning {
    background-color: #ffc107 !important;
    color: #000 !important;
}
    </style>
</head>
<body>
     <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title"><i class="bi bi-clock-history"></i> Riwayat Perubahan Status Pendaftaran</h2>
        </div>

     <div class="mb-4 d-flex flex-wrap gap-2">
        <a href="dashboard.php" class="btn btn-outline-purple"><i class="bi bi-house-door"></i> Dashboard</a>

    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover rounded-3 overflow-hidden">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['namalengkap']) ?></td>
                        <td><span class="badge bg-<?= $row['status'] === 'diterima' ? 'success' : ($row['status'] === 'ditolak' ? 'danger' : 'warning') ?>"><?= strtoupper($row['status']) ?></span></td>
                        <td><?= $row['waktu'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
<?php include '../admin/footer.php'; ?>
</html>
