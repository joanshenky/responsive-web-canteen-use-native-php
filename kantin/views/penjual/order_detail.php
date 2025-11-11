<?php
require_once "../../config/koneksi.php";

if (!isset($_GET['id'])) {
  die("ID pesanan tidak ditemukan!");
}

$id = (int)$_GET['id'];
$order = $conn->query("SELECT * FROM orders WHERE id = $id")->fetch_assoc();
$items = $conn->query("SELECT * FROM order_items WHERE order_id = $id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Pesanan #<?= $order['id'] ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

  <main class="order-container">
    <section class="order-card shadow-lg">
      <div class="order-header">
        <h3><i class="bi bi-receipt-cutoff me-2 text-primary"></i>Detail Pesanan</h3>
        <span class="order-id">#<?= $order['id'] ?></span>
      </div>

      <div class="order-info">
        <p><strong>Nama:</strong> <?= htmlspecialchars($order['nama']) ?></p>
        <p><strong>NIM:</strong> <?= htmlspecialchars($order['nim']) ?></p>
        <p><strong>Angkatan:</strong> <?= htmlspecialchars($order['angkatan']) ?></p>
        <p><strong>Prodi:</strong> <?= htmlspecialchars($order['prodi']) ?></p>
        <p><strong>Waktu:</strong> <?= htmlspecialchars($order['waktu']) ?></p>
      </div>

      <hr>

      <h5 class="mt-3 mb-3 fw-semibold text-primary">
        <i class="bi bi-basket2-fill me-2"></i>Daftar Item
      </h5>

      <div class="table-responsive">
        <table class="table table-striped align-middle text-center mb-3">
          <thead class="table-light">
            <tr>
              <th>Nama Item</th>
              <th>Qty</th>
              <th>Harga</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($item = $items->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($item['nama_item']) ?></td>
                <td><?= $item['qty'] ?></td>
                <td>Rp<?= number_format($item['harga'], 0, ',', '.') ?></td>
                <td>Rp<?= number_format($item['subtotal'], 0, ',', '.') ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <div class="total-box">
        <span>Total Pembayaran:</span>
        <strong>Rp<?= number_format($order['total'], 0, ',', '.') ?></strong>
      </div>

      <button onclick="window.location.href='index.php'" class="btn-back">
        <i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Daftar Pesanan
      </button>
    </section>
  </main>

</body>
</html>
