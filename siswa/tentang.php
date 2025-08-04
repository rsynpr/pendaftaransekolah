<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tentang Aplikasi</title>
   <link rel="icon" href="../tutwurihandayani.png">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
 <style>
   body {
  background: linear-gradient(to right, #f8f8ff, #eae6fb);
  font-family: 'Segoe UI', sans-serif;
  color: #4b2faf;
  margin: 0;
}
.main {
  margin: 0 auto;
  padding: 50px 20px;
  max-width: 900px;
}
.topbar {
  background: linear-gradient(135deg, #7f5af0, #a78bfa);
  padding: 20px 30px;
  border-radius: 12px;
  margin-bottom: 35px;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 20px rgba(127, 90, 240, 0.3);
}
.profile-card {
  background-color: #ffffff;
  border-radius: 18px;
  padding: 50px 35px;
  box-shadow: 0 0 35px rgba(0, 0, 0, 0.08);
  text-align: center;
  transition: all 0.3s ease-in-out;
}
.profile-card:hover {
  box-shadow: 0 0 40px rgba(127, 90, 240, 0.25);
  transform: translateY(-6px);
}
.profile-card img {
  width: 140px;
  aspect-ratio: 1 / 1;
  object-fit: cover;
  border-radius: 50%;
  border: 4px solid #a78bfa;
  box-shadow: 0 0 18px #a78bfa80;
  margin-bottom: 25px;
}
.profile-card h2 {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 20px;
  background: linear-gradient(135deg, #7f5af0, #a78bfa);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  color: transparent;
}
.profile-card p {
  color: #555;
  line-height: 1.8;
  margin-bottom: 20px;
  text-align: justify;
  font-size: 1.05rem;
}
.contact {
  margin-top: 35px;
}
.contact a {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin: 6px 14px;
  color: #7f5af0;
  text-decoration: none;
  font-size: 1.05rem;
  transition: all 0.3s;
}
.contact a:hover {
  color: #4b2faf;
}
.btn-back {
  margin-top: 45px;
}
.btn-purple {
  background: linear-gradient(135deg, #7f5af0, #a78bfa);
  color: white;
  border: none;
  padding: 10px 20px;
  font-weight: 500;
  transition: 0.3s ease;
  box-shadow: 0 4px 12px rgba(127, 90, 240, 0.4);
}
.btn-purple:hover {
  background: linear-gradient(135deg, #a78bfa, #7f5af0);
  transform: scale(1.03);
}
@media (max-width: 768px) {
  .topbar {
    flex-direction: column;
    text-align: center;
    gap: 10px;
  }
}
  </style>
</head>
<body>

<div class="main">
  <div class="topbar">
    <h4><i class="bi bi-info-circle-fill me-2"></i> Tentang</h4>
  </div>

  <div class="profile-card">
    <img src="../w.jpg" alt="Foto Developer">
    <h2>Rasya Nizar Pradipa</h2>
   <p>
  Hai! Selamat datang di aplikasi pendaftaran online. Aplikasi ini dirancang untuk membantu kamu mengisi data pendaftaran dengan lebih mudah dan cepat. Walaupun belum sepenuhnya menggantikan semua proses di sekolah, setidaknya beberapa tahapan bisa kamu lakukan dari rumah.
</p>
<p>
  Sistem ini dibangun menggunakan <strong>PHP</strong>, <strong>MySQL</strong>, <strong>JS</strong>, dan <strong>Bootstrap 5</strong>. Kami berusaha menyajikan antarmuka yang ringan, praktis, dan tetap nyaman digunakan oleh siswa.
</p>
    <p>
      Kamu bisa lihat status pendaftaranmu langsung dari dashboard, edit data bila perlu, dan cetak bukti pendaftaran kapan saja.
    </p>
    <div class="quote">
      "Karena teknologi itu seharusnya mempermudah, bukan bikin pusing. dayumm"
    </div>
    <p>
      Terima kasih telah menggunakan aplikasi ini. Jika ada saran, kritik, atau ingin berdiskusi seputar pengembangan sistem serupa silahkan hubungi saya melalui kanal berikut:
    </p><hr>
    <div class="contact">
      <a href="mailto:nizarpradipa@gmail.com"><i class="fas fa-envelope"></i> Email</a>
      <a href="https://github.com/rsynpr" target="_blank"><i class="fab fa-github"></i> GitHub</a>
      <a href="https://instagram.com/rsynpr" target="_blank"><i class="fab fa-instagram"></i> Instagram</a>
    </div>

    <div class="btn-back">
      <a href="dashboard.php" class="btn btn-purple mt-4">
        <i class="bi bi-house-door"></i> Kembali ke Dashboard
      </a>
    </div>
  </div>
</div>

</body>
<?php include '../admin/footer.php'; ?>
</html>