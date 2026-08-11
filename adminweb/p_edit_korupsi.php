<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	

			$query="UPDATE korupsi  set gambar='$namabaru',judul='$_POST[judul]',ket='$_POST[ket]' where id=$_POST[id]";
			mysqli_query($koneksi,$query);
			header("location:korupsi.php");	
	
}
else
{
include "index.php";
}
?>










