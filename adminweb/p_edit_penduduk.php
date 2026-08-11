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
	$status_p = $_POST['status_p'];
	$darah = $_POST['darah'];
	$lon = $_POST['lon'];
	$lat = $_POST['lat'];


	$tgl_input=date('Y-m-d H:i:s');

	$query="UPDATE penduduk set kebayanan='$kebayanan',dukuh='$dukuh',rw='$rw',rt='$rt',nik='$nik',nokk='$nokk',tgl='$tgl',nama='$nama', pendidikan='$pendidikan',pekerjaan='$pekerjaan',agama='$agama',tgl_update='$tgl_input',jk='$_POST[jk]',status_p='$status_p',darah='$darah',$lon='$lon',lat='$lat' where id='$_POST[id]'";

	// echo $query;
	// die();
	
        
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










