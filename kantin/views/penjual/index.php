<?php
session_start();
require_once "../../config/koneksi.php";

// Pastikan hanya penjual yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjual') {
  header("Location: ../index.php");
  exit;
}

$orders = $conn->query("SELECT * FROM orders ORDER BY waktu DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Penjual</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <h2>Riwayat Pembelian</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Nama</th>
        <th>NIM</th>
        <th>Angkatan</th>
        <th>Prodi</th>
        <th>Total</th>
        <th>Waktu</th>
        <th>Detail</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $orders->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['nim']) ?></td>
        <td><?= htmlspecialchars($row['angkatan']) ?></td>
        <td><?= htmlspecialchars($row['prodi']) ?></td>
        <td>Rp<?= number_format($row['total'], 0, ',', '.') ?></td>
        <td><?= $row['waktu'] ?></td>
        <td><a href="order_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Lihat</a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
