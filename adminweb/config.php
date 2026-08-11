<?php

date_default_timezone_set('Asia/Bangkok');

// $host         		= "172.21.27.3";
$host         		= "127.0.0.1";
$user         		= "root";
$pass         		= "";
$nama_db      		= "purwosuman";

$koneksi=mysqli_connect($host,$user,$pass,$nama_db);


// if(!empty($_SESSION['username'])){
// 	$username = $_SESSION['username'];
// 	$pwd = $_SESSION['pwd'];
// 	$level = $_SESSION['level'];
// }

//$dir_utama 			= "C:/egov/root";
//$dir_utama 			= '//192.168.10.213:8081/ktp_desa/';
//$dir_utama 			= '//192.168.10.181/perijinan_tanjungpinang/';
//$dir_utama 		= '/home/www/perijinan.kab.go.id/';

$jud="Aplikasi Siteplan";

?>
