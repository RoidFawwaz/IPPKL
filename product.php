<?php 
session_start();
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - Keripik Rajungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .tail-container { font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        .product-card {
            transition: all 0.4s ease;
        }
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }
    </style>
</head>
<body class="tail-container bg-gray-50">

    <!-- Navbar dengan Logo -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="logo.png" alt="Keripik Rajungan" class="w-11 h-11 object-contain">
                <h1 class="text-2xl font-bold text-orange-600">Keripik Rajungan</h1>
            </div>
            
            <div class="flex items-center gap-8 text-gray-700">
                <a href="index.php" class="hover:text-orange-600 font-medium">Beranda</a>
                <a href="product.php" class="text-orange-600 font-semibold">Produk</a>
                <a href="tentang.php" class="hover:text-orange-600 font-medium">Tentang Kami</a>
                <a href="kontak.php" class="hover:text-orange-600 font-medium">Kontak</a>
            </div>

            <div class="flex items-center gap-6">
                <a href="keranjang.php" class="flex items-center gap-2 hover:text-orange-600 transition">
                    <i class="fas fa-shopping-cart text-2xl"></i>
                    <span id="cart-count" class="bg-orange-600 text-white font-bold text-sm px-3 py-1 rounded-full">0</span>
                </a>
                <?php if(isset($_SESSION['user'])): ?>
                    <a href="profil.php" class="flex items-center gap-2 hover:text-orange-600">
                        <span class="font-medium">Hi, <?= htmlspecialchars($_SESSION['user']['nama']) ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-gray-800 mb-3">Koleksi Produk Kami</h1>
            <p class="text-gray-600 text-lg">Pilih keripik rajungan favoritmu yang renyah dan gurih</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php
            $query = "SELECT * FROM products ORDER BY produk_id DESC";
            $result = mysqli_query($conn, $query);

            while ($p = mysqli_fetch_assoc($result)):
                $gambar = !empty($p['gambar']) ? htmlspecialchars($p['gambar']) : 'default.jpg';
            ?>
            <div class="product-card bg-white rounded-3xl shadow overflow-hidden">
                <!-- Gambar -->
                <div class="h-64 bg-gray-100 relative">
                    <img src="uploads/<?= $gambar ?>" 
                         class="w-full h-full object-cover"
                         alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                    
                    <?php if(!empty($p['kategori'])): ?>
                        <span class="absolute top-4 left-4 bg-orange-500 text-white text-xs px-4 py-1.5 rounded-full font-medium">
                            <?= htmlspecialchars($p['kategori']) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Informasi -->
                <div class="p-6">
                    <h3 class="font-semibold text-xl text-gray-800 line-clamp-2 min-h-[56px]">
                        <?= htmlspecialchars($p['nama_produk']) ?>
                    </h3>
                    
                    <p class="text-orange-600 text-3xl font-bold mt-4">
                        Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                    </p>

                    <div class="mt-2 mb-6">
                        <?php if($p['stok'] > 0): ?>
                            <span class="text-green-600 text-sm font-medium">✅ Stok tersedia (<?= $p['stok'] ?>)</span>
                        <?php else: ?>
                            <span class="text-red-600 text-sm font-medium">Stok Habis</span>
                        <?php endif; ?>
                    </div>

                    <div class="flex gap-3">
                        <a href="detail.php?id=<?= $p['produk_id'] ?>" 
                           class="flex-1 text-center border-2 border-orange-500 text-orange-600 py-3.5 rounded-2xl hover:bg-orange-50 font-medium transition">
                            Detail
                        </a>
                        <button onclick="addToCart(<?= $p['produk_id'] ?>)" 
                                class="flex-1 bg-orange-600 hover:bg-orange-700 text-white py-3.5 rounded-2xl font-semibold transition">
                            + Keranjang
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function addToCart(productId) {
        fetch('cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'add', product_id: productId })
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Produk ditambahkan ke keranjang',
                    timer: 1500,
                    showConfirmButton: false
                });
                updateCartCount();
            } else {
                Swal.fire('Error', data.message || 'Gagal menambahkan', 'error');
            }
        })
        .catch(() => Swal.fire('Error', 'Gagal terhubung ke server', 'error'));
    }

    function updateCartCount() {
        fetch('cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_count' })
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('cart-count').textContent = data.count || 0;
        });
    }

    window.onload = updateCartCount;
    </script>
</body>
</html>