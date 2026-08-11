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

	$extensionList = array("pdf", "docx", "doc","xlsx");
	$pecah = explode(".", $fileName);
	$ekstensi = $pecah[1];
		if (in_array($ekstensi,$extensionList))
		{

			$nama = $_FILES['gambar']['name'];
			$lokasi = $_FILES['gambar']['tmp_name'];

			$namabaru = "$tgl".$nama;
			move_uploaded_file($lokasi, "../file/".$namabaru);
	
			$query="UPDATE artikel set gambar='$namabaru',judul='$_POST[judul]',isi='$_POST[ket]',pengisi='Admin',tahun='$_POST[tahun]',jenis='$_POST[jenis]' where id=$_POST[id]";
			mysqli_query($koneksi,$query);
			header("location:artikel.php");
		}else{
			header("location:artikel.php");
		}
  	}else{

  		$query="UPDATE artikel set gambar='$_POST[gambar1]',judul='$_POST[judul]',isi='$_POST[ket]',pengisi='Admin',tahun='$_POST[tahun]',jenis='$_POST[jenis]' where id=$_POST[id]";
      	mysqli_query($koneksi,$query);
      	header("location:artikel.php");
  }		
}
else
{
include "index.php";
}
?>










