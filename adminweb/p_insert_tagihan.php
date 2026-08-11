<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';



	
	$result=mysqli_query($koneksi,"SELECT * from menara where id=$_REQUEST[id]");
	$data=mysqli_fetch_array($result);
	
	$tahun=date('Y');

	
  
	
	
	
	$query="INSERT INTO transaksi (id_perusahaan,id_menara,tagihan,status,tahun,jatuh_tempo,no_skrd,id_kepala) VALUES ('$data[id_perusahaan]','$data[id]','$data[jumlah]','1','$tahun','$data[tgl_masuk]','$data[skrd]','1')";
        
        if (mysqli_query($koneksi,$query))
        {

		header("location:transaksi.php");
	    }else{
	    	echo "GAGAL".$query;
	    }
}
else
{
include "index.php";
}
?>










