<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: siswa/dashboard.php");
        }
        exit;
    } else {
        $error = "Login gagal. Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Siswa</title>
  <link rel="icon" href="tutwurihandayani.png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
 <style>
  body {
    background: #f4f4f9;
    font-family: 'Segoe UI', sans-serif;
    color: #3b185f;
  }

  .login-container {
    max-width: 900px;
    margin: 60px auto;
    background-color: #fff;
    border-radius: 20px;
    display: flex;
    flex-wrap: wrap;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
  }

  .form-side {
    flex: 1 1 100%;
    padding: 40px;
  }

  .img-side {
    flex: 1 1 100%;
    background: url('smk.png') no-repeat center;
    background-size: contain;
    min-height: 200px;
  }

  @media (min-width: 768px) {
    .form-side {
      flex: 1;
    }

    .img-side {
      flex: 1;
      min-height: auto;
    }
  }

  .form-side h2 {
    font-weight: 600;
    margin-bottom: 20px;
    color: #7f5af0;
  }

  .form-control {
    background-color: #fff;
    border: 1px solid #ccc;
    color: #333;
    border-radius: 10px;
    margin-bottom: 15px;
  }

  .form-control:focus,
  .form-select:focus {
    border: 1px solid #a78bfa;
    box-shadow: 0 0 5px rgba(167, 139, 250, 0.6);
  }

  .form-control::placeholder {
    color: #888;
  }

  .btn-purple {
    background: linear-gradient(135deg, #7f5af0, #a78bfa);
    border: none;
    width: 100%;
    color: white;
    border-radius: 10px;
    padding: 10px;
    font-weight: 500;
  }

  .btn-purple:hover {
    background: linear-gradient(135deg, #a78bfa, #7f5af0);
  }

  .info-text {
    font-size: 14px;
    color: #555;
    margin-top: 15px;
    text-align: center;
  }

  .info-text a {
    color: #7f5af0;
    text-decoration: none;
  }

  .logo {
    display: block;
    margin: auto;
    height: 70px;
    margin-bottom: 20px;
  }

  .error-text {
    color: #d9534f;
    font-size: 14px;
    margin-bottom: 10px;
    text-align: center;
  }

  .input-group-text {
    background-color: #eee;
    border: 1px solid #ccc;
    border-radius: 10px;
    margin-bottom: 15px;
    cursor: pointer;
  }

  .input-group-text i {
    color: #7f5af0;
  }
</style>
</head>
<body>
  <div class="login-container">
    <div class="form-side">
      <img src="tutwurihandayani.png" alt="Logo Tutwurihandayani" class="logo">
      <h2>Masuk</h2>

      <?php if (isset($_SESSION['register_success'])): ?>
        <div class="alert alert-success text-center">
            <?= $_SESSION['register_success']; unset($_SESSION['register_success']); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($error)): ?>
        <div class="error-text"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Contoh: siswa123" required>

        <label for="password" class="form-label">Kata Sandi</label>
        <div class="input-group">
          <input type="password" name="password" class="form-control" id="password" placeholder="*******" required>
          <span class="input-group-text" id="togglePassword"><i class="bi bi-eye-slash" id="eyeIcon"></i></span>
        </div>

        <button type="submit" class="btn btn-purple mt-3">Masuk</button>
      </form>

      <p class="info-text">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
    <div class="img-side"></div>
  </div>

  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      eyeIcon.classList.toggle('bi-eye');
      eyeIcon.classList.toggle('bi-eye-slash');
    });
  </script>
</body>
</html>