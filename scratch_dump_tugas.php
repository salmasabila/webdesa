<?php
include "config.php";
$q = mysqli_query($koneksi, "SELECT * FROM konten WHERE judul LIKE '%Tugas%' AND judul LIKE '%Fungsi%' LIMIT 1");
$r = mysqli_fetch_array($q);
file_put_contents("scratch_tugas.html", $r['isi']);
echo "Done";
?>
