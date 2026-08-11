<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
	$pendapatan = $_POST['pendapatan'];
	$pad = $_POST['pad'];
	$add = $_POST['add'];
	$dd = $_POST['dd'];
	$bhp = $_POST['bhp'];
	$banprov = $_POST['banprov'];
	$belanja = $_POST['belanja'];
	$pemerintahan = $_POST['pemerintahan'];
	$pembangunan = $_POST['pembangunan'];
	$kemasyarakatan = $_POST['kemasyarakatan'];
	$pemberdayaan = $_POST['pemberdayaan'];
	$bencana = $_POST['bencana'];
	$tahun = date('Y');


	$tgl=date('Y-m-d H:i:s');

	$query="INSERT INTO apbd (pendapatan,pad,add1,dd,bhp,banprov,belanja,pemerintahan, pembangunan,kemasyarakatan,pemberdayaan,bencana,tahun) VALUES ('$pendapatan','$pad','$add','$dd','$bhp','$banprov', '$belanja', '$pemerintahan', '$pembangunan', '$kemasyarakatan', '$pemberdayaan', '$bencana','$tahun')";
	//echo $query;
	//die();
        
    if (mysqli_query($koneksi,$query))
    {
		header("location:apbd.php");
	}else{
	    echo "GAGAL".$query;
	}
}
else
{
include "index.php";
}
?>










