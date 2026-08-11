<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{
	$fileName = $_FILES['gambar']['name'];
	$ket=$_POST['ket'];
	if ($fileName)
	{
	$tgl=date('YmdHis');

	$extensionList = array("png", "jpg", "gif","jpeg","pdf");
	$pecah = explode(".", $fileName);
	$ekstensi = $pecah[1];
	if (in_array($ekstensi,$extensionList))
	{
	  $nama = $_FILES['gambar']['name'];
		$lokasi = $_FILES['gambar']['tmp_name'];

		$namabaru = "$tgl".$nama;
		move_uploaded_file($lokasi, "../media/".$namabaru);
 
		$query="UPDATE media  set ket='$ket',gambar='$namabaru' where id=$_POST[id]";
     	mysqli_query($koneksi,$query);
       	header("location:user6.php");
     }else{
     	header("location:user6.php");
     }
  }else{
  	$query="UPDATE media  set gambar='$_POST[gambar1]' where id=$_POST[id]";
    mysqli_query($koneksi,$query);
    header("location:user6.php");
  }
        
	
	   		
		
}
else
{
include "index.php";
}
?>










