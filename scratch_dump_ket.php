<?php
include "config.php";
$q = mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1");
$r = mysqli_fetch_array($q);
file_put_contents("scratch_profil_ket.txt", $r['ket']);
echo "Done";
?>
