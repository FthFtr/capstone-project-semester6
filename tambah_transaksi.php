<?php
// ================================================
// TAMBAH TRANSAKSI — simpan transaksi + detail item
// METHOD : POST
// URL    : http://localhost/soto_sultan_api/tambah_transaksi.php
// BODY   : JSON {
//            "customer": "Budi",
//            "total": 45000,
//            "metode": "CASH",
//            "items": [
//              { "nama": "Soto Ayam", "emoji": "🍲", "qty": 2, "harga_satuan": 15000 },
//              { "nama": "Es Teh",    "emoji": "🧊", "qty": 1, "harga_satuan": 5000  }
//            ]
//          }
// ================================================

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'config/database.php';

$body = file_get_contents('php://input');
$data = json_decode($body, true);

// Validasi
if (empty($data['items']) || !is_array($data['items'])) {
    echo json_encode(['success' => false, 'message' => 'Items tidak boleh kosong']);
    exit();
}
if (!in_array($data['metode'] ?? '', ['CASH', 'QRIS'])) {
    echo json_encode(['success' => false, 'message' => 'Metode harus CASH atau QRIS']);
    exit();
}

$customer = !empty($data['customer']) ? trim($data['customer']) : 'Umum';
$total    = (int) ($data['total'] ?? 0);
$metode   = $data['metode'];

// ── Gunakan transaksi MySQL agar atomik (all or nothing) ──
$conn->begin_transaction();

try {
    // 1. Insert header transaksi
    $stmtT = $conn->prepare(
        "INSERT INTO transaksi (customer, total, metode) VALUES (?, ?, ?)"
    );
    $stmtT->bind_param('sis', $customer, $total, $metode);
    $stmtT->execute();
    $transaksiId = $conn->insert_id;
    $stmtT->close();

    // 2. Insert setiap item detail
    $stmtD = $conn->prepare(
        "INSERT INTO transaksi_detail (transaksi_id, menu_nama, menu_emoji, qty, harga_satuan, subtotal)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    foreach ($data['items'] as $item) {
        $menuNama    = $item['nama']         ?? 'Unknown';
        $menuEmoji   = $item['emoji']        ?? '🍽️';
        $qty         = (int) ($item['qty']   ?? 1);
        $hargaSatuan = (int) ($item['harga_satuan'] ?? 0);
        $subtotal    = $qty * $hargaSatuan;

        $stmtD->bind_param('issiis',
            $transaksiId, $menuNama, $menuEmoji, $qty, $hargaSatuan, $subtotal
        );
        $stmtD->execute();
    }
    $stmtD->close();

    // Commit transaksi MySQL
    $conn->commit();

    echo json_encode([
        'success'      => true,
        'message'      => 'Transaksi berhasil disimpan',
        'transaksi_id' => $transaksiId
    ]);

} catch (Exception $e) {
    // Kalau ada error, rollback semua
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Transaksi gagal: ' . $e->getMessage()]);
}

$conn->close();
?>