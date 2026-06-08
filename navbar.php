<!-- navbar.php -->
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
                <a href="logout.php" 
                   class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-full text-sm font-medium transition">
                    Logout
                </a>
            <?php else: ?>
                <a href="login.php" class="px-5 py-2 text-gray-700 hover:text-orange-600">Login</a>
                <a href="register.php" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>