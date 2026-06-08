<?php
session_start();
require_once 'config.php';
$pesanan_id = $_GET['id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="text-center bg-white p-10 rounded-3xl shadow-xl max-w-md">
        <div class="text-6xl mb-6">🎉</div>
        <h1 class="text-3xl font-bold text-green-600 mb-4">Pesanan Berhasil!</h1>
        <p class="text-gray-600 mb-6">Nomor Pesanan Anda: <strong>#<?= str_pad($pesanan_id, 5, '0', STR_PAD_LEFT) ?></strong></p>
        <p class="mb-8">Pesanan Anda sedang diproses. Terima kasih telah berbelanja di Keripik Rajungan.</p>
        <a href="index.php" class="bg-orange-600 text-white px-8 py-4 rounded-2xl inline-block">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>