<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';
	$fileName = $_FILES['gambar']['name'];

	if ($fileName)
	{
	$tgl=date('YmdHis');

	$extensionList = array("pdf", "xlsx", "docx");
	$pecah = explode(".", $fileName);
	$ekstensi = $pecah[1];
	if (in_array($ekstensi,$extensionList))
	{

	    $nama = $_FILES['gambar']['name'];
		$lokasi = $_FILES['gambar']['tmp_name'];

		$namabaru = "$tgl".$nama;
		move_uploaded_file($lokasi, "../download/".$namabaru);
 
	
	
	$query="UPDATE download  set gambar='$namabaru',judul='$_POST[judul]',ket='$_POST[ket]' where id=$_POST[id]";
      mysqli_query($koneksi,$query);
       header("location:user7.php");
     }else{
     	 header("location:user7.php");
     }
    

  }else{

  	$query="UPDATE download  set gambar='$_POST[gambar1]',judul='$_POST[judul]',ket='$_POST[ket]' where id=$_POST[id]";
      mysqli_query($koneksi,$query);
      header("location:user7.php");
  }
        
	
	   		
		
}
else
{
include "index.php";
}
?>










