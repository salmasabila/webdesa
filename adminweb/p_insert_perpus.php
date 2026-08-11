<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	$tgl=date('YmdHis');

	$extensionList = array("png", "jpg", "gif","jpeg");
	$fileName = $_FILES['gambar']['name'];
	$pecah = explode(".", $fileName);
	$ekstensi = $pecah[1];
	if (in_array($ekstensi,$extensionList))
	{
		$nama = $_FILES['gambar']['name'];
		$lokasi = $_FILES['gambar']['tmp_name'];

		$namabaru = "$tgl".$nama;
		move_uploaded_file($lokasi, "../img/".$namabaru);

		$query="INSERT INTO perpus (gambar,judul,ket,kategori) VALUES ('$namabaru','$_POST[judul]','$_POST[ket]','$_POST[kategori]')";
		
       	mysqli_query($koneksi,$query);
       
	    header("location:perpus.php");
	}
	
}
else
{
include "index.php";
}
?>










