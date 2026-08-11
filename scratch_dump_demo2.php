<?php
include "config.php";
$q = mysqli_query($koneksi, "SELECT * FROM konten WHERE id = 7");
$r = mysqli_fetch_array($q);
file_put_contents("scratch_demografi_debug.txt", $r['isi']);
echo "Done";
?>
