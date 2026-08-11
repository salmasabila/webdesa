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
		if (empty($nama))
			{
		$namabaru = $_POST[sarat1];	
			}else{
		$lokasi = $_FILES['radius']['tmp_name'];
		$namabaru = "$tgal".$nama;
		move_uploaded_file($lokasi, "file/".$namabaru);
	}

		$nama2 = $_FILES['sertifikat']['name'];
		if (empty($nama2))
			{
		$namabaru2 = $_POST[sarat2];	
			}else{
		$lokasi2= $_FILES['sertifikat']['tmp_name'];
		$namabaru2 = "$tgal".$nama2;
		move_uploaded_file($lokasi2, "file/".$namabaru2);
	}

		$nama3 = $_FILES['ktp']['name'];
		if (empty($nama3))
			{
		$namabaru3 = $_POST[sarat3];	
			}else{
		$lokasi3 = $_FILES['ktp']['tmp_name'];
		$namabaru3 = "$tgal".$nama3;
		move_uploaded_file($lokasi3, "file/".$namabaru3);
	}

		$nama4 = $_FILES['rt']['name'];
		if (empty($nama4))
			{
		$namabaru4 = $_POST[sarat4];	
			}else{
		$lokasi4 = $_FILES['rt']['tmp_name'];
		$namabaru4 = "$tgal".$nama4;
		move_uploaded_file($lokasi4, "file/".$namabaru4);
	}

		$nama5 = $_FILES['negosiasi']['name'];
		if (empty($nama5))
			{
		$namabaru5 = $_POST[sarat5];	
			}else{
		$lokasi5 = $_FILES['negosiasi']['tmp_name'];
		$namabaru5 = "$tgal".$nama5;
		move_uploaded_file($lokasi5, "file/".$namabaru5);
	}

		$nama6 = $_FILES['des']['name'];
		if (empty($nama6))
			{
		$namabaru6 = $_POST[sarat6];	
			}else{
		$lokasi6 = $_FILES['des']['tmp_name'];
		$namabaru6 = "$tgal".$nama6;
		move_uploaded_file($lokasi6, "file/".$namabaru6);
	}

		$nama7 = $_FILES['kec']['name'];
		if (empty($nama7))
			{
		$namabaru7 = $_POST[sarat7];	
			}else{
		$lokasi7 = $_FILES['kec']['tmp_name'];
		$namabaru7 = "$tgal".$nama7;
		move_uploaded_file($lokasi7, "file/".$namabaru7);
	}
		
  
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
		
	
	
	$query="UPDATE menara set id_perusahaan='$_POST[perusahaan]',nomor='$nomor',tanggal='$tanggal',site_id='$site_id',site_name='$_POST[site_name]',lon='$_POST[lon]',lat='$_POST[lat]',alamat='$_POST[dukuh]',desa='$kecamatan',kecamatan='$desa',kategori='$_POST[kategori]',status_lahan='$_POST[status_lahan]',tipe_site='$_POST[tipe_site]',tata_guna_lahan='$_POST[tata_guna_lahan]',struktur_menara='$_POST[struktur_menara]',tinggi='$_POST[tinggi]',zona='$_POST[zona1]',sub_zona='$_POST[zona2]',jenis_menara='$_POST[menara]',jarak='$_POST[jarak]',berita_acara='$namabaru',sertifikat='$namabaru2',ktp='$namabaru3',surat_rt='$namabaru4',bap_sewa='$namabaru5',rekom_desa='$namabaru6',rekom_kec='$namabaru7',palan_draw='$_POST[drawing]',tgl_masuk='$tgl',rt='$_POST[rtx]',rw='$_POST[rw]',skrd='$_POST[skrd]',pbb='$_POST[pbb]',jumlah='$jumlah',rekom1='$tgl1',rekom2='$tgl2',rekom='$_POST[rekom]',tgl_rekom='$tgl3' where id='$_POST[id]'";
        
        if (mysqli_query($koneksi,$query))
        {

		header("location:menara.php");
	    }else{
	    	echo "GAGAL".$query;
	    }
}
else
{
include "index.php";
}
?>










