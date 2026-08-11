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
        $nilai_kontrak                    =$_POST['nilai_kontrak'];
        $perusahaan                    =$_POST['perusahaan'];
        $jangka_waktu                    =$_POST['jangka_waktu'];
        $spmu                    =$_POST['spmu'];
        $spj                    =$_POST['spj'];
	$permasalahan                    =$_POST['permasalahan'];
	$tinjut                    =$_POST['tinjut'];
	$dampak                    =$_POST['dampak'];
	$sumber	= $_POST['kd_sumber'];
	
	
	$tgl=date("YmdHis");
	if ($_FILES["foto0"]["name"]){
	$fileName1 = explode("$tgl", $_FILES["foto0"]["name"]);
	$nama_baru1 = round(microtime(true)).'00.'.end ($fileName1);
	move_uploaded_file($_FILES['foto0']['tmp_name'], "upload/".$nama_baru1);
	}
	else
	{
	$nama_baru1=$_POST[nama_baru1];
	}
	if ($_FILES["foto3"]["name"]){
	$fileName2 = explode("$tgl", $_FILES["foto3"]["name"]);
	$nama_baru2 = round(microtime(true)).'03.'.end ($fileName2);
	move_uploaded_file($_FILES['foto3']['tmp_name'], "upload/".$nama_baru2);
	}else{
	$nama_baru2=$_POST[nama_baru2];
	}
	if ($_FILES["foto100"]["name"]){
	$fileName3 = explode("$tgl", $_FILES["foto100"]["name"]);
	$nama_baru3 = round(microtime(true)).'100.'.end ($fileName3);
	move_uploaded_file($_FILES['foto100']['tmp_name'], "upload/".$nama_baru3);
	}else{
	$nama_baru3=$_POST[nama_baru3];
	}
	
	$query 	="UPDATE monev_rinc set realisasi_fisik='$fisik',target_fisik='$target',korelasi='$korelasi',nilai_kontrak='$nilai_kontrak',perusahaan='$perusahaan',jangka_waktu='$jangka_waktu',spmu='$spmu',spj='$spj',permasalahan='$permasalahan',tindak_lanjut='$tinjut',dampak='$dampak',foto0='$nama_baru1',foto30='$nama_baru2',foto100='$nama_baru3' where id_monev='$_POST[id_monev]'";
		
$hasil =mysql_query($query);


header("location:kegiatan.php");
}
else
{
include "index.php";
}
?>










