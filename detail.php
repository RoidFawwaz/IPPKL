<?php 
session_start();
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM products WHERE produk_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("<h1 class='text-center text-3xl mt-20 text-red-600'>Produk tidak ditemukan 😢</h1>");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['nama_produk']) ?> - Keripik Rajungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .product-image {
            transition: transform 0.5s ease;
        }
        .product-image:hover {
            transform: scale(1.03);
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="logo.png" alt="Keripik Rajungan" class="w-11 h-11 object-contain">
                <h1 class="text-2xl font-bold text-orange-600">Keripik Rajungan</h1>
            </div>

            <div class="flex items-center gap-6">
                <a href="keranjang.php" class="flex items-center gap-2 hover:text-orange-600 transition relative">
                    <i class="fas fa-shopping-cart text-2xl"></i>
                    <span id="cart-count" class="bg-orange-600 text-white font-bold text-sm px-3 py-1 rounded-full">0</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            
            <!-- Gambar Produk -->
            <div class="sticky top-24">
                <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                    <img src="uploads/<?= !empty($product['gambar']) ? htmlspecialchars($product['gambar']) : 'default.jpg' ?>" 
                         class="w-full h-auto product-image"
                         alt="<?= htmlspecialchars($product['nama_produk']) ?>">
                </div>
            </div>

            <!-- Detail Produk -->
            <div class="space-y-8">
                <div>
                    <?php if(!empty($product['kategori'])): ?>
                        <span class="inline-block bg-orange-100 text-orange-700 text-sm px-4 py-2 rounded-full mb-3">
                            <?= htmlspecialchars($product['kategori']) ?>
                        </span>
                    <?php endif; ?>
                    
                    <h1 class="text-4xl font-bold text-gray-800 leading-tight">
                        <?= htmlspecialchars($product['nama_produk']) ?>
                    </h1>
                </div>

                <p class="text-5xl font-bold text-orange-600">
                    Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                </p>

                <?php if(isset($product['stok'])): ?>
                    <p class="text-lg <?= $product['stok'] > 0 ? 'text-green-600' : 'text-red-600' ?>">
                        <?= $product['stok'] > 0 ? '✅ Stok tersedia: ' . $product['stok'] : '❌ Stok Habis' ?>
                    </p>
                <?php endif; ?>

                <?php if(!empty($product['deskripsi'])): ?>
                <div class="prose text-gray-600 leading-relaxed border-l-4 border-orange-500 pl-6">
                    <?= nl2br(htmlspecialchars($product['deskripsi'])) ?>
                </div>
                <?php endif; ?>

                <!-- Tombol Action -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    <button onclick="addToCart(<?= $product['produk_id'] ?>)" 
                            class="flex-1 bg-orange-600 hover:bg-orange-700 text-white py-4 rounded-2xl font-semibold text-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-cart-plus"></i>
                        + Keranjang
                    </button>
                    
                    <a href="product.php" 
                       class="flex-1 text-center border-2 border-gray-300 hover:bg-gray-50 py-4 rounded-2xl text-lg font-medium transition">
                        Kembali ke Produk
                    </a>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Tambah ke Keranjang + Realtime Update
function addToCart(productId) {
    fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            action: 'add', 
            product_id: productId 
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Ditambahkan',
                text: 'Produk telah masuk ke keranjang',
                timer: 1800,
                showConfirmButton: false
            });
            updateCartCount();
        } else {
            Swal.fire('Gagal', data.message || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(() => {
        Swal.fire('Error', 'Gagal terhubung ke server', 'error');
    });
}

// Update jumlah keranjang secara realtime
function updateCartCount() {
    fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'get_count' })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('cart-count').textContent = data.count || 0;
    })
    .catch(err => console.error(err));
}

// Load jumlah keranjang saat halaman dibuka
window.onload = updateCartCount;
</script>

</body>
</html>