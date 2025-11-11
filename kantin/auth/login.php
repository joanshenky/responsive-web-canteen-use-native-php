<?php
session_start();
require_once "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($username === '' || $password === '') {
    header("Location: ../index.php?error=1");
    exit;
}

// Ambil data user termasuk role dan password
$stmt = mysqli_prepare($conn, "SELECT username, password, role FROM users WHERE username = ?");
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_bind_result($stmt, $dbUsername, $dbPassword, $dbRole);
    mysqli_stmt_fetch($stmt);

    // Jika password disimpan plain-text
    if ($password === $dbPassword) {
        $_SESSION['username'] = $dbUsername;
        $_SESSION['role'] = $dbRole;

        // Arahkan sesuai role
        if ($dbRole === 'penjual') {
            header("Location: ../views/penjual/index.php");
        } else {
            header("Location: ../views/pembeli/index.php");
        }
        exit;
    }


}

// Jika gagal login
mysqli_stmt_close($stmt);
header("Location: ../index.php?error=1");
exit;
