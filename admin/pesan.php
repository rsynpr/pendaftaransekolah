<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $hapus_id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pesanadmin WHERE id = $hapus_id");
    header("Location: pesan.php?pesan=terhapus");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM pesanadmin ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan dari Siswa - Admin</title>
    <link rel="icon" href="../tutwurihandayani.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
       body {
    background: linear-gradient(to right, #f8f8ff, #ece4ff);
    color: #4b2faf;
    font-family: 'Segoe UI', sans-serif;
    padding: 20px;
}

.card {
    background-color: #ffffff;
    border: none;
    border-radius: 12px;
    color: #4b2faf;
    box-shadow: 0 4px 15px rgba(127, 90, 240, 0.1);
}

.card-header {
    background: linear-gradient(135deg, #a78bfa, #7f5af0);
    border-radius: 12px 12px 0 0;
    font-weight: bold;
    color: white;
}

.btn-hapus {
    background-color: #e34c4c;
    color: white;
    border: none;
    transition: 0.3s;
}

.btn-hapus:hover {
    background-color: #ff6b6b;
    transform: scale(1.03);
}

.btn-outline-light {
    border-color: #7f5af0;
    color: #7f5af0;
}

.btn-outline-light:hover {
    background-color: #7f5af0;
    color: #fff;
}

.alert-custom {
    background-color: #f0f9f1;
    border-left: 5px solid #28a745;
    color: #2e7d32;
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: 500;
}
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title"><i class="bi bi-chat-dots"></i> Pesan dari Siswa</h2>
        </div>

         <div class="mb-4 d-flex flex-wrap gap-2">
        <a href="dashboard.php" class="btn btn-outline-light"><i class="bi bi-house-door"></i> Dashboard</a>
    </div>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'terhapus'): ?>
            <div class="alert-custom"><i class="bi bi-check-circle-fill"></i> Pesan berhasil dihapus.</div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="row g-4">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-person-circle"></i> <?= htmlspecialchars($row['username']) ?></span>
                                <small><i class="bi bi-calendar-event"></i> <?= $row['tanggal'] ?></small>
                            </div>
                            <div class="card-body">
                                <p><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                                <div class="text-end">
                                    <a href="pesan.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-hapus" onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
           <p class="text-center text-secondary mt-4">Belum ada pesan masuk.</p>
        <?php endif; ?>
    </div>
</body>
<?php include '../admin/footer.php'; ?>
</html>