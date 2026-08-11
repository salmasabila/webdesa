<?php 
include "../config.php";
// menghubungkan dengan library excel reader
include "../excel_reader2.php";

$tgl_input=date('Y-m-d H:i:s');

$target = basename($_FILES['file2']['name']) ;
move_uploaded_file($_FILES['file2']['tmp_name'], $target);
 
// beri permisi agar file xls dapat di baca
chmod($_FILES['file2']['name'],0777);
 
// mengambil isi file xls
$data = new Spreadsheet_Excel_Reader($_FILES['file2']['name'],false);
// menghitung jumlah baris data yang ada
$jumlah_baris = $data->rowcount($sheet_index=0);
 
// jumlah default data yang berhasil di import
$berhasil = 0;
for ($i=2; $i<=$jumlah_baris; $i++){
 
	// menangkap data dan memasukkan ke variabel sesuai dengan kolumnya masing-masing
	$kebayanan   = $data->val($i, 1);
	$dukuh   = $data->val($i, 2);
	$rw  = $data->val($i, 3);
	$rt  = $data->val($i, 4);
	$nik  = $data->val($i, 5);
	$nokk  = $data->val($i, 6);
	$tmpt_lahir  = $data->val($i, 7); 
	$tgl  = $data->val($i, 8);
	$nama  = $data->val($i, 9);
	$jk  = $data->val($i, 10);
	$pendidikan  = $data->val($i, 11);
	$pekerjaan  = $data->val($i, 12);
	$agama = $data->val($i, 13);
	$status = $data->val($i, 14);
	$wni = $data->val($i, 15);
	$keluarga = $data->val($i, 16);

	$hari=substr($tgl,0,2);
	$bulan=substr($tgl,3,2);
	$tahun=substr($tgl,6,4);

	$tanggal=$tahun."-".$bulan."-".$hari;

	

	
	
 
	if( $kebayanan != "" && $dukuh != "" && $nik != ""  && $nokk != ""  && $tmpt_lahir != ""  && $tgl != ""  && $nama != "" && $agama != "" ){


		// input data ke database (table data_pegawai)
		//echo "INSERT into penduduk (kebayanan,dukuh,rw,rt,nik,nokk,tmpt_lahir,tgl,nama,jk,pendidikan,pekerjaan,agama,status,wni,keluarga,tgl_update) values('$kebayanan','$dukuh','$rw','$rt','$nik','$nokk','$tmpt_lahir','$tanggal','$nama','$jk','$pendidikan','$pekerjaan','$agama','$status','$wni','$keluarga','$tgl_input')";

		
		mysqli_query($koneksi,"INSERT into penduduk (kebayanan,dukuh,rw,rt,nik,nokk,tmpt_lahir,tgl,nama,jk,pendidikan,pekerjaan,agama,status,wni,keluarga,tgl_update) values('$kebayanan','$dukuh','$rw','$rt','$nik','$nokk','$tmpt_lahir','$tanggal','$nama','$jk','$pendidikan','$pekerjaan','$agama','$status','$wni','$keluarga','$tgl_input')");

		$berhasil++;
	}
}

// hapus kembali file .xls yang di upload tadi
unlink($_FILES['file2']['name']);
 
// alihkan halaman ke index.php
header("location:../penduduk.php");
?>