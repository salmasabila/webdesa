<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';



	$id  =$_REQUEST['id'];
	
	
	$tgl=date('Y-m-d H:i:s');

	
  
	
	
	
	$query="delete from pemohon where id=$id";
        
        if (mysqli_query($koneksi,$query))
        {

		header("location:perusahaan.php");
	    }else{
	    	echo "GAGAL".$query;
	    }
}
else
{
include "index.php";
}
?>