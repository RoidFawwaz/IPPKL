<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">
    <?php include 'sidebar.php'; ?>

    <div class="flex-1 p-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-8">Profil Admin</h1>

            <!-- Hero Profile -->
            <div class="bg-gradient-to-br from-orange-500 via-amber-500 to-red-500 rounded-3xl p-10 text-white mb-10 relative overflow-hidden">
                <div class="flex items-center gap-8">
                    <div class="w-40 h-40 bg-white/20 backdrop-blur-md rounded-3xl flex items-center justify-center text-8xl border-4 border-white/30 shadow-2xl">
                        👤
                    </div>
                    <div>
                        <h2 class="text-5xl font-bold"><?= htmlspecialchars($user['nama']) ?></h2>
                        <p class="text-2xl text-orange-100"><?= htmlspecialchars($user['email']) ?></p>
                        <div class="mt-4 flex items-center gap-3">
                            <span class="bg-white/20 px-5 py-2 rounded-full text-sm">Administrator</span>
                            <span class="bg-white/20 px-5 py-2 rounded-full text-sm">Aktif</span>
                        </div>
                    </div>
                </div>
                
                <!-- Decorative -->
                <div class="absolute -bottom-16 -right-16 text-[180px] opacity-10">
                    <img src="../logo.png" alt="Keripik Rajungan" class="w-full h-full object-contain">
                </div>
            </div>

            <!-- Info Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl p-8 shadow">
                    <h3 class="text-lg font-semibold text-gray-500 mb-2">Email</h3>
                    <p class="text-xl font-medium"><?= htmlspecialchars($user['email']) ?></p>
                </div>
                <div class="bg-white rounded-3xl p-8 shadow">
                    <h3 class="text-lg font-semibold text-gray-500 mb-2">Role</h3>
                    <p class="text-xl font-medium">Administrator</p>
                </div>
                <div class="bg-white rounded-3xl p-8 shadow">
                    <h3 class="text-lg font-semibold text-gray-500 mb-2">Bergabung</h3>
                    <p class="text-xl font-medium"><?= date('d F Y') ?></p>
                </div>
                <div class="bg-white rounded-3xl p-8 shadow">
                    <h3 class="text-lg font-semibold text-gray-500 mb-2">Status</h3>
                    <p class="text-xl font-medium text-green-600">Aktif</p>
                </div>
            </div>

            <div class="flex gap-4 mt-10">
                <a href="edit-profil.php" 
                   class="flex-1 bg-orange-600 hover:bg-orange-700 text-white text-center py-5 rounded-2xl font-semibold text-lg">
                    Edit Profil
                </a>
                <a href="ganti-password.php" 
                   class="flex-1 bg-white border-2 border-gray-300 hover:bg-gray-50 text-center py-5 rounded-2xl font-semibold text-lg">
                    Ganti Password
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>