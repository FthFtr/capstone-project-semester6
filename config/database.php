<?php
// ================================================
// KONFIGURASI KONEKSI DATABASE
// Ganti user/password sesuai setting XAMPP kamu
// Default XAMPP: user=root, password=(kosong)
// ================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // kosong untuk XAMPP default
define('DB_NAME', 'soto_sultan');

// Buat koneksi pakai mysqli
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    // Kalau gagal konek, langsung return JSON error dan hentikan script
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Koneksi database gagal: ' . $conn->connect_error
    ]);
    exit();
}

// Set charset ke utf8mb4 supaya emoji tidak rusak
$conn->set_charset('utf8mb4');
?>