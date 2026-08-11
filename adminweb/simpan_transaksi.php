<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';



	
	$result=mysqli_query($koneksi,"SELECT * from pemohon");
	while ($data=mysqli_fetch_array($result))
	{
	$hari="14";
	$hari2="25";
	$tahun=date('Y');
	$bulan=date('m');
	$tgl_terbit=$tahun."-".$bulan."-".$hari;
	$tgl_tempo=$tahun."-".$bulan."-".$hari2;

	
  	$bb=mysqli_query($koneksi,"SELECT id_pelanggan from transaksi where id_pelanggan='$data[id]' and bulan='$bulan' and tahun='$tahun'");
     $bbb=mysqli_fetch_array($bb);
	
	if ($bbb[id_pelanggan]){
		header("location:transaksi.php");
	}else{
		$id_biling=sprintf("17$bulan%05d",$data[id]);
	
	$query="INSERT INTO transaksi (id_pelanggan,kategori,npwp,id_biling,jumlah,bulan,tahun,status,cetak,tgl_terbit,tgl_tempo) VALUES ('$data[id]','$data[propinsi]','$data[npwp]','$id_biling','$data[akta]','$bulan','$tahun','1','1','$tgl_terbit','$tgl_tempo')";
        
        if (mysqli_query($koneksi,$query))
        {

		header("location:transaksi.php");
	    }else{
	    	echo "GAGAL".$query;
	    }
	   }
	 }
}
else
{
include "index.php";
}
?>










