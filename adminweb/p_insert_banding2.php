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

	
  
	
	
	
	$query="INSERT INTO sub_kategori (kategori,nama,jumlah,jumlah2,ket) VALUES ('$_POST[kategori]','$nama','$_POST[jumlah]','$_POST[jumlah2]','$ket')";
        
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










