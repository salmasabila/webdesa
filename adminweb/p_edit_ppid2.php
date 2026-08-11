<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	$tgl=date('YmdHis');

  	$query="UPDATE profil_ppid  set judul='$_POST[judul]',isi='$_POST[ket]',pengisi='Admin' where id=$_POST[id]";
    mysqli_query($koneksi,$query);
    header("location:ppid2.php");		
}
else
{
include "index.php";
}
?>










