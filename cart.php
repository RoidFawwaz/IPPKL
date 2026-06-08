<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Terjadi kesalahan'];

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

try {

    if ($action === 'add') {
        $product_id = (int)($input['product_id'] ?? 0);

        if ($product_id > 0) {
            $query = "SELECT produk_id, nama_produk, harga, gambar FROM products WHERE produk_id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "i", $product_id);
            mysqli_stmt_execute($stmt);
            $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if ($product) {
                if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

                $found = false;
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $product_id) {
                        $item['qty']++;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $_SESSION['cart'][] = [
                        'id'          => $product['produk_id'],
                        'nama_produk' => $product['nama_produk'],
                        'harga'       => $product['harga'],
                        'qty'         => 1,
                        'gambar'      => $product['gambar'] ?? 'default.jpg'
                    ];
                }
                $response = ['status' => 'success', 'message' => 'Produk ditambahkan'];
            }
        }

    } elseif ($action === 'update') {
        $product_id = (int)($input['product_id'] ?? 0);
        $qty = (int)($input['qty'] ?? 1);

        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['id'] == $product_id) {
                    if ($qty > 0) {
                        $_SESSION['cart'][$key]['qty'] = $qty;
                    } else {
                        unset($_SESSION['cart'][$key]);
                        $_SESSION['cart'] = array_values($_SESSION['cart']);
                    }
                    $response = ['status' => 'success'];
                    break;
                }
            }
        }

    } elseif ($action === 'remove') {
        $product_id = (int)($input['product_id'] ?? 0);
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['id'] == $product_id) {
                    unset($_SESSION['cart'][$key]);
                    $_SESSION['cart'] = array_values($_SESSION['cart']);
                    $response = ['status' => 'success'];
                    break;
                }
            }
        }

    } elseif ($action === 'clear_cart') {
        unset($_SESSION['cart']);
        $response = ['status' => 'success', 'message' => 'Keranjang dikosongkan'];

    } elseif ($action === 'get_count') {
        $count = 0;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $count += $item['qty'];
            }
        }
        $response = ['status' => 'success', 'count' => $count];
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>