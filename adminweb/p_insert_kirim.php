<?php 
session_start();
include "koneksi.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[pengguna]) AND !empty ($_SESSION[password]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';

	$kode        =$_POST['kode'];
	$jumlah      =$_POST['jumlah'];
	$depo =$_POST['depo'];
	$tgl=date("dmY");
	$tgl2=date("Y-m-d");
	
$query3="SELECT count(resi) from stok where tgl_masuk='$tgl2' group by resi";
$result3=mysql_query($query3);
$data3=mysql_fetch_array($result3);
$noo=$data3[0]+1;
	$resi="KMS$tgl";
	
	$query 	="INSERT INTO stok (id_stok,id_produk,id_depo,stok_log_masuk,d_k,tgl_masuk,status) VALUES ('','$kode','$depo','$jumlah','Kredit','$tgl2','0')";
   $hasil =mysql_query($query);
   
   $query="SELECT id_produk,jumlah from stok_admin where id_produk='$kode'";
  $result=mysql_query($query);
  $data=mysql_fetch_array($result);
   if ($data[id_produk])
   {
   $jum=$data[jumlah]-$jumlah;
    $query 	="UPDATE stok_admin set jumlah=$jum where id_produk='$data[id_produk]'";
   $hasil =mysql_query($query);
   }else{

   }


header("location:sent_depo.php?depo_kirim=$depo");
}
else
{
include "index.php";
}
?>










