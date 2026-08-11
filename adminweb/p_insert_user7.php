<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';


	
	
	
	$tgl=date('YmdHis');


	$extensionList = array("pdf", "xlsx", "docx");
	$fileName = $_FILES['gambar']['name'];
	$pecah = explode(".", $fileName);
	$ekstensi = $pecah[1];
	if (in_array($ekstensi,$extensionList))
	{

	    $nama = $_FILES['gambar']['name'];
		$lokasi = $_FILES['gambar']['tmp_name'];

		$namabaru = "$tgl".$nama;
		move_uploaded_file($lokasi, "../download/".$namabaru);

	
  
	
	
	
		$query="INSERT INTO download (gambar,judul,ket) VALUES ('$namabaru','$_POST[judul]','$_POST[ket]')";
		echo $query;
		
       mysqli_query($koneksi,$query);
       
	    header("location:user7.php");
	}
	header("location:user7.php");
}
else
{
include "index.php";
}
?>










