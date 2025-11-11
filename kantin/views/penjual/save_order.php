<?php
require_once "../../config/koneksi.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    echo json_encode(["success" => false, "message" => "Data tidak diterima"]);
    exit;
}

$pembeli = $data['pembeli'];
$cart = $data['cart'];

// Hitung total
$total = 0;
foreach ($cart as $item) {
    $total += $item['finalPrice'] * $item['qty'];
}

$conn->begin_transaction();

try {
    // Simpan ke tabel orders
    $stmt = $conn->prepare("INSERT INTO orders (nama, nim, angkatan, prodi, total) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisi", $pembeli['nama'], $pembeli['nim'], $pembeli['angkatan'], $pembeli['prodi'], $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Simpan ke tabel order_items
    $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, nama_item, qty, harga, subtotal) VALUES (?, ?, ?, ?, ?)");
    foreach ($cart as $item) {
        $nama_item = $item['name'];
        $qty = $item['qty'];
        $harga = $item['finalPrice'];
        $subtotal = $qty * $harga;
        $stmtItem->bind_param("isiii", $order_id, $nama_item, $qty, $harga, $subtotal);
        $stmtItem->execute();
    }

    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Pesanan berhasil disimpan",
        "redirect" => "index.php"
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        "success" => false,
        "message" => "Gagal menyimpan pesanan: " . $e->getMessage()
    ]);
}
