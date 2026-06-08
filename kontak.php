<?php 
session_start();
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kontak Kami - Keripik Rajungan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
</head>
<body class="bg-gray-50">

<?php include 'navbar.php'; ?>

<div class="max-w-5xl mx-auto px-6 py-16">

    <!-- Pesan Sukses / Error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-5 rounded-2xl mb-10 text-center text-lg">
            ✅ <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-5 rounded-2xl mb-10 text-center">
            <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="text-center mb-12">
        <h1 class="text-5xl font-bold text-gray-800 mb-4">Hubungi Kami</h1>
        <p class="text-gray-600 max-w-xl mx-auto">Keluhan, saran, atau pertanyaan Anda sangat kami hargai</p>
    </div>

    <div class="grid md:grid-cols-2 gap-12">
        
        <!-- Form Keluhan -->
        <div class="bg-white rounded-3xl shadow p-10">
            <h3 class="text-2xl font-semibold mb-6">Kirim Keluhan / Saran</h3>
            
            <form method="POST" action="kirim_keluhan.php">
                <div class="mb-5">
                    <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" 
                           class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none" 
                           required>
                </div>
                <div class="mb-5">
                    <label class="block text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" 
                           class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none" 
                           required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Pesan / Keluhan</label>
                    <textarea name="pesan" rows="6" 
                              class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:border-orange-500 outline-none" 
                              required></textarea>
                </div>
                <button type="submit" 
                        class="w-full bg-orange-600 hover:bg-orange-700 text-white py-5 rounded-2xl font-semibold text-lg transition">
                    Kirim Keluhan
                </button>
            </form>
        </div>

        <!-- Info Kontak -->
        <div class="bg-white rounded-3xl shadow p-10">
            <h3 class="text-2xl font-semibold mb-6">Kontak Langsung</h3>
            <a href="https://wa.me/6281234567890" target="_blank" 
               class="flex items-center gap-4 p-6 bg-green-50 hover:bg-green-100 rounded-2xl transition">
                <i class="fab fa-whatsapp text-5xl text-green-500"></i>
                <div>
                    <p class="font-medium text-lg">Chat via WhatsApp</p>
                    <p class="text-green-600">+62 812-3456-7890</p>
                </div>
            </a>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>