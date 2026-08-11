<?php
$host         = "127.0.0.1"; 
$user         = "root";
$pass         = "";
$nama_db      = "purwosuman";

try {
    $koneksi = mysqli_connect($host, $user, $pass, $nama_db);
} catch (Exception $e) {
    try {
        $koneksi = mysqli_connect("localhost", $user, $pass, $nama_db);
    } catch (Exception $e2) {
        die("Connection failed: " . $e->getMessage() . " | " . $e2->getMessage());
    }
}

$tables = ['layanan_survei', 'layanan_administrasi', 'layanan_aduan', 'layanan_daring'];
foreach($tables as $t) {
    $q = mysqli_query($koneksi, "DESCRIBE " . $t);
    if($q) {
        echo $t . ":\n";
        while($r = mysqli_fetch_assoc($q)) {
            echo "  - " . $r['Field'] . "\n";
        }
    } else {
        echo $t . " not found: " . mysqli_error($koneksi) . "\n";
    }
}
