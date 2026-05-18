<?php
// ================================================
// GET TRANSAKSI — ambil riwayat transaksi + detail
// METHOD : GET
// URL    : http://localhost/soto_sultan_api/get_transaksi.php
// Optional: ?limit=20 untuk batasi jumlah data
// ================================================

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=UTF-8');
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'config/database.php';

// Limit data, default 50
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;

// Ambil semua transaksi, terbaru dulu
$sqlT   = "SELECT id, customer, total, metode, created_at FROM transaksi ORDER BY created_at DESC LIMIT ?";
$stmtT  = $conn->prepare($sqlT);
$stmtT->bind_param('i', $limit);
$stmtT->execute();
$result = $stmtT->get_result();

$transaksi = [];
while ($row = $result->fetch_assoc()) {
    $row['total'] = (int) $row['total'];
    $tid = $row['id'];

    // Ambil detail item untuk setiap transaksi
    $sqlD   = "SELECT menu_nama, menu_emoji, qty, harga_satuan, subtotal FROM transaksi_detail WHERE transaksi_id = ?";
    $stmtD  = $conn->prepare($sqlD);
    $stmtD->bind_param('i', $tid);
    $stmtD->execute();
    $resD   = $stmtD->get_result();

    $items = [];
    while ($d = $resD->fetch_assoc()) {
        $d['qty']          = (int) $d['qty'];
        $d['harga_satuan'] = (int) $d['harga_satuan'];
        $d['subtotal']     = (int) $d['subtotal'];
        $items[] = $d;
    }
    $stmtD->close();

    $row['items'] = $items;
    $transaksi[]  = $row;
}
$stmtT->close();

echo json_encode([
    'success' => true,
    'count'   => count($transaksi),
    'data'    => $transaksi
], JSON_UNESCAPED_UNICODE);

$conn->close();
?>