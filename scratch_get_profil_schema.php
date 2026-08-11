<?php
include "config.php";
$q = mysqli_query($koneksi, "DESCRIBE profil");
while($r = mysqli_fetch_array($q)){ echo $r['Field'] . "\n"; }
?>
