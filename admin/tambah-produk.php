<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_produk = trim($_POST['nama_produk'] ?? '');
    $kategori    = trim($_POST['kategori'] ?? '');
    $deskripsi   = trim($_POST['deskripsi'] ?? '');
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok'];

    // Upload Gambar
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../uploads/";
        $file_name = time() . '_' . basename($_FILES['gambar']['name']);
        $target_file = $target_dir . $file_name;

        $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_types)) {
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
                $gambar = $file_name;
            } else {
                $error = "Gagal mengupload gambar.";
            }
        } else {
            $error = "Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.";
        }
    }

    if (empty($error) && !empty($nama_produk) && $harga > 0) {
        $stmt = $conn->prepare("INSERT INTO products (nama_produk, kategori, deskripsi, harga, stok, gambar) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdis", $nama_produk, $kategori, $deskripsi, $harga, $stok, $gambar);

        if ($stmt->execute()) {
            $success = "Produk berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan produk.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">
    <?php include 'sidebar.php'; ?>

    <div class="flex-1 p-8">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold mb-8">Tambah Produk Baru</h1>

            <?php if ($success): ?>
                <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6"><?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="bg-red-100 text-red-700 p-4 rounded-2xl mb-6"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl shadow-xl p-8 space-y-6">
                <div>
                    <label class="block text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" required
                           class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:border-orange-500">
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 mb-2">Kategori</label>
                        <input type="text" name="kategori" 
                               class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="harga" required
                               class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:border-orange-500">
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Stok</label>
                    <input type="number" name="stok" value="100" required
                           class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:border-orange-500">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:border-orange-500"></textarea>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Gambar Produk</label>
                    <input type="file" name="gambar" accept="image/*"
                           class="w-full px-5 py-4 border border-gray-300 rounded-2xl">
                </div>

                <div class="flex gap-4 pt-6">
                    <a href="produk.php" class="flex-1 text-center py-4 border border-gray-300 rounded-2xl font-medium hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" 
                            class="flex-1 bg-orange-600 hover:bg-orange-700 text-white py-4 rounded-2xl font-semibold">
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>