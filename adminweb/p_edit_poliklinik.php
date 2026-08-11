<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';

	$poli = $_POST['poli'];
	
	$tgl=date('Y-m-d H:i:s');

	
	$query="UPDATE poliklinik set poliklinik='$poli' where id=$_POST[id]";
          if (mysqli_query($koneksi,$query))
        {

		header("location:poliklinik.php");
	    }else{
	    	echo "GAGAL".$query;
	    }	
}
else
{
include "index.php";
}
?>










