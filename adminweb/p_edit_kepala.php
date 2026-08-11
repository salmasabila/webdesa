<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{		
	$tgl=date('Y-m-d H:i:s');
	
	$query="UPDATE tamu SET jawab='$_POST[jawab]',status='$_POST[status]' where id='$_REQUEST[id]'";
        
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










