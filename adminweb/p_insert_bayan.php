<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	

		$query="INSERT INTO bayan (nama,ket) VALUES ('$_POST[judul]','$_POST[ket]')";
		
       	mysqli_query($koneksi,$query);
       
	    header("location:bayan.php");
		
}
else
{
include "index.php";
}
?>










