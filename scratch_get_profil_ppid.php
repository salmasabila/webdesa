<?php
include "config.php";
$q = mysqli_query($koneksi, "SELECT id, judul FROM profil_ppid");
while($r = mysqli_fetch_array($q)){ echo $r['id'] . " - " . $r['judul'] . "\n"; }
?>
