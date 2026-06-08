<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($old) || empty($new) || empty($confirm)) {
        $error = "Semua field harus diisi";
    } elseif ($new !== $confirm) {
        $error = "Password baru tidak cocok";
    } elseif (strlen($new) < 6) {
        $error = "Password minimal 6 karakter";
    } else {
        $stmt = $conn->prepare("SELECT password_hash FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user['user_id']);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if (password_verify($old, $row['password_hash'])) {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
            $stmt2->bind_param("si", $hash, $user['user_id']);
            if ($stmt2->execute()) {
                $success = "Password berhasil diubah!";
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
    <title>Ganti Password - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex min-h-screen">

    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-1">
        <header class="bg-white shadow-sm px-8 py-5">
            <h2 class="text-2xl font-semibold text-gray-800">Ganti Password</h2>
        </header>

        <div class="p-8">
            <div class="max-w-lg mx-auto">
                <?php if ($success): ?>
                    <div class="bg-green-100 text-green-700 p-5 rounded-2xl mb-6"><?= $success ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="bg-red-100 text-red-700 p-5 rounded-2xl mb-6"><?= $error ?></div>
                <?php endif; ?>

                <div class="bg-white rounded-3xl shadow-xl p-10">
                    <h3 class="text-xl font-semibold mb-6">Ganti Password</h3>
                    <form method="POST" class="space-y-6">
                        <div>
                            <label class="block text-gray-700 mb-2">Password Lama</label>
                            <input type="password" name="old_password" class="w-full px-6 py-5 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Password Baru</label>
                            <input type="password" name="new_password" class="w-full px-6 py-5 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_password" class="w-full px-6 py-5 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none" required>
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
        </div>
    </div>
</body>
</html>