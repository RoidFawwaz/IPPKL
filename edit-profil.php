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
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!empty($nama) && !empty($email)) {
        $stmt = $conn->prepare("UPDATE users SET nama = ?, email = ? WHERE user_id = ?");
        $stmt->bind_param("ssi", $nama, $email, $user['user_id']);
        
        if ($stmt->execute()) {
            $_SESSION['user']['nama'] = $nama;
            $_SESSION['user']['email'] = $email;
            $success = "Profil berhasil diperbarui!";
            $user['nama'] = $nama;
            $user['email'] = $email;
        } else {
            $error = "Gagal memperbarui profil.";
        }
    } else {
        $error = "Nama dan Email tidak boleh kosong.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Keripik Rajungan</title>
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

<div class="max-w-2xl mx-auto mt-12 px-6">
    <h1 class="text-3xl font-bold mb-8">Edit Profil</h1>

    <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded-2xl mb-6"><?= $error ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-3xl shadow-xl p-10">
        <form method="POST">
            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" 
                       class="w-full px-6 py-5 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none text-lg" required>
            </div>
            <div class="mb-8">
                <label class="block text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" 
                       class="w-full px-6 py-5 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none text-lg" required>
            </div>

            <div class="flex gap-4">
                <a href="profil.php" 
                   class="flex-1 text-center py-5 border border-gray-300 rounded-2xl font-medium hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" 
                        class="flex-1 bg-orange-600 hover:bg-orange-700 text-white py-5 rounded-2xl font-semibold">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>