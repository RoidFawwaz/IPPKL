<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$pesanan_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($pesanan_id == 0) {
    die("<h1 class='text-center text-red-600 mt-20'>Pesanan tidak ditemukan</h1>");
}

// Ambil data pesanan
$query = "SELECT p.*, 
                 COALESCE(u.nama, 'Guest') as nama_customer,
                 COALESCE(c.telepon, '-') as telepon,
                 COALESCE(c.alamat, '-') as alamat_customer
          FROM pesanan p 
          LEFT JOIN customers c ON p.customer_id = c.customer_id 
          LEFT JOIN users u ON c.user_id = u.user_id 
          WHERE p.pesanan_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $pesanan_id);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

if (!$pesanan) {
    die("<h1 class='text-center text-red-600 mt-20'>Pesanan tidak ditemukan</h1>");
}

// Ambil detail barang
$query_detail = "SELECT pd.*, pr.nama_produk 
                 FROM pesanan_detail pd 
                 JOIN products pr ON pd.produk_id = pr.produk_id 
                 WHERE pd.pesanan_id = ?";
$stmt2 = $conn->prepare($query_detail);
$stmt2->bind_param("i", $pesanan_id);
$stmt2->execute();
$details = $stmt2->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= str_pad($pesanan_id, 5, '0', STR_PAD_LEFT) ?> - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">
    <?php include 'sidebar.php'; ?>

    <div class="flex-1 p-8">
        <div class="max-w-5xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold">Detail Pesanan #<?= str_pad($pesanan_id, 5, '0', STR_PAD_LEFT) ?></h1>
                <a href="pesanan.php" class="text-orange-600 hover:underline flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesanan
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Informasi Customer -->
                <div class="lg:col-span-1 bg-white rounded-2xl shadow p-6">
                    <h2 class="font-semibold text-lg mb-4">Informasi Customer</h2>
                    <div class="space-y-3">
                        <div>
                            <p class="text-gray-500 text-sm">Nama</p>
                            <p class="font-medium"><?= htmlspecialchars($pesanan['nama_customer']) ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">No. WhatsApp</p>
                            <p><?= htmlspecialchars($pesanan['telepon']) ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Alamat</p>
                            <p class="text-sm"><?= nl2br(htmlspecialchars($pesanan['alamat_kirim'] ?: $pesanan['alamat_customer'])) ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Tanggal Pesan</p>
                            <p><?= date('d M Y H:i', strtotime($pesanan['tanggal_pesan'])) ?></p>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Pesanan -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow p-6">
                    <h2 class="font-semibold text-lg mb-4">Daftar Barang</h2>
                    
                    <div class="space-y-4">
                        <?php 
                        $grand_total = 0;
                        while ($item = $details->fetch_assoc()): 
                            $subtotal = $item['subtotal'];
                            $grand_total += $subtotal;
                        ?>
                        <div class="flex justify-between items-center border-b pb-4">
                            <div>
                                <p class="font-medium"><?= htmlspecialchars($item['nama_produk']) ?></p>
                                <p class="text-sm text-gray-500">Qty: <?= $item['jumlah'] ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold">Rp <?= number_format($subtotal, 0, ',', '.') ?></p>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>

                    <div class="mt-6 pt-6 border-t flex justify-between text-xl">
                        <span class="font-semibold">Total Pembayaran</span>
                        <span class="font-bold text-orange-600">Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>