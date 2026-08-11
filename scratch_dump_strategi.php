<?php
include "config.php";
$q = mysqli_query($koneksi, "SELECT * FROM konten WHERE judul LIKE '%Strategi%' OR judul LIKE '%Kebijakan%' LIMIT 1");
$r = mysqli_fetch_array($q);
file_put_contents("scratch_strategi.html", $r['isi']);
echo "Done";
?>
