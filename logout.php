<?php
session_start();
session_destroy(); // Hapus semua session

// Redirect ke halaman utama
header("Location: login.php");
exit;
?>