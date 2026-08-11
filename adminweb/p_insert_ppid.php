<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';

	$tgl=date('YmdHis');
	$tanggal=date('Y-m-d H:i:s');

	$extensionList = array("pdf", "xlsx", "docx");
	$fileName = $_FILES['file']['name'];
	$pecah = explode(".", $fileName);
	$ekstensi = $pecah[1];
	if (in_array($ekstensi,$extensionList))
	{
	    $nama = $_FILES['file']['name'];
		$lokasi = $_FILES['file']['tmp_name'];

		$namabaru = "$tgl".$nama;
		move_uploaded_file($lokasi, "../download/".$namabaru);
		
		$jenis = $_POST['jenis'];
        $kategori = $_POST['kategori'];
        $judul = $_POST['judul'];
		
	
		$query="INSERT INTO ppid (idJenis,idJenis2, judul, berkas, tanggal, pengisi ) VALUES ('$jenis','$kategori','$judul', '$namabaru','$tanggal', 'Admin')";
		echo $query;
		
       mysqli_query($koneksi,$query);
       
	    header("location:ppid.php");
	}
}
else
{
include "index.php";
}
?>










