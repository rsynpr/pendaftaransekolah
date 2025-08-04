<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['aksi']) && $_GET['aksi'] === 'hapus') {
    $id = (int)$_GET['id'];
    $cek = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE idpendaftaran = $id");

    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "DELETE FROM pendaftaran WHERE idpendaftaran = $id");
        header("Location: pendaftaran.php?hapus=berhasil");
        exit;
    } else {
        header("Location: pendaftaran.php?hapus=gagal");
        exit;
    }
}

$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : '';
$where = $status_filter ? "WHERE p.status = '$status_filter'" : "";

$query = "
    SELECT p.idpendaftaran, p.status, p.tanggaldaftar, 
           s.namalengkap, s.nisn, s.asalsekolah, j.namajurusan
    FROM pendaftaran p
    JOIN siswa s ON p.idsiswa = s.idsiswa
    LEFT JOIN jurusan j ON p.idjurusan = j.idjurusan
    $where
    ORDER BY p.tanggaldaftar DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftaran - Admin</title>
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

        .table thead th {
            background-color: #ffffff; 
            color: #a78bfa;
        }

        .table tbody td {
            background-color: #ffffff;
            color: #2a0944;
        }

        .table tbody tr:hover td {
            background-color: #f1eaff;
        }

        .btn-purple {
            background: linear-gradient(135deg, #7f5af0, #a78bfa);
            border: none;
            color: white;
        }

        .btn-purple:hover {
            background: linear-gradient(135deg, #a78bfa, #7f5af0);
        }

        .btn-disabled {
            background-color: #ccc;
            color: #666;
            pointer-events: none;
            border: none;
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

        .form-select {
            max-width: 200px;
            background-color: #fff;
            color: #2a0944;
            border: 1px solid #a78bfa;
        }

        .form-select:focus {
            border-color: #7f5af0;
            box-shadow: 0 0 5px rgba(127, 90, 240, 0.4);
        }

        .badge-status {
            font-size: 0.9rem;
            padding: 0.4em 0.8em;
            border-radius: 20px;
        }

        .section-title {
            color: #3b185f;
            font-weight: 600;
        }

        .action-btns a {
            margin-right: 5px;
        }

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
            <h2 class="section-title"><i class="bi bi-person-lines-fill"></i> Data Pendaftaran Siswa</h2>
        </div>

        <div class="mb-4 d-flex flex-wrap gap-2">
            <a href="dashboard.php" class="btn btn-outline-purple"><i class="bi bi-house-door"></i> Dashboard</a>
            <a href="jurusan.php" class="btn btn-purple"><i class="bi bi-journal-text"></i> Data Jurusan</a>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'berhasil'): ?>
            <div class="alert alert-success">Status berhasil diperbarui!</div>
        <?php endif; ?>

        <?php if (isset($_GET['hapus']) && $_GET['hapus'] == 'berhasil'): ?>
            <div class="alert alert-success">Data pendaftaran berhasil dihapus.</div>
        <?php elseif (isset($_GET['hapus']) && $_GET['hapus'] == 'gagal'): ?>
            <div class="alert alert-danger">Gagal menghapus data pendaftaran.</div>
        <?php endif; ?>

        <form method="get" class="mb-4">
            <label for="status_filter" class="form-label">Filter Status:</label>
            <select name="status_filter" id="status_filter" class="form-select d-inline-block" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="diproses" <?= $status_filter == "diproses" ? "selected" : "" ?>>Diproses</option>
                <option value="diterima" <?= $status_filter == "diterima" ? "selected" : "" ?>>Diterima</option>
                <option value="ditolak" <?= $status_filter == "ditolak" ? "selected" : "" ?>>Ditolak</option>
            </select>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover rounded-4 overflow-hidden">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NISN</th>
                        <th>Asal Sekolah</th>
                        <th>Jurusan</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['namalengkap']) ?></td>
                                <td><?= $row['nisn'] ?></td>
                                <td><?= htmlspecialchars($row['asalsekolah']) ?></td>
                                <td><?= $row['namajurusan'] ?: "-" ?></td>
                                <td><?= $row['tanggaldaftar'] ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['status'] === 'diterima' ? 'success' : ($row['status'] === 'ditolak' ? 'danger' : 'warning') ?> badge-status">
                                        <?= strtoupper($row['status']) ?>
                                    </span>
                                </td>
                                <td class="action-btns">
                                    <?php if ($row['status'] == 'diproses'): ?>
                                        <a class="btn btn-sm btn-success" href="ubah_status.php?id=<?= $row['idpendaftaran'] ?>&status=diterima" onclick="return confirm('Terima pendaftaran ini?')">✔️</a>
                                        <a class="btn btn-sm btn-danger" href="ubah_status.php?id=<?= $row['idpendaftaran'] ?>&status=ditolak" onclick="return confirm('Tolak pendaftaran ini?')">❌</a>
                                    <?php else: ?>
                                        <span class="btn btn-sm btn-disabled"><?= strtoupper($row['status']) ?></span>
                                    <?php endif; ?>

                                    <a class="btn btn-sm btn-primary" href="detail_siswa.php?id=<?= $row['idpendaftaran'] ?>" title="Detail"><i class="bi bi-eye"></i></a>

                                    <a class="btn btn-sm btn-outline-danger" href="pendaftaran.php?id=<?= $row['idpendaftaran'] ?>&aksi=hapus" onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus"><i class="bi bi-trash3"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada data pendaftaran.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
<?php include '../admin/footer.php'; ?>
</html>