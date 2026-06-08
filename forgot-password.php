<?php
// forgot-password.php

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        $error = 'Harap masukkan alamat email Anda';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid';
    } else {
        // Di sini nanti tambahkan logic kirim email reset password
        // Contoh sementara (demo):
        $success = 'Instruksi reset password telah dikirim ke email Anda.';
        // header("Location: login.php"); exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Keripik Rajungan - Lupa Password</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fffaf0 0%, #ffe6cc 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .forgot-container {
      background: white;
      max-width: 420px;
      width: 100%;
      border-radius: 24px;
      box-shadow: 0 15px 40px rgba(255, 140, 0, 0.12);
      padding: 50px 40px;
      text-align: center;
    }

    .logo {
      width: 80px;
      height: 80px;
      margin: 0 auto 20px;
      display: block;
    }

    h1 {
      font-size: 28px;
      color: #222;
      margin-bottom: 8px;
    }

    .brand-name {
      font-size: 22px;
      font-weight: 600;
      color: #ff6200;
      margin-bottom: 30px;
    }

    .description {
      color: #666;
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 35px;
    }

    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }

    label {
      display: block;
      margin-bottom: 8px;
      color: #444;
      font-weight: 500;
      font-size: 14.5px;
    }

    input {
      width: 100%;
      padding: 14px 18px;
      border: 1.5px solid #ddd;
      border-radius: 12px;
      font-size: 16px;
      transition: all 0.3s;
    }

    input:focus {
      outline: none;
      border-color: #ff8c00;
      box-shadow: 0 0 0 4px rgba(255,140,0,0.12);
    }

    .btn-reset {
      width: 100%;
      padding: 15px;
      background: linear-gradient(90deg, #ff8c00, #ff6200);
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 16.5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      margin-top: 10px;
    }

    .btn-reset:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(255, 140, 0, 0.3);
    }

    .back-link {
      margin-top: 25px;
      font-size: 14.5px;
    }

    .back-link a {
      color: #ff6200;
      text-decoration: none;
      font-weight: 500;
    }

    .back-link a:hover {
      text-decoration: underline;
    }

    .error {
      color: #d32f2f;
      margin-bottom: 20px;
      font-size: 14.5px;
    }

    .success {
      color: #2e7d32;
      margin-bottom: 20px;
      font-size: 14.5px;
    }
  </style>
</head>
<body>

<div class="forgot-container">
  <!-- Logo -->
  <img src="logo.png" alt="Keripik Rajungan" class="logo">

  <div class="brand-name">Keripik Rajungan</div>

  <h1>Lupa Password</h1>
  
  <p class="description">
    Masukkan alamat email Anda yang terdaftar dan kami akan mengirimkan instruksi 
    untuk mengatur ulang kata sandi Anda.
  </p>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label for="email">Alamat Email</label>
      <input 
        type="email" 
        id="email" 
        name="email" 
        placeholder="email@contoh.com" 
        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
        required
      >
    </div>

    <button type="submit" class="btn-reset">Reset Password</button>
  </form>

  <div class="back-link">
    <a href="login.php">← Kembali ke Login</a>
  </div>
</div>

</body>
</html>