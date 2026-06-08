<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $error = "Semua field harus diisi";
    } elseif ($new_password !== $confirm_password) {
        $error = "Password baru dan konfirmasi tidak cocok";
    } elseif (strlen($new_password) < 6) {
        $error = "Password minimal 6 karakter";
    } else {
        $stmt = $conn->prepare("SELECT password_hash FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user['user_id']);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if (password_verify($old_password, $row['password_hash'])) {
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
            $stmt2->bind_param("si", $new_hash, $user['user_id']);
            
            if ($stmt2->execute()) {
                $success = "Password berhasil diubah!";
            } else {
                $error = "Gagal mengubah password.";
            }
        } else {
            $error = "Password lama salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - Keripik Rajungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <img src="logo.png" alt="Keripik Rajungan" class="w-10 h-10 object-contain">
            <h1 class="text-2xl font-bold text-orange-600">Keripik Rajungan</h1>
        </div>
        

        <div class="flex items-center gap-4">
            <a href="profil.php" class="flex items-center gap-2 font-medium text-orange-600">
                Hi, <?= htmlspecialchars($user['nama']) ?>
            </a>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-full text-sm font-medium">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="max-w-lg mx-auto mt-12 px-6">
    <h1 class="text-3xl font-bold mb-8">Ganti Password</h1>

    <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-5 rounded-2xl mb-6"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-5 rounded-2xl mb-6"><?= $error ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-3xl shadow-xl p-10">
        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-gray-700 mb-2">Password Lama</label>
                <input type="password" name="old_password" 
                       class="w-full px-6 py-5 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Password Baru</label>
                <input type="password" name="new_password" 
                       class="w-full px-6 py-5 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Konfirmasi Password Baru</label>
                <input type="password" name="confirm_password" 
                       class="w-full px-6 py-5 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none" required>
            </div>

            <div class="flex gap-4 pt-4">
                <a href="profil.php" 
                   class="flex-1 text-center py-5 border border-gray-300 rounded-2xl font-medium hover:bg-gray-50">
                    Kembali
                </a>
                <button type="submit" 
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white py-5 rounded-2xl font-semibold text-lg">
                    Ganti Password
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>