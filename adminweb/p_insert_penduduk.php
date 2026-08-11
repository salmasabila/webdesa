<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	$kebayanan = $_POST['kebayanan'];
	$dukuh = $_POST['dukuh'];
	$rw = $_POST['rw'];
	$rt = $_POST['rt'];
	$nik = $_POST['nik'];
	$nokk = $_POST['nokk'];
	$tgl = $_POST['tgl'];
	$nama = $_POST['nama'];
	$pendidikan = $_POST['pendidikan'];
	$pekerjaan = $_POST['pekerjaan'];
	$agama = $_POST['agama'];
	$jk = $_POST['jk'];

	$tgl_input=date('Y-m-d H:i:s');

	$query="INSERT INTO penduduk (kebayanan,dukuh,rw,rt,nik,nokk,tgl,nama,jk, pendidikan,pekerjaan,agama,tgl_update) VALUES ('$kebayanan','$dukuh','$rw','$rt','$nik','$nokk', '$tgl', '$nama','$jk','$pendidikan', '$pekerjaan', '$agama','$tgl_input')";
	
        
    if (mysqli_query($koneksi,$query))
    {
		header("location:penduduk.php");
	}else{
	    echo "GAGAL".$query;
	}
}
else
{
include "index.php";
}
?>










