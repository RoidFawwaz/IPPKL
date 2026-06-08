<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $password     = trim($_POST['password'] ?? '');
    $konfirmasi   = trim($_POST['konfirmasi'] ?? '');

    if ($nama_lengkap === '' || $email === '' || $password === '' || $konfirmasi === '') {
        $error = 'Harap isi semua kolom';
    } 
    elseif ($password !== $konfirmasi) {
        $error = 'Password dan Konfirmasi Password tidak cocok';
    } 
    elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter';
    } 
    else {
        // Cek email sudah terdaftar
        $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Email ini sudah terdaftar';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt2 = $conn->prepare("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, 'customer')");
            $stmt2->bind_param("sss", $nama_lengkap, $email, $password_hash);

            if ($stmt2->execute()) {
                $success = 'Pendaftaran berhasil! <a href="login.php" class="text-blue-600">Silakan Login</a>';
            } else {
                $error = 'Gagal menyimpan data. Silakan coba lagi.';
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Keripik Rajungan - Daftar Akun Baru</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fff5eb 0%, #ffe6cc 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .register-container {
      background: white;
      max-width: 480px;
      width: 100%;
      border-radius: 24px;
      box-shadow: 0 15px 40px rgba(255, 140, 0, 0.15);
      padding: 50px 40px;
    }
    .logo { width: 85px; height: 85px; margin: 0 auto 20px; display: block; }
    h1 { text-align: center; color: #222; font-size: 28px; margin-bottom: 8px; }
    .subtitle { text-align: center; color: #666; font-size: 15px; margin-bottom: 40px; }
    .form-group { margin-bottom: 22px; }
    label { display: block; margin-bottom: 8px; color: #444; font-weight: 500; font-size: 14.5px; }
    input {
      width: 100%;
      padding: 14px 18px;
      border: 1.5px solid #ddd;
      border-radius: 12px;
      font-size: 16px;
    }
    input:focus {
      outline: none;
      border-color: #ff8c00;
      box-shadow: 0 0 0 4px rgba(255,140,0,0.12);
    }
    .btn-daftar {
      width: 100%;
      padding: 16px;
      background: #ff6200;
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 17px;
      font-weight: 600;
      cursor: pointer;
    }
    .error { color: #d32f2f; text-align: center; margin: 15px 0; }
    .success { color: #2e7d32; text-align: center; margin: 15px 0; }
  </style>
</head>
<body>

<div class="register-container">
  <img src="logo.png" alt="Keripik Rajungan" class="logo">

  <h1>Daftar Akun Baru</h1>
  <p class="subtitle">Bergabunglah dengan kami untuk pengalaman terbaik</p>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="success"><?= $success ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label for="nama_lengkap">Nama Lengkap</label>
      <input type="text" id="nama_lengkap" name="nama_lengkap" 
             value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>" required>
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" 
             value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>

    <div class="form-group">
      <label for="konfirmasi">Konfirmasi Password</label>
      <input type="password" id="konfirmasi" name="konfirmasi" required>
    </div>

    <button type="submit" class="btn-daftar">Daftar</button>
  </form>

  <div class="text-center mt-6 text-sm">
    Sudah punya akun? <a href="login.php" class="text-orange-600 font-medium">Login di sini</a>
  </div>
</div>

</body>
</html>