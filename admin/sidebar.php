<!-- admin/sidebar.php -->
<div class="w-72 bg-slate-900 text-white flex flex-col min-h-screen">
    
    <!-- Logo Header -->
    <div class="p-6 border-b border-slate-700">
        <div class="flex items-center gap-3">
            <img src="../logo.png" alt="Keripik Rajungan" class="w-12 h-12 object-contain">
            <div class="flex-1">
                <h1 class="font-bold text-2xl">Keripik Rajungan</h1>
                <p class="text-xs text-slate-400 -mt-1">Admin Panel</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-1">
        
        <a href="index.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-white text-slate-900 shadow' : 'hover:bg-white/10' ?>">
            <i class="fas fa-home w-5"></i>
            <span class="font-medium">Dashboard</span>
        </a>

        <a href="pesanan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= basename($_SERVER['PHP_SELF']) == 'pesanan.php' ? 'bg-white text-slate-900 shadow' : 'hover:bg-white/10' ?>">
            <i class="fas fa-shopping-bag w-5"></i>
            <span class="font-medium">Pesanan</span>
        </a>

        <a href="pembayaran.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= basename($_SERVER['PHP_SELF']) == 'pembayaran.php' ? 'bg-white text-slate-900 shadow' : 'hover:bg-white/10' ?>">
            <i class="fas fa-money-bill-wave w-5"></i>
            <span class="font-medium">Pembayaran</span>
        </a>

        <!-- Divider -->
        <div class="my-4 border-t border-slate-700"></div>

        <a href="produk.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= basename($_SERVER['PHP_SELF']) == 'produk.php' ? 'bg-white text-slate-900 shadow' : 'hover:bg-white/10' ?>">
            <i class="fas fa-box w-5"></i>
            <span class="font-medium">Data Produk</span>
        </a>

        <a href="keluhan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= basename($_SERVER['PHP_SELF']) == 'keluhan.php' ? 'bg-white text-slate-900 shadow' : 'hover:bg-white/10' ?>">
            <i class="fas fa-comments w-5"></i>
            <span class="font-medium">Keluhan & Saran</span>
        </a>

        <a href="laporan.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'bg-white text-slate-900 shadow' : 'hover:bg-white/10' ?>">
            <i class="fas fa-chart-bar w-5"></i>
            <span class="font-medium">Laporan</span>
        </a>

        <!-- Divider -->
        <div class="my-4 border-t border-slate-700"></div>

        <a href="profil.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'bg-white text-slate-900 shadow' : 'hover:bg-white/10' ?>">
            <i class="fas fa-user w-5"></i>
            <span class="font-medium">Profil</span>
        </a>
    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-slate-700">
        <div class="px-4 py-3 text-sm text-slate-400">
            <?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Admin') ?>
        </div>
        <a href="../logout.php" 
           class="flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-white/10 rounded-2xl transition">
            <i class="fas fa-sign-out-alt w-5"></i>
            <span class="font-medium">Logout</span>
        </a>
    </div>
</div>