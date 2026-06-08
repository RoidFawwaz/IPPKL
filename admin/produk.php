<?php
session_start();
require_once '../config.php';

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
    <title>Data Produk - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex min-h-screen">

    <?php include 'sidebar.php'; ?>

    <div class="flex-1">
        <header class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-800">Data Produk</h2>
            <a href="tambah-produk.php" 
               class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-3 rounded-2xl flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Produk
            </a>
        </header>

        <div class="p-8">
            <div class="bg-white rounded-3xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left">Gambar</th>
                            <th class="px-6 py-4 text-left">Nama Produk</th>
                            <th class="px-6 py-4 text-left">Kategori</th>
                            <th class="px-6 py-4 text-right">Harga</th>
                            <th class="px-6 py-4 text-center">Stok</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php
                        $query = "SELECT * FROM products ORDER BY produk_id DESC";
                        $result = mysqli_query($conn, $query);

                        while ($p = mysqli_fetch_assoc($result)):
                            $gambar = !empty($p['gambar']) ? $p['gambar'] : 'default.jpg';
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <img src="../uploads/<?= htmlspecialchars($gambar) ?>" 
                                     class="w-16 h-16 object-cover rounded-xl border"
                                     alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                            </td>
                            <td class="px-6 py-4 font-medium"><?= htmlspecialchars($p['nama_produk']) ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-orange-100 text-orange-700 text-sm rounded-full">
                                    <?= htmlspecialchars($p['kategori'] ?? '-') ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-orange-600">
                                Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-medium <?= $p['stok'] < 20 ? 'text-red-600' : 'text-green-600' ?>">
                                    <?= $p['stok'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="edit-produk.php?id=<?= $p['produk_id'] ?>" 
                                   class="text-blue-600 hover:text-blue-800 mr-3">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="#" onclick="hapusProduk(<?= $p['produk_id'] ?>)" 
                                   class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function hapusProduk(id) {
        Swal.fire({
            title: 'Hapus Produk?',
            text: "Data ini tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                // Bisa ditambahkan AJAX delete nanti
                alert('Fitur hapus produk akan diaktifkan');
                // location.reload();
            }
        });
    }
    </script>
</body>
</html>