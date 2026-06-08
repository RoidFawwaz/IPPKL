<?php 
session_start();
require_once 'config.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;

if (empty($cart)) {
    header("Location: keranjang.php");
    exit;
}

foreach ($cart as $item) {
    $total += $item['harga'] * $item['qty'];
}

// ==================== PROSES CHECKOUT ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat  = trim($_POST['alamat'] ?? '');
    $metode  = trim($_POST['metode'] ?? 'Transfer Bank');

    if (!empty($nama) && !empty($alamat) && !empty($telepon) && isset($_SESSION['user'])) {
        
        $user_id = $_SESSION['user']['user_id'];

        // Cek apakah user sudah punya record di tabel customers
        $stmt = $conn->prepare("SELECT customer_id FROM customers WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();

        if ($customer) {
            $customer_id = $customer['customer_id'];
        } else {
            // Buat record baru di customers
            $stmt2 = $conn->prepare("INSERT INTO customers (user_id, alamat, telepon) VALUES (?, ?, ?)");
            $stmt2->bind_param("iss", $user_id, $alamat, $telepon);
            $stmt2->execute();
            $customer_id = $conn->insert_id;
        }

        // Simpan Pesanan
        $stmt3 = $conn->prepare("INSERT INTO pesanan 
            (customer_id, tanggal_pesan, total_harga, status, alamat_kirim) 
            VALUES (?, NOW(), ?, 'menunggu', ?)");
        
        $stmt3->bind_param("iis", $customer_id, $total, $alamat);
        $stmt3->execute();
        $pesanan_id = $conn->insert_id;

        // Simpan Detail Pesanan
        $stmt4 = $conn->prepare("INSERT INTO pesanan_detail (pesanan_id, produk_id, jumlah, subtotal) VALUES (?, ?, ?, ?)");
        foreach ($cart as $item) {
            $subtotal = $item['harga'] * $item['qty'];
            $stmt4->bind_param("iiii", $pesanan_id, $item['id'], $item['qty'], $subtotal);
            $stmt4->execute();
        }

        // Simpan Pembayaran
        $stmt5 = $conn->prepare("INSERT INTO pembayaran (pesanan_id, tanggal_bayar, nominal, metode, status) 
                                 VALUES (?, NOW(), ?, ?, 'pending')");
        $stmt5->bind_param("iis", $pesanan_id, $total, $metode);
        $stmt5->execute();

        // Kosongkan Keranjang
        unset($_SESSION['cart']);

        header("Location: checkout_success.php?id=" . $pesanan_id);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Keripik Rajungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-orange-600 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold flex items-center gap-2">
                🦀 Keripik Rajungan
            </a>
            <a href="keranjang.php" class="hover:underline">Kembali ke Keranjang</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-10">
        <h1 class="text-4xl font-bold text-center mb-10">Checkout</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            
            <div class="bg-white rounded-3xl shadow p-8">
                <h2 class="text-2xl font-semibold mb-6">Informasi Pengiriman</h2>
                
                <form method="POST">
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full border rounded-2xl px-4 py-3" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Nomor WhatsApp</label>
                        <input type="text" name="telepon" class="w-full border rounded-2xl px-4 py-3" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Alamat Lengkap</label>
                        <textarea name="alamat" rows="4" class="w-full border rounded-3xl px-4 py-3" required></textarea>
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Metode Pembayaran</label>
                        <select name="metode" class="w-full border rounded-2xl px-4 py-3">
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="COD">Cash On Delivery (COD)</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>

                    <button type="submit" 
                            class="w-full bg-orange-600 hover:bg-orange-700 text-white py-5 rounded-2xl text-xl font-semibold">
                        Pesan Sekarang
                    </button>
                </form>
            </div>

            <!-- Ringkasan Pesanan -->
            <div class="bg-white rounded-3xl shadow p-8">
                <h2 class="text-2xl font-semibold mb-6">Ringkasan Pesanan</h2>
                <?php foreach($cart as $item): ?>
                <div class="flex justify-between py-3 border-b">
                    <div>
                        <p class="font-medium"><?= htmlspecialchars($item['nama_produk']) ?></p>
                        <p class="text-sm text-gray-500">x<?= $item['qty'] ?></p>
                    </div>
                    <p class="font-semibold">Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></p>
                </div>
                <?php endforeach; ?>

                <div class="flex justify-between text-xl font-bold mt-8 pt-6 border-t">
                    <span>Total Pembayaran</span>
                    <span class="text-orange-600">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>