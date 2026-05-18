<?php
// ================================================
// HAPUS TRANSAKSI
// METHOD : POST
// BODY   : JSON { "id": 1 }
// (detail otomatis terhapus karena ON DELETE CASCADE)
// ================================================

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'config/database.php';

$body = file_get_contents('php://input');
$data = json_decode($body, true);

if (empty($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID wajib diisi']);
    exit();
}

$id   = (int) $data['id'];
$stmt = $conn->prepare("DELETE FROM transaksi WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Transaksi berhasil dihapus']);
} else {
    echo json_encode(['success' => false, 'message' => 'Transaksi tidak ditemukan']);
}

$stmt->close();
$conn->close();
?>