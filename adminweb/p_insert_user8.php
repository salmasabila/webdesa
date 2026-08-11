<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{		
	$tgl=date('YmdHis');


		$query="INSERT INTO video (gambar,judul,ket) VALUES ('$_POST[nama]','$_POST[judul]','$_POST[ket]')";
		
       	mysqli_query($koneksi,$query);
       
	    header("location:user8.php");

}
else
{
include "index.php";
}
?>










