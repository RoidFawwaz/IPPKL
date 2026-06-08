<?php
session_start();
require_once '../config.php';

// Cek login admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keluhan & Saran Pelanggan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <?php include 'sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col">

   
    <div class="flex-1">
        <header class="bg-white shadow px-8 py-5 flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-800">Keluhan & Saran</h2>
        </header>

        <!-- CONTENT -->
        <div class="p-8">

            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <!-- Table Header -->
                <div class="px-6 py-5 border-b flex justify-between items-center">
                    <h3 class="font-semibold text-lg">Daftar Keluhan & Saran</h3>
                    <span class="text-sm text-gray-500">
                        Total: <strong><?= $conn->query("SELECT COUNT(*) FROM keluhan")->fetch_row()[0] ?></strong>
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-6 py-4 text-left">ID</th>
                                <th class="px-6 py-4 text-left">Nama Pelanggan</th>
                                <th class="px-6 py-4 text-left">Email</th>
                                <th class="px-6 py-4 text-left">Pesan</th>
                                <th class="px-6 py-4 text-left">Status</th>
                                <th class="px-6 py-4 text-center">Tanggal</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php
                            $result = $conn->query("SELECT * FROM keluhan ORDER BY created_at DESC");
                            
                            if ($result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                            ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium"><?= $row['id'] ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($row['nama']) ?></td>
                                <td class="px-6 py-4 text-blue-600"><?= htmlspecialchars($row['email']) ?></td>
                                <td class="px-6 py-4 max-w-xs">
                                    <p class="line-clamp-2"><?= nl2br(htmlspecialchars($row['pesan'])) ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <?php
                                    $status = strtolower($row['status'] ?? 'belum dibaca');
                                    $color = $status == 'selesai' ? 'green' : ($status == 'sedang diproses' ? 'yellow' : 'gray');
                                    ?>
                                    <span class="bg-<?= $color ?>-100 text-<?= $color ?>-700 px-3 py-1 rounded-full text-xs font-medium capitalize">
                                        <?= htmlspecialchars($row['status'] ?? 'Belum Dibaca') ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-gray-600">
                                    <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button onclick="lihatDetail(<?= $row['id'] ?>)" 
                                            class="text-blue-500 hover:text-blue-700 text-lg">
                                        👁️
                                    </button>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            else:
                            ?>
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-3 block"></i>
                                    Belum ada keluhan atau saran dari pelanggan.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
function lihatDetail(id) {
    alert('Fitur detail keluhan ID #' + id + ' akan ditampilkan di sini (bisa dibuat modal nanti)');
    // Bisa dikembangkan menjadi modal popup
}
</script>

</body>
</html>