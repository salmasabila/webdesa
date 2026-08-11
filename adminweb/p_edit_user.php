<?php 
session_start();
include "koneksi.php";
include "koneksi2.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[pengguna]) AND !empty ($_SESSION[password]))
{	
	$user =$_POST['user2'];
	$pas  =md5($_POST['pas2']);
	
$query 	="UPDATE pengguna set username='$user',password='$pas' where id=$_SESSION[id]";	
$hasil =mysql_query($query);


header("location:edit_user.php");
}
else
{
include "index.php";
}
?>










