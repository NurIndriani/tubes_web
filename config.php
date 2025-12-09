<?php
// Mulai session agar bisa dipakai di semua halaman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi koneksi database
$host   = "localhost";
$user   = "root";      // default laragon/xampp
$pass   = "";          // jika laragon kosong, jika XAMPP biasanya kosong
$dbname = "db_bookinglab"; // sesuaikan dengan database kamu

// Koneksi ke MySQL
$conn = new mysqli($host, $user, $pass, $dbname);

// Cek error koneksi
if ($conn->connect_errno) {
    die("Gagal terhubung ke database: " . $conn->connect_error);
}

// Set charset agar mendukung UTF-8
$conn->set_charset("utf8mb4");
?>
