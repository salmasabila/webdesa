<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	$email = $_POST['email'];
	$telp = $_POST['telp'];
	$add = $_POST['add'];
	$nama = $_POST['nama'];
	$ket = $_POST['ket'];
	$fb = $_POST['fb'];
	$ig = $_POST['ig'];
	$yt = $_POST['yt'];
	$twit = $_POST['twit'];
	$alamat = $_POST['alamat'];
	$puas = $_POST['puas'];
	$kpk = $_POST['kpk'];
	$aduan = $_POST['aduan'];
	
	

	
	$tgl=date('Y-m-d H:i:s');

	$query="UPDATE profil  set email='$email',telp='$telp',alamat='$alamat',nama='$nama',ket='$ket',
	fb='$fb', ig='$ig', yt='$yt',twit='$twit',puas='$puas',kpk='$kpk',aduan='$aduan' where id=$_POST[id]";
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










