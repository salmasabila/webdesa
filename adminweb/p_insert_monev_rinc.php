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
        $kd_rek_1                   =$_POST['kd_rek_1'];
        $kd_rek_2                   =$_POST['kd_rek_2'];
        $kd_rek_3                   =$_POST['kd_rek_3'];
        $kd_rek_4                   =$_POST['kd_rek_4'];
        $kd_rek_5                   =$_POST['kd_rek_5'];
        $no_rinc                   =$_POST['no_rinc'];
        $no_id                   =$_POST['no_id'];
        $fisik                  =$_POST['fisik'];
        $nilai_kontrak                  =$_POST['nilai_kontrak'];
        $perusahaan                  =$_POST['perusahaan'];
	$jangka_waktu                  =$_POST['jangka_waktu'];
	$target                  =$_POST['target'];
	$korelasi                    =$_POST['korelasi'];
	$permasalahan            =$_POST['permasalahan'];
	$tinjut                    =$_POST['tinjut'];
	$dampak                    =$_POST['dampak'];
	$sumber	= $_POST['kd_sumber'];
	$namac1=$_FILES["foto0"]["name"];
	$namac2=$_FILES["foto3"]["name"];	
        $namac3=$_FILES["foto100"]["name"];
	$tgl=date("YmdHis");
        $namax1="$tgl$namac1";
        $namax2="$tgl$namac1";
        $namax3="$tgl$namac1";
	
	$fileName1 = explode(".", $namax1);
	$fileName2 = explode(".", $namax2);
	$fileName3 = explode(".", $namax3);
	
	
	
	$nama_baru1 = round(microtime(true)).'00.'.end ($fileName1);
	$nama_baru2 = round(microtime(true)).'03.'.end ($fileName2);
	$nama_baru3 = round(microtime(true)).'100.'.end ($fileName3);
	$query 	="INSERT INTO monev_rinc (id_monev,Kd_Urusan,Kd_Bidang,Kd_Unit,Kd_Sub,Kd_Prog,Kd_Keg,ID_Prog,kd_rek_1,kd_rek_2,kd_rek_3,kd_rek_4,kd_rek_5,no_rinc,no_id,nilai_kontrak,perusahaan,jangka_waktu,realisasi_fisik,target_fisik,korelasi,permasalahan,tindak_lanjut,dampak,foto0,foto30,foto100,kd_sumber,tahun) VALUES ('','$kd_urusan', '$kd_bidang', '$kd_unit', '$kd_sub','$_POST[kd_prog]','$_POST[kd_keg]','$_POST[id_prog]','$kd_rek_1','$kd_rek_2','$kd_rek_3','$kd_rek_4','$kd_rek_5','$no_rinc','$no_id','$nilai_kontrak','$perusahaan','$jangka_waktu','$fisik','$target','$korelasi','$permasalahan','$tinjut','$dampak','$nama_baru1','$nama_baru2','$nama_baru3','$sumber','$_SESSION[tahun]')";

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










