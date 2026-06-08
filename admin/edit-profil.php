<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!empty($nama) && !empty($email)) {
        $stmt = $conn->prepare("UPDATE users SET nama = ?, email = ? WHERE user_id = ?");
        $stmt->bind_param("ssi", $nama, $email, $user['user_id']);
        if ($stmt->execute()) {
            $_SESSION['user']['nama'] = $nama;
            $_SESSION['user']['email'] = $email;
            $success = "Profil berhasil diperbarui!";
        } else {
            $error = "Gagal memperbarui profil.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">
    <?php include 'sidebar.php'; ?>

    <div class="flex-1 p-8">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold mb-8">Edit Profil</h1>

            <?php if ($success): ?>
                <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6"><?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="bg-red-100 text-red-700 p-4 rounded-2xl mb-6"><?= $error ?></div>
            <?php endif; ?>

            <div class="bg-white rounded-3xl shadow-xl p-10">
                <form method="POST">
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" 
                               class="w-full px-6 py-5 border border-gray-300 rounded-2xl text-lg">
                    </div>
                    <div class="mb-8">
                        <label class="block text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" 
                               class="w-full px-6 py-5 border border-gray-300 rounded-2xl text-lg">
                    </div>

                    <div class="flex gap-4">
                        <a href="profil.php" class="flex-1 text-center py-5 border border-gray-300 rounded-2xl font-semibold hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" class="flex-1 bg-orange-600 hover:bg-orange-700 text-white py-5 rounded-2xl font-semibold">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>