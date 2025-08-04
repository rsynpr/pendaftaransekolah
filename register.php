<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username      = trim($_POST['username']);
    $password      = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $namalengkap   = mysqli_real_escape_string($conn, $_POST['namalengkap']);
    $nisn          = mysqli_real_escape_string($conn, $_POST['nisn']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
    $jeniskelamin  = $_POST['jeniskelamin'];
    $tanggallahir  = $_POST['tanggallahir'];
    $nohp          = mysqli_real_escape_string($conn, $_POST['nohp']);
    $asalsekolah   = mysqli_real_escape_string($conn, $_POST['asalsekolah']);

    $cek = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah terdaftar. Gunakan username lain.";
    } else {
        $sql_users = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'siswa')";
        $sql_siswa = "INSERT INTO siswa (username, nisn, namalengkap, alamat, jeniskelamin, tanggallahir, nohp, asalsekolah) 
                      VALUES ('$username', '$nisn', '$namalengkap', '$alamat', '$jeniskelamin', '$tanggallahir', '$nohp', '$asalsekolah')";

        if (mysqli_query($conn, $sql_users) && mysqli_query($conn, $sql_siswa)) {
            $success = "Pendaftaran berhasil. <a href='login.php' class='text-light '>Login sekarang</a>";
        } else {
            $error = "Terjadi kesalahan: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Siswa</title>
    <link rel="icon" href="tutwurihandayani.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    body {
        background: #ffffff;
        color: #3b185f;
        font-family: 'Segoe UI', sans-serif;
        padding: 30px 10px;
    }
    .form-container {
        background-color: #fff;
        border-radius: 15px;
        padding: 30px;
        max-width: 650px;
        margin: auto;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    h2 {
        color: #7f5af0;
        font-weight: 600;
    }
    .form-control, .form-select {
        background-color: #fff;
        border: 1px solid #ccc;
        color: #333;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    .form-control:focus, .form-select:focus {
        border: 1px solid #a78bfa;
        box-shadow: 0 0 5px rgba(167, 139, 250, 0.6);
    }
    .form-control::placeholder {
        color: #888;
    }
    .btn-purple {
        background: linear-gradient(135deg, #7f5af0, #a78bfa);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 10px;
        font-weight: 500;
    }
    .btn-purple:hover {
        background: linear-gradient(135deg, #a78bfa, #7f5af0);
    }
    .alert {
        background-color: #f8f9fa;
        border-left: 5px solid #7f5af0;
        padding: 15px;
        color: #3b185f;
        margin-bottom: 20px;
        border-radius: 8px;
    }
    .alert.text-danger {
        color: #d9534f;
        border-color: #d9534f;
    }
    .form-note {
        text-align: center;
        margin-top: 20px;
    }
    .form-note a {
        color: #7f5af0;
        text-decoration: none;
    }
    .input-group-text {
        background-color: #eee;
        border: 1px solid #ccc;
        border-radius: 0 10px 10px 0;
        color: #7f5af0;
        cursor: pointer;
    }
</style>

</head>
<body>
    <div class="form-container">
        <h2 class="mb-4 text-center">Daftar Akun Siswa</h2>

        <?php if (!empty($success)): ?>
            <div class="alert"><?= $success ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert text-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required minlength="4" placeholder="Masukkan username" pattern="[a-zA-Z0-9_]{4,}" title="Hanya huruf, angka, dan underscore, minimal 4 karakter">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required minlength="6" placeholder="Masukkan password" pattern=".{6,}" title="Minimal 6 karakter">
                    <span class="input-group-text" id="togglePassword"><i class="bi bi-eye-slash" id="eyeIcon"></i></span>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="namalengkap" class="form-control" required placeholder="Masukkan nama lengkap" pattern="[a-zA-Z\s]{3,}" title="Hanya huruf dan spasi, minimal 3 karakter">
            </div>
            <div class="mb-3">
                <label class="form-label">NISN</label>
                <input type="text" name="nisn" class="form-control" pattern="\d{10}" title="Masukkan 10 digit NISN" required placeholder="Masukkan NISN">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" required placeholder="Masukkan Alamat"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jeniskelamin" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggallahir" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="nohp" class="form-control" pattern="\d{10,13}" title="Masukkan nomor HP 10-13 digit" required placeholder="Masukkan nomor HP">
            </div>
            <div class="mb-3">
                <label class="form-label">Asal Sekolah</label>
                <input type="text" name="asalsekolah" class="form-control" required placeholder="Masukkan Asal Sekolah">
            </div>
            <button type="submit" class="btn btn-purple w-100"><i class="bi bi-send"></i> Daftar</button>
        </form>

        <div class="form-note">
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>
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