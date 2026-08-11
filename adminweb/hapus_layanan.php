<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	

	$id = $_REQUEST['id'];
	
	$tgl=date('Y-m-d H:i:s');
	
	$query="delete from layanan where id=$id";
	if (mysqli_query($koneksi,$query))
    {
		header("location:layanan.php");
	}else{
	    	echo "GAGAL".$query;
	    }
}
else
{
include "index.php";
}
?>