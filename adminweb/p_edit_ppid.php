<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	$fileName = $_FILES['file']['name'];

	if ($fileName)
	{
	$tgl=date('YmdHis');

	$extensionList = array("pdf", "xlsx", "docx");
	$pecah = explode(".", $fileName);
	$ekstensi = $pecah[1];
	if (in_array($ekstensi,$extensionList))
	{

	    $nama = $_FILES['file']['name'];
		$lokasi = $_FILES['file']['tmp_name'];

		$namabaru = "$tgl".$nama;
		move_uploaded_file($lokasi, "../download/".$namabaru);

	    $query="UPDATE ppid set berkas='$namabaru',judul='$_POST[judul]', idJenis='$_POST[jenis]', idJenis2='$_POST[kategori]' where id=$_POST[id]";
        mysqli_query($koneksi,$query);
        header("location:ppid.php");
     }else{
     	 header("location:ppid.php");
     }
  }else{
  	$query="UPDATE ppid set berkas='$_POST[file1]',judul='$_POST[judul]',idJenis='$_POST[jenis]',idJenis2='$_POST[kategori]' where id=$_POST[id]";
    mysqli_query($koneksi,$query);
    header("location:ppid.php");
  }
        
	
	   		
		
}
else
{
include "index.php";
}
?>










