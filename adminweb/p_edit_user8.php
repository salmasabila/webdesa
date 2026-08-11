<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';
	
			$query="UPDATE video  set gambar='$_POST[nama]',judul='$_POST[judul]',ket='$_POST[ket]' where id=$_POST[id]";
			mysqli_query($koneksi,$query);
		
}
else
{
include "index.php";
}
?>










