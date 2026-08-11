<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';


	$nama    =$_POST['nama'];
	$ket  =$_POST['ket'];

	
	
	$tgl=date('Y-m-d H:i:s');

	
  
	
	
	
$query="UPDATE sub_kategori  set kategori='$_POST[kategori]',nama='$nama',jumlah='$_POST[jumlah]',jumlah2='$_POST[jumlah2]',ket='$ket' where id=$_POST[id]";
          if (mysqli_query($koneksi,$query))
        {

		header("location:banding2.php");
	    }else{
	    	echo "GAGAL".$query;
	    }
	
		
		
}
else
{
include "index.php";
}
?>










