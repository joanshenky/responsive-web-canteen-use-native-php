<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
echo "Selamat datang, " . $_SESSION['username'] . " | <a href='auth/logout.php'>Logout</a>";
