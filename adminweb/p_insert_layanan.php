<?php 
ob_start();
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{
	$tgl=date('YmdHis');
	$tanggal=date('Y-m-d H:i:s');

	$query="INSERT INTO layanan (gambar,judul,isi,tanggal,pengisi) VALUES ('$namabaru','$_POST[judul]','$_POST[ket]','$tanggal','Admin')";
	echo $query;
	mysqli_query($koneksi,$query);

    header("location:layanan.php");	
}
else
{
include "index.php";
}
?>










