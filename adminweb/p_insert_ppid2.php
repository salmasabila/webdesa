<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{
	$tgl=date('YmdHis');
	$tanggal=date('Y-m-d H:i:s');

	$query="INSERT INTO profil_ppid (gambar,judul,isi,tanggal,pengisi) VALUES ('$namabaru','$_POST[judul]','$_POST[ket]','$tanggal','Admin')";
	mysqli_query($koneksi,$query);
    header("location:ppid2.php");	
}
else
{
include "index.php";
}
?>










