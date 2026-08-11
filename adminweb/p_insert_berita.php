<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	$tgl=date('YmdHis');
	$tanggal=date('Y-m-d H:i:s');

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

		$query="INSERT INTO berita (gambar,judul,isi,tanggal,pengisi) VALUES ('$namabaru','$_POST[judul]','$_POST[ket]','$tanggal','Admin')";

       	mysqli_query($koneksi,$query);
       
	    header("location:berita.php");
	}
	
}
else
{
include "index.php";
}
?>










