<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';



	

	
  
	
	
	
	$query="INSERT INTO kepala (nama,pangkat,nip) VALUES ('$_POST[nama]','$_POST[pangkat]','$_POST[nip]')";
        
        if (mysqli_query($koneksi,$query))
        {

		header("location:kepala.php");
	    }else{
	    	echo "GAGAL".$query;
	    }
}
else
{
include "index.php";
}
?>










