<?php
session_start();
// Load file koneksi.php
include "config.php";
$eee=mysql_fetch_array(mysql_query("select * from petugas where nip='$username' and pswed='$pwd'"));

// Ambil data ID Provinsi yang dikirim via ajax post
$id_bidang = $_POST['bidang'];

// Buat query untuk menampilkan data kota dengan provinsi tertentu (sesuai yang dipilih user pada form)
if($id_bidang=="SK")
	$sql = mysql_query("SELECT kd_anggaran FROM sppd WHERE kd_skpd = $eee[kd_skpd] and (kd_bid='' or kd_bid='0') group by kd_anggaran");
elseif($id_bidang=="")
	$sql = mysql_query("SELECT kd_anggaran FROM sppd WHERE kd_skpd = $eee[kd_skpd] group by kd_anggaran");
else
	$sql = mysql_query("SELECT kd_anggaran FROM sppd WHERE kd_skpd = $eee[kd_skpd] and kd_bid='".$id_bidang."' group by kd_anggaran");

// Buat variabel untuk menampung tag-tag option nya
// Set defaultnya dengan tag option Pilih
$html = "<option value=''>Pilih</option>";

while($data = mysql_fetch_array($sql)){ // Ambil semua data dari hasil eksekusi $sql
	$html .= "<option value='".$data['kd_anggaran']."'>".$data['kd_anggaran']."</option>"; // Tambahkan tag option ke variabel $html
}

$callback = array('data_kode'=>$html); // Masukan variabel html tadi ke dalam array $callback dengan index array : data_kota

echo json_encode($callback); // konversi varibael $callback menjadi JSON
?>
