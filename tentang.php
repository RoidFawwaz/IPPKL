<?php 
session_start();
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tentang Kami - Keripik Rajungan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
</head>
<body class="bg-gray-50">

<?php include 'navbar.php'; ?>   <!-- atau copy navbar di atas -->

<div class="max-w-5xl mx-auto px-6 py-20">
    <h1 class="text-5xl font-bold text-center mb-6">Tentang Kami</h1>
    <p class="text-center text-gray-600 max-w-2xl mx-auto text-lg">
        Keripik Rajungan adalah UMKM asli Madura yang memproduksi keripik rajungan premium dengan kualitas terbaik.
    </p>

    <div class="mt-16 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <img src="logo.png" alt="Keripik Rajungan" class="w-80 mx-auto rounded-3xl shadow-2xl">
        </div>
        <div class="space-y-6 text-gray-600">
            <p>
                Didirikan di Madura, kami berkomitmen menghadirkan camilan gurih dan renyah dari rajungan segar pilihan. 
                Setiap gigitan keripik rajungan kami dibuat dengan resep turun-temurun dan bahan alami terbaik.
            </p>
            <p>
                Kami percaya bahwa kualitas adalah segalanya. Oleh karena itu, kami selalu menggunakan rajungan segar, 
                rempah pilihan, dan proses produksi yang higienis.
            </p>
            <div class="pt-6">
                <h3 class="font-semibold text-xl mb-4">Visi & Misi</h3>
                <p><strong>Visi:</strong> Menjadi produsen keripik rajungan terbaik di Indonesia.</p>
                <p><strong>Misi:</strong> Memberikan produk berkualitas tinggi dan mendukung perekonomian nelayan Madura.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>   <!-- atau footer kamu -->
</body>
</html>