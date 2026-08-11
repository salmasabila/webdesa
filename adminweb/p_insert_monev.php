<?php 
session_start();
include "koneksi.php";
include "koneksi2.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[pengguna]) AND !empty ($_SESSION[password]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';
	//$uploaddir_file = 'http://192.168.10.188/monev/upload/';
	$kd_urusan                =$_POST['kd_urusan'];
	$kd_bidang                         =$_POST['kd_bidang'];
	$kd_unit                 =$_POST['kd_unit'];
	$kd_sub                  =$_POST['kd_sub'];
	$kd_prog                     =$_POST['kd_prog'];
	$kd_keg                   =$_POST['kd_keg'];
	$fisik                  =$_POST['fisik'];
	$target                  =$_POST['target'];
	$korelasi                    =$_POST['korelasi'];
	$permasalahan                    =$_POST['permasalahan'];
	$tinjut                    =$_POST['tinjut'];
	$dampak                    =$_POST['dampak'];
	$sumber	= $_POST['kd_sumber'];
	
	$tgl=date("YmdHis");
	
	$fileName1 = explode(".$tgl", $_FILES["foto0"]["name"]);
	$fileName2 = explode(".$tgl", $_FILES["foto3"]["name"]);
	$fileName3 = explode(".$tgl", $_FILES["foto100"]["name"]);
	
	
	
	$nama_baru1 = round(microtime(true)).'00.'.end ($fileName1);
	$nama_baru2 = round(microtime(true)).'03.'.end ($fileName2);
	$nama_baru3 = round(microtime(true)).'100.'.end ($fileName3);
	$query 	="INSERT INTO monev (id_monev,Kd_Urusan,Kd_Bidang,Kd_Unit,Kd_Sub,Kd_Prog,Kd_Keg,ID_Prog,realisasi_fisik,target_fisik,korelasi,permasalahan,tindak_lanjut,dampak,foto0,foto30,foto100,kd_sumber,tahun) VALUES ('','$kd_urusan', '$kd_bidang', '$kd_unit', '$kd_sub','$_POST[kd_prog]','$_POST[kd_keg]','$_POST[id_prog]','$fisik','$target','$korelasi','$permasalahan','$tinjut','$dampak','$nama_baru1','$nama_baru2','$nama_baru3','$sumber','$_SESSION[tahun]')";

$hasil =mysql_query($query);
move_uploaded_file($_FILES['foto0']['tmp_name'], "upload/".$nama_baru1);
move_uploaded_file($_FILES['foto3']['tmp_name'], "upload/".$nama_baru2);
move_uploaded_file($_FILES['foto100']['tmp_name'], "upload/".$nama_baru3);


header("location:kegiatan.php");
}
else
{
include "index.php";
}
?>










