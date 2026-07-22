<?php
// ============================================================
//  ARTIS Coffee Shop — Konfigurasi Database
//  Rename / copy file ini menjadi "config.php"
//  lalu sesuaikan nilai di bawah dengan environment Anda.
// ============================================================

$host     = 'localhost';   // Host database (biasanya localhost)
$dbname   = 'artis';       // Nama database
$username = 'root';        // Username MySQL (Laragon: root)
$password = '';            // Password MySQL (Laragon: kosong)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("ERROR: Koneksi database gagal. " . $e->getMessage());
}
?>
