<?php 
session_start();
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Keripik Rajungan | Sensasi Gurih Laut</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
  <style>
    .hero-bg {
      background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.65)), url('home.png');
      background-size: cover;
      background-position: center;
    }
    .card-hover {
      transition: all 0.4s ease;
    }
    .card-hover:hover {
      transform: translateY(-12px);
      box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.15);
    }
  </style>
</head>
<body class="font-sans bg-gray-50">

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
            <?php if(isset($_SESSION['user'])): ?>
                <a href="profil.php" class="flex items-center gap-2 hover:text-orange-600 transition">
                    <span class="font-medium">Hi, <?= htmlspecialchars($_SESSION['user']['nama']) ?></span>
                </a>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-full text-sm font-medium transition">
                    Logout
                </a>
            <?php else: ?>
                <a href="login.php" class="px-5 py-2 text-gray-700 hover:text-orange-600">Login</a>
                <a href="register.php" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-bg h-screen flex items-center text-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="max-w-2xl">
            <img src="logo.png" alt="Keripik Rajungan" class="w-20 h-20 mb-6">
            <h1 class="text-6xl md:text-7xl font-bold leading-tight mb-6">
                Gurihnya Rajungan,<br>
                <span class="text-orange-300">Renyahnya Kenangan</span>
            </h1>
            <p class="text-xl text-orange-100 mb-8">
                Keripik rajungan premium khas Madura. Renyah, gurih, dan dibuat dengan cinta dari bahan terbaik.
            </p>
            <div class="flex gap-4">
                <button onclick="window.location.href='product.php'" 
                        class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-5 rounded-full font-semibold text-lg transition shadow-lg">
                    Belanja Sekarang
                </button>
                <button onclick="document.getElementById('unggulan').scrollIntoView({ behavior: 'smooth' })" 
                        class="border-2 border-white hover:bg-white hover:text-orange-600 text-white px-8 py-5 rounded-full font-semibold text-lg transition">
                    Lihat Produk
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Produk Unggulan -->
<section id="unggulan" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800">Produk Unggulan Kami</h2>
            <p class="text-gray-600 mt-3">Pilihan terbaik dari keripik rajungan premium</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            <?php
            $query = "SELECT * FROM products ORDER BY produk_id DESC LIMIT 8";
            $result = mysqli_query($conn, $query);

            while ($p = mysqli_fetch_assoc($result)):
                $gambar = !empty($p['gambar']) ? htmlspecialchars($p['gambar']) : 'default.jpg';
            ?>
            <div class="group bg-white border border-gray-100 rounded-3xl overflow-hidden card-hover">
                <div class="h-52 bg-gray-100 relative">
                    <img src="uploads/<?= $gambar ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                         alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                </div>
                <div class="p-5">
                    <h3 class="font-semibold text-lg line-clamp-2"><?= htmlspecialchars($p['nama_produk']) ?></h3>
                    <p class="text-orange-600 font-bold text-2xl mt-2">
                        Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                    </p>
                    <a href="detail.php?id=<?= $p['produk_id'] ?>" 
                       class="mt-4 block text-center border border-orange-500 text-orange-600 py-3 rounded-2xl hover:bg-orange-50 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Mengapa Memilih Kami -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-12 text-gray-900">
            Mengapa Memilih Keripik Rajungan Kami?
        </h2>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-orange-100 rounded-3xl flex items-center justify-center text-5xl">🦀</div>
                <h3 class="text-2xl font-semibold mb-3">Rajungan Segar Pilihan</h3>
                <p class="text-gray-600">Dipilih langsung dari nelayan Madura untuk menjamin kualitas terbaik.</p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-orange-100 rounded-3xl flex items-center justify-center text-5xl">🛡️</div>
                <h3 class="text-2xl font-semibold mb-3">Proses Higienis</h3>
                <p class="text-gray-600">Diproduksi dengan standar kebersihan tinggi dan pengawasan ketat.</p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-orange-100 rounded-3xl flex items-center justify-center text-5xl">🚚</div>
                <h3 class="text-2xl font-semibold mb-3">Pengiriman Cepat</h3>
                <p class="text-gray-600">Pesanan dikirim dengan cepat dan aman ke seluruh Indonesia.</p>
            </div>
        </div>
    </div>
</section>

<!-- footer.php -->
<footer class="bg-gray-900 text-gray-400 py-16">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-12 gap-10">
            
            <!-- Logo & Deskripsi -->
            <div class="md:col-span-5">
                <div class="flex items-center gap-3 mb-6">
                    <img src="logo.png" alt="Keripik Rajungan" class="w-12 h-12 object-contain">
                    <span class="text-2xl font-bold text-white">Keripik Rajungan</span>
                </div>
                <p class="text-gray-400 max-w-md">
                    Camilan gurih khas Madura yang dibuat dari rajungan segar pilihan dengan resep turun-temurun.
                </p>
                <p class="text-sm text-gray-500 mt-6">
                    © 2026 Keripik Rajungan Surabaya. All Rights Reserved.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="md:col-span-2">
                <h4 class="font-semibold text-white mb-5">Navigasi</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="index.php" class="hover:text-orange-400 transition">Beranda</a></li>
                    <li><a href="product.php" class="hover:text-orange-400 transition">Produk</a></li>
                    <li><a href="tentang.php" class="hover:text-orange-400 transition">Tentang Kami</a></li>
                    <li><a href="kontak.php" class="hover:text-orange-400 transition">Kontak</a></li>
                </ul>
            </div>

            <!-- Dukungan -->
            <div class="md:col-span-2">
                <h4 class="font-semibold text-white mb-5">Dukungan</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="#" class="hover:text-orange-400 transition">FAQ</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Pengembalian Barang</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="md:col-span-3">
                <h4 class="font-semibold text-white mb-5">Hubungi Kami</h4>
                <div class="space-y-3 text-sm">
                    <p>📍 Jl. Raya Madura No. 45, Bangkalan</p>
                    <p>📞 +62 812-3456-7890</p>
                    <p>✉️ info@keripikrajungan.com</p>
                </div>
                <div class="flex gap-5 mt-6 text-2xl">
                    <a href="#" class="hover:text-orange-400 transition">📘</a>
                    <a href="#" class="hover:text-orange-400 transition">📸</a>
                    <a href="#" class="hover:text-orange-400 transition">🐦</a>
                </div>
            </div>
        </div>
    </div>
</footer>

</body>
</html>