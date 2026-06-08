<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Proses Update Status via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $pesanan_id = (int)$_POST['pesanan_id'];
    $status     = $_POST['status'];

    $stmt = $conn->prepare("UPDATE pesanan SET status = ? WHERE pesanan_id = ?");
    $stmt->bind_param("si", $status, $pesanan_id);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 flex">

    <?php include 'sidebar.php'; ?>

    <div class="flex-1">
        <header class="bg-white shadow px-8 py-5 flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-800">Manajemen Pesanan</h2>
        </header>

        <div class="p-8">
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left">ID Pesanan</th>
                            <th class="px-6 py-4 text-left">Customer</th>
                            <th class="px-6 py-4 text-left">Tanggal</th>
                            <th class="px-6 py-4 text-left">Total</th>
                            <th class="px-6 py-4 text-left">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php
                        $query = "SELECT p.*, COALESCE(u.nama, 'Guest') as nama_customer 
                                  FROM pesanan p 
                                  LEFT JOIN customers c ON p.customer_id = c.customer_id 
                                  LEFT JOIN users u ON c.user_id = u.user_id 
                                  ORDER BY p.pesanan_id DESC";
                        $result = mysqli_query($conn, $query);

                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">#<?= str_pad($row['pesanan_id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['nama_customer']) ?></td>
                            <td class="px-6 py-4"><?= date('d M Y H:i', strtotime($row['tanggal_pesan'])) ?></td>
                            <td class="px-6 py-4 font-semibold text-orange-600">
                                Rp <?= number_format($row['total_harga'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4">
                                <span id="status-<?= $row['pesanan_id'] ?>" 
                                      class="px-4 py-1.5 rounded-full text-sm font-medium cursor-pointer
                                      <?= $row['status'] == 'selesai' ? 'bg-green-100 text-green-700' : 
                                         ($row['status'] == 'diproses' ? 'bg-blue-100 text-blue-700' : 
                                         ($row['status'] == 'dikirim' ? 'bg-purple-100 text-purple-700' : 'bg-yellow-100 text-yellow-700')) ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="updateStatus(<?= $row['pesanan_id'] ?>, '<?= $row['status'] ?>')" 
                                        class="text-blue-600 hover:text-blue-800 mr-3">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="detail_pesanan.php?id=<?= $row['pesanan_id'] ?>" 
                                   class="text-orange-600 hover:text-orange-800">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Update Status -->
    <script>
    function updateStatus(id, currentStatus) {
        Swal.fire({
            title: 'Ubah Status Pesanan',
            input: 'select',
            inputOptions: {
                'menunggu': 'Menunggu',
                'diproses': 'Diproses',
                'dikirim': 'Dikirim',
                'selesai': 'Selesai',
                'dibatalkan': 'Dibatalkan'
            },
            inputValue: currentStatus,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('pesanan.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=update_status&pesanan_id=${id}&status=${result.value}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire('Berhasil', 'Status pesanan telah diubah', 'success');
                        location.reload();
                    }
                });
            }
        });
    }
    </script>
</body>
</html>