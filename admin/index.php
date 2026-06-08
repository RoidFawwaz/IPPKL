<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];

// ==================== DATA REAL-TIME ====================

// Total Pesanan
$total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan"))['total'];

// Pendapatan Hari Ini (hanya confirmed)
$tanggal_hari_ini = date('Y-m-d');
$pendapatan_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COALESCE(SUM(nominal), 0) as total 
     FROM pembayaran 
     WHERE status = 'confirmed' AND tanggal_bayar = '$tanggal_hari_ini'"))['total'];

// Pesanan Menunggu
$pesanan_menunggu = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as total FROM pesanan WHERE status = 'menunggu'"))['total'];

// Produk Terjual (dari pesanan selesai)
$produk_terjual = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COALESCE(SUM(pd.jumlah), 0) as total 
     FROM pesanan_detail pd 
     JOIN pesanan p ON pd.pesanan_id = p.pesanan_id 
     WHERE p.status = 'selesai'"))['total'];

// Stok Rendah
$stok_rendah = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as total FROM products WHERE stok < 20"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Keripik Rajungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .sidebar { background: linear-gradient(180deg, #1e2937, #0f172a); }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="bg-gray-100 flex min-h-screen">

    <?php include 'sidebar.php'; ?>

    <div class="flex-1">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
            <h2 class="text-3xl font-bold text-gray-800">Dashboard</h2>
            <div class="flex items-center gap-4">
                <span class="text-gray-600">Halo, <?= htmlspecialchars($user['nama']) ?> 👋</span>
            </div>
        </header>

        <div class="p-8">
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-orange-600 to-amber-500 text-white rounded-3xl p-8 mb-10 flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold mb-2">Selamat Datang Kembali! 👋</h1>
                    <p class="text-orange-100 text-lg">Semoga harimu penuh berkah dan sukses hari ini</p>
                </div>
                <img src="../logo.png" alt="Keripik Rajungan" class="hidden lg:block w-52 opacity-90">
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-3xl shadow stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500">Total Pesanan</p>
                            <p class="text-4xl font-bold mt-2"><?= number_format($total_pesanan) ?></p>
                        </div>
                        <div class="text-4xl">📦</div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500">Pendapatan Hari Ini</p>
                            <p class="text-4xl font-bold text-green-600 mt-2">Rp <?= number_format($pendapatan_hari_ini) ?></p>
                        </div>
                        <div class="text-4xl">💰</div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500">Pesanan Menunggu</p>
                            <p class="text-4xl font-bold text-amber-600 mt-2"><?= number_format($pesanan_menunggu) ?></p>
                        </div>
                        <div class="text-4xl">⏳</div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500">Produk Terjual</p>
                            <p class="text-4xl font-bold text-orange-600 mt-2"><?= number_format($produk_terjual) ?></p>
                        </div>
                        <div class="text-4xl">🔥</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="pesanan.php" class="bg-white p-5 rounded-3xl shadow hover:shadow-md transition text-center">
                    <i class="fas fa-shopping-bag text-3xl text-orange-500 mb-3"></i>
                    <p class="font-semibold">Kelola Pesanan</p>
                </a>
                <a href="pembayaran.php" class="bg-white p-5 rounded-3xl shadow hover:shadow-md transition text-center">
                    <i class="fas fa-money-bill-wave text-3xl text-green-500 mb-3"></i>
                    <p class="font-semibold">Pembayaran</p>
                </a>
                <a href="laporan.php" class="bg-white p-5 rounded-3xl shadow hover:shadow-md transition text-center">
                    <i class="fas fa-chart-bar text-3xl text-blue-500 mb-3"></i>
                    <p class="font-semibold">Laporan</p>
                </a>
                <a href="profil.php" class="bg-white p-5 rounded-3xl shadow hover:shadow-md transition text-center">
                    <i class="fas fa-user text-3xl text-purple-500 mb-3"></i>
                    <p class="font-semibold">Profil</p>
                </a>
            </div>

            <!-- Aktivitas Terbaru -->
            <div class="mt-10">
                <h3 class="text-xl font-semibold mb-5 flex items-center gap-2">
                    <i class="fas fa-clock"></i> Aktivitas Terbaru
                </h3>
                <div class="bg-white rounded-3xl shadow divide-y">
                    <?php
                    $query = "SELECT p.pesanan_id, p.tanggal_pesan, p.status, 
                                     COALESCE(u.nama, 'Customer') as nama_customer
                              FROM pesanan p 
                              LEFT JOIN customers c ON p.customer_id = c.customer_id 
                              LEFT JOIN users u ON c.user_id = u.user_id 
                              ORDER BY p.tanggal_pesan DESC LIMIT 6";
                    $result = mysqli_query($conn, $query);

                    while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <div class="p-5 flex items-center gap-4 hover:bg-gray-50">
                        <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-xl
                            <?= $row['status'] == 'selesai' ? 'bg-green-100' : 'bg-amber-100' ?>">
                            <?= $row['status'] == 'selesai' ? '✅' : '📦' ?>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium">
                                Pesanan baru dari <span class="text-orange-600"><?= htmlspecialchars($row['nama_customer']) ?></span>
                            </p>
                            <p class="text-sm text-gray-500">
                                <?= date('d M Y H:i', strtotime($row['tanggal_pesan'])) ?> • 
                                Status: <span class="capitalize"><?= $row['status'] ?></span>
                            </p>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>