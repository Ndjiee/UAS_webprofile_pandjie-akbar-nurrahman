<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Simpan tujuan agar setelah login bisa kembali ke halaman yang ingin diakses.
    $return = $_SERVER['REQUEST_URI'] ?? 'dashboard.php';
    header('Location: index.php?return=' . urlencode($return));
    exit;
}
?>
