<?php
// config.php - Konfigurasi Utama
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ganti nilai di bawah ini sesuai kredensial database hosting / cloud kamu
$host = "HOST_DATABASE_KAMU";
$user = "USER_DATABASE_KAMU";
$pass = "PASSWORD_DATABASE_KAMU";
$db   = "db_kopi_paul"; // Sesuaikan jika nama database di panel berbeda

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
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
