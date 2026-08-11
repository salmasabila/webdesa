<?php
ob_start();
include "config.php";
//include "koneksi.php";
$pwd = $_POST['pwd'];
$username = mysqli_real_escape_string($koneksi,$_POST['username']);
$pwd=md5($pwd);

$masuk=mysqli_query($koneksi,"select * from user where nameuser='$username' and pswed='$pwd' and level='0'");
$row=mysqli_fetch_array($masuk);
if ($row && $row['nameuser']==$username && $row['pswed']==$pwd)
{
   
     session_start();
     $_SESSION['id']=$row['iduser'];
	$_SESSION['username']=$row['nameuser'];
     $_SESSION['pwd']=$row['pswed'];
     $_SESSION['level']=$row['level'];
     $_SESSION['kd_skpd']=$row['kd_skpd'];
		
	header("location:admin.php");
     
}
else
{
     

include "dulu.php";
}
ob_end_flush();
?>
