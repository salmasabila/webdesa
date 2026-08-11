<?php
include "config.php";
$q = mysqli_query($koneksi, "SELECT * FROM konten WHERE judul LIKE '%Luas%' OR judul LIKE '%Batas%' OR judul LIKE '%Demografi%' LIMIT 1");
$r = mysqli_fetch_array($q);
file_put_contents("scratch_demografi.html", $r['isi']);
echo "Done";
?>
