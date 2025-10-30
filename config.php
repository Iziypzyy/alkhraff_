<?php
// Detail koneksi database
$db_host = 'localhost';
$db_name = 'alkhraff';
$db_user = 'root';
$db_pass = ''; // Kosongkan jika XAMPP/Laragon default

// Membuat DSN (Data Source Name)
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";

try {
    // Membuat koneksi PDO
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // Pesan error informatif tanpa stack trace/kerahasiaan kredensial
    http_response_code(500);
    die('Koneksi database gagal. Periksa konfigurasi dan status server.');
}

// Helper sederhana untuk escape output (hindari XSS)
function e(string $str): string { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
?>