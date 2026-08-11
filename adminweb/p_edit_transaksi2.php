<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';



	
	
	
	$tgl=date('Y-m-d H:i:s');

	
  
	
	
	
	$query="UPDATE transaksi SET id_perusahaan='$_POST[perusahaan]',tagihan='$_POST[tagihan]',status='$_POST[status]',id_kepala='$_POST[kepala]'  where id='$_POST[id]'";
        
        if (mysqli_query($koneksi,$query))
        {

		header("location:transaksi.php");
	    }else{
	    	echo "GAGAL".$query;
	    }
}
else
{
include "index.php";
}
?>










