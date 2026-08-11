<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION['username']) AND !empty ($_SESSION['pwd']))
{	
    $newpassword = md5($_POST['pswed']);
    //$iduser = ($_SESSION[iduser]);
	$query 	="UPDATE user set pswed='$newpassword' where iduser='$_SESSION[id]'";
    $hasil = mysqli_query($koneksi,$query);
    if($hasil) {
        header("location:admin.php");
    } else {
        echo mysqli_error($koneksi);
    }


//header("location:otg.php");
//echo mysql_error();
}
else
{
include "index.php";
}
?>
