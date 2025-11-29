<?php
// logout.php - Hapus session & kembali ke halaman utama

session_start();

// Hapus semua session
session_destroy();

// Redirect ke halaman utama
header("Location: index.php");
exit();
?>