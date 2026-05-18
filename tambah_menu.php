<?php
// ================================================
// TAMBAH MENU — insert data menu baru
// METHOD : POST
// URL    : http://localhost/soto_sultan_api/tambah_menu.php
// BODY   : JSON { "nama": "...", "harga": 0, "emoji": "..." }
// ================================================

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'config/database.php';

// Ambil body JSON dari request Flutter
// file_get_contents('php://input') = cara baca raw body di PHP
$body = file_get_contents('php://input');
$data = json_decode($body, true); // decode jadi array PHP

// ── Validasi input ──
if (empty($data['nama'])) {
    echo json_encode(['success' => false, 'message' => 'Nama menu wajib diisi']);
    exit();
}
if (empty($data['harga']) || (int)$data['harga'] <= 0) {
    echo json_encode(['success' => false, 'message' => 'Harga harus lebih dari 0']);
    exit();
}

// Ambil nilai, pakai default kalau tidak ada
$nama  = trim($data['nama']);
$harga = (int) $data['harga'];
$emoji = !empty($data['emoji']) ? trim($data['emoji']) : '🍽️';

// Prepared statement — mencegah SQL Injection
$stmt = $conn->prepare(
    "INSERT INTO menu (nama, harga, emoji) VALUES (?, ?, ?)"
);
// bind_param: s=string, i=integer
$stmt->bind_param('sis', $nama, $harga, $emoji);

if ($stmt->execute()) {
    $newId = $conn->insert_id; // ambil ID yang baru dibuat

    echo json_encode([
        'success' => true,
        'message' => 'Menu berhasil ditambahkan',
        'data'    => [
            'id'    => $newId,
            'nama'  => $nama,
            'harga' => $harga,
            'emoji' => $emoji,
        ]
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal menambahkan menu: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>