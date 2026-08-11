<?php
include "config.php";
$q = mysqli_query($koneksi, "SELECT * FROM konten WHERE id=1");
$r = mysqli_fetch_array($q);
file_put_contents("scratch_visimisi.html", $r['isi']);
echo "Done";
?>
