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

	
	$tgl=date('Y-m-d H:i:s');

	$query="UPDATE apbd  set pendapatan='$pendapatan',pad='$pad',add1='$add',dd='$dd',bhp='$bhp',
	banprov='$banprov', belanja='$belanja', pemerintahan='$pemerintahan',pembangunan='$pembangunan',kemasyarakatan='$kemasyarakatan',pemberdayaan='$pemberdayaan',bencana='$bencana' where id=$_POST[id]";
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










