<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';


	$nama    =$_POST['nama'];
	$link  =$_POST['link'];
	$ket  =$_POST['ket'];
	
	
	$tgl=date('Y-m-d H:i:s');

	
  
	
	
	
	$query="UPDATE link  set nama='$nama',link='$link',ket='$ket' where id=$_POST[id]";
          if (mysqli_query($koneksi,$query))
        {

		header("location:link.php");
	    }else{
	    	echo "GAGAL".$query;
	    }
	
		
		
}
else
{
include "index.php";
}
?>










