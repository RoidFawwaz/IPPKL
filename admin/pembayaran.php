<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Proses Update Status Pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $pembayaran_id = (int)$_POST['pembayaran_id'];
    $status        = $_POST['status'];

    $stmt = $conn->prepare("UPDATE pembayaran SET status = ? WHERE pembayaran_id = ?");
    $stmt->bind_param("si", $status, $pembayaran_id);
    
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
    <title>Pembayaran - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 flex">

    <?php include 'sidebar.php'; ?>

    <div class="flex-1">
        <header class="bg-white shadow px-8 py-5">
            <h2 class="text-2xl font-semibold text-gray-800">Manajemen Pembayaran</h2>
        </header>

        <div class="p-8">
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left">ID Pembayaran</th>
                            <th class="px-6 py-4 text-left">ID Pesanan</th>
                            <th class="px-6 py-4 text-left">Customer</th>
                            <th class="px-6 py-4 text-left">Nominal</th>
                            <th class="px-6 py-4 text-left">Metode</th>
                            <th class="px-6 py-4 text-left">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php
                        $query = "SELECT pb.*, 
                                         COALESCE(u.nama, 'Guest') as nama_customer,
                                         p.total_harga
                                  FROM pembayaran pb 
                                  JOIN pesanan p ON pb.pesanan_id = p.pesanan_id 
                                  LEFT JOIN customers c ON p.customer_id = c.customer_id 
                                  LEFT JOIN users u ON c.user_id = u.user_id 
                                  ORDER BY pb.pembayaran_id DESC";
                        $result = mysqli_query($conn, $query);

                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">#<?= str_pad($row['pembayaran_id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td class="px-6 py-4">#<?= str_pad($row['pesanan_id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['nama_customer']) ?></td>
                            <td class="px-6 py-4 font-semibold text-green-600">
                                Rp <?= number_format($row['nominal'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['metode'] ?? '-') ?></td>
                            <td class="px-6 py-4">
                                <span onclick="updatePaymentStatus(<?= $row['pembayaran_id'] ?>, '<?= $row['status'] ?>')" 
                                      class="cursor-pointer px-4 py-1.5 rounded-full text-sm font-medium
                                      <?= $row['status'] == 'confirmed' ? 'bg-green-100 text-green-700' : 
                                         ($row['status'] == 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="updatePaymentStatus(<?= $row['pembayaran_id'] ?>, '<?= $row['status'] ?>')" 
                                        class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function updatePaymentStatus(id, currentStatus) {
        Swal.fire({
            title: 'Ubah Status Pembayaran',
            input: 'select',
            inputOptions: {
                'pending': 'Pending',
                'confirmed': 'Confirmed',
                'rejected': 'Rejected'
            },
            inputValue: currentStatus,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('pembayaran.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=update_status&pembayaran_id=${id}&status=${result.value}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire('Berhasil', 'Status pembayaran telah diubah', 'success');
                        location.reload();
                    } else {
                        Swal.fire('Gagal', 'Terjadi kesalahan', 'error');
                    }
                });
            }
        });
    }
    </script>
</body>
</html>