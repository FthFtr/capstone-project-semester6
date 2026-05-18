<?php
// ================================================
// EDIT MENU — update data menu berdasarkan ID
// METHOD : POST (atau PUT)
// URL    : http://localhost/soto_sultan_api/edit_menu.php
// BODY   : JSON { "id": 1, "nama": "...", "harga": 0, "emoji": "..." }
// ================================================

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=UTF-8');
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'config/database.php';

// Baca body JSON
$body = file_get_contents('php://input');
$data = json_decode($body, true);

// ── Validasi ──
if (empty($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID menu wajib diisi']);
    exit();
}
if (empty($data['nama'])) {
    echo json_encode(['success' => false, 'message' => 'Nama menu wajib diisi']);
    exit();
}
if (empty($data['harga']) || (int)$data['harga'] <= 0) {
    echo json_encode(['success' => false, 'message' => 'Harga harus lebih dari 0']);
    exit();
}

$id    = (int) $data['id'];
$nama  = trim($data['nama']);
$harga = (int) $data['harga'];
$emoji = !empty($data['emoji']) ? trim($data['emoji']) : '🍽️';

// Update dengan prepared statement
$stmt = $conn->prepare(
    "UPDATE menu SET nama = ?, harga = ?, emoji = ? WHERE id = ?"
);
// s=string, i=integer, s=string, i=integer
$stmt->bind_param('sisi', $nama, $harga, $emoji, $id);

if ($stmt->execute()) {
    // Cek apakah ada baris yang benar-benar diupdate
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Menu berhasil diupdate',
            'data'    => ['id' => $id, 'nama' => $nama, 'harga' => $harga, 'emoji' => $emoji]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false, 'message' => 'Menu tidak ditemukan atau tidak ada perubahan']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal update menu: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>