<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Tambah
if (isset($_POST['tambah'])) {
    $nama = $_POST['namajurusan'];
    $ket = $_POST['keterangan'];
    mysqli_query($conn, "INSERT INTO jurusan (namajurusan, keterangan) VALUES ('$nama', '$ket')");
    header("Location: jurusan.php");
    exit;
}

// Edit
if (isset($_POST['edit'])) {
    $id = $_POST['idjurusan'];
    $nama = $_POST['namajurusan'];
    $ket = $_POST['keterangan'];
    mysqli_query($conn, "UPDATE jurusan SET namajurusan = '$nama', keterangan = '$ket' WHERE idjurusan = $id");
    header("Location: jurusan.php");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM jurusan WHERE idjurusan = $id");
    header("Location: jurusan.php");
    exit;
}

$jurusan = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY idjurusan ASC");
$editData = null;
$showForm = false;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jurusan WHERE idjurusan = $id"));
    $showForm = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jurusan - Admin</title>
    <link rel="icon" href="../tutwurihandayani.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
      body {
    background: #f4f4f9;
    color: #2a0944;
    font-family: 'Segoe UI', sans-serif;
}

.container {
    max-width: 960px;
}

.card {
    background-color: #ffffff;
    color: #2a0944;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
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
    margin-top: 40px;
    margin-bottom: 20px;
    color: #3b185f;
    font-weight: 600;
}

.jurusan-card {
    background-color: #ffffff;
    color: #2a0944;
    border: 1px solid #a78bfa;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(167, 139, 250, 0.1);
    transition: 0.2s ease-in-out;
}

.jurusan-card:hover {
    box-shadow: 0 6px 20px rgba(127, 90, 240, 0.2);
}

.jurusan-card h5 {
    font-size: 1.25rem;
    font-weight: 600;
}

.btn-action {
    margin-right: 5px;
}
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title"><i class="bi bi-book"></i> Data Jurusan</h2>
        </div>

        <div class="mb-4">
           <a href="dashboard.php" class="btn btn-outline-purple mb-3"><i class="bi bi-house-door"></i> Dashboard</a>

            <button class="btn btn-purple mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#formJurusan" aria-expanded="<?= $showForm ? 'true' : 'false' ?>" aria-controls="formJurusan">
                <i class="bi bi-plus-circle"></i> <?= $editData ? 'Edit Jurusan' : 'Tambah Jurusan' ?>
            </button>

            <div class="collapse <?= $showForm ? 'show' : '' ?>" id="formJurusan">
                <div class="card">
                    <div class="card-body">
                        <form method="post">
                            <?php if ($editData): ?>
                                <input type="hidden" name="idjurusan" value="<?= $editData['idjurusan'] ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Nama Jurusan:</label>
                                <input type="text" class="form-control" name="namajurusan" required value="<?= $editData['namajurusan'] ?? '' ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Keterangan:</label>
                                <textarea class="form-control" name="keterangan" rows="3"><?= $editData['keterangan'] ?? '' ?></textarea>
                            </div>
                            <button type="submit" name="<?= $editData ? 'edit' : 'tambah' ?>" class="btn btn-purple">
                                <i class="bi bi-save"></i> <?= $editData ? 'Update' : 'Tambah' ?>
                            </button>
                            <?php if ($editData): ?>
                                <a href="jurusan.php" class="btn btn-outline-secondary">Batal</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <?php $no = 1; while ($row = mysqli_fetch_assoc($jurusan)) : ?>
                <div class="col-md-6">
                    <div class="jurusan-card">
                        <h5><?= htmlspecialchars($row['namajurusan']) ?></h5>
                        <p><?= htmlspecialchars($row['keterangan']) ?></p>
                        <div class="d-flex justify-content-end">
                            <a href="jurusan.php?edit=<?= $row['idjurusan'] ?>" class="btn btn-warning btn-sm btn-action" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="jurusan.php?hapus=<?= $row['idjurusan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')" title="Hapus"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php include '../admin/footer.php'; ?>
</html>