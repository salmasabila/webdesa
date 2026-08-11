<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';



	$provinsi    =$_POST['provinsi'];
	$kabupaten    =$_POST['kota'];
	$kecamatan    =$_POST['kecamatan'];
	$desa   =$_POST['desa'];
	$nomor    =$_POST['no'];
	$site_id  =$_POST['site_id'];
	$tanggal="$_POST[year]-$_POST[month]-$_POST[day]";
	$tgl="$_POST[year2]-$_POST[month2]-$_POST[day2]";
	$tgl1="$_POST[year3]-$_POST[month3]-$_POST[day3]";
	$tgl2="$_POST[year4]-$_POST[month4]-$_POST[day4]";
	$tgl3="$_POST[year5]-$_POST[month5]-$_POST[day5]";

	$tgal = date(HidmY);
	
		
		$nama = $_FILES['radius']['name'];
		$lokasi = $_FILES['radius']['tmp_name'];
		$namabaru = "$tgal".$nama;
		move_uploaded_file($lokasi, "file/".$namabaru);

		$nama2 = $_FILES['sertifikat']['name'];
		$lokasi2= $_FILES['sertifikat']['tmp_name'];
		$namabaru2 = "$tgal".$nama2;
		move_uploaded_file($lokasi2, "file/".$namabaru2);

		$nama3 = $_FILES['ktp']['name'];
		$lokasi3 = $_FILES['ktp']['tmp_name'];
		$namabaru3 = "$tgal".$nama3;
		move_uploaded_file($lokasi3, "file/".$namabaru3);

		$nama4 = $_FILES['rt']['name'];
		$lokasi4 = $_FILES['rt']['tmp_name'];
		$namabaru4 = "$tgal".$nama4;
		move_uploaded_file($lokasi4, "file/".$namabaru4);

		$nama5 = $_FILES['negosiasi']['name'];
		$lokasi5 = $_FILES['negosiasi']['tmp_name'];
		$namabaru5 = "$tgal".$nama5;
		move_uploaded_file($lokasi5, "file/".$namabaru5);

		$nama6 = $_FILES['des']['name'];
		$lokasi6 = $_FILES['des']['tmp_name'];
		$namabaru6 = "$tgal".$nama6;
		move_uploaded_file($lokasi6, "file/".$namabaru6);

		$nama7 = $_FILES['kec']['name'];
		$lokasi7 = $_FILES['kec']['tmp_name'];
		$namabaru7 = "$tgal".$nama7;
		move_uploaded_file($lokasi7, "file/".$namabaru7);


		if ($_POST[zona1]=="Perkotaan" and $_POST[zona2]=="Permukiman")
	$indeks1=0.5;
elseif ($_POST[zona1]=="Perkotaan" and $_POST[zona2]=="Bukan Permukiman") 
	$indeks1=1;
elseif ($_POST[zona1]=="Perdesaan" and $_POST[zona2]=="Permukiman") 
	$indeks1=1.5;
elseif ($_POST[zona1]=="Perdesaan" and $_POST[zona2]=="Bukan Permukiman") 
	$indeks1=2;

if ($_POST[tinggi]<=40)
	$indeks2=0.9;
elseif ($_POST[tinggi] > 40 and $_POST[tinggi]<=60)
	$indeks2=1;
elseif ($_POST[tinggi] > 60)
	$indeks2=1.1;

if ($_POST[menara]=="Pole")
	$indeks3=0.9;
elseif ($_POST[menara]=="3 Kaki")
	$indeks3=1;
elseif ($_POST[menara]=="4 Kaki")
	$indeks3=1.1;

if ($_POST[jarak]<=5)
	$indeks4=0.9;
elseif ($_POST[jarak]>5 and $_POST[jarak] <=10 )
	$indeks4=1;
elseif ($_POST[jarak]>10)
	$indeks4=1.1;

$total=$indeks1+$indeks2+$indeks3+$indeks4;
$jumlah=800000*$total;
		
  
	
	
	
	$query="INSERT INTO menara (id_perusahaan,operator,nomor,tanggal,site_id,site_name,lon,lat,alamat,desa,kecamatan,kategori,status_lahan,tipe_site,tata_guna_lahan,struktur_menara,tinggi,zona,sub_zona,jenis_menara,jarak,berita_acara,sertifikat,ktp,surat_rt,bap_sewa,rekom_desa,rekom_kec,palan_draw,tgl_masuk,rt,rw,skrd,pbb,jumlah,rekom1,rekom2,rekom,tgl_rekom) VALUES ('$_POST[perusahaan]','-','$nomor','$tanggal','$site_id','$_POST[site_name]','$_POST[lon]','$_POST[lat]','$_POST[dukuh]','$kecamatan','$desa','$_POST[kategori]','$_POST[status_lahan]','$_POST[tipe_site]','$_POST[tata_guna_lahan]','$_POST[struktur_menara]','$_POST[tinggi]','$_POST[zona1]','$_POST[zona2]','$_POST[menara]','$_POST[jarak]','$namabaru','$namabaru2','$namabaru3','$namabaru4','$namabaru5','$namabaru6','$namabaru7','$_POST[drawing]','$tgl','$_POST[rtx]','$_POST[rw]','$_POST[skrd]','$_POST[pbb]','$jumlah','$tgl1','$tgl2','$_POST[rekom]','$tgl3')";
        
        if (mysqli_query($koneksi,$query))
        {

		header("location:perusahaan.php");
	    }else{
	    	echo "GAGAL".$query;
	    }
}
else
{
include "index.php";
}
?>










