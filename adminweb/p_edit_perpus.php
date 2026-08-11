<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	$fileName = $_FILES['gambar']['name'];

	if ($fileName)
	{
	$tgl=date('YmdHis');

	$extensionList = array("png", "jpg", "gif","jpeg");
	$pecah = explode(".", $fileName);
	$ekstensi = $pecah[1];
		if (in_array($ekstensi,$extensionList))
		{
			$nama = $_FILES['gambar']['name'];
			$lokasi = $_FILES['gambar']['tmp_name'];

			$namabaru = "$tgl".$nama;
			move_uploaded_file($lokasi, "../img/".$namabaru);
	
			$query="UPDATE perpus  set gambar='$namabaru',judul='$_POST[judul]',ket='$_POST[ket]',kategori='$_POST[kategori]' where id=$_POST[id]";
			mysqli_query($koneksi,$query);
			header("location:perpus.php");
		}else{
			header("location:perpus.php");
		}
	}else{

		$query="UPDATE perpus set gambar='$_POST[gambar1]',judul='$_POST[judul]',ket='$_POST[ket]',kategori='$_POST[kategori]' where id=$_POST[id]";
		mysqli_query($koneksi,$query);
		header("location:perpus.php");
	}		
}
else
{
include "index.php";
}
?>










