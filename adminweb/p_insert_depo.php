<?php 
session_start();
include "koneksi.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[pengguna]) AND !empty ($_SESSION[password]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';

	$kode              =$_POST['kode'];
	$nama      =$_POST['nama'];
	$alamat         =$_POST['alamat'];
	$telp    =$_POST['telp'];
	$penanggungjawab  =$_POST['penanggungjawab'];
	$username =$_POST['username'];
	$pass =md5($_POST['password']);
	
  $x="SELECT count(id_depo) from depo where left(kd_depo,1)='$kode' order by id_depo desc";
  $x2=mysql_query($x);
  $data=mysql_fetch_array($x2);
  
  $bilangan=$data[0] + 1;
  $bilangan=sprintf("%03d", $bilangan);
  $bilangan="$kode$bilangan";

	
	$tgl2=date("Y-m-d");
	
	
	$query 	="INSERT INTO depo(id_depo,kd_depo,nama_depo,alamat,telp,nama_pengurus) VALUES ('','$bilangan','$bilangan','$alamat','$telp','$penanggungjawab')";
   $hasil =mysql_query($query);
   
   $query 	="INSERT INTO pengguna(id,username,password,jenis,kd_jenis) VALUES ('','$username','$pass','3','$bilangan')";
   $hasil =mysql_query($query);



header("location:depo.php");
}
else
{
include "index.php";
}
?>










