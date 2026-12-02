<?php
// config.php - Konfigurasi Utama
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "sql306.infinityfree.com";
$user = "if0_43041772";
$pass = '525562Hekal';
$db   = "if0_43041772_db_kopi_paul";

try {
    $conn = mysqli_connect($host, $user, $pass, $db);
} catch (mysqli_sql_exception $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}

// Fungsi Proteksi Halaman Admin
function check_admin_login() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: login.php");
        exit();
    }
}

// Helper Format Rupiah
if (!function_exists('formatRupiah')) {
    function formatRupiah($angka) {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}
?>
