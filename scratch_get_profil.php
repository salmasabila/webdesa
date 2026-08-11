<?php
include "config.php";
$q = mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1");
$r = mysqli_fetch_array($q);
echo "Isi Profil:\n" . $r['isi'] . "\n";
?>
