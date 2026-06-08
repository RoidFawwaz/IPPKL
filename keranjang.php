<?php 
session_start();
require_once 'config.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Keripik Rajungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .tail-container { font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
    </style>
</head>
<body class="tail-container bg-gray-50 min-h-screen">

    <!-- Navbar dengan Logo -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="logo.png" alt="Keripik Rajungan" class="w-11 h-11 object-contain">
                <h1 class="text-2xl font-bold text-orange-600">Keripik Rajungan</h1>
            </div>
            
            <div class="flex items-center gap-8 text-gray-700">
                <a href="index.php" class="hover:text-orange-600 font-medium">Beranda</a>
                <a href="product.php" class="hover:text-orange-600 font-medium">Produk</a>
            </div>

            <a href="product.php" class="text-orange-600 hover:text-orange-700 font-medium flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Lanjut Belanja
            </a>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-6 py-12">
        <h1 class="text-4xl font-bold text-center mb-10">Keranjang Belanja</h1>

        <?php if(empty($cart)): ?>
            <div class="text-center py-24">
                <i class="fas fa-shopping-cart text-8xl text-gray-200 mb-6"></i>
                <h3 class="text-2xl font-semibold text-gray-500 mb-3">Keranjang Anda Kosong</h3>
                <p class="text-gray-500 mb-8">Yuk mulai tambahkan beberapa produk favoritmu</p>
                <a href="product.php" class="inline-block bg-orange-600 hover:bg-orange-700 text-white px-10 py-4 rounded-2xl font-semibold text-lg">
                    Belanja Sekarang
                </a>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-3xl shadow-xl p-8">
                <?php foreach($cart as $key => $item): 
                    $subtotal = $item['harga'] * $item['qty'];
                    $total += $subtotal;
                ?>
                <div class="flex items-center gap-6 border-b py-8 last:border-none" id="item-<?= $item['id'] ?>">
                    <!-- Gambar -->
                    <img src="uploads/<?= !empty($item['gambar']) ? htmlspecialchars($item['gambar']) : 'default.jpg' ?>" 
                         class="w-28 h-28 object-cover rounded-2xl" alt="">

                    <!-- Info Produk -->
                    <div class="flex-1">
                        <h3 class="font-semibold text-xl"><?= htmlspecialchars($item['nama_produk']) ?></h3>
                        <p class="text-orange-600 font-medium text-lg">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                    </div>

                    <!-- Quantity -->
                    <div class="flex items-center gap-4">
                        <button onclick="updateQty(<?= $item['id'] ?>, -1)" 
                                class="w-10 h-10 border border-gray-300 rounded-xl hover:bg-gray-100 text-xl font-medium">-</button>
                        <span class="w-12 text-center font-semibold text-xl"><?= $item['qty'] ?></span>
                        <button onclick="updateQty(<?= $item['id'] ?>, 1)" 
                                class="w-10 h-10 border border-gray-300 rounded-xl hover:bg-gray-100 text-xl font-medium">+</button>
                    </div>

                    <!-- Subtotal -->
                    <div class="text-right w-40">
                        <p class="font-semibold text-2xl text-gray-800">Rp <?= number_format($subtotal, 0, ',', '.') ?></p>
                    </div>

                    <!-- Hapus -->
                    <button onclick="removeItem(<?= $item['id'] ?>)" 
                            class="text-red-500 hover:text-red-700 p-3 transition">
                        <i class="fas fa-trash text-xl"></i>
                    </button>
                </div>
                <?php endforeach; ?>

                <!-- Total -->
                <div class="flex justify-between items-center mt-12 pt-8 border-t text-2xl">
                    <span class="font-semibold text-gray-700">Total Pembayaran</span>
                    <span class="font-bold text-orange-600">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>

                <!-- Checkout Button -->
                <div class="mt-10">
                    <a href="checkout.php" 
                       class="block text-center bg-orange-600 hover:bg-orange-700 text-white py-6 rounded-3xl text-xl font-semibold transition">
                        Lanjut ke Checkout
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function updateQty(id, change) {
        let qtyElement = document.querySelector(`#item-${id} span`);
        let currentQty = parseInt(qtyElement.textContent);
        let newQty = currentQty + change;

        if (newQty < 1) return;

        fetch('cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'update',
                product_id: id,
                qty: newQty
            })
        })
        .then(() => location.reload());
    }

    function removeItem(id) {
        Swal.fire({
            title: 'Hapus item?',
            text: "Item ini akan dihapus dari keranjang",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'remove',
                        product_id: id
                    })
                })
                .then(() => location.reload());
            }
        });
    }
    </script>
</body>
</html>