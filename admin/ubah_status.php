<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
$idpendaftaran = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$status_baru = isset($_GET['status']) ? $_GET['status'] : '';
$valid_status = ['diproses', 'diterima', 'ditolak'];
if (!in_array($status_baru, $valid_status)) {
    die("Status tidak valid.");
}
$cek = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE idpendaftaran = $idpendaftaran");
if (mysqli_num_rows($cek) === 0) {
    die("Data pendaftaran tidak ditemukan.");
}
mysqli_query($conn, "UPDATE pendaftaran SET status = '$status_baru' WHERE idpendaftaran = $idpendaftaran");
mysqli_query($conn, "INSERT INTO log_pendaftaran (idpendaftaran, status) VALUES ($idpendaftaran, '$status_baru')");
header("Location: pendaftaran.php");
exit;
?>