<?php
include "config.php";

$tables = [
    'layanan_survei' => "ALTER TABLE layanan_survei ADD COLUMN nik VARCHAR(16) NOT NULL AFTER id;",
    'layanan_administrasi' => "ALTER TABLE layanan_administrasi ADD COLUMN nik VARCHAR(16) NOT NULL AFTER id;",
    'layanan_aduan' => "ALTER TABLE layanan_aduan ADD COLUMN nik VARCHAR(16) NOT NULL AFTER id;",
    'layanan_daring' => "ALTER TABLE layanan_daring ADD COLUMN nik VARCHAR(16) NOT NULL AFTER id;"
];

echo "<h3>Memperbaiki struktur database...</h3>";

foreach ($tables as $table => $query) {
    // Cek apakah tabel ada
    $check_table = mysqli_query($koneksi, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($check_table) > 0) {
        // Cek apakah kolom nik sudah ada
        $check_col = mysqli_query($koneksi, "SHOW COLUMNS FROM `$table` LIKE 'nik'");
        if (mysqli_num_rows($check_col) == 0) {
            if (mysqli_query($koneksi, $query)) {
                echo "<p style='color:green;'>✓ Kolom 'nik' berhasil ditambahkan ke tabel $table.</p>";
            } else {
                echo "<p style='color:red;'>✗ Gagal menambahkan kolom 'nik' ke $table: " . mysqli_error($koneksi) . "</p>";
            }
        } else {
            echo "<p style='color:blue;'>ℹ Kolom 'nik' sudah ada di tabel $table.</p>";
        }
    } else {
        echo "<p style='color:orange;'>⚠ Tabel $table tidak ditemukan di database. Pastikan Anda sudah menjalankan migrate_layanan.sql.</p>";
    }
}
echo "<p><b>Selesai!</b> Silakan coba isi form layanan kembali.</p>";
?>
