<?php
session_start();
require_once 'config.php';

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Email dan Password wajib diisi";
    } else {
        $stmt = $conn->prepare("SELECT user_id, nama, email, password_hash, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            
            // Simpan session
            $_SESSION['user'] = [
                'user_id' => $user['user_id'],
                'nama'    => $user['nama'],
                'email'   => $user['email'],
                'role'    => $user['role']
            ];

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }
            exit;

        } else {
            $error = "Email atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Keripik Rajungan - Masuk</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fff0e6 0%, #ffe6cc 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .login-container {
      display: flex;
      max-width: 1000px;
      width: 100%;
      background: white;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(255, 140, 0, 0.15);
      min-height: 620px;
    }

    .left-side {
      flex: 1;
      background: linear-gradient(135deg, #ff8c00, #ff6200);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
    }

    .logo-wrapper { text-align: center; }
    .logo-circle {
      width: 280px;
      height: 280px;
      background: rgba(255,255,255,0.25);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 8px solid rgba(255,255,255,0.3);
      margin-bottom: 20px;
    }
    .logo-image { width: 240px; height: 240px; object-fit: contain; }

    .brand-text {
      color: white;
      font-size: 28px;
      font-weight: 700;
      letter-spacing: 2px;
    }

    .right-side {
      flex: 1;
      padding: 60px 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    h1 { text-align: center; color: #ff6200; font-size: 28px; margin-bottom: 8px; }
    .subtitle { text-align: center; color: #666; margin-bottom: 40px; font-size: 15px; }

    input {
      width: 100%;
      padding: 14px 18px;
      border: 1.5px solid #ddd;
      border-radius: 12px;
      font-size: 16px;
      margin-bottom: 20px;
    }
    input:focus {
      outline: none;
      border-color: #ff8c00;
      box-shadow: 0 0 0 4px rgba(255,140,0,0.12);
    }

    .btn-masuk {
      width: 100%;
      padding: 16px;
      background: #ff6200;
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 17px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
    }
    .btn-masuk:hover { background: #e55a00; }

    .error {
      color: #d32f2f;
      text-align: center;
      margin-bottom: 20px;
      font-size: 14.5px;
    }
  </style>
</head>
<body>

<div class="login-container">
  
  <!-- LEFT SIDE -->
  <div class="left-side">
    <div class="logo-wrapper">
      <div class="logo-circle">
        <img src="logo.png" alt="Keripik Rajungan Logo" class="logo-image">
      </div>
      <div class="brand-text">KERIPIK RAJUNGAN</div>
    </div>
  </div>

  <!-- RIGHT SIDE -->
  <div class="right-side">
    <h1>Selamat Datang Kembali!</h1>
    <p class="subtitle">Masukkan detail akun Anda untuk melanjutkan.</p>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="email" name="email" placeholder="Email" 
             value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      
      <input type="password" name="password" placeholder="Kata Sandi" required>

      <button type="submit" class="btn-masuk">Masuk</button>
    </form>

    <div class="text-center mt-6 text-sm">
      Belum punya akun? 
      <a href="register.php" class="text-orange-600 font-medium">Daftar di sini</a>
    </div>
  </div>
</div>

</body>
</html>