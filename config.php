<?php
// config.php - Koneksi Database dengan Port 3307

$host       = 'localhost';
$port       = 3306;                    // ← Port Anda
$dbname     = 'dberpkeripikrajungan';
$username   = 'root';
$password   = '';                      // Kosongkan jika default XAMPP

try {
    // Cara yang benar untuk menggunakan port custom
    $conn = new mysqli($host, $username, $password, $dbname, $port);

    if ($conn->connect_error) {
        throw new Exception("Koneksi gagal: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

    // echo "✅ Koneksi berhasil ke database dbkeripikrajungan (port 3307)";

} catch (Exception $e) {
    die("<div style='color:red; background:#fff0f0; padding:20px; border:1px solid red; border-radius:8px; font-family:Arial; max-width:800px; margin:20px auto;'>
            <h2>❌ Koneksi Database Gagal</h2>
            <p>" . htmlspecialchars($e->getMessage()) . "</p>
            <hr>
            <strong>Solusi yang bisa dicoba:</strong><br>
            1. Pastikan MySQL di XAMPP sudah berjalan (hijau)<br>
            2. Pastikan port MySQL memang 3307 (lihat di XAMPP Control Panel)<br>
            3. Pastikan database <b>dbkeripikrajungan</b> sudah dibuat di phpMyAdmin<br>
            4. Coba restart Apache & MySQL di XAMPP
         </div>");
}
?>