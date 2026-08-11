<?php
// Set timezone
date_default_timezone_set('Asia/Jakarta'); // Menggunakan Asia/Jakarta untuk WIB

// Database credentials
$host         = "localhost";
$user         = "root";
$pass         = "";
$nama_db      = "purwosuman";

// Mengaktifkan exception untuk mysqli agar lebih aman dan mudah debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = mysqli_connect($host, $user, $pass, $nama_db);
    // Set charset utf8mb4 untuk keamanan (menghindari SQL injection via charset)
    mysqli_set_charset($koneksi, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    // Tangkap error jika koneksi gagal (jangan tampilkan detail error ke user di production)
    die("Koneksi database gagal. Silakan hubungi administrator.");
}

$jud = "Website Desa Bentak";
