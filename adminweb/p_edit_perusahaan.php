<?php 
session_start();
include "config.php";
include('lib/fs_kalender.php');
if (!empty ($_SESSION[username]) AND !empty ($_SESSION[pwd]))
{	
	//$uploaddir_file = 'C:/AppServ/www/monev/upload/';



	$provinsi    =$_POST['provinsi'];
	$kabupaten    =$_POST['kabupaten'];
	$kecamatan    =$_POST['kecamatan'];
	$desa   =$_POST['desa'];
	$nama    =$_POST['nama'];
	$alamat  =$_POST['alamat'];
	$ket = $_POST['ket'];
	$rt = $_POST['rt'];
	$rw = $_POST['rw'];
	$kode=substr($desa, 4,6);

	  $bb=mysqli_query($koneksi,"SELECT kategori,jumlah,jumlah2 from sub_kategori where id='$provinsi'");
          $bbb=mysqli_fetch_array($bb);

          	$id=sprintf("%02d",$bbb[0]);
      		$npwpx="331417$kode$id"; 
      		
      		  

          $aa=mysqli_query($koneksi,"SELECT npwp from pemohon where npwp like '%$npwpx%' order by npwp desc");
          $aaa=mysqli_fetch_array($aa);

          if ($aaa[npwp]){
          	$no=substr($aaa[npwp], 14,17);
          	$angka=ltrim($no,'0');
          }else
          {
          	$angka=0;
          }
       
          
          $id=sprintf("%02d",$bbb[0]);
          $noo=$angka+1;

          $karakter=strlen($_POST[npwp]);
          if ($karakter < 17)
          {
          $npwp=sprintf("331417$kode$id%04d",$noo);
      	  }else{
      	  $npwp=$_POST[npwp];
      	  }


          if ($kabupaten==1){
            $jumlah=$bbb[jumlah];
          }else
          {
            $jumlah=$bbb[jumlah2];
          }

	
	$tgl=date('Y-m-d H:i:s');

	
  
	
	
	
	$query="UPDATE pemohon SET nama='$nama',propinsi='$provinsi',kabupaten='$kabupaten',kecamatan='$kecamatan',kelurahan='$desa',alamat='$alamat',npwp='$npwp',telp='$ket',email='$_POST[email]',akta='$jumlah',rt='$rt',rw='$rw' where id='$_POST[id]'";

	
        
        if (mysqli_query($koneksi,$query))
        {

		header("location:perusahaan.php?jenis=$_POST[jenis]&kel=$_SESSION[kd_skpd]");
	    }else{
	    	echo "GAGAL".$query;
	    }
}
else
{
include "index.php";
}
?>










