<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$success = '';

// Ambil data produk
$stmt = $conn->prepare("SELECT * FROM products WHERE produk_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$produk = $result->fetch_assoc();

if (!$produk) {
    die("Produk tidak ditemukan.");
}

// Proses Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_produk = trim($_POST['nama_produk']);
    $kategori    = trim($_POST['kategori']);
    $deskripsi   = trim($_POST['deskripsi']);
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok'];

    // Upload Gambar Baru (jika ada)
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../uploads/";
        $file_name = time() . '_' . basename($_FILES['gambar']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            $gambar = $file_name;
        }
    } else {
        $gambar = $produk['gambar']; // tetap pakai gambar lama
    }

    $stmt = $conn->prepare("UPDATE products SET nama_produk=?, kategori=?, deskripsi=?, harga=?, stok=?, gambar=? WHERE produk_id=?");
    $stmt->bind_param("sssdisi", $nama_produk, $kategori, $deskripsi, $harga, $stok, $gambar, $id);

    if ($stmt->execute()) {
        $success = "Produk berhasil diperbarui!";
        $produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE produk_id = $id"));
    } else {
        $error = "Gagal memperbarui produk.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">
    <?php include 'sidebar.php'; ?>

    <div class="flex-1 p-8">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold mb-8">Edit Produk</h1>

            <?php if ($success): ?>
                <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6"><?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="bg-red-100 text-red-700 p-4 rounded-2xl mb-6"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl shadow-xl p-8 space-y-6">
                <div>
                    <label class="block text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required
                           class="w-full px-5 py-4 border border-gray-300 rounded-2xl">
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 mb-2">Kategori</label>
                        <input type="text" name="kategori" value="<?= htmlspecialchars($produk['kategori']) ?>"
                               class="w-full px-5 py-4 border border-gray-300 rounded-2xl">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="harga" value="<?= $produk['harga'] ?>" required
                               class="w-full px-5 py-4 border border-gray-300 rounded-2xl">
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Stok</label>
                    <input type="number" name="stok" value="<?= $produk['stok'] ?>" required
                           class="w-full px-5 py-4 border border-gray-300 rounded-2xl">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="w-full px-5 py-4 border border-gray-300 rounded-2xl"><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Gambar Saat Ini</label>
                    <img src="../uploads/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.jpg' ?>" 
                         class="w-40 h-40 object-cover rounded-2xl mb-4">
                    <label class="block text-gray-700 mb-2">Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full px-5 py-4 border border-gray-300 rounded-2xl">
                </div>

                <div class="flex gap-4 pt-6">
                    <a href="produk.php" class="flex-1 text-center py-4 border border-gray-300 rounded-2xl font-medium hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" 
                            class="flex-1 bg-orange-600 hover:bg-orange-700 text-white py-4 rounded-2xl font-semibold">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>