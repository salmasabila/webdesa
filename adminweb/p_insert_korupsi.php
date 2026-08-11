<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	

		$query="INSERT INTO korupsi (gambar,judul,ket) VALUES ('$namabaru','$_POST[judul]','$_POST[ket]')";
		
       	mysqli_query($koneksi,$query);
       
	    header("location:korupsi.php");
		
}
else
{
include "index.php";
}
?>










