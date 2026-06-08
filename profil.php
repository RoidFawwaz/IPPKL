<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profil Saya - Keripik Rajungan</title>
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
        
        <div class="hidden md:flex items-center gap-8 text-gray-700">
            <a href="index.php" class="hover:text-orange-600 font-medium">Beranda</a>
            <a href="product.php" class="hover:text-orange-600 font-medium">Produk</a>
            <a href="tentang.php" class="hover:text-orange-600 font-medium">Tentang Kami</a>
            <a href="kontak.php" class="hover:text-orange-600 font-medium">Kontak</a>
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

<div class="max-w-4xl mx-auto mt-12 px-6">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        
        <!-- Header Profil -->
        <div class="h-56 bg-gradient-to-r from-orange-500 to-amber-500 relative">
            <div class="absolute -bottom-16 left-10">
                <div class="w-32 h-32 bg-white rounded-3xl p-2 shadow-2xl">
                    <div class="w-full h-full bg-orange-100 rounded-2xl flex items-center justify-center text-7xl border-4 border-white">
                        👤
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-20 px-10 pb-10">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800"><?= htmlspecialchars($user['nama']) ?></h1>
                    <p class="text-orange-600 text-xl"><?= htmlspecialchars($user['email']) ?></p>
                    <p class="text-sm text-gray-500 mt-1">User</p>
                </div>
                <div class="text-right">
                    <span class="inline-block bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                        Aktif
                    </span>
                </div>
            </div>

            <!-- Informasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
                <div class="space-y-6">
                    <div>
                        <p class="text-gray-500 text-sm">User ID</p>
                        <p class="font-mono font-medium text-lg"><?= $user['user_id'] ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Email</p>
                        <p class="font-medium"><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                </div>
                <div class="space-y-6">
                    <div>
                        <p class="text-gray-500 text-sm">Role</p>
                        <p class="font-medium capitalize"><?= htmlspecialchars($user['role']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Bergabung Sejak</p>
                        <p class="font-medium"><?= date('d F Y') ?></p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4 mt-12">
                <a href="edit-profil.php" 
                   class="flex-1 bg-orange-600 hover:bg-orange-700 text-white text-center py-5 rounded-2xl font-semibold text-lg transition">
                    Edit Profil
                </a>
                <a href="ganti-password.php" 
                   class="flex-1 border-2 border-gray-300 hover:bg-gray-50 text-center py-5 rounded-2xl font-semibold text-lg transition">
                    Ganti Password
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>