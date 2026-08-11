<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	$nama = $_POST['nama'];
	$email = $_POST['email'];
	$telp = $_POST['telp'];
	$alamat = $_POST['alamat'];
	$ket = $_POST['ket'];
	$fb = $_POST['fb'];
	$ig = $_POST['ig'];
	$yt = $_POST['yt'];
	$twit = $_POST['twit'];
	$aduan = $_POST['aduan'];


	$tgl=date('Y-m-d H:i:s');

	$query="INSERT INTO profil (nama,email,telp,alamat,ket, fb, ig, yt,twit,aduan) VALUES ('$nama','$email','$telp','$alamat','$ket', '$fb', '$ig', '$yt', '$twit','$aduan')";
        
    if (mysqli_query($koneksi,$query))
    {
		header("location:banding.php");
	}else{
	    echo "GAGAL".$query;
	}
}
else
{
include "index.php";
}
?>










