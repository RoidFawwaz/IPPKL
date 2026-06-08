<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// ==================== TAMBAH LAPORAN ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $periode          = trim($_POST['periode']);
    $total_penjualan  = (int)$_POST['total_penjualan'];
    $total_pengeluaran = (int)$_POST['total_pengeluaran'];
    $laba             = (int)$_POST['laba'];

    $stmt = $conn->prepare("INSERT INTO laporan (periode, total_penjualan, total_pengeluaran, laba) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siii", $periode, $total_penjualan, $total_pengeluaran, $laba);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Laporan berhasil ditambahkan']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan laporan']);
    }
    exit;
}

// ==================== HAPUS LAPORAN ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $laporan_id = (int)$_POST['laporan_id'];
    
    $stmt = $conn->prepare("DELETE FROM laporan WHERE laporan_id = ?");
    $stmt->bind_param("i", $laporan_id);
    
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
    <title>Laporan - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 flex">

    <?php include 'sidebar.php'; ?>

    <div class="flex-1">
        <header class="bg-white shadow px-8 py-5 flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-800">Laporan Penjualan</h2>
            <button onclick="showAddModal()" 
                    class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2.5 rounded-xl flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Laporan
            </button>
        </header>

        <div class="p-8">
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left">Periode</th>
                            <th class="px-6 py-4 text-right">Total Penjualan</th>
                            <th class="px-6 py-4 text-right">Total Pengeluaran</th>
                            <th class="px-6 py-4 text-right">Laba</th>
                            <th class="px-6 py-4 text-center">Tanggal Generate</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php
                        $query = "SELECT * FROM laporan ORDER BY laporan_id DESC";
                        $result = mysqli_query($conn, $query);

                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium"><?= htmlspecialchars($row['periode']) ?></td>
                            <td class="px-6 py-4 text-right font-semibold text-green-600">
                                Rp <?= number_format($row['total_penjualan'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4 text-right text-red-600">
                                Rp <?= number_format($row['total_pengeluaran'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-orange-600">
                                Rp <?= number_format($row['laba'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-500">
                                <?= date('d M Y H:i', strtotime($row['tanggal_generate'])) ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="deleteLaporan(<?= $row['laporan_id'] ?>)" 
                                        class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Laporan -->
    <script>
    function showAddModal() {
        Swal.fire({
            title: 'Tambah Laporan Baru',
            html: `
                <input id="periode" class="swal2-input" placeholder="Periode (contoh: 03-2025)" required>
                <input id="penjualan" type="number" class="swal2-input" placeholder="Total Penjualan" required>
                <input id="pengeluaran" type="number" class="swal2-input" placeholder="Total Pengeluaran" required>
                <input id="laba" type="number" class="swal2-input" placeholder="Laba" required>
            `,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            preConfirm: () => {
                return {
                    periode: document.getElementById('periode').value,
                    penjualan: document.getElementById('penjualan').value,
                    pengeluaran: document.getElementById('pengeluaran').value,
                    laba: document.getElementById('laba').value
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const data = result.value;
                fetch('laporan.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=add&periode=${data.periode}&total_penjualan=${data.penjualan}&total_pengeluaran=${data.pengeluaran}&laba=${data.laba}`
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success') {
                        Swal.fire('Berhasil!', res.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal', res.message, 'error');
                    }
                });
            }
        });
    }

    function deleteLaporan(id) {
        Swal.fire({
            title: 'Hapus Laporan?',
            text: "Data ini tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('laporan.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=delete&laporan_id=${id}`
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success') {
                        Swal.fire('Terhapus!', 'Laporan telah dihapus', 'success').then(() => location.reload());
                    }
                });
            }
        });
    }
    </script>
</body>
</html>