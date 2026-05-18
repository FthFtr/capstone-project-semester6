<?php
// ================================================
// HAPUS MENU — delete menu berdasarkan ID
// METHOD : POST (atau DELETE)
// URL    : http://localhost/soto_sultan_api/hapus_menu.php
// BODY   : JSON { "id": 1 }
// ================================================

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=UTF-8');
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'config/database.php';

$body = file_get_contents('php://input');
$data = json_decode($body, true);

// Validasi ID
if (empty($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID wajib diisi']);
    exit();
}

$id   = (int) $data['id'];
$stmt = $conn->prepare("DELETE FROM menu WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Menu berhasil dihapus', 'deleted_id' => $id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Menu dengan ID tersebut tidak ditemukan']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal hapus menu: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>