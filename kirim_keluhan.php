<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');
    $user_id = $_SESSION['user']['user_id'] ?? NULL;

    if (!empty($nama) && !empty($email) && !empty($pesan)) {
        $stmt = $conn->prepare("INSERT INTO keluhan (user_id, nama, email, pesan) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $nama, $email, $pesan);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Keluhan Anda berhasil dikirim. Terima kasih!";
        } else {
            $_SESSION['error'] = "Gagal mengirim keluhan.";
        }
    } else {
        $_SESSION['error'] = "Semua field harus diisi.";
    }
}

header("Location: kontak.php");
exit;
?>